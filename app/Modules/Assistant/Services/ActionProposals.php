<?php

namespace App\Modules\Assistant\Services;

use App\Models\User;
use App\Modules\Assistant\Models\AssistantActionProposal;
use App\Modules\Assistant\Models\AssistantConversation;
use App\Modules\Assistant\Models\AssistantMessage;
use App\Modules\Assistant\Models\MemoryEntry;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Thao tác có tác động (ghi nhớ, tạo nhắc việc...) chỉ được ĐỀ XUẤT. Người dùng xem nội dung
 * và bấm xác nhận thì mới thực thi qua service thật, với kiểm quyền tại thời điểm xác nhận.
 * ANNA không tự tạo tác vụ cho người khác chỉ vì nội dung hội thoại.
 */
class ActionProposals
{
    /** Nhận diện ý định từ tin nhắn của NGƯỜI DÙNG (không từ đầu ra của mô hình hay tài liệu). */
    public function detect(User $user, AssistantConversation $conversation, AssistantMessage $userMessage): ?AssistantActionProposal
    {
        $text = trim($userMessage->content);

        if (preg_match('/^(?:anna\s*(?:ơi)?[,\s]*)?(?:hãy\s+)?(?:ghi\s*nhớ|nhớ\s+giúp|nhớ\s+rằng|nhớ\s+là)\s*(?:rằng|là|giúp\s+tôi|giùm)?[:,]?\s*(.{3,400})$/iu', $text, $m)) {
            return $this->create($user, $conversation, $userMessage, 'memory', ['content' => Str::limit(trim($m[1]), 500, '')]);
        }

        if (preg_match('/^(?:anna\s*(?:ơi)?[,\s]*)?(?:hãy\s+)?(?:nhắc|tạo\s+nhắc\s+việc|đặt\s+nhắc)\s*(?:tôi|mình|em|giúp|việc)?[:,]?\s*(.{3,200})$/iu', $text, $m)) {
            return $this->create($user, $conversation, $userMessage, 'care_task', ['title' => Str::limit(trim($m[1]), 200, '')]);
        }

        return null;
    }

    private function create(User $user, AssistantConversation $conversation, AssistantMessage $message, string $type, array $payload): AssistantActionProposal
    {
        return AssistantActionProposal::create([
            'user_id' => $user->id,
            'care_profile_id' => $conversation->care_profile_id,
            'assistant_conversation_id' => $conversation->id,
            'assistant_message_id' => $message->id,
            'type' => $type,
            'payload' => $payload,
            'status' => 'pending',
        ]);
    }

    /** @return array{ok:bool, message:string} */
    public function confirm(User $user, AssistantActionProposal $proposal): array
    {
        if ($proposal->user_id !== $user->id) {
            abort(404);
        }

        // Khóa nguyên tử: bấm hai lần không thực thi hai lần.
        $claimed = AssistantActionProposal::where('id', $proposal->id)->where('status', 'pending')
            ->update(['status' => 'confirmed', 'resolved_at' => now()]);
        if (! $claimed) {
            return ['ok' => false, 'message' => 'Đề xuất này đã được xử lý trước đó.'];
        }

        $result = match ($proposal->type) {
            'memory' => $this->executeMemory($user, $proposal),
            'care_task' => $this->executeCareTask($user, $proposal),
            default => ['ok' => false, 'message' => 'Loại thao tác chưa được hỗ trợ.'],
        };

        $proposal->update(['status' => $result['ok'] ? 'confirmed' : 'failed', 'result_note' => Str::limit($result['message'], 250, '')]);
        audit('assistant.proposal_confirmed', $proposal, ['type' => $proposal->type, 'ok' => $result['ok']], $proposal->care_profile_id);

        return $result;
    }

    public function dismiss(User $user, AssistantActionProposal $proposal): void
    {
        if ($proposal->user_id !== $user->id) {
            abort(404);
        }
        AssistantActionProposal::where('id', $proposal->id)->where('status', 'pending')
            ->update(['status' => 'dismissed', 'resolved_at' => now()]);
    }

    private function executeMemory(User $user, AssistantActionProposal $proposal): array
    {
        MemoryEntry::create([
            'user_id' => $user->id,
            'care_profile_id' => $proposal->care_profile_id,
            'content' => Str::limit((string) ($proposal->payload['content'] ?? ''), 500, ''),
            'enabled' => true,
            'origin' => 'suggested',
        ]);

        return ['ok' => true, 'message' => 'Đã lưu vào ghi nhớ. Bạn có thể xem, sửa hoặc xóa trong “Quyền & ghi nhớ”.'];
    }

    private function executeCareTask(User $user, AssistantActionProposal $proposal): array
    {
        $profileId = $proposal->care_profile_id;
        if (! $profileId || ! care_access()->can($user, $profileId, 'tasks.manage')) {
            return ['ok' => false, 'message' => 'Bạn chưa có quyền quản lý lịch chăm sóc của hồ sơ này nên chưa tạo được nhắc việc.'];
        }

        $taskClass = 'App\\Modules\\Health\\Models\\CareTask';
        if (! class_exists($taskClass)) {
            return ['ok' => false, 'message' => 'Chức năng lịch chăm sóc chưa sẵn sàng.'];
        }

        DB::transaction(function () use ($taskClass, $user, $proposal, $profileId) {
            $task = $taskClass::create([
                'care_profile_id' => $profileId,
                'title' => Str::limit((string) ($proposal->payload['title'] ?? 'Nhắc việc'), 250, ''),
                'description' => 'Tạo từ đề xuất của '.brand('assistant_name').' sau khi người dùng xác nhận.',
                'category' => 'other',
                'assigned_to_user_id' => $user->id, // chỉ giao cho chính người xác nhận, không giao cho người khác
                'created_by_user_id' => $user->id,
                'status' => 'open',
            ]);
            DB::table('care_task_events')->insert([
                'care_task_id' => $task->id, 'action' => 'created', 'actor_user_id' => $user->id,
                'note' => 'Tạo qua ANNA (đã xác nhận)', 'created_at' => now(),
            ]);
        });

        return ['ok' => true, 'message' => 'Đã tạo nhắc việc trong Lịch chăm sóc. Bạn có thể đặt ngày giờ ở đó.'];
    }
}
