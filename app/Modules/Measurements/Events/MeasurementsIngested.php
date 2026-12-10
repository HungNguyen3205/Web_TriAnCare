<?php

namespace App\Modules\Measurements\Events;

use Illuminate\Foundation\Events\Dispatchable;

/**
 * Hợp đồng giữa Measurements (phát) và Alerts (nghe).
 * Phát SAU khi transaction lưu phép đo đã commit. Chỉ chứa ID, không chứa giá trị sức khỏe.
 * $isBackfill = true với dữ liệu đồng bộ bù/cũ: bên nghe KHÔNG được tạo cảnh báo hiện tại.
 */
class MeasurementsIngested
{
    use Dispatchable;

    /** @param array<int, int> $measurementIds chỉ gồm mẫu MỚI được chấp nhận (đã loại trùng) */
    public function __construct(
        public int $careProfileId,
        public array $measurementIds,
        public bool $isBackfill = false,
        public ?string $sourceType = null,
    ) {}
}
