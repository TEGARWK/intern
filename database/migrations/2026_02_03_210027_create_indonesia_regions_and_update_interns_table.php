<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Regions Tables (Simplified Indowilayah Schema)
        Schema::create('provinces', function (Blueprint $table) {
            $table->char('id', 2)->primary();
            $table->string('name');
        });

        Schema::create('regencies', function (Blueprint $table) {
            $table->char('id', 4)->primary();
            $table->char('province_id', 2);
            $table->string('name');
            $table->foreign('province_id')->references('id')->on('provinces');
        });

        Schema::create('districts', function (Blueprint $table) {
            $table->char('id', 7)->primary();
            $table->char('regency_id', 4);
            $table->string('name');
            $table->foreign('regency_id')->references('id')->on('regencies');
        });

        Schema::create('villages', function (Blueprint $table) {
            $table->char('id', 10)->primary();
            $table->char('district_id', 7);
            $table->string('name');
            $table->foreign('district_id')->references('id')->on('districts');
        });

        // 2. Extend Interns Table
        Schema::table('interns', function (Blueprint $table) {
            // Bio
            $table->string('full_name')->nullable(); // Can be different from User::name
            $table->date('date_of_birth')->nullable();
            
            // Address
            $table->text('address')->nullable(); // Street name
            $table->char('province_id', 2)->nullable();
            $table->char('regency_id', 4)->nullable();
            $table->char('district_id', 7)->nullable();
            $table->char('village_id', 10)->nullable();
            $table->string('rt', 3)->nullable();
            $table->string('rw', 3)->nullable();

            // Social & Verification
            $table->string('instagram_username')->nullable();
            $table->timestamp('instagram_verified_at')->nullable();
            
            // Documents
            $table->string('ktp_path')->nullable();
            
            // Gamification Tracker (Track which fields have given XP)
            $table->json('xp_rewarded_fields')->nullable(); // e.g. ["dob", "address", "ktp"]
            
            // Foreign keys
            $table->foreign('province_id')->references('id')->on('provinces');
            $table->foreign('regency_id')->references('id')->on('regencies');
            $table->foreign('district_id')->references('id')->on('districts');
            $table->foreign('village_id')->references('id')->on('villages');
        });
    }

    public function down(): void
    {
        Schema::table('interns', function (Blueprint $table) {
            $table->dropForeign(['province_id']);
            $table->dropForeign(['regency_id']);
            $table->dropForeign(['district_id']);
            $table->dropForeign(['village_id']);
            $table->dropColumn([
                'full_name', 'date_of_birth', 
                'address', 'province_id', 'regency_id', 'district_id', 'village_id', 'rt', 'rw',
                'instagram_username', 'instagram_verified_at',
                'ktp_path', 'xp_rewarded_fields'
            ]);
        });

        Schema::dropIfExists('villages');
        Schema::dropIfExists('districts');
        Schema::dropIfExists('regencies');
        Schema::dropIfExists('provinces');
    }
};
