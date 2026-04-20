<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Add indexes for frequently queried columns to optimize performance.
     */
    public function up(): void
    {
        // Add index on interns.status for filtering
        Schema::table('interns', function (Blueprint $table) {
            $table->index('status');
        });

        // Add composite index on attendance_logs for frequent queries
        Schema::table('attendance_logs', function (Blueprint $table) {
            $table->index(['intern_id', 'scan_time']);
        });

        // Add composite index on points_logs for leaderboard queries
        Schema::table('points_logs', function (Blueprint $table) {
            $table->index(['intern_id', 'created_at']);
        });

        // Add index on wallet_transactions for lookup
        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->index(['wallet_id', 'created_at']);
        });

        // Add index on audit_logs for filtering by action
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->index(['user_id', 'created_at']);
            $table->index('action');
        });

        // Add index on missions status
        Schema::table('missions', function (Blueprint $table) {
            $table->index('status');
        });

        // Add index on mission_members for lookup
        Schema::table('mission_members', function (Blueprint $table) {
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('interns', function (Blueprint $table) {
            $table->dropIndex(['status']);
        });

        Schema::table('attendance_logs', function (Blueprint $table) {
            $table->dropIndex(['intern_id', 'scan_time']);
        });

        Schema::table('points_logs', function (Blueprint $table) {
            $table->dropIndex(['intern_id', 'created_at']);
        });

        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->dropIndex(['wallet_id', 'created_at']);
        });

        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'created_at']);
            $table->dropIndex(['action']);
        });

        Schema::table('missions', function (Blueprint $table) {
            $table->dropIndex(['status']);
        });

        Schema::table('mission_members', function (Blueprint $table) {
            $table->dropIndex(['status']);
        });
    }
};
