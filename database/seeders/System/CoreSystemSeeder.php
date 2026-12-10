<?php

namespace Database\Seeders\System;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CoreSystemSeeder extends Seeder
{
    public const PERMISSIONS = [
        'users.manage' => 'Quản lý tài khoản, hồ sơ, consent (không gồm nội dung bệnh án)',
        'clinical.manage' => 'Quản lý bác sĩ, xác minh, dịch vụ, lịch hẹn',
        'devices.manage' => 'Quản lý model thiết bị, capability, đồng bộ',
        'alerts.manage' => 'Quản lý rule, chính sách leo thang, vụ việc',
        'content.manage' => 'Quản lý nội dung, kiểm duyệt, thư viện ANNA',
        'commerce.manage' => 'Quản lý sản phẩm, đơn hàng, gói, voucher, hoa hồng',
        'platform.operate' => 'Cấu hình nền tảng, provider, thương hiệu, cờ tính năng',
        'platform.audit' => 'Xem audit, yêu cầu xuất/xóa dữ liệu',
        'support.access' => 'Yêu cầu truy cập hỗ trợ đặc biệt (có lý do, thời hạn)',
        'org.manage' => 'Quản lý tài khoản và phân công trong tổ chức',
    ];

    public const ROLES = [
        'danava_admin' => ['Quản trị DANAVA', 'platform', '*'],
        'commerce_admin' => ['Quản trị thương mại', 'platform', ['commerce.manage']],
        'content_admin' => ['Quản trị nội dung', 'platform', ['content.manage']],
        'org_admin' => ['Quản trị tổ chức', 'organization', ['org.manage', 'clinical.manage']],
        'doctor' => ['Bác sĩ', 'organization', []],
        'dispatcher' => ['Nhân sự điều phối', 'organization', []],
        'partner' => ['Đối tác / CTV', 'organization', []],
    ];

    public function run(): void
    {
        $now = now();

        foreach (self::PERMISSIONS as $key => $description) {
            DB::table('permissions')->updateOrInsert(['key' => $key], ['description' => $description, 'updated_at' => $now, 'created_at' => $now]);
        }
        $permissionIds = DB::table('permissions')->pluck('id', 'key');

        foreach (self::ROLES as $key => [$name, $scope, $permissions]) {
            DB::table('roles')->updateOrInsert(['key' => $key], ['name' => $name, 'scope' => $scope, 'updated_at' => $now, 'created_at' => $now]);
            $roleId = DB::table('roles')->where('key', $key)->value('id');
            $keys = $permissions === '*' ? array_keys(self::PERMISSIONS) : $permissions;
            foreach ($keys as $permission) {
                DB::table('permission_role')->insertOrIgnore(['role_id' => $roleId, 'permission_id' => $permissionIds[$permission]]);
            }
        }

        // Mọi kênh/dịch vụ ngoài bắt đầu ở trạng thái CHƯA CẤU HÌNH — không giả đã tích hợp.
        $providers = [
            'mail' => 'Email (SMTP)',
            'sms' => 'SMS',
            'zalo' => 'Zalo OA / ZNS',
            'call' => 'Cuộc gọi tự động',
            'push' => 'Web Push (VAPID)',
            'ai' => 'Mô hình AI cho ANNA',
            'tts' => 'Chuyển văn bản thành giọng nói',
            'stt' => 'Nhận dạng giọng nói',
            'video' => 'Phòng video (WebRTC provider)',
            'payment' => 'Cổng thanh toán',
            'ocr' => 'OCR tài liệu',
            'device_cloud' => 'Cloud API của hãng thiết bị',
            'realtime' => 'Realtime managed provider',
        ];
        foreach ($providers as $key => $name) {
            DB::table('provider_configurations')->insertOrIgnore([
                'key' => $key, 'name' => $name, 'driver' => 'none', 'status' => 'not_configured',
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        $retention = [
            'measurements' => [null, 'review', 'Giữ đến khi người dùng xóa hồ sơ/tài khoản.'],
            'chat' => [730, 'delete', 'Tin nhắn và hội thoại ANNA.'],
            'files' => [null, 'review', 'Tài liệu sức khỏe do người dùng tải lên.'],
            'logs' => [90, 'delete', 'Log ứng dụng và nhật ký đồng bộ.'],
            'audit' => [730, 'review', 'Audit truy cập dữ liệu nhạy cảm.'],
            'recordings' => [0, 'delete', 'Không ghi âm/ghi hình mặc định.'],
            'reconciliation' => [3650, 'review', 'Dữ liệu đối soát giao dịch theo quy định áp dụng.'],
            'webhook_payloads' => [30, 'delete', 'Raw payload từ provider (đã redaction).'],
            'exports' => [2, 'delete', 'File xuất dữ liệu tạm.'],
        ];
        foreach ($retention as $type => [$days, $action, $note]) {
            DB::table('retention_policies')->insertOrIgnore([
                'data_type' => $type, 'retain_days' => $days, 'action' => $action, 'note' => $note,
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        $flags = [
            'community' => [true, 'Cộng đồng và bảng tin'],
            'store' => [true, 'Cửa hàng'],
            'games' => [true, 'Trò chơi'],
            'assistant' => [true, 'Trợ lý ANNA'],
            'web_bluetooth' => [false, 'Web Bluetooth (cần protocol GATT của hãng)'],
            'home_care' => [false, 'Dịch vụ tại nhà (cần nhà cung cấp theo khu vực)'],
            'e_prescription' => [false, 'Kê đơn điện tử (cần quy trình hợp lệ)'],
            'clinical_rules_production' => [false, 'Đánh giá theo rule lâm sàng đã duyệt'],
        ];
        foreach ($flags as $key => [$enabled, $description]) {
            if (! DB::table('feature_flags')->where('key', $key)->whereNull('organization_id')->exists()) {
                DB::table('feature_flags')->insert(['key' => $key, 'enabled' => $enabled, 'description' => $description, 'created_at' => $now, 'updated_at' => $now]);
            }
        }
    }
}
