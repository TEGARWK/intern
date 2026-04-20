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
        Schema::table('missions', function (Blueprint $table) {
            $table->enum('priority', ['low', 'medium', 'high'])->default('low')->after('status');
            $table->enum('reward_type', ['xp', 'money', 'mixed'])->default('xp')->after('priority');
            $table->enum('visibility', ['public', 'private'])->default('public')->after('reward_type');
        });

        Schema::create('mission_milestones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mission_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('status', ['todo', 'in_progress', 'review', 'done'])->default('todo');
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        Schema::create('mission_daily_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mission_member_id')->constrained()->cascadeOnDelete();
            $table->text('content');
            $table->date('report_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mission_daily_reports');
        Schema::dropIfExists('mission_milestones');

        Schema::table('missions', function (Blueprint $table) {
            $table->dropColumn(['priority', 'reward_type', 'visibility']);
        });
    }
};
