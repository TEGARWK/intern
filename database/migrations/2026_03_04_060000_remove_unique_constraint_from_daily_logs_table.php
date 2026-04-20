<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Remove the unique constraint on (weekly_report_id, date) to allow
     * multiple activities to be logged per day.
     */
    public function up(): void
    {
        try {
            DB::statement('ALTER TABLE daily_logs DROP INDEX daily_logs_weekly_report_id_date_unique');
        } catch (\Exception $e) {
            // Index doesn't exist, nothing to drop
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        try {
            Schema::table('daily_logs', function (Blueprint $table) {
                $table->unique(['weekly_report_id', 'date']);
            });
        } catch (\Exception $e) {
            // Index already exists
        }
    }
};
