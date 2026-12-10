<?php

namespace App\Modules\Messaging\Services;

use App\Models\User;
use App\Modules\Care\Models\CareProfile;
use App\Modules\Clinical\Models\Appointment;
use App\Modules\Messaging\Models\Conversation;
use App\Modules\Messaging\Models\ConversationMember;
use App\Modules\Messaging\Models\Message;
use App\Modules\Messaging\Models\MessageAttachment;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\HttpException;

/**
 * Hội thoại riêng tư. Mọi thao tác đọc/gửi/tải đều kiểm membership ở server;
 * bác sĩ trong hội thoại "nhóm chăm sóc" còn phải đang có quyền với hồ sơ.
 */
class ConversationService
{
    public const DISK = 'local'; // storage/app/private — ngoài webroot

    public const MAX_ATTACHMENTS = 3;

    public function __construct(private Notifier $notifier) {}

    public function forAppointment(Appointment $appointment): Conversation
    {
        $appointment->loadMissing('doctorProfile.user', 'bookedByUser', 'careProfile');

        return DB::transaction(function () use ($appointment) {
            $conversation = Conversation::create([
                'type' => 'appointment',
                'care_profile_id' => $appointment->care_profile_id,
                'title' => 'Lịch hẹn '.$appointment->code,
                'created_by_user_id' => $appointment->booked_by_user_id,
            ]);
            $this->addMember($conversation, $appointment->booked_by_user_id, 'member');
            if ($appointment->doctorProfile->user_id) {
                $this->addMember($conversation, $appointment->doctorProfile->user_id, 'doctor');
            }
            $this->system($conversation, 'Hội thoại cho lịch hẹn '.$appointment->code.'. Đây không phải kênh cấp cứu; khi khẩn cấp hãy dùng SOS hoặc gọi trực tiếp.');

            return $conversation;
        });
    }

    /** Hội thoại nhóm chăm sóc giữa bác sĩ (đang có quyền) và chủ hồ sơ/người đại diện. */
    public function careTeam(CareProfile $profile, User $doctor): Conversation
    {
        $existing = Conversation::where('type', 'care_team')->where('care_profile_id', $profile->id)
            ->whereHas('members', fn ($q) => $q->where('user_id', $doctor->id)->whereNull('left_at'))->first();
        if ($existing) {
            return $existing;
        }

        return DB::transaction(function () use ($profile, $doctor) {
            $conversation = Conversation::create([
                'type' => 'care_team', 'care_profile_id' => $profile->id,
                'title' => 'Chăm sóc '.$profile->displayName(), 'created_by_user_id' => $doctor->id,
            ]);
            $this->addMember($conversation, $doctor->id, 'doctor');
            foreach (array_unique(array_filter([$profile->owner_user_id, $profile->owner_user_id ? null : $profile->created_by_user_id])) as $userId) {
                $this->addMember($conversation, (int) $userId, 'member');
            }
            // Người thân là người nhận chính cũng được tham gia.
            $primary = DB::table('consent_grants')->where('care_profile_id', $profile->id)->where('status', 'active')
                ->where('grantee_type', 'family')->where('is_primary_recipient', true)->whereNotNull('grantee_user_id')->pluck('grantee_user_id');
            foreach ($primary as $userId) {
                $this->addMember($conversation, (int) $userId, 'member');
            }

            return $conversation;
        });
    }

    public function addMember(Conversation $conversation, int $userId, string $role): void
    {
        ConversationMember::firstOrCreate(['conversation_id' => $conversation->id, 'user_id' => $userId], ['role' => $role]);
    }

    public function member(Conversation $conversation, User $user): ?ConversationMember
    {
        return ConversationMember::where('conversation_id', $conversation->id)->where('user_id', $user->id)->whereNull('left_at')->first();
    }

    public function canAccess(Conversation $conversation, User $user): bool
    {
        $member = $this->member($conversation, $user);
        if (! $member) {
            return false;
        }
        // Thu hồi consent/phân công => bác sĩ mất quyền vào hội thoại nhóm chăm sóc ngay ở request kế tiếp.
        if ($conversation->type === 'care_team' && $member->role === 'doctor' && $conversation->care_profile_id) {
            return care_access()->hasAccess($user, (int) $conversation->care_profile_id);
        }

        return true;
    }

    public function authorize(Conversation $conversation, User $user): ConversationMember
    {
        if (! $this->canAccess($conversation, $user)) {
            throw new HttpException(403, 'Bạn không phải thành viên của hội thoại này.');
        }

        return $this->member($conversation, $user);
    }

    /**
     * Gửi tin. Idempotent theo client_uuid: gửi lại (retry/mất mạng) trả về tin đã lưu, không tạo tin trùng.
     *
     * @param array<int, UploadedFile> $files
     * @return array{0: Message, 1: bool} [tin nhắn, có phải tin mới không]
     */
    public function send(Conversation $conversation, User $sender, ?string $body, string $clientUuid, array $files = []): array
    {
        $this->authorize($conversation, $sender);

        $existing = Message::where('client_uuid', $clientUuid)->first();
        if ($existing) {
            if ((int) $existing->conversation_id !== (int) $conversation->id || (int) $existing->sender_user_id !== (int) $sender->id) {
                throw new HttpException(409, 'Mã tin nhắn không hợp lệ.');
            }

            return [$existing->load('attachments'), false];
        }

        $stored = [];
        try {
            $message = DB::transaction(function () use ($conversation, $sender, $body, $clientUuid, $files, &$stored) {
                $message = Message::create([
                    'conversation_id' => $conversation->id,
                    'sender_user_id' => $sender->id,
                    'type' => $files ? 'file' : 'text',
                    'body' => $body !== null && trim($body) !== '' ? trim($body) : null,
                    'client_uuid' => $clientUuid,
                ]);
                foreach (array_slice($files, 0, self::MAX_ATTACHMENTS) as $file) {
                    $path = $file->storeAs("conversations/{$conversation->uuid}", Str::uuid().'.'.$file->extension(), self::DISK);
                    $stored[] = $path;
                    MessageAttachment::create([
                        'message_id' => $message->id, 'disk' => self::DISK, 'path' => $path,
                        'original_name' => Str::limit($file->getClientOriginalName(), 200, ''),
                        'mime' => (string) $file->getMimeType(), 'size_bytes' => $file->getSize(),
                    ]);
                }
                $conversation->forceFill(['last_message_at' => now()])->save();
                ConversationMember::where('conversation_id', $conversation->id)->where('user_id', $sender->id)->update(['last_read_message_id' => $message->id]);

                return $message;
            });
        } catch (UniqueConstraintViolationException) {
            // Hai request cùng client_uuid chạy song song: request sau nhận lại tin của request trước.
            Storage::disk(self::DISK)->delete($stored);
            $existing = Message::where('client_uuid', $clientUuid)->where('conversation_id', $conversation->id)->where('sender_user_id', $sender->id)->first();
            if (! $existing) {
                throw new HttpException(409, 'Mã tin nhắn không hợp lệ.');
            }

            return [$existing->load('attachments'), false];
        }

        $this->notifyOthers($conversation, $sender);

        return [$message->load('attachments'), true];
    }

    public function system(Conversation $conversation, string $text): void
    {
        Message::create(['conversation_id' => $conversation->id, 'sender_user_id' => null, 'type' => 'system', 'body' => $text, 'client_uuid' => (string) Str::uuid()]);
        $conversation->forceFill(['last_message_at' => now()])->save();
    }

    /** @return Collection<int, Message> */
    public function messagesAfter(Conversation $conversation, int $afterId = 0, int $limit = 100): Collection
    {
        return Message::where('conversation_id', $conversation->id)->where('id', '>', $afterId)
            ->with(['attachments', 'senderUser:id,name'])->orderBy('id')->limit($limit)->get();
    }

    /** @return Collection<int, Message> 50 tin gần nhất, thứ tự tăng dần */
    public function recent(Conversation $conversation, int $limit = 50): Collection
    {
        return Message::where('conversation_id', $conversation->id)->with(['attachments', 'senderUser:id,name'])
            ->orderByDesc('id')->limit($limit)->get()->reverse()->values();
    }

    public function markRead(Conversation $conversation, User $user, ?int $messageId = null): void
    {
        $messageId ??= (int) Message::where('conversation_id', $conversation->id)->max('id');
        ConversationMember::where('conversation_id', $conversation->id)->where('user_id', $user->id)
            ->where(fn ($q) => $q->whereNull('last_read_message_id')->orWhere('last_read_message_id', '<', $messageId))
            ->update(['last_read_message_id' => $messageId]);
    }

    /** Danh sách hội thoại của người dùng kèm số tin chưa đọc và tin cuối. */
    public function listFor(User $user): Collection
    {
        $memberships = ConversationMember::where('user_id', $user->id)->whereNull('left_at')->get()->keyBy('conversation_id');
        if ($memberships->isEmpty()) {
            return collect();
        }

        return Conversation::whereIn('id', $memberships->keys())->with(['members.user:id,name', 'careProfile:id,full_name,preferred_name'])
            ->orderByDesc('last_message_at')->get()
            ->filter(fn ($conversation) => $this->canAccess($conversation, $user))
            ->map(function (Conversation $conversation) use ($memberships, $user) {
                $lastRead = (int) $memberships[$conversation->id]->last_read_message_id;
                $conversation->unread = Message::where('conversation_id', $conversation->id)->where('id', '>', $lastRead)
                    ->where(fn ($q) => $q->whereNull('sender_user_id')->orWhere('sender_user_id', '!=', $user->id))->where('type', '!=', 'system')->count();
                $conversation->last_message = Message::where('conversation_id', $conversation->id)->orderByDesc('id')->first();
                $conversation->counterpart = $conversation->members->where('user_id', '!=', $user->id)->map(fn ($m) => $m->user?->name)->filter()->implode(', ');

                return $conversation;
            })->values();
    }

    public function unreadTotal(User $user): int
    {
        return (int) $this->listFor($user)->sum('unread');
    }

    /** @return array<string, mixed> */
    public function present(Message $message, User $viewer, string $area, Conversation $conversation): array
    {
        return [
            'id' => $message->id,
            'client_uuid' => $message->client_uuid,
            'type' => $message->type,
            'body' => $message->body,
            'mine' => $message->sender_user_id !== null && (int) $message->sender_user_id === (int) $viewer->id,
            'sender' => $message->senderUser?->name,
            'time' => fmt_time($message->created_at, 'H:i · d/m'),
            'attachments' => $message->attachments->map(fn ($a) => [
                'name' => $a->original_name,
                'size' => round($a->size_bytes / 1024).' KB',
                'url' => route($area.'.inbox.attachment', [$conversation, $a->id]),
            ])->all(),
        ];
    }

    private function notifyOthers(Conversation $conversation, User $sender): void
    {
        $members = ConversationMember::where('conversation_id', $conversation->id)->where('user_id', '!=', $sender->id)->whereNull('left_at')->with('user')->get();
        foreach ($members as $member) {
            if (! $member->user) {
                continue;
            }
            $area = $member->role === 'doctor' ? 'doctor' : 'app';
            // Nội dung thông báo tối thiểu: không đưa nội dung tin nhắn ra ngoài hội thoại.
            $this->notifier->send($member->user, 'message', 'Tin nhắn mới', "{$sender->name} vừa gửi tin nhắn cho bạn.",
                route($area.'.inbox.show', $conversation), ['icon' => 'messages-square', 'dedupe_key' => "msg-{$conversation->id}-{$member->user_id}-".now()->format('YmdHi')]);
        }
    }
}
