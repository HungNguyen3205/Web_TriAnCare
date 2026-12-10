<?php

namespace App\Modules\Alerts\Services;

use App\Models\User;
use App\Modules\Alerts\Models\DeliveryAttempt;
use App\Modules\Alerts\Models\Incident;
use App\Modules\Alerts\Models\IncidentRecipient;
use App\Modules\Alerts\Models\OutboxEvent;
use App\Modules\Messaging\Channels\ChannelMessage;
use App\Modules\Messaging\Channels\ChannelRegistry;
use App\Modules\Messaging\Channels\ChannelResult;
use App\Modules\Messaging\Models\NotificationTemplate;
use App\Modules\Platform\Models\SystemHeartbeat;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Throwable;

/**
 * Máy trạng thái incident. Không gộp "gửi thành công" với "đã có người hỗ trợ":
 * awaiting_ack/partially_delivered/escalated = đã gửi nhưng CHƯA ai xác nhận.
 */
class IncidentStateMachine
{
    public const WAITING = ['dispatching', 'awaiting_ack', 'partially_delivered', 'escalated', 'failed'];

    public const TRANSITIONS = [
        'created' => ['dispatching', 'cancelled', 'failed', 'expired'],
        'dispatching' => ['awaiting_ack', 'partially_delivered', 'failed', 'acknowledged', 'assisting', 'cancelled', 'resolved', 'expired'],
        'awaiting_ack' => ['acknowledged', 'assisting', 'escalated', 'cancelled', 'resolved', 'expired'],
        'partially_delivered' => ['acknowledged', 'assisting', 'escalated', 'cancelled', 'resolved', 'expired'],
        'escalated' => ['acknowledged', 'assisting', 'escalated', 'awaiting_ack', 'cancelled', 'resolved', 'expired'],
        'failed' => ['dispatching', 'acknowledged', 'assisting', 'escalated', 'cancelled', 'resolved', 'expired'],
        'acknowledged' => ['assisting', 'awaiting_ack', 'cancelled', 'resolved'],
        'assisting' => ['awaiting_ack', 'resolved'],
        'resolved' => [],
        'cancelled' => [],
        'expired' => [],
    ];

    public static function can(string $from, string $to): bool
    {
        return in_array($to, self::TRANSITIONS[$from] ?? [], true);
    }

    /** @return array<int, string> các trạng thái nguồn hợp lệ để chuyển sang $to */
    public static function sourcesFor(string $to): array
    {
        return array_keys(array_filter(self::TRANSITIONS, fn ($targets) => in_array($to, $targets, true)));
    }

    /**
     * Chuyển trạng thái NGUYÊN TỬ: UPDATE có điều kiện trạng thái nguồn hợp lệ (+ điều kiện thêm).
     * Trả true nếu chính lời gọi này thực hiện được chuyển đổi.
     */
    public static function transition(int $incidentId, string $to, array $attributes = [], ?callable $extraWhere = null, ?array $onlyFrom = null): bool
    {
        $sources = $onlyFrom ? array_values(array_intersect($onlyFrom, self::sourcesFor($to))) : self::sourcesFor($to);
        if (! $sources) {
            return false;
        }
        $query = DB::table('incidents')->where('id', $incidentId)->whereIn('status', $sources);
        if ($extraWhere) {
            $extraWhere($query);
        }

        return $query->update(array_merge($attributes, ['status' => $to, 'updated_at' => now()])) === 1;
    }
}

/** Nhịp tim của hệ thống nền: cron/worker ghi lại để trang System Health phát hiện nền không chạy. */
class Heartbeat
{
    public static function beat(string $key, ?int $durationMs = null, array $meta = []): void
    {
        SystemHeartbeat::updateOrCreate(['key' => $key], [
            'last_ran_at' => now(),
            'last_duration_ms' => $durationMs,
            'meta' => $meta ?: null,
        ]);
    }
}

/** Ghi sự kiện vào outbox TRONG transaction nghiệp vụ; worker xử lý sau commit (bền vững, idempotent). */
class OutboxService
{
    public function publish(string $type, ?Model $aggregate, string $idempotencyKey, array $payload = [], int $delaySeconds = 0, int $maxAttempts = 5): void
    {
        DB::table('outbox_events')->insertOrIgnore([
            'uuid' => (string) Str::uuid(),
            'type' => $type,
            'aggregate_type' => $aggregate?->getTable(),
            'aggregate_id' => $aggregate?->getKey(),
            'payload' => $payload ? json_encode($payload) : null,
            'status' => 'pending',
            'max_attempts' => $maxAttempts,
            'available_at' => now()->addSeconds($delaySeconds),
            'idempotency_key' => Str::limit($idempotencyKey, 120, ''),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}

/**
 * Worker outbox theo đợt (cron ngắn, không daemon): lease bằng locked_until, retry có backoff,
 * quá max_attempts => dead (dead-letter, xem ở System Health).
 */
class OutboxProcessor
{
    /** @var array<string, callable(OutboxEvent):void> */
    private array $handlers = [];

    public function register(string $type, callable $handler): void
    {
        $this->handlers[$type] = $handler;
    }

    /** @return array{processed:int, failed:int, dead:int} */
    public function run(int $maxSeconds = 20, ?int $batch = null): array
    {
        $deadline = microtime(true) + $maxSeconds;
        $stats = ['processed' => 0, 'failed' => 0, 'dead' => 0];
        $batch ??= (int) config('alerts.outbox.batch');

        $ids = DB::table('outbox_events')
            ->where(fn ($q) => $q
                ->where(fn ($p) => $p->where('status', 'pending')->where('available_at', '<=', now()))
                ->orWhere(fn ($p) => $p->where('status', 'processing')->where('locked_until', '<', now())))
            ->orderBy('available_at')->limit($batch)->pluck('id');

        foreach ($ids as $id) {
            if (microtime(true) >= $deadline) {
                break;
            }
            $result = $this->processOne((int) $id);
            if ($result !== null) {
                $stats[$result]++;
            }
        }

        return $stats;
    }

    public function processByKey(string $idempotencyKey): ?string
    {
        $id = DB::table('outbox_events')->where('idempotency_key', $idempotencyKey)->value('id');

        return $id ? $this->processOne((int) $id) : null;
    }

    /** @return 'processed'|'failed'|'dead'|null null = worker khác đang giữ hoặc đã xong */
    public function processOne(int $id): ?string
    {
        $worker = Str::random(12);
        $lease = (int) config('alerts.outbox.lease_seconds');

        // Giành quyền xử lý bằng UPDATE có điều kiện: hai worker không cùng xử lý một sự kiện.
        $claimed = DB::table('outbox_events')->where('id', $id)
            ->where(fn ($q) => $q
                ->where(fn ($p) => $p->where('status', 'pending')->where('available_at', '<=', now()))
                ->orWhere(fn ($p) => $p->where('status', 'processing')->where('locked_until', '<', now())))
            ->update([
                'status' => 'processing', 'locked_by' => $worker, 'locked_until' => now()->addSeconds($lease),
                'attempts' => DB::raw('attempts + 1'), 'updated_at' => now(),
            ]);
        if ($claimed !== 1) {
            return null;
        }

        $event = OutboxEvent::find($id);
        try {
            $handler = $this->handlers[$event->type] ?? throw new \RuntimeException("Không có handler cho outbox type [{$event->type}]");
            $handler($event);
            DB::table('outbox_events')->where('id', $id)->where('locked_by', $worker)
                ->update(['status' => 'done', 'processed_at' => now(), 'locked_until' => null, 'last_error' => null, 'updated_at' => now()]);

            return 'processed';
        } catch (Throwable $e) {
            $dead = $event->attempts >= $event->max_attempts;
            $backoff = config('alerts.outbox.backoff_seconds');
            $delay = $backoff[min($event->attempts - 1, count($backoff) - 1)] ?? 300;
            DB::table('outbox_events')->where('id', $id)->where('locked_by', $worker)->update([
                'status' => $dead ? 'dead' : 'pending',
                'available_at' => now()->addSeconds($delay),
                'locked_until' => null,
                // Chỉ lưu loại lỗi + thông điệp rút gọn, không lưu payload/bệnh án.
                'last_error' => Str::limit(class_basename($e).': '.$e->getMessage(), 480, ''),
                'updated_at' => now(),
            ]);
            report($e);

            return $dead ? 'dead' : 'failed';
        }
    }
}

/**
 * Gửi tới một người nhận qua các kênh của bước leo thang, có kênh dự phòng.
 * Mỗi (incident, người nhận, kênh, bước) chỉ có MỘT delivery_attempt (idempotency_key unique),
 * nên cron chạy lặp hay retry không gửi trùng.
 */
class DeliveryService
{
    public function __construct(private ChannelRegistry $channels) {}

    /** @return bool true nếu ít nhất một kênh đã nhận tin (chưa phải "đã có người hỗ trợ") */
    public function deliverIncident(Incident $incident, IncidentRecipient $recipient, User $user, array $step, int $stepIndex): bool
    {
        $message = $this->incidentMessage($incident, $recipient, $stepIndex);
        $reached = false;
        $externalReached = false;

        foreach (array_unique($step['channels'] ?? ['in_app']) as $channel) {
            $result = $this->attempt($incident, $recipient, $user, $channel, $stepIndex, $message);
            $reached = $reached || ($result?->reached() ?? false);
            if ($channel !== 'in_app' && ($result?->reached() ?? false)) {
                $externalReached = true;
            }
        }

        // Kênh dự phòng: chỉ dùng khi không kênh ngoài nào của bước này hoạt động.
        if (! $externalReached) {
            foreach (array_unique($step['fallback_channels'] ?? []) as $channel) {
                $result = $this->attempt($incident, $recipient, $user, $channel, $stepIndex, $message);
                if ($result?->reached()) {
                    $reached = true;
                    break;
                }
            }
        }

        return $reached;
    }

    private function attempt(Incident $incident, IncidentRecipient $recipient, User $user, string $channel, int $stepIndex, ChannelMessage $message): ?ChannelResult
    {
        $key = "inc{$incident->id}:r{$recipient->id}:{$channel}:s{$stepIndex}";
        $inserted = DB::table('delivery_attempts')->insertOrIgnore([
            'incident_id' => $incident->id, 'incident_recipient_id' => $recipient->id, 'user_id' => $user->id,
            'purpose' => 'incident', 'channel' => $channel, 'status' => 'created', 'attempt' => 1,
            'queued_at' => now(), 'idempotency_key' => $key, 'created_at' => now(), 'updated_at' => now(),
        ]);
        if ($inserted === 0) {
            $existing = DeliveryAttempt::where('idempotency_key', $key)->first();

            return $existing ? new ChannelResult($existing->status) : null;
        }

        try {
            $result = $this->channels->resolve($channel)->send($user, $message);
        } catch (Throwable $e) {
            $result = ChannelResult::failed($channel, class_basename($e).': '.$e->getMessage());
        }

        DB::table('delivery_attempts')->where('idempotency_key', $key)->update([
            'status' => $result->status,
            'provider' => $result->provider,
            'provider_message_id' => $result->providerMessageId,
            'error' => $result->error,
            'is_simulated' => $result->simulated,
            'sent_at' => $result->reached() ? now() : null,
            // delivered_at chỉ ghi khi provider xác nhận tới nơi (webhook/DLR) — không bịa.
            'delivered_at' => $result->status === 'delivered' ? now() : null,
            'failed_at' => $result->status === 'failed' ? now() : null,
            'updated_at' => now(),
        ]);
        if ($result->status === 'failed') {
            $this->channels->recordFailure($channel);
        }

        return $result;
    }

    private function incidentMessage(Incident $incident, IncidentRecipient $recipient, int $stepIndex): ChannelMessage
    {
        $name = $incident->careProfile?->displayName() ?? 'Người thân';
        $templateKey = match (true) {
            str_starts_with($incident->type, 'sos') => 'incident.sos',
            str_starts_with($incident->type, 'technical') => 'incident.technical',
            default => 'incident.attention',
        };
        $template = NotificationTemplate::where('key', $templateKey)->where('channel', 'any')->where('locale', 'vi')->where('status', 'active')->first();

        $defaults = [
            'incident.sos' => ['SOS: {name} cần trợ giúp', '{name} vừa bấm SOS. Hãy mở để xem và xác nhận bạn có thể hỗ trợ.', 'DANAVA Care: có yêu cầu trợ giúp. Mở ứng dụng để xem.'],
            'incident.technical' => ['Thiết bị của {name} cần kiểm tra', '{summary}', 'DANAVA Care: có thông báo về thiết bị.'],
            'incident.attention' => ['Có thông tin cần chú ý về {name}', '{summary}', 'DANAVA Care: có thông tin cần chú ý. Mở ứng dụng để xem.'],
        ][$templateKey];

        $fill = fn (?string $text) => strtr((string) $text, ['{name}' => $name, '{summary}' => (string) $incident->summary]);
        $route = $recipient->role === 'dispatcher' && Route::has('dispatch.incidents.show') ? 'dispatch.incidents.show' : 'app.incidents.show';

        return new ChannelMessage(
            category: 'incident',
            title: $fill($template?->subject ?: $defaults[0]),
            body: $fill($template?->body ?: $defaults[1]),
            // Màn hình khóa/SMS: tối thiểu, không tên, không chỉ số.
            lockScreen: $fill($template?->lock_screen_body ?: $defaults[2]),
            url: Route::has($route) ? route($route, $incident) : null,
            options: [
                'icon' => 'siren',
                'tone' => $incident->category === 'emergency' ? 'danger' : 'warning',
                'care_profile_id' => $incident->care_profile_id,
                'dedupe_key' => "incident:{$incident->id}:u{$recipient->user_id}:s{$stepIndex}",
            ],
        );
    }
}
