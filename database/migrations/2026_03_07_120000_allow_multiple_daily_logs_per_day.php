<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('daily_logs', function (Blueprint $table) {
            // 1. Hapus Foreign Key-nya dulu agar indeksnya 'bebas'
            $table->dropForeign(['weekly_report_id']);

            // 2. Hapus indeks unik yang lama
            $table->dropUnique('daily_logs_weekly_report_id_date_unique');

            // 3. Buat indeks biasa (non-unique) sebagai penggantinya
            $table->index(['weekly_report_id', 'date'], 'daily_logs_weekly_report_id_date_index');

            // 4. Pasang kembali Foreign Key-nya
            $table->foreign('weekly_report_id')
                  ->references('id')
                  ->on('weekly_reports')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('daily_logs', function (Blueprint $table) {
            $table->dropForeign(['weekly_report_id']);
            $table->dropIndex('daily_logs_weekly_report_id_date_index');
            
            // Kembalikan ke Unique
            $table->unique(['weekly_report_id', 'date'], 'daily_logs_weekly_report_id_date_unique');
            
            $table->foreign('weekly_report_id')
                  ->references('id')
                  ->on('weekly_reports')
                  ->onDelete('cascade');
        });
    }
};