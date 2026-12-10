<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Rule có phiên bản, nguồn, người duyệt, thời điểm hiệu lực. Demo rule có nhãn.
        Schema::create('alert_rule_versions', function (Blueprint $t) {
            $t->id();
            $t->string('key', 60);
            $t->unsignedSmallInteger('version')->default(1);
            $t->string('name');
            $t->string('metric_type', 40)->nullable();
            $t->json('condition'); // {"field":"value","op":">","threshold":..}
            $t->unsignedSmallInteger('min_samples')->default(1);
            $t->unsignedSmallInteger('dwell_minutes')->default(0);
            $t->unsignedSmallInteger('cooldown_minutes')->default(60);
            $t->unsignedSmallInteger('max_sample_age_minutes')->default(30);
            $t->string('evaluation_label', 30)->default('needs_review'); // nhãn đánh giá dữ liệu
            $t->unsignedTinyInteger('escalation_level')->default(1); // cấp leo thang liên lạc, tách khỏi đánh giá
            $t->string('status', 20)->default('draft'); // draft|pending_review|approved|retired
            $t->string('source_reference', 500)->nullable();
            $t->foreignId('approved_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->dateTime('approved_at')->nullable();
            $t->dateTime('effective_from')->nullable();
            $t->boolean('is_demo')->default(false);
            $t->timestamps();
            $t->unique(['key', 'version']);
        });

        Schema::create('escalation_policies', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->foreignId('organization_id')->nullable()->constrained()->cascadeOnDelete();
            $t->foreignId('care_profile_id')->nullable()->constrained()->cascadeOnDelete();
            // [{"level":1,"targets":"primary","channels":["in_app","push"],"wait_seconds":120}, ...]
            $t->json('steps');
            $t->unsignedSmallInteger('max_escalations')->default(2);
            $t->unsignedInteger('expire_after_seconds')->default(7200);
            $t->boolean('is_default')->default(false);
            $t->boolean('is_demo')->default(false);
            $t->timestamps();
        });

        Schema::create('incidents', function (Blueprint $t) {
            $t->id();
            $t->uuid('uuid')->unique();
            $t->foreignId('care_profile_id')->constrained()->cascadeOnDelete();
            $t->string('type', 30); // sos_manual|sos_device|rule|technical_offline|technical_battery|missed_dose
            $t->string('category', 20)->default('emergency'); // emergency|attention|technical
            $t->unsignedTinyInteger('level')->default(1);
            // created|dispatching|awaiting_ack|acknowledged|assisting|resolved|cancelled|failed|partially_delivered|escalated|expired
            $t->string('status', 30)->default('created');
            $t->foreignId('rule_version_id')->nullable()->constrained('alert_rule_versions')->nullOnDelete();
            $t->foreignId('triggered_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('source_device_id')->nullable()->constrained('devices')->nullOnDelete();
            $t->string('idempotency_key', 100)->unique();
            $t->string('summary')->nullable();
            $t->json('context')->nullable(); // ngữ cảnh tối thiểu, không phải bản sao bệnh án
            $t->json('location')->nullable(); // chỉ khi có quyền + có dữ liệu: lat,lng,accuracy_m,captured_at
            $t->dateTime('client_pressed_at')->nullable();
            $t->dateTime('server_received_at');
            $t->foreignId('escalation_policy_id')->nullable()->constrained()->nullOnDelete();
            $t->unsignedTinyInteger('current_step')->default(0);
            $t->unsignedTinyInteger('escalation_count')->default(0);
            $t->dateTime('next_escalation_at')->nullable();
            $t->dateTime('expires_at')->nullable();
            $t->foreignId('acknowledged_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->dateTime('acknowledged_at')->nullable();
            $t->foreignId('assisting_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->dateTime('assisting_since')->nullable();
            $t->foreignId('resolved_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->dateTime('resolved_at')->nullable();
            $t->string('resolution_code', 40)->nullable();
            $t->text('resolution_note')->nullable();
            $t->dateTime('cancelled_at')->nullable();
            $t->boolean('is_demo')->default(false);
            $t->timestamps();
            $t->index(['care_profile_id', 'status']);
            $t->index(['status', 'next_escalation_at']);
        });

        Schema::create('incident_events', function (Blueprint $t) {
            $t->id();
            $t->foreignId('incident_id')->constrained()->cascadeOnDelete();
            $t->string('type', 40); // created|dispatched|delivery_*|acknowledged|assisting|escalated|transferred|note|resolved|cancelled|expired
            $t->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('message', 500)->nullable();
            $t->json('data')->nullable();
            $t->dateTime('created_at');
            $t->index(['incident_id', 'created_at']);
        });

        Schema::create('incident_recipients', function (Blueprint $t) {
            $t->id();
            $t->foreignId('incident_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $t->foreignId('emergency_contact_id')->nullable()->constrained()->nullOnDelete();
            $t->string('role', 20)->default('primary'); // primary|backup|dispatcher
            $t->unsignedTinyInteger('step')->default(0);
            $t->string('status', 20)->default('pending'); // pending|notified|acknowledged|transferred|unreachable
            $t->dateTime('notified_at')->nullable();
            $t->dateTime('responded_at')->nullable();
            $t->timestamps();
            $t->unique(['incident_id', 'user_id'], 'incident_recipient_user_unique');
            $t->index(['user_id', 'status']);
        });

        Schema::create('incident_acknowledgements', function (Blueprint $t) {
            $t->id();
            $t->foreignId('incident_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('action', 20); // assisting|call_back|transfer
            $t->string('note', 500)->nullable();
            $t->dateTime('created_at');
            $t->unique(['incident_id', 'user_id', 'action'], 'incident_ack_unique');
        });

        // Trạng thái theo kênh, chỉ ghi delivered khi provider thực sự báo.
        Schema::create('delivery_attempts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('incident_id')->nullable()->constrained()->cascadeOnDelete();
            $t->foreignId('incident_recipient_id')->nullable()->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $t->string('purpose', 40)->default('incident'); // incident|dose_reminder|appointment|system
            $t->string('channel', 20); // in_app|push|email|sms|zalo|call
            $t->string('provider', 40)->nullable();
            // created|queued|sent|delivered|failed|not_configured|simulated
            $t->string('status', 20)->default('created');
            $t->unsignedTinyInteger('attempt')->default(1);
            $t->string('provider_message_id', 190)->nullable();
            $t->string('error', 500)->nullable();
            $t->dateTime('queued_at')->nullable();
            $t->dateTime('sent_at')->nullable();
            $t->dateTime('delivered_at')->nullable();
            $t->dateTime('failed_at')->nullable();
            $t->string('idempotency_key', 120)->unique();
            $t->boolean('is_simulated')->default(false);
            $t->timestamps();
            $t->index(['incident_id', 'channel']);
        });

        // Outbox bền vững: ghi trong transaction, worker theo đợt xử lý với lease.
        Schema::create('outbox_events', function (Blueprint $t) {
            $t->id();
            $t->uuid('uuid')->unique();
            $t->string('type', 80);
            $t->string('aggregate_type', 60)->nullable();
            $t->unsignedBigInteger('aggregate_id')->nullable();
            $t->json('payload')->nullable();
            $t->string('status', 20)->default('pending'); // pending|processing|done|failed|dead
            $t->unsignedTinyInteger('attempts')->default(0);
            $t->unsignedTinyInteger('max_attempts')->default(5);
            $t->dateTime('available_at');
            $t->dateTime('locked_until')->nullable();
            $t->string('locked_by', 60)->nullable();
            $t->string('last_error', 500)->nullable();
            $t->dateTime('processed_at')->nullable();
            $t->string('idempotency_key', 120)->unique();
            $t->timestamps();
            $t->index(['status', 'available_at']);
        });
    }

    public function down(): void
    {
        foreach (['outbox_events', 'delivery_attempts', 'incident_acknowledgements', 'incident_recipients', 'incident_events', 'incidents', 'escalation_policies', 'alert_rule_versions'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
