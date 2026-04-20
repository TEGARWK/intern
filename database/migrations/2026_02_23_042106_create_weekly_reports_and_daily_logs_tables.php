<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tambah enum role 'dosen' pada tabel users (MySQL specific without dropping ENUM column)
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('intern', 'petugas', 'admin', 'dosen') DEFAULT 'intern'");

        // 2. Relasi Dosen di tabel Interns
        Schema::table('interns', function (Blueprint $table) {
            $table->foreignId('dosen_id')->nullable()->after('batch_id')->constrained('users')->nullOnDelete();
        });

        // 3. Weekly Reports Table
        Schema::create('weekly_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('intern_id')->constrained()->cascadeOnDelete();
            
            // Periode laporan mingguan
            $table->date('start_date');
            $table->date('end_date');
            
            // Status pengumpulan ('draft' bisa diedit, 'submitted' ke kunci untuk admin, dll)
            $table->enum('status', ['draft', 'submitted', 'approved', 'revision'])->default('draft');
            
            // Data Review Admin
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_notes')->nullable();
            
            $table->timestamps();
        });

        // 4. Daily Logs Table
        Schema::create('daily_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('weekly_report_id')->constrained()->cascadeOnDelete();
            
            $table->date('date');
            $table->text('activity')->nullable();
            
            // Waktu mulai & selesai, misal 08:30:00 dan 17:00:00
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            
            $table->timestamps();

            // Constraint agar 1 peserta magang tidak mengisi 2 log di hari yang sama untuk laporan mingguan yang sama
            $table->unique(['weekly_report_id', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_logs');
        Schema::dropIfExists('weekly_reports');
        
        Schema::table('interns', function (Blueprint $table) {
            $table->dropForeign(['dosen_id']);
            $table->dropColumn('dosen_id');
        });

        // Rollback ENUM to specific original state 
        // Caution: will fail if user has 'dosen' role in database
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('intern', 'petugas', 'admin') DEFAULT 'intern'");
    }
};
