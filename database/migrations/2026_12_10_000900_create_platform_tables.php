<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Audit: ai xem/sửa/chia sẻ gì; KHÔNG chứa bản sao bệnh án hay token.
        Schema::create('audit_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('action', 80);
            $t->string('subject_type', 60)->nullable();
            $t->unsignedBigInteger('subject_id')->nullable();
            $t->unsignedBigInteger('care_profile_id')->nullable()->index();
            $t->unsignedBigInteger('organization_id')->nullable()->index();
            $t->string('ip', 45)->nullable();
            $t->string('user_agent', 255)->nullable();
            $t->string('request_id', 40)->nullable();
            $t->json('meta')->nullable();
            $t->dateTime('created_at')->index();
            $t->index(['subject_type', 'subject_id']);
            $t->index(['actor_user_id', 'created_at']);
        });

        Schema::create('retention_policies', function (Blueprint $t) {
            $t->id();
            $t->string('data_type', 40)->unique(); // measurements|chat|files|logs|recordings|reconciliation|webhook_payloads
            $t->unsignedInteger('retain_days')->nullable(); // null = giữ đến khi người dùng xóa
            $t->string('action', 20)->default('delete'); // delete|anonymize|review
            $t->string('note', 500)->nullable();
            $t->timestamps();
        });

        Schema::create('export_requests', function (Blueprint $t) {
            $t->id();
            $t->uuid('uuid')->unique();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('care_profile_id')->nullable()->constrained()->cascadeOnDelete();
            $t->string('type', 30); // report_pdf|measurements_csv|account_archive
            $t->json('params')->nullable();
            $t->string('status', 20)->default('pending'); // pending|processing|ready|failed|expired
            $t->string('disk', 30)->default('private');
            $t->string('path')->nullable();
            $t->unsignedInteger('cursor')->default(0);
            $t->string('error', 500)->nullable();
            $t->dateTime('expires_at')->nullable();
            $t->timestamps();
        });

        Schema::create('deletion_requests', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('scope', 20)->default('account'); // account|care_profile
            $t->unsignedBigInteger('care_profile_id')->nullable();
            $t->string('status', 20)->default('requested'); // requested|cooling_off|processing|completed|cancelled
            $t->string('reason', 500)->nullable();
            $t->dateTime('scheduled_for')->nullable();
            $t->dateTime('completed_at')->nullable();
            $t->json('summary')->nullable(); // phạm vi đã xóa / giữ lại theo chính sách
            $t->timestamps();
        });

        Schema::create('feature_flags', function (Blueprint $t) {
            $t->id();
            $t->string('key', 60);
            $t->foreignId('organization_id')->nullable()->constrained()->cascadeOnDelete();
            $t->boolean('enabled')->default(false);
            $t->string('description')->nullable();
            $t->timestamps();
            $t->unique(['key', 'organization_id']);
        });

        Schema::create('provider_configurations', function (Blueprint $t) {
            $t->id();
            $t->string('key', 40)->unique(); // sms|zalo|call|push|mail|ai|tts|stt|video|payment|ocr|device_cloud|realtime
            $t->string('name');
            $t->string('driver', 40)->default('none'); // none|simulator|sandbox|<tên provider>
            $t->string('status', 20)->default('not_configured'); // not_configured|simulated|sandbox|active|error
            $t->text('settings')->nullable(); // encrypted JSON, không bao giờ in ra HTML/log
            $t->dateTime('last_health_check_at')->nullable();
            $t->string('last_health_status', 20)->nullable();
            $t->unsignedInteger('failure_count')->default(0);
            $t->string('note', 500)->nullable();
            $t->timestamps();
        });

        Schema::create('system_heartbeats', function (Blueprint $t) {
            $t->string('key', 40)->primary(); // scheduler|queue_worker|outbox|escalation|dose_reminders
            $t->dateTime('last_ran_at')->nullable();
            $t->unsignedInteger('last_duration_ms')->nullable();
            $t->json('meta')->nullable();
            $t->timestamps();
        });

        Schema::create('settings', function (Blueprint $t) {
            $t->string('key', 80)->primary();
            $t->json('value')->nullable();
            $t->timestamps();
        });

        Schema::create('personal_ingestion_nonces', function (Blueprint $t) {
            $t->id();
            $t->foreignId('device_credential_id')->constrained()->cascadeOnDelete();
            $t->string('nonce', 80);
            $t->dateTime('seen_at');
            $t->unique(['device_credential_id', 'nonce'], 'ingest_nonce_unique');
        });
    }

    public function down(): void
    {
        foreach (['personal_ingestion_nonces', 'settings', 'system_heartbeats', 'provider_configurations', 'feature_flags', 'deletion_requests', 'export_requests', 'retention_policies', 'audit_logs'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
