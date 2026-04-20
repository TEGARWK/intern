<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('rank_reward_claims')) {
            Schema::create('rank_reward_claims', function (Blueprint $table) {
                $table->id();
                $table->foreignId('intern_id')->constrained()->cascadeOnDelete();
                $table->foreignId('rank_reward_id')->constrained()->cascadeOnDelete();
                $table->string('rank_name');
                $table->string('status')->default('pending'); // 'pending', 'approved', 'rejected'
                $table->text('admin_note')->nullable();
                $table->timestamp('processed_at')->nullable();
                $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rank_reward_claims');
    }
};
