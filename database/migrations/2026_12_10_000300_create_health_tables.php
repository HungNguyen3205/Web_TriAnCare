<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medical_histories', function (Blueprint $t) {
            $t->id();
            $t->foreignId('care_profile_id')->constrained()->cascadeOnDelete();
            $t->string('type', 20); // condition|surgery|habit|note
            $t->string('title');
            $t->text('details')->nullable();
            $t->date('started_on')->nullable();
            $t->date('ended_on')->nullable();
            $t->foreignId('author_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('author_role', 20)->default('user'); // user|doctor
            $t->timestamps();
            $t->index(['care_profile_id', 'type']);
        });

        Schema::create('allergies', function (Blueprint $t) {
            $t->id();
            $t->foreignId('care_profile_id')->constrained()->cascadeOnDelete();
            $t->string('substance');
            $t->string('reaction')->nullable();
            $t->string('severity', 20)->nullable(); // mild|moderate|severe|unknown (do người dùng/bác sĩ nhập)
            $t->foreignId('author_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('author_role', 20)->default('user');
            $t->timestamps();
        });

        Schema::create('health_documents', function (Blueprint $t) {
            $t->id();
            $t->uuid('uuid')->unique();
            $t->foreignId('care_profile_id')->constrained()->cascadeOnDelete();
            $t->foreignId('uploaded_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('type', 20); // exam|lab|prescription|image|other
            $t->string('title');
            $t->date('performed_on')->nullable();
            $t->string('facility')->nullable();
            $t->string('source')->nullable();
            $t->string('disk', 30)->default('private');
            $t->string('path');
            $t->string('original_name')->nullable();
            $t->string('mime', 100);
            $t->unsignedBigInteger('size_bytes');
            $t->string('sha256', 64)->nullable();
            // none|pending_review|confirmed|unavailable
            $t->string('ocr_status', 20)->default('none');
            $t->text('ocr_text')->nullable();
            $t->boolean('is_demo')->default(false);
            $t->timestamps();
            $t->softDeletes();
            $t->index(['care_profile_id', 'type', 'performed_on']);
        });

        Schema::create('medications', function (Blueprint $t) {
            $t->id();
            $t->foreignId('care_profile_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('strength', 100)->nullable();
            $t->string('dose_text', 150)->nullable(); // liều do người dùng/bác sĩ nhập, không tự suy diễn
            $t->string('route', 50)->nullable();
            $t->text('instructions')->nullable();
            $t->string('prescriber_text')->nullable();
            $t->foreignId('source_document_id')->nullable()->constrained('health_documents')->nullOnDelete();
            $t->string('photo_path')->nullable();
            $t->date('starts_on')->nullable();
            $t->date('ends_on')->nullable();
            $t->decimal('stock_quantity', 8, 2)->nullable();
            $t->string('stock_unit', 20)->nullable();
            $t->decimal('units_per_dose', 6, 2)->nullable();
            $t->decimal('low_stock_threshold', 8, 2)->nullable();
            $t->boolean('notify_family_on_missed')->default(false);
            $t->string('status', 20)->default('active'); // active|paused|ended
            $t->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('entered_by_role', 20)->default('user');
            $t->timestamps();
            $t->index(['care_profile_id', 'status']);
        });

        Schema::create('medication_schedules', function (Blueprint $t) {
            $t->id();
            $t->foreignId('medication_id')->constrained()->cascadeOnDelete();
            $t->string('pattern', 20)->default('daily'); // daily|weekdays|interval
            $t->json('weekdays')->nullable(); // [1..7] ISO
            $t->unsignedSmallInteger('interval_days')->nullable();
            $t->json('times'); // ["08:00","20:00"] theo timezone bên dưới
            $t->string('timezone', 64)->default('Asia/Ho_Chi_Minh');
            $t->date('starts_on')->nullable();
            $t->date('ends_on')->nullable();
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('dose_events', function (Blueprint $t) {
            $t->id();
            $t->foreignId('medication_id')->constrained()->cascadeOnDelete();
            $t->foreignId('medication_schedule_id')->constrained()->cascadeOnDelete();
            $t->foreignId('care_profile_id')->constrained()->cascadeOnDelete();
            $t->dateTime('scheduled_at'); // UTC
            $t->string('status', 20)->default('scheduled'); // scheduled|taken|snoozed|skipped|missed
            $t->dateTime('acted_at')->nullable();
            $t->foreignId('acted_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('reason')->nullable();
            $t->dateTime('snoozed_until')->nullable();
            $t->dateTime('reminder_sent_at')->nullable();
            $t->dateTime('missed_alert_sent_at')->nullable();
            $t->timestamps();
            $t->unique(['medication_schedule_id', 'scheduled_at'], 'dose_schedule_time_unique');
            $t->index(['care_profile_id', 'scheduled_at']);
            $t->index(['status', 'scheduled_at']);
        });

        Schema::create('care_tasks', function (Blueprint $t) {
            $t->id();
            $t->foreignId('care_profile_id')->constrained()->cascadeOnDelete();
            $t->string('title');
            $t->text('description')->nullable();
            $t->string('category', 20)->default('other'); // checkup|pickup_meds|measure|call|exercise|other
            $t->dateTime('due_at')->nullable();
            $t->foreignId('assigned_to_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('claimed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('status', 20)->default('open'); // open|claimed|done|cancelled
            $t->dateTime('completed_at')->nullable();
            $t->foreignId('completed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->text('completion_note')->nullable();
            $t->dateTime('reminder_sent_at')->nullable();
            $t->timestamps();
            $t->index(['care_profile_id', 'status', 'due_at']);
        });

        Schema::create('care_task_events', function (Blueprint $t) {
            $t->id();
            $t->foreignId('care_task_id')->constrained()->cascadeOnDelete();
            $t->string('action', 20); // created|assigned|claimed|noted|completed|cancelled|reopened
            $t->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('note', 500)->nullable();
            $t->timestamp('created_at')->nullable();
        });

        Schema::create('care_plans', function (Blueprint $t) {
            $t->id();
            $t->foreignId('care_profile_id')->constrained()->cascadeOnDelete();
            $t->foreignId('author_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('author_role', 20)->default('doctor');
            $t->string('title');
            $t->text('content');
            $t->string('status', 20)->default('draft'); // draft|shared|superseded
            $t->unsignedSmallInteger('version')->default(1);
            $t->foreignId('supersedes_id')->nullable()->constrained('care_plans')->nullOnDelete();
            $t->dateTime('shared_at')->nullable();
            $t->timestamps();
        });

        Schema::create('habit_goals', function (Blueprint $t) {
            $t->id();
            $t->foreignId('care_profile_id')->constrained()->cascadeOnDelete();
            $t->string('type', 20); // water|exercise|sleep|breathing|yoga
            $t->string('title');
            $t->decimal('target_value', 8, 2)->nullable();
            $t->string('unit', 20)->nullable();
            $t->string('level', 20)->nullable(); // nhẹ|vừa — nội dung do chuyên môn duyệt
            $t->json('reminder_times')->nullable();
            $t->foreignId('set_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('set_by_role', 20)->default('user');
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('habit_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('habit_goal_id')->constrained()->cascadeOnDelete();
            $t->date('logged_on');
            $t->decimal('value', 8, 2)->default(0);
            $t->string('feedback', 255)->nullable();
            $t->foreignId('logged_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->unique(['habit_goal_id', 'logged_on']);
        });

        // Link chia sẻ riêng tư có hạn, thu hồi được (tài liệu, báo cáo xuất).
        Schema::create('share_links', function (Blueprint $t) {
            $t->id();
            $t->string('shareable_type', 60);
            $t->unsignedBigInteger('shareable_id');
            $t->foreignId('care_profile_id')->nullable()->constrained()->cascadeOnDelete();
            $t->foreignId('created_by_user_id')->constrained('users')->cascadeOnDelete();
            $t->string('token_hash', 64)->unique();
            $t->dateTime('expires_at');
            $t->dateTime('revoked_at')->nullable();
            $t->unsignedSmallInteger('max_downloads')->nullable();
            $t->unsignedSmallInteger('download_count')->default(0);
            $t->timestamps();
            $t->index(['shareable_type', 'shareable_id']);
        });

        // Lịch sử thay đổi dữ liệu quan trọng (không chứa bản sao đầy đủ bệnh án).
        Schema::create('record_revisions', function (Blueprint $t) {
            $t->id();
            $t->string('subject_type', 60);
            $t->unsignedBigInteger('subject_id');
            $t->foreignId('care_profile_id')->nullable()->constrained()->cascadeOnDelete();
            $t->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('action', 20); // created|updated|deleted
            $t->json('changes')->nullable();
            $t->string('reason')->nullable();
            $t->timestamp('created_at')->nullable();
            $t->index(['subject_type', 'subject_id']);
        });
    }

    public function down(): void
    {
        foreach (['record_revisions', 'share_links', 'habit_logs', 'habit_goals', 'care_plans', 'care_task_events', 'care_tasks', 'dose_events', 'medication_schedules', 'medications', 'health_documents', 'allergies', 'medical_histories'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
