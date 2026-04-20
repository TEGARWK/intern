<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Track daily usage per intern
        Schema::create('ai_usage_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('intern_id')->constrained('interns')->cascadeOnDelete();
            $table->date('usage_date');
            $table->unsignedSmallInteger('request_count')->default(0);
            $table->unsignedInteger('tokens_used')->default(0);
            $table->timestamp('last_request_at')->nullable();
            $table->timestamps();

            $table->unique(['intern_id', 'usage_date']);
            $table->index(['intern_id', 'usage_date']);
        });

        // Add token tracking to conversations
        Schema::table('ai_conversations', function (Blueprint $table) {
            $table->unsignedInteger('total_tokens')->default(0)->after('title');
            $table->unsignedSmallInteger('message_count')->default(0)->after('total_tokens');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_usage_logs');
        Schema::table('ai_conversations', function (Blueprint $table) {
            $table->dropColumn(['total_tokens', 'message_count']);
        });
    }
};
