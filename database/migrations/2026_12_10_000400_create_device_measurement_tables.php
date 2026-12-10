<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('device_models', function (Blueprint $t) {
            $t->id();
            $t->string('key', 40)->unique(); // gs206|manual_bp_cuff|...
            $t->string('name');
            $t->string('manufacturer')->nullable();
            $t->string('os_name', 60)->nullable();
            $t->text('description')->nullable();
            $t->json('brochure_specs')->nullable(); // thông tin theo tài liệu hãng, chưa kiểm chứng độc lập
            $t->boolean('is_medical_device')->default(false);
            $t->text('disclaimer')->nullable();
            $t->string('integration_status', 30)->default('awaiting_sdk'); // awaiting_sdk|simulated|integrated|manual_only
            $t->timestamps();
        });

        // Ba (bốn) trạng thái tách biệt: brochure / SDK / adapter DANAVA / kiểm thử phần cứng thật.
        Schema::create('device_capabilities', function (Blueprint $t) {
            $t->id();
            $t->foreignId('device_model_id')->constrained()->cascadeOnDelete();
            $t->string('metric_type', 40);
            $t->string('brochure_status', 20)->default('unknown'); // claimed|not_claimed|unknown
            $t->string('sdk_status', 20)->default('unknown'); // available|unavailable|pending|unknown
            $t->string('adapter_status', 20)->default('none'); // none|simulated|written
            $t->string('hardware_test_status', 20)->default('untested'); // untested|passed|failed
            $t->string('notes', 500)->nullable();
            $t->timestamps();
            $t->unique(['device_model_id', 'metric_type']);
        });

        Schema::create('device_firmwares', function (Blueprint $t) {
            $t->id();
            $t->foreignId('device_model_id')->constrained()->cascadeOnDelete();
            $t->string('version', 60);
            $t->date('released_on')->nullable();
            $t->string('notes', 500)->nullable();
            $t->timestamps();
        });

        Schema::create('devices', function (Blueprint $t) {
            $t->id();
            $t->uuid('uuid')->unique();
            $t->foreignId('device_model_id')->constrained()->restrictOnDelete();
            $t->foreignId('care_profile_id')->nullable()->constrained()->nullOnDelete(); // chủ hiện tại
            $t->string('label')->nullable();
            $t->string('serial', 100)->nullable();
            $t->string('transport', 30)->default('manual'); // manual|simulator|manufacturer_cloud|gateway|web_bluetooth
            // unconfigured|awaiting_sdk|pending_verification|active|syncing|error|disconnected|revoked
            $t->string('status', 30)->default('unconfigured');
            $t->string('firmware_version', 60)->nullable();
            $t->unsignedTinyInteger('battery_percent')->nullable();
            $t->dateTime('battery_reported_at')->nullable();
            $t->dateTime('last_seen_at')->nullable();
            $t->dateTime('last_sync_at')->nullable();
            $t->string('sync_cursor')->nullable();
            $t->foreignId('registered_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->boolean('is_demo')->default(false);
            $t->timestamps();
            $t->index(['care_profile_id', 'status']);
        });

        Schema::create('device_ownerships', function (Blueprint $t) {
            $t->id();
            $t->foreignId('device_id')->constrained()->cascadeOnDelete();
            $t->foreignId('care_profile_id')->constrained()->cascadeOnDelete();
            $t->dateTime('started_at');
            $t->dateTime('ended_at')->nullable();
            $t->dateTime('verified_at')->nullable();
            $t->foreignId('verified_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('method', 30)->nullable(); // owner_confirmed|qr_link|admin
            $t->timestamps();
        });

        // Token ingestion riêng từng thiết bị/gateway, scope theo hồ sơ, có hạn và thu hồi được.
        Schema::create('device_credentials', function (Blueprint $t) {
            $t->id();
            $t->foreignId('device_id')->constrained()->cascadeOnDelete();
            $t->foreignId('care_profile_id')->constrained()->cascadeOnDelete();
            $t->string('name')->nullable();
            $t->string('token_prefix', 12)->index();
            $t->string('token_hash', 64)->unique();
            $t->string('signing_secret')->nullable(); // encrypted, dùng cho chữ ký HMAC nếu bật
            $t->json('scopes')->nullable(); // ["measurements:write","events:write"]
            $t->dateTime('expires_at')->nullable();
            $t->dateTime('last_used_at')->nullable();
            $t->dateTime('revoked_at')->nullable();
            $t->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
        });

        // Mã liên kết QR: có hạn, dùng một lần, không chứa bệnh án.
        Schema::create('device_link_tokens', function (Blueprint $t) {
            $t->id();
            $t->string('token_hash', 64)->unique();
            $t->foreignId('care_profile_id')->constrained()->cascadeOnDelete();
            $t->foreignId('device_id')->nullable()->constrained()->cascadeOnDelete();
            $t->foreignId('created_by_user_id')->constrained('users')->cascadeOnDelete();
            $t->dateTime('expires_at');
            $t->dateTime('used_at')->nullable();
            $t->timestamps();
        });

        Schema::create('sync_sessions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('device_id')->nullable()->constrained()->cascadeOnDelete();
            $t->foreignId('care_profile_id')->constrained()->cascadeOnDelete();
            $t->string('transport', 30);
            $t->string('status', 20)->default('running'); // running|completed|partial|failed
            $t->boolean('is_backfill')->default(false);
            $t->dateTime('started_at');
            $t->dateTime('finished_at')->nullable();
            $t->string('cursor')->nullable();
            $t->unsignedInteger('received_count')->default(0);
            $t->unsignedInteger('accepted_count')->default(0);
            $t->unsignedInteger('duplicate_count')->default(0);
            $t->unsignedInteger('rejected_count')->default(0);
            $t->string('error_code', 60)->nullable();
            $t->string('error_message', 500)->nullable();
            $t->unsignedTinyInteger('retry_count')->default(0);
            $t->string('idempotency_key', 100)->nullable()->unique();
            $t->timestamps();
            $t->index(['care_profile_id', 'started_at']);
        });

        Schema::create('measurements', function (Blueprint $t) {
            $t->id();
            $t->uuid('uuid')->unique(); // measurement_id công khai
            $t->foreignId('care_profile_id')->constrained()->cascadeOnDelete(); // subject_profile_id
            $t->string('metric_type', 40);
            $t->decimal('value', 12, 4)->nullable(); // null = không có, KHÔNG điền 0
            $t->json('structured_value')->nullable();
            $t->decimal('original_value', 12, 4)->nullable();
            $t->string('original_unit', 20)->nullable();
            $t->string('normalized_unit', 20)->nullable();
            $t->dateTime('measured_at'); // UTC
            $t->dateTime('received_at'); // UTC, thời điểm máy chủ nhận
            $t->smallInteger('timezone_offset')->default(420); // phút so với UTC
            $t->string('source_type', 20); // device|manual|platform_import|simulator
            $t->foreignId('source_device_id')->nullable()->constrained('devices')->nullOnDelete();
            $t->string('external_measurement_id', 120)->nullable();
            $t->string('context', 40)->nullable(); // resting|after_meal|fasting|after_exercise|...
            $t->string('note', 500)->nullable();
            $t->string('quality_status', 20)->default('ok'); // ok|poor|unknown
            $t->json('quality_flags')->nullable();
            $t->json('provenance')->nullable(); // phương pháp, thang đo hãng, firmware, adapter...
            $t->boolean('is_backfill')->default(false);
            $t->boolean('is_demo')->default(false);
            $t->foreignId('entered_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('sync_session_id')->nullable()->constrained()->nullOnDelete();
            $t->string('dedupe_key', 64)->unique();
            $t->dateTime('voided_at')->nullable();
            $t->timestamps();
            $t->index(['care_profile_id', 'metric_type', 'measured_at'], 'meas_profile_metric_time');
            $t->index(['source_device_id', 'external_measurement_id'], 'meas_device_external');
        });

        // Huyết áp là một cặp có ngữ cảnh, không tách mất liên kết.
        Schema::create('blood_pressure_readings', function (Blueprint $t) {
            $t->id();
            $t->foreignId('measurement_id')->unique()->constrained()->cascadeOnDelete();
            $t->unsignedSmallInteger('systolic');
            $t->unsignedSmallInteger('diastolic');
            $t->unsignedSmallInteger('pulse')->nullable();
            $t->string('position', 20)->nullable(); // sitting|lying|standing
            $t->string('arm', 10)->nullable();
            $t->string('method', 40)->nullable(); // oscillometric_wrist|upper_arm_cuff|...
            $t->timestamps();
        });

        Schema::create('ecg_sessions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('measurement_id')->unique()->constrained()->cascadeOnDelete();
            $t->unsignedSmallInteger('duration_seconds')->nullable();
            $t->unsignedSmallInteger('sample_rate_hz')->nullable();
            $t->string('lead', 20)->nullable();
            $t->string('waveform_path')->nullable(); // file private
            $t->foreignId('document_id')->nullable()->constrained('health_documents')->nullOnDelete();
            $t->string('device_summary')->nullable(); // nguyên văn từ thiết bị, không tự chẩn đoán
            $t->text('note')->nullable();
            $t->timestamps();
        });

        Schema::create('sleep_sessions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('measurement_id')->unique()->constrained()->cascadeOnDelete();
            $t->dateTime('started_at');
            $t->dateTime('ended_at');
            $t->unsignedSmallInteger('total_minutes');
            $t->boolean('has_stages')->default(false);
            $t->json('stages')->nullable(); // chỉ khi nguồn cung cấp; không bịa phân kỳ
            $t->timestamps();
        });

        Schema::create('measurement_revisions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('measurement_id')->constrained()->cascadeOnDelete();
            $t->foreignId('edited_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->json('before');
            $t->json('after');
            $t->string('reason')->nullable();
            $t->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        foreach (['measurement_revisions', 'sleep_sessions', 'ecg_sessions', 'blood_pressure_readings', 'measurements', 'sync_sessions', 'device_link_tokens', 'device_credentials', 'device_ownerships', 'devices', 'device_firmwares', 'device_capabilities', 'device_models'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
