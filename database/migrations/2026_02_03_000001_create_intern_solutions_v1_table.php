<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | USERS EXTENSION
        |--------------------------------------------------------------------------
        */
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['intern','petugas','admin'])->after('password')->default('intern');
            $table->boolean('is_active')->default(true)->after('role');
            $table->timestamp('last_login_at')->nullable()->after('is_active');
        });

        /*
        |--------------------------------------------------------------------------
        | BATCHES (ANGKATAN)
        |--------------------------------------------------------------------------
        */
        Schema::create('batches', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->year('year');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | INTERNS
        |--------------------------------------------------------------------------
        */
        Schema::create('interns', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('batch_id')->constrained()->restrictOnDelete();

            $table->string('intern_code')->unique();
            $table->string('qr_code')->unique();
            $table->string('photo_path')->nullable();

            $table->string('school_name');
            $table->enum('status', ['active','alumni'])->default('active');

            $table->date('joined_at');
            $table->date('graduated_at')->nullable();

            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | ATTENDANCE RULES
        |--------------------------------------------------------------------------
        */
        Schema::create('attendance_rules', function (Blueprint $table) {
            $table->id();
            $table->time('work_start_time');
            $table->time('work_end_time');
            $table->integer('min_work_minutes')->default(480);
            $table->integer('late_tolerance_minutes')->default(15);
            $table->integer('early_leave_tolerance_minutes')->default(15);
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | ATTENDANCE LOGS
        |--------------------------------------------------------------------------
        */
        Schema::create('attendance_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('intern_id')->constrained()->cascadeOnDelete();
            $table->foreignId('petugas_id')->constrained('users')->restrictOnDelete();

            $table->enum('scan_type', ['check_in','check_out','break_start','break_end']);
            $table->timestamp('scan_time');

            $table->enum('status', [
                'normal',
                'flagged',
                'need_approval',
                'approved',
                'rejected'
            ])->default('normal');

            $table->text('flag_reason')->nullable();
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | MISSIONS
        |--------------------------------------------------------------------------
        */
        Schema::create('missions', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->decimal('total_reward', 15, 2);

            $table->enum('status', ['open','in_progress','completed'])->default('open');
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | MISSION MEMBERS
        |--------------------------------------------------------------------------
        */
        Schema::create('mission_members', function (Blueprint $table) {
            $table->id();

            $table->foreignId('mission_id')->constrained()->cascadeOnDelete();
            $table->foreignId('intern_id')->constrained()->cascadeOnDelete();

            $table->decimal('base_reward', 15, 2);
            $table->integer('farewell_percent');
            $table->integer('farewell_override_percent')->nullable();

            $table->decimal('final_farewell_amount', 15, 2);
            $table->decimal('final_personal_amount', 15, 2);

            $table->timestamp('locked_at')->nullable();
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | WALLETS
        |--------------------------------------------------------------------------
        */
        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('intern_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['personal','farewell']);
            $table->decimal('balance', 15, 2)->default(0);
            $table->timestamps();

            $table->unique(['intern_id','type']);
        });

        /*
        |--------------------------------------------------------------------------
        | WALLET TRANSACTIONS (LEDGER)
        |--------------------------------------------------------------------------
        */
        Schema::create('wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wallet_id')->constrained()->cascadeOnDelete();

            $table->enum('source', ['mission','manual_adjustment']);
            $table->unsignedBigInteger('reference_id')->nullable();

            $table->decimal('amount', 15, 2);
            $table->enum('direction', ['credit','debit']);

            $table->string('description')->nullable();
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | POINTS LOGS (LEADERBOARD)
        |--------------------------------------------------------------------------
        */
        Schema::create('points_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('intern_id')->constrained()->cascadeOnDelete();

            $table->enum('source', ['attendance','mission','farewell_contribution']);
            $table->integer('points');
            $table->unsignedBigInteger('reference_id')->nullable();

            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | OTP REQUESTS
        |--------------------------------------------------------------------------
        */
        Schema::create('otp_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('intern_id')->constrained()->cascadeOnDelete();

            $table->enum('channel', ['email','telegram']);
            $table->string('otp_code');
            $table->timestamp('expired_at');
            $table->timestamp('verified_at')->nullable();
            $table->integer('attempts')->default(0);

            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | GALLERIES
        |--------------------------------------------------------------------------
        */
        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained()->cascadeOnDelete();

            $table->enum('type', ['photo','video']);
            $table->string('title')->nullable();

            $table->string('file_path')->nullable();
            $table->string('youtube_url')->nullable();

            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | CERTIFICATES
        |--------------------------------------------------------------------------
        */
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('intern_id')->constrained()->cascadeOnDelete();

            $table->string('certificate_number')->unique();
            $table->string('pdf_path');
            $table->timestamp('issued_at');

            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | AUDIT LOGS
        |--------------------------------------------------------------------------
        */
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('action');
            $table->string('target_table');
            $table->unsignedBigInteger('target_id')->nullable();
            $table->json('metadata')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('certificates');
        Schema::dropIfExists('galleries');
        Schema::dropIfExists('otp_requests');
        Schema::dropIfExists('points_logs');
        Schema::dropIfExists('wallet_transactions');
        Schema::dropIfExists('wallets');
        Schema::dropIfExists('mission_members');
        Schema::dropIfExists('missions');
        Schema::dropIfExists('attendance_logs');
        Schema::dropIfExists('attendance_rules');
        Schema::dropIfExists('interns');
        Schema::dropIfExists('batches');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role','is_active','last_login_at']);
        });
    }
};
