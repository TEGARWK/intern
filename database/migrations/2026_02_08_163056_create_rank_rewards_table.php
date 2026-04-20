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
        Schema::create('rank_rewards', function (Blueprint $table) {
            $table->id();
            $table->string('rank_name'); // e.g., 'D', 'C', 'B', 'A', 'S'
            $table->string('reward_type'); // 'money' or 'item'
            $table->string('reward_value'); // amount or item name
            $table->string('reward_image')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rank_rewards');
    }
};
