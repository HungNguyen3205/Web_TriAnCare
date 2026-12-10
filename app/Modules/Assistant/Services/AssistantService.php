<?php

namespace App\Modules\Assistant\Services;

use App\Models\User;
use App\Modules\Assistant\Contracts\AssistantProvider;
use App\Modules\Assistant\Models\AssistantConversation;
use App\Modules\Assistant\Models\AssistantMessage;
use App\Modules\Assistant\Models\AssistantSetting;
use App\Modules\Assistant\Models\MemoryEntry;
use App\Modules\Assistant\Support\AssistantReply;
use App\Modules\Care\Models\CareProfile;
use App\Modules\Membership\Services\Entitlements;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

/**
 * Điều phối một lượt hỏi–đáp với ANNA.
 *
 * Thứ tự cố định: lưu tin người dùng → phát hiện khẩn cấp (không gọi AI) → đề xuất thao tác (chờ xác nhận)
 * → quota/rate limit → dựng ngữ cảnh theo quyền → gọi provider (timeout ngắn) → lưu trả lời + nguồn + usage.
 * Khi provider lỗi/chưa cấu hình/hết quota: lưu một THÔNG BÁO HỆ THỐNG trung thực (role system_notice),
 * không bao giờ tạo tin "assistant" giả.
 */
class AssistantService
{
    public function __construct(
        private EmergencyDetector $emergency,
        private ActionProposals $proposals,
        private KnowledgeSearch $knowledge,
        private PromptBuilder $prompts,
        private HealthDigest $digest,
        private Entitlements $entitlements,
    ) {}

    public function settingsFor(User $user): AssistantSetting
    {
        return AssistantSetting::firstOrCreate(['user_id' => $user->id]);
    }

    public function startConversation(User $user, ?CareProfile $profile): AssistantConversation
    {
        return AssistantConversation::create([
            'user_id' => $user->id,
            'care_profile_id' => $profile?->id,
            'is_demo' => (bool) $user->is_demo,
        ]);
    }

    /** Số lượt còn lại hôm nay theo gói (xác nhận ở server). */
    public function remainingQuota(User $user): int
    {
        return max(0, $this->entitlements->int($user, 'ai_daily_quota') - $this->usedToday($user));
    }

    /**
     * @return array{user:AssistantMessage, reply:AssistantMessage}
     */
    public function ask(User $user, AssistantConversation $conversation, string $text): array
    {
        abort_unless($conversation->user_id === $user->id, 404);

        $text = Str::limit(trim($text), (int) config('assistant.max_input_chars'), '');
        $userMessage = $conversation->messages()->create(['role' => 'user', 'content' => $text, 'status' => 'ok']);
        if (! $conversation->title) {
            $conversation->title = Str::limit($text, 60);
        }
        $conversation->touch();
        $conversation->save();

        // 1) Tình huống khẩn: không gọi provider, không tính quota, không trò chuyện tiếp như thường.
        if ($this->emergency->matches($text)) {
            return ['user' => $userMessage, 'reply' => $this->notice($conversation, 'emergency_redirect',
                'Nếu đây là tình huống khẩn cấp, hãy liên hệ trợ giúp ngay: bấm SOS, gọi người thân hoặc cấp cứu tại địa phương. '
                .brand('assistant_name').' không thể thay thế trợ giúp trực tiếp và sẽ không tiếp tục trò chuyện thông thường về việc này.')];
        }

        // 2) Thao tác có tác động chỉ ở dạng đề xuất chờ người dùng xác nhận.
        $this->proposals->detect($user, $conversation, $userMessage);

        // 3) Giới hạn tần suất và quota theo gói.
        $rateKey = 'assistant:'.$user->id;
        if (RateLimiter::tooManyAttempts($rateKey, (int) config('assistant.rate_per_minute'))) {
            return ['user' => $userMessage, 'reply' => $this->notice($conversation, 'error',
                'Bạn đang gửi hơi nhanh. Vui lòng chờ khoảng một phút rồi hỏi tiếp.')];
        }
        RateLimiter::hit($rateKey, 60);

        if ($this->remainingQuota($user) <= 0) {
            return ['user' => $userMessage, 'reply' => $this->notice($conversation, 'quota_exceeded',
                'Bạn đã dùng hết số lượt hỏi '.brand('assistant_name').' của hôm nay theo gói hiện tại. Lịch sử trò chuyện, dữ liệu của bạn và nút SOS vẫn dùng được bình thường.')];
        }

        // 4) Ngữ cảnh theo quyền, tối thiểu cần thiết.
        $settings = $this->settingsFor($user);
        [$messages, $sources] = $this->buildMessages($user, $conversation, $settings, $userMessage);

        // 5) Gọi provider (resolve mỗi lần để theo cấu hình hiện tại).
        /** @var AssistantProvider $provider */
        $provider = app(AssistantProvider::class);
        $reply = $provider->complete($messages, [
            'max_tokens' => (int) config('assistant.max_output_tokens'),
            'timeout' => (int) config('assistant.timeout_seconds'),
        ]);

        if ($reply->status === AssistantReply::UNAVAILABLE) {
            return ['user' => $userMessage, 'reply' => $this->notice($conversation, 'provider_unavailable',
                brand('assistant_name').' tạm thời chưa dùng được vì dịch vụ AI chưa được cấu hình hoặc đang gián đoạn. Bạn vẫn xem được lịch sử trò chuyện, bảng tóm tắt dữ liệu và có thể liên hệ hỗ trợ.', $provider->name())];
        }

        if (! $reply->isOk()) {
            $this->recordUsage($user, $provider->name(), 0, failed: true);

            return ['user' => $userMessage, 'reply' => $this->notice($conversation, 'error',
                brand('assistant_name').' chưa trả lời được lúc này'.($reply->errorCode === 'timeout' ? ' (quá thời gian chờ)' : '').'. Vui lòng thử lại sau ít phút.', $provider->name())];
        }

        $assistantMessage = $conversation->messages()->create([
            'role' => 'assistant',
            'content' => $reply->content,
            'status' => 'ok',
            'provider' => $provider->name(),
            'model' => $reply->model,
            'prompt_version' => config('assistant.prompt_version'),
            'sources' => $sources ?: null,
            'tokens_in' => $reply->tokensIn,
            'tokens_out' => $reply->tokensOut,
            'is_simulated' => $reply->simulated,
        ]);
        $this->recordUsage($user, $provider->name(), (int) $reply->tokensIn + (int) $reply->tokensOut);

        return ['user' => $userMessage, 'reply' => $assistantMessage];
    }

    /**
     * @return array{0: array<int, array{role:string, content:string}>, 1: array<int, array<string, mixed>>}
     */
    public function buildMessages(User $user, AssistantConversation $conversation, AssistantSetting $settings, AssistantMessage $current): array
    {
        $system = [$this->prompts->rules($settings)];
        $sources = [];

        // Ghi nhớ: chỉ các mục người dùng đang bật và chỉ của chính người dùng.
        if ($settings->memory_enabled) {
            $memories = MemoryEntry::where('user_id', $user->id)->where('enabled', true)
                ->where(fn ($q) => $q->whereNull('care_profile_id')->orWhere('care_profile_id', $conversation->care_profile_id))
                ->latest('id')->limit(15)->pluck('content')->all();
            if ($block = $this->prompts->memoryBlock($memories)) {
                $system[] = $block;
                $sources[] = ['type' => 'memory', 'count' => count($memories)];
            }
        }

        // Dữ liệu sức khỏe: cần đủ ba điều kiện — bật chia sẻ, đã đồng ý gửi cho provider, và có scope metrics.view.
        $profileId = $conversation->care_profile_id;
        if ($profileId && $settings->share_health_context && $settings->provider_data_consent_at
            && care_access()->can($user, $profileId, 'metrics.view')) {
            $profile = CareProfile::find($profileId);
            if ($profile) {
                $digest = $this->digest->build($profileId, 7, $user->timezone);
                $system[] = $this->prompts->healthBlock($profile->displayName(), $this->digest->asContextText($digest, $user->timezone ?: config('danava.display_timezone')));
                $sources[] = [
                    'type' => 'health_context',
                    'profile' => $profile->displayName(),
                    'metrics' => array_values(array_map(fn ($m) => $m['label'], $digest['metrics'])),
                    'days' => 7,
                    'as_of' => now()->toIso8601String(),
                ];
                audit('assistant.health_context_shared', $profile, ['metrics' => count($digest['metrics'])]);
            }
        }

        // RAG trên thư viện đã duyệt.
        $documents = $this->knowledge->search($current->content, $user);
        if ($block = $this->prompts->knowledgeBlock($documents)) {
            $system[] = $block;
            foreach ($documents as $doc) {
                $sources[] = ['type' => 'knowledge', 'title' => $doc->title, 'source_name' => $doc->source_name, 'source_date' => $doc->source_date?->toDateString()];
            }
        }

        $messages = [['role' => 'system', 'content' => implode("\n\n", $system)]];

        // Lịch sử gần đây của CHÍNH hội thoại này (bỏ thông báo hệ thống).
        $history = $conversation->messages()
            ->where('id', '<', $current->id)
            ->whereIn('role', ['user', 'assistant'])
            ->where('status', 'ok')
            ->latest('id')->limit((int) config('assistant.max_history_messages'))->get()->reverse();
        foreach ($history as $message) {
            $messages[] = ['role' => $message->role, 'content' => $message->content];
        }
        $messages[] = ['role' => 'user', 'content' => $current->content];

        return [$messages, $sources];
    }

    private function notice(AssistantConversation $conversation, string $status, string $content, ?string $provider = null): AssistantMessage
    {
        return $conversation->messages()->create([
            'role' => 'system_notice',
            'content' => $content,
            'status' => $status,
            'provider' => $provider,
        ]);
    }

    private function usedToday(User $user): int
    {
        return (int) DB::table('ai_usages')
            ->where('user_id', $user->id)
            ->where('usage_date', now($user->timezone ?: config('danava.display_timezone'))->toDateString())
            ->sum('requests');
    }

    private function recordUsage(User $user, string $provider, int $tokens, bool $failed = false): void
    {
        $date = now($user->timezone ?: config('danava.display_timezone'))->toDateString();
        DB::table('ai_usages')->insertOrIgnore([
            'user_id' => $user->id, 'usage_date' => $date, 'provider' => $provider,
            'requests' => 0, 'tokens' => 0, 'failures' => 0, 'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('ai_usages')
            ->where('user_id', $user->id)->where('usage_date', $date)->where('provider', $provider)
            ->update([
                'requests' => DB::raw('requests + '.($failed ? 0 : 1)),
                'tokens' => DB::raw('tokens + '.max(0, $tokens)),
                'failures' => DB::raw('failures + '.($failed ? 1 : 0)),
                'updated_at' => now(),
            ]);
    }
}
