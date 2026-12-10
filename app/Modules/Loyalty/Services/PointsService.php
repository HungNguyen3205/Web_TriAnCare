<?php

namespace App\Modules\Loyalty\Services;

use App\Modules\Loyalty\Models\PointsLedgerEntry;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Sổ điểm: mọi thay đổi là một dòng ledger có lý do và idempotency key.
 * Điểm là ưu đãi khách hàng thân thiết — không phải tiền điện tử, không chuyển/rút.
 */
class PointsService
{
    public function balance(int $userId): int
    {
        return (int) (DB::table('points_ledger')->where('user_id', $userId)->orderByDesc('id')->value('balance_after') ?? 0);
    }

    /**
     * Ghi một bút toán điểm. Trả về dòng đã có nếu idempotency key trùng (không cộng/trừ hai lần).
     *
     * @param  string  $type  earn|redeem|reversal|expire|adjust
     */
    public function record(int $userId, int $delta, string $type, string $reason, string $idempotencyKey, ?string $referenceType = null, ?int $referenceId = null): PointsLedgerEntry
    {
        return DB::transaction(function () use ($userId, $delta, $type, $reason, $idempotencyKey, $referenceType, $referenceId) {
            // Khóa dòng user để tuần tự hóa các bút toán của cùng một người.
            DB::table('users')->where('id', $userId)->lockForUpdate()->value('id');

            $existing = PointsLedgerEntry::where('idempotency_key', $idempotencyKey)->first();
            if ($existing) {
                return $existing;
            }

            $balance = $this->balance($userId);
            $after = $balance + $delta;
            if ($after < 0) {
                throw new RuntimeException('Số điểm không đủ.');
            }

            return PointsLedgerEntry::create([
                'user_id' => $userId,
                'delta' => $delta,
                'type' => $type,
                'reason' => $reason,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'balance_after' => $after,
                'expires_at' => $type === 'earn' ? now()->addMonths((int) config('commerce.points.expire_months')) : null,
                'idempotency_key' => $idempotencyKey,
            ]);
        });
    }

    /** Hết hạn điểm đã cộng quá thời hạn và chưa dùng (ước lượng FIFO đơn giản theo số dư). */
    public function expireDue(): int
    {
        $count = 0;
        $due = DB::table('points_ledger')->where('type', 'earn')->where('delta', '>', 0)
            ->whereNotNull('expires_at')->where('expires_at', '<', now())->orderBy('id')->limit(500)->get(['id', 'user_id', 'delta']);

        foreach ($due as $row) {
            $key = "expire:{$row->id}";
            if (DB::table('points_ledger')->where('idempotency_key', $key)->exists()) {
                continue;
            }
            // Điểm đã dùng sau thời điểm cộng coi như tiêu vào chính phần này.
            $spentAfter = (int) abs((int) DB::table('points_ledger')->where('user_id', $row->user_id)->where('id', '>', $row->id)->where('delta', '<', 0)->sum('delta'));
            $remaining = max(0, (int) $row->delta - $spentAfter);
            $expire = min($remaining, $this->balance((int) $row->user_id));
            $this->record((int) $row->user_id, -$expire, 'expire', 'Điểm hết hạn sau '.config('commerce.points.expire_months').' tháng', $key, 'points_ledger', (int) $row->id);
            $count++;
        }

        return $count;
    }
}
