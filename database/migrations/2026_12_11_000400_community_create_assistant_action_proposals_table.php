<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Thao tác do ANNA ĐỀ XUẤT: chỉ thực thi sau khi người dùng xem và xác nhận.
        Schema::create('assistant_action_proposals', function (Blueprint $t) {
            $t->id();
            $t->uuid('uuid')->unique();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('care_profile_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('assistant_conversation_id')->constrained()->cascadeOnDelete();
            $t->foreignId('assistant_message_id')->nullable()->constrained()->nullOnDelete();
            $t->string('type', 30); // memory|care_task
            $t->json('payload');
            $t->string('status', 20)->default('pending'); // pending|confirmed|dismissed|failed
            $t->string('result_note', 255)->nullable();
            $t->dateTime('resolved_at')->nullable();
            $t->timestamps();
            $t->index(['assistant_conversation_id', 'status'], 'assistant_proposal_conv_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assistant_action_proposals');
    }
};
