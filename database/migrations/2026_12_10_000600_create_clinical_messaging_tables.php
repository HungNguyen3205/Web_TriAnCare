<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clinics', function (Blueprint $t) {
            $t->id();
            $t->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('address', 500)->nullable();
            $t->string('area')->nullable();
            $t->string('phone', 20)->nullable();
            $t->boolean('is_demo')->default(false);
            $t->timestamps();
        });

        Schema::create('doctor_profiles', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $t->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('clinic_id')->nullable()->constrained()->nullOnDelete();
            $t->string('display_name');
            $t->string('title', 60)->nullable();
            $t->string('specialty');
            $t->text('bio')->nullable();
            $t->json('languages')->nullable();
            $t->unsignedTinyInteger('years_experience')->nullable();
            $t->string('service_area')->nullable();
            $t->json('modes')->nullable(); // ["video","clinic","home"]
            $t->string('verification_status', 20)->default('pending'); // pending|verified|rejected|suspended
            $t->dateTime('verified_at')->nullable();
            $t->string('presence', 20)->default('unknown'); // online|away|off_hours|unknown
            $t->boolean('is_demo')->default(false);
            $t->timestamps();
            $t->index(['verification_status', 'specialty']);
        });

        Schema::create('verification_records', function (Blueprint $t) {
            $t->id();
            $t->foreignId('doctor_profile_id')->constrained()->cascadeOnDelete();
            $t->string('document_type', 40); // practice_license|degree|id
            $t->string('reference_masked', 100)->nullable();
            $t->string('file_path')->nullable(); // private
            $t->string('status', 20)->default('submitted'); // submitted|approved|rejected
            $t->foreignId('reviewed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->dateTime('reviewed_at')->nullable();
            $t->string('note', 500)->nullable();
            $t->timestamps();
        });

        Schema::create('services', function (Blueprint $t) {
            $t->id();
            $t->foreignId('organization_id')->nullable()->constrained()->cascadeOnDelete();
            $t->foreignId('doctor_profile_id')->nullable()->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('mode', 20)->default('video'); // video|clinic|home
            $t->unsignedSmallInteger('duration_minutes')->default(30);
            $t->unsignedSmallInteger('buffer_minutes')->default(0);
            $t->unsignedBigInteger('price_vnd')->default(0);
            $t->text('description')->nullable();
            $t->string('service_area')->nullable();
            $t->string('cancellation_policy', 500)->nullable();
            $t->boolean('active')->default(true);
            $t->boolean('is_demo')->default(false);
            $t->timestamps();
        });

        Schema::create('availability_slots', function (Blueprint $t) {
            $t->id();
            $t->foreignId('doctor_profile_id')->constrained()->cascadeOnDelete();
            $t->dateTime('starts_at'); // UTC
            $t->dateTime('ends_at');
            $t->string('status', 20)->default('open'); // open|held|booked|blocked
            $t->foreignId('held_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->dateTime('hold_expires_at')->nullable();
            $t->timestamps();
            $t->unique(['doctor_profile_id', 'starts_at'], 'slot_doctor_start_unique');
            $t->index(['status', 'starts_at']);
        });

        Schema::create('doctor_time_off', function (Blueprint $t) {
            $t->id();
            $t->foreignId('doctor_profile_id')->constrained()->cascadeOnDelete();
            $t->dateTime('starts_at');
            $t->dateTime('ends_at');
            $t->string('reason')->nullable();
            $t->timestamps();
        });

        Schema::create('conversations', function (Blueprint $t) {
            $t->id();
            $t->uuid('uuid')->unique();
            $t->string('type', 20)->default('direct'); // direct|care_team|appointment|support
            $t->foreignId('care_profile_id')->nullable()->constrained()->nullOnDelete();
            $t->string('title')->nullable();
            $t->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->dateTime('last_message_at')->nullable();
            $t->timestamps();
        });

        Schema::create('conversation_members', function (Blueprint $t) {
            $t->id();
            $t->foreignId('conversation_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('role', 20)->default('member');
            $t->unsignedBigInteger('last_read_message_id')->nullable();
            $t->dateTime('left_at')->nullable();
            $t->timestamps();
            $t->unique(['conversation_id', 'user_id']);
        });

        Schema::create('messages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('conversation_id')->constrained()->cascadeOnDelete();
            $t->foreignId('sender_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('type', 20)->default('text'); // text|system|file
            $t->text('body')->nullable();
            $t->uuid('client_uuid')->unique(); // gửi lại không tạo tin trùng
            $t->timestamps();
            $t->index(['conversation_id', 'id']);
        });

        Schema::create('message_attachments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('message_id')->constrained()->cascadeOnDelete();
            $t->string('disk', 30)->default('private');
            $t->string('path');
            $t->string('original_name');
            $t->string('mime', 100);
            $t->unsignedBigInteger('size_bytes');
            $t->timestamps();
        });

        Schema::create('appointments', function (Blueprint $t) {
            $t->id();
            $t->uuid('uuid')->unique();
            $t->string('code', 20)->unique();
            $t->foreignId('care_profile_id')->constrained()->cascadeOnDelete();
            $t->foreignId('booked_by_user_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('doctor_profile_id')->constrained()->restrictOnDelete();
            $t->foreignId('service_id')->constrained()->restrictOnDelete();
            // unique: một slot chỉ thuộc về một lịch hẹn đang hiệu lực (giải phóng = set null)
            $t->foreignId('availability_slot_id')->nullable()->unique()->constrained()->nullOnDelete();
            $t->dateTime('starts_at');
            $t->dateTime('ends_at');
            $t->string('mode', 20);
            $t->text('reason')->nullable();
            $t->json('shared_document_ids')->nullable();
            // held|confirmed|completed|cancelled|no_show|rescheduled|expired
            $t->string('status', 20)->default('held');
            // not_required|unpaid|pending|paid|refunded  (tách khỏi trạng thái lịch hẹn)
            $t->string('payment_status', 20)->default('unpaid');
            $t->unsignedBigInteger('price_vnd')->default(0);
            $t->dateTime('hold_expires_at')->nullable();
            $t->string('cancel_reason', 500)->nullable();
            $t->foreignId('cancelled_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->dateTime('cancelled_at')->nullable();
            $t->foreignId('conversation_id')->nullable()->constrained()->nullOnDelete();
            $t->dateTime('reminder_sent_at')->nullable();
            $t->boolean('is_demo')->default(false);
            $t->timestamps();
            $t->index(['care_profile_id', 'starts_at']);
            $t->index(['doctor_profile_id', 'starts_at']);
        });

        Schema::create('appointment_events', function (Blueprint $t) {
            $t->id();
            $t->foreignId('appointment_id')->constrained()->cascadeOnDelete();
            $t->string('type', 30);
            $t->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('note', 500)->nullable();
            $t->dateTime('created_at');
        });

        Schema::create('consultation_notes', function (Blueprint $t) {
            $t->id();
            $t->foreignId('appointment_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('care_profile_id')->constrained()->cascadeOnDelete();
            $t->foreignId('doctor_user_id')->constrained('users')->cascadeOnDelete();
            $t->text('content');
            $t->text('follow_up')->nullable();
            $t->date('follow_up_on')->nullable();
            $t->boolean('ai_draft_used')->default(false);
            $t->string('status', 20)->default('draft'); // draft|signed
            $t->dateTime('signed_at')->nullable();
            $t->boolean('shared_with_patient')->default(false);
            $t->unsignedSmallInteger('version')->default(1);
            // Ghi chú đã ký không sửa âm thầm: bản bổ sung trỏ về bản gốc.
            $t->foreignId('amends_id')->nullable()->constrained('consultation_notes')->nullOnDelete();
            $t->timestamps();
            $t->index(['care_profile_id', 'status']);
        });

        Schema::create('video_sessions', function (Blueprint $t) {
            $t->id();
            $t->uuid('uuid')->unique();
            $t->foreignId('appointment_id')->nullable()->constrained()->cascadeOnDelete();
            $t->foreignId('conversation_id')->nullable()->constrained()->cascadeOnDelete();
            $t->string('provider', 40)->default('none');
            $t->string('status', 20)->default('not_configured'); // not_configured|demo|scheduled|live|ended
            $t->string('room_ref')->nullable();
            $t->boolean('recording_consented')->default(false);
            $t->dateTime('started_at')->nullable();
            $t->dateTime('ended_at')->nullable();
            $t->timestamps();
        });

        Schema::create('notifications', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->string('type');
            $t->morphs('notifiable');
            $t->text('data');
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
        });

        Schema::create('notification_preferences', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('category', 40); // incident|medication|appointment|message|community|commerce
            $t->string('channel', 20); // in_app|push|email|sms|zalo
            $t->boolean('enabled')->default(true);
            $t->timestamps();
            $t->unique(['user_id', 'category', 'channel'], 'notif_pref_unique');
        });

        Schema::create('push_subscriptions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('endpoint_hash', 64)->unique();
            $t->text('endpoint');
            $t->string('p256dh')->nullable();
            $t->string('auth_token')->nullable();
            $t->string('user_agent')->nullable();
            $t->dateTime('last_used_at')->nullable();
            $t->dateTime('revoked_at')->nullable();
            $t->timestamps();
        });

        Schema::create('notification_templates', function (Blueprint $t) {
            $t->id();
            $t->string('key', 80);
            $t->string('channel', 20);
            $t->string('locale', 5)->default('vi');
            $t->string('subject')->nullable();
            $t->text('body');
            $t->text('lock_screen_body')->nullable(); // nội dung tối thiểu cho màn hình khóa
            $t->string('status', 20)->default('active');
            $t->timestamps();
            $t->unique(['key', 'channel', 'locale']);
        });
    }

    public function down(): void
    {
        foreach (['notification_templates', 'push_subscriptions', 'notification_preferences', 'notifications', 'video_sessions', 'consultation_notes', 'appointment_events', 'appointments', 'message_attachments', 'messages', 'conversation_members', 'conversations', 'doctor_time_off', 'availability_slots', 'services', 'verification_records', 'doctor_profiles', 'clinics'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
