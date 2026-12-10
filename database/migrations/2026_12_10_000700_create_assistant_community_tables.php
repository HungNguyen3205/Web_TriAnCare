<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ---------- ANNA Care ----------
        Schema::create('assistant_settings', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $t->string('address_style', 60)->nullable(); // cách xưng hô
            $t->string('tone', 30)->default('warm');
            $t->boolean('memory_enabled')->default(false);
            $t->dateTime('provider_data_consent_at')->nullable(); // đồng ý gửi dữ liệu tối thiểu cho provider AI
            $t->boolean('share_health_context')->default(false);
            $t->boolean('voice_output_enabled')->default(false);
            $t->dateTime('microphone_consent_at')->nullable();
            // Voice personalization: none|requested|consent_verified|revoked
            $t->string('voice_personalization_status', 30)->default('none');
            $t->dateTime('voice_consent_at')->nullable();
            $t->timestamps();
        });

        Schema::create('assistant_conversations', function (Blueprint $t) {
            $t->id();
            $t->uuid('uuid')->unique();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('care_profile_id')->nullable()->constrained()->nullOnDelete();
            $t->string('title')->nullable();
            $t->boolean('is_demo')->default(false);
            $t->timestamps();
            $t->index(['user_id', 'updated_at']);
        });

        Schema::create('assistant_messages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('assistant_conversation_id')->constrained()->cascadeOnDelete();
            $t->string('role', 20); // user|assistant|system_notice
            $t->text('content');
            $t->string('status', 30)->default('ok'); // ok|provider_unavailable|quota_exceeded|emergency_redirect|error
            $t->string('provider', 40)->nullable();
            $t->string('model', 80)->nullable();
            $t->string('prompt_version', 20)->nullable();
            $t->json('sources')->nullable(); // tên nguồn/ngày của tài liệu RAG và phạm vi dữ liệu đã dùng
            $t->unsignedInteger('tokens_in')->nullable();
            $t->unsignedInteger('tokens_out')->nullable();
            $t->boolean('is_simulated')->default(false);
            $t->timestamps();
        });

        Schema::create('knowledge_documents', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->text('content');
            $t->string('source_name')->nullable();
            $t->date('source_date')->nullable();
            $t->string('reviewer_name')->nullable();
            $t->string('status', 20)->default('draft'); // draft|approved|retired
            $t->string('access_level', 20)->default('all'); // all|doctor
            $t->boolean('is_demo')->default(false);
            $t->timestamps();
            $t->fullText(['title', 'content'], 'knowledge_fulltext');
        });

        Schema::create('memory_entries', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('care_profile_id')->nullable()->constrained()->nullOnDelete();
            $t->string('content', 500);
            $t->boolean('enabled')->default(true);
            $t->string('origin', 20)->default('user'); // user|suggested
            $t->timestamps();
        });

        Schema::create('ai_usages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->date('usage_date');
            $t->string('provider', 40)->default('none');
            $t->unsignedInteger('requests')->default(0);
            $t->unsignedInteger('tokens')->default(0);
            $t->unsignedInteger('failures')->default(0);
            $t->timestamps();
            $t->unique(['user_id', 'usage_date', 'provider']);
        });

        // ---------- Cộng đồng ----------
        Schema::create('community_groups', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->text('description')->nullable();
            $t->string('type', 20)->default('topic'); // topic|activity
            $t->string('visibility', 20)->default('public'); // public|private
            $t->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->boolean('is_demo')->default(false);
            $t->timestamps();
        });

        Schema::create('community_group_members', function (Blueprint $t) {
            $t->id();
            $t->foreignId('community_group_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('role', 20)->default('member'); // member|moderator
            $t->string('status', 20)->default('active'); // active|pending|removed
            $t->timestamps();
            $t->unique(['community_group_id', 'user_id'], 'group_member_unique');
        });

        Schema::create('community_profiles', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $t->string('display_name', 60);
            $t->string('bio', 255)->nullable();
            $t->string('share_level', 20)->default('minimal'); // minimal|members
            $t->timestamps();
        });

        Schema::create('posts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('community_group_id')->nullable()->constrained()->cascadeOnDelete();
            $t->foreignId('author_user_id')->constrained('users')->cascadeOnDelete();
            $t->text('body');
            $t->string('image_path')->nullable();
            $t->string('status', 20)->default('published'); // published|pending|hidden|removed
            $t->unsignedInteger('comments_count')->default(0);
            $t->unsignedInteger('reactions_count')->default(0);
            $t->boolean('is_demo')->default(false);
            $t->timestamps();
            $t->index(['community_group_id', 'status', 'created_at']);
        });

        Schema::create('comments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('post_id')->constrained()->cascadeOnDelete();
            $t->foreignId('author_user_id')->constrained('users')->cascadeOnDelete();
            $t->text('body');
            $t->string('status', 20)->default('published');
            $t->timestamps();
        });

        Schema::create('reactions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('post_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('type', 20)->default('heart');
            $t->timestamps();
            $t->unique(['post_id', 'user_id']);
        });

        Schema::create('content_reports', function (Blueprint $t) {
            $t->id();
            $t->string('reportable_type', 40); // post|comment
            $t->unsignedBigInteger('reportable_id');
            $t->foreignId('reporter_user_id')->constrained('users')->cascadeOnDelete();
            $t->string('reason', 40); // spam|medical_claim|harassment|privacy|other
            $t->string('details', 500)->nullable();
            $t->string('status', 20)->default('open'); // open|actioned|dismissed
            $t->timestamps();
            $t->index(['reportable_type', 'reportable_id']);
            $t->index('status');
        });

        Schema::create('user_blocks', function (Blueprint $t) {
            $t->id();
            $t->foreignId('blocker_user_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('blocked_user_id')->constrained('users')->cascadeOnDelete();
            $t->timestamps();
            $t->unique(['blocker_user_id', 'blocked_user_id']);
        });

        Schema::create('moderation_actions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('moderator_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('target_type', 40);
            $t->unsignedBigInteger('target_id');
            $t->string('action', 30); // hide|remove|restore|dismiss_report|warn
            $t->foreignId('content_report_id')->nullable()->constrained()->nullOnDelete();
            $t->string('reason', 500)->nullable();
            $t->timestamps();
        });

        Schema::create('articles', function (Blueprint $t) {
            $t->id();
            $t->string('slug')->unique();
            $t->string('title');
            $t->string('category', 40); // health|nutrition|sleep|movement|yoga|breathing|care_guide
            $t->string('summary', 500)->nullable();
            $t->longText('body');
            $t->string('cover_tone', 20)->default('rose');
            $t->string('author_name')->nullable();
            $t->string('source')->nullable();
            $t->string('reviewer_name')->nullable(); // người duyệt chuyên môn
            $t->date('reviewed_on')->nullable();
            $t->unsignedSmallInteger('version')->default(1);
            $t->string('status', 20)->default('draft'); // draft|in_review|published|archived
            $t->dateTime('published_at')->nullable();
            $t->boolean('is_demo')->default(false);
            $t->timestamps();
            $t->fullText(['title', 'summary', 'body'], 'articles_fulltext');
            $t->index(['status', 'category']);
        });

        Schema::create('article_bookmarks', function (Blueprint $t) {
            $t->id();
            $t->foreignId('article_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->timestamps();
            $t->unique(['article_id', 'user_id']);
        });

        Schema::create('community_events', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->text('description')->nullable();
            $t->string('kind', 20)->default('class'); // class|event|activity
            $t->dateTime('starts_at');
            $t->dateTime('ends_at')->nullable();
            $t->string('location')->nullable();
            $t->boolean('is_online')->default(false);
            $t->unsignedSmallInteger('capacity')->nullable();
            $t->string('status', 20)->default('published'); // draft|published|cancelled
            $t->boolean('is_demo')->default(false);
            $t->timestamps();
        });

        Schema::create('event_registrations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('community_event_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('status', 20)->default('registered'); // registered|cancelled|waitlist
            $t->timestamps();
            $t->unique(['community_event_id', 'user_id'], 'event_reg_unique');
        });

        Schema::create('game_sessions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('game_key', 30); // memory_pairs|sequence|quiz
            $t->unsignedTinyInteger('level')->default(1);
            $t->unsignedInteger('score')->default(0);
            $t->unsignedInteger('moves')->nullable();
            $t->unsignedInteger('duration_seconds')->nullable();
            $t->boolean('completed')->default(false);
            $t->uuid('client_uuid')->unique();
            $t->timestamps();
            $t->index(['user_id', 'game_key']);
        });
    }

    public function down(): void
    {
        foreach (['game_sessions', 'event_registrations', 'community_events', 'article_bookmarks', 'articles', 'moderation_actions', 'user_blocks', 'content_reports', 'reactions', 'comments', 'posts', 'community_profiles', 'community_group_members', 'community_groups', 'ai_usages', 'memory_entries', 'knowledge_documents', 'assistant_messages', 'assistant_conversations', 'assistant_settings'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
