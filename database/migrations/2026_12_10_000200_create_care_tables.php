<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('care_profiles', function (Blueprint $t) {
            $t->id();
            $t->uuid('uuid')->unique();
            // Tài khoản của chính người được chăm sóc (nếu có).
            $t->foreignId('owner_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            // self | pending_confirmation | confirmed_representative
            $t->string('representation_status', 30)->default('self');
            $t->timestamp('representation_confirmed_at')->nullable();
            $t->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
            $t->string('full_name');
            $t->string('preferred_name', 60)->nullable(); // cách xưng hô mong muốn
            $t->date('date_of_birth')->nullable();
            $t->string('gender', 10)->nullable();
            $t->string('phone', 20)->nullable();
            $t->string('address', 500)->nullable();
            $t->decimal('height_cm', 5, 1)->nullable();
            $t->decimal('weight_kg', 5, 1)->nullable();
            $t->text('care_goals')->nullable();
            $t->text('notes')->nullable();
            $t->string('avatar_path')->nullable();
            $t->string('avatar_tone', 10)->default('rose');
            $t->string('timezone', 64)->default('Asia/Ho_Chi_Minh');
            $t->string('status', 20)->default('active'); // active|archived
            $t->boolean('is_demo')->default(false);
            $t->timestamps();
            $t->index(['owner_user_id', 'status']);
        });

        Schema::create('family_groups', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->foreignId('owner_user_id')->constrained('users')->cascadeOnDelete();
            $t->boolean('is_demo')->default(false);
            $t->timestamps();
        });

        Schema::create('family_memberships', function (Blueprint $t) {
            $t->id();
            $t->foreignId('family_group_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('role', 20)->default('member'); // owner|admin|member
            $t->string('relationship', 60)->nullable();
            $t->string('status', 20)->default('active'); // active|left|removed
            $t->timestamp('joined_at')->nullable();
            $t->timestamp('left_at')->nullable();
            $t->timestamps();
            $t->unique(['family_group_id', 'user_id']);
        });

        Schema::create('family_group_profiles', function (Blueprint $t) {
            $t->foreignId('family_group_id')->constrained()->cascadeOnDelete();
            $t->foreignId('care_profile_id')->constrained()->cascadeOnDelete();
            $t->primary(['family_group_id', 'care_profile_id']);
        });

        Schema::create('family_invitations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('family_group_id')->constrained()->cascadeOnDelete();
            $t->foreignId('care_profile_id')->nullable()->constrained()->cascadeOnDelete();
            $t->foreignId('invited_by_user_id')->constrained('users')->cascadeOnDelete();
            $t->string('token_hash', 64)->unique();
            $t->string('channel', 20)->default('link'); // link|qr|phone|email
            $t->string('target', 190)->nullable();
            $t->string('relationship', 60)->nullable();
            $t->json('scopes')->nullable();
            $t->string('status', 20)->default('pending'); // pending|accepted|declined|expired|revoked
            $t->dateTime('expires_at');
            $t->foreignId('accepted_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('responded_at')->nullable();
            $t->timestamps();
        });

        // Quyền truy cập hồ sơ theo từng scope, có hạn, có thu hồi.
        Schema::create('consent_grants', function (Blueprint $t) {
            $t->id();
            $t->foreignId('care_profile_id')->constrained()->cascadeOnDelete();
            $t->string('grantee_type', 20); // family|doctor|organization|supporter|ai_provider
            $t->foreignId('grantee_user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $t->foreignId('grantee_organization_id')->nullable()->constrained('organizations')->cascadeOnDelete();
            $t->string('relationship', 60)->nullable();
            $t->string('purpose', 255)->nullable();
            $t->string('consent_version', 20)->default('2026-12');
            $t->string('status', 20)->default('active'); // pending|active|revoked|expired
            $t->boolean('is_primary_recipient')->default(false);
            $t->unsignedSmallInteger('alert_priority')->nullable(); // thứ tự liên hệ khi có cảnh báo
            $t->foreignId('granted_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('granted_at')->nullable();
            $t->timestamp('expires_at')->nullable();
            $t->timestamp('revoked_at')->nullable();
            $t->foreignId('revoked_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->index(['grantee_user_id', 'status']);
            $t->index(['care_profile_id', 'status']);
        });

        Schema::create('consent_grant_scopes', function (Blueprint $t) {
            $t->foreignId('consent_grant_id')->constrained()->cascadeOnDelete();
            $t->string('scope', 40);
            $t->primary(['consent_grant_id', 'scope']);
            $t->index('scope');
        });

        Schema::create('consent_events', function (Blueprint $t) {
            $t->id();
            $t->foreignId('consent_grant_id')->constrained()->cascadeOnDelete();
            $t->string('action', 30); // granted|scopes_changed|revoked|expired|extended
            $t->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->json('details')->nullable();
            $t->timestamp('created_at')->nullable();
        });

        Schema::create('care_assignments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('care_profile_id')->constrained()->cascadeOnDelete();
            $t->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $t->foreignId('assignee_user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $t->string('role', 20); // doctor|dispatch
            $t->string('status', 20)->default('active'); // active|ended
            $t->foreignId('assigned_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('starts_at')->nullable();
            $t->timestamp('ends_at')->nullable();
            $t->timestamps();
            $t->index(['assignee_user_id', 'status']);
            $t->index(['organization_id', 'role', 'status']);
        });

        Schema::create('emergency_contacts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('care_profile_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name');
            $t->string('phone', 20);
            $t->string('relationship', 60)->nullable();
            $t->unsignedSmallInteger('priority')->default(1);
            $t->string('availability_note')->nullable();
            $t->boolean('is_verified')->default(false);
            $t->timestamps();
            $t->index(['care_profile_id', 'priority']);
        });
    }

    public function down(): void
    {
        foreach (['emergency_contacts', 'care_assignments', 'consent_events', 'consent_grant_scopes', 'consent_grants', 'family_invitations', 'family_group_profiles', 'family_memberships', 'family_groups', 'care_profiles'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
