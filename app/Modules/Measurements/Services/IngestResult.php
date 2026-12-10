<?php

namespace App\Modules\Measurements\Services;

use App\Modules\Measurements\Models\Measurement;

/** Kết quả từng mẫu của một lần ingest. */
class IngestResult
{
    /** @var array<int, Measurement> index mẫu => phép đo mới */
    public array $accepted = [];

    /** @var array<int, int> */
    public array $duplicates = [];

    /** @var array<int, array{code: string, message: string}> */
    public array $rejected = [];

    public function accept(int $index, Measurement $measurement): void
    {
        $this->accepted[$index] = $measurement;
    }

    public function duplicate(int $index): void
    {
        $this->duplicates[] = $index;
    }

    public function reject(int $index, string $code, string $message): void
    {
        $this->rejected[$index] = ['code' => $code, 'message' => $message];
    }

    public function acceptedCount(): int
    {
        return count($this->accepted);
    }

    public function duplicateCount(): int
    {
        return count($this->duplicates);
    }

    public function rejectedCount(): int
    {
        return count($this->rejected);
    }

    /** @return array<int, array<string, mixed>> kết quả theo thứ tự mẫu đầu vào (không chứa giá trị sức khỏe) */
    public function perSample(): array
    {
        $rows = [];
        foreach ($this->accepted as $index => $m) {
            $rows[$index] = ['index' => $index, 'status' => 'accepted', 'measurement_id' => $m->uuid, 'is_backfill' => (bool) $m->is_backfill];
        }
        foreach ($this->duplicates as $index) {
            $rows[$index] = ['index' => $index, 'status' => 'duplicate'];
        }
        foreach ($this->rejected as $index => $error) {
            $rows[$index] = ['index' => $index, 'status' => 'rejected', 'code' => $error['code'], 'message' => $error['message']];
        }
        ksort($rows);

        return array_values($rows);
    }
}
