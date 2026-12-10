<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('otp_codes', function (Blueprint $t) {
            $t->id();
            $t->string('identifier', 190); // E.164 phone or email
            $t->string('purpose', 30); // login|register|recover|change_contact
            $t->string('code_hash');
            $t->unsignedTinyInteger('attempts')->default(0);
            $t->unsignedTinyInteger('max_attempts')->default(5);
            $t->unsignedTinyInteger('send_count')->default(1);
            $t->timestamp('last_sent_at')->nullable();
            $t->dateTime('expires_at');
            $t->timestamp('consumed_at')->nullable();
            $t->string('ip', 45)->nullable();
            $t->timestamps();
            $t->index(['identifier', 'purpose']);
        });

        Schema::create('organizations', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('type', 30)->default('clinic'); // platform|clinic|care_center|partner
            $t->string('status', 20)->default('active');
            $t->string('service_area')->nullable();
            $t->string('phone', 20)->nullable();
            $t->json('brand_config')->nullable();
            $t->boolean('is_demo')->default(false);
            $t->timestamps();
        });

        Schema::create('roles', function (Blueprint $t) {
            $t->id();
            $t->string('key', 40)->unique(); // org_admin|doctor|dispatcher|partner|danava_admin...
            $t->string('name');
            $t->string('scope', 20)->default('organization'); // platform|organization
            $t->timestamps();
        });

        Schema::create('permissions', function (Blueprint $t) {
            $t->id();
            $t->string('key', 80)->unique();
            $t->string('description')->nullable();
            $t->timestamps();
        });

        Schema::create('permission_role', function (Blueprint $t) {
            $t->foreignId('role_id')->constrained()->cascadeOnDelete();
            $t->foreignId('permission_id')->constrained()->cascadeOnDelete();
            $t->primary(['role_id', 'permission_id']);
        });

        Schema::create('organization_memberships', function (Blueprint $t) {
            $t->id();
            $t->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('role', 40); // roles.key
            $t->string('status', 20)->default('active'); // active|invited|suspended|removed
            $t->timestamps();
            $t->unique(['organization_id', 'user_id', 'role'], 'org_member_role_unique');
            $t->index(['user_id', 'status']);
        });

        // Truy cập hỗ trợ đặc biệt: có lý do, thời hạn, audit.
        Schema::create('support_access_grants', function (Blueprint $t) {
            $t->id();
            $t->foreignId('admin_user_id')->constrained('users')->cascadeOnDelete();
            $t->unsignedBigInteger('care_profile_id')->index();
            $t->string('reason', 500);
            $t->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $t->dateTime('expires_at');
            $t->timestamp('revoked_at')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['support_access_grants', 'organization_memberships', 'permission_role', 'permissions', 'roles', 'organizations', 'otp_codes'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
