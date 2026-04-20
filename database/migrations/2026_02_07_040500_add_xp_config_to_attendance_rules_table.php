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
        Schema::table('attendance_rules', function (Blueprint $table) {
            $table->integer('checkin_xp')->default(5)->after('early_leave_tolerance_minutes');
            $table->decimal('checkout_xp_multiplier', 8, 2)->default(2.0)->after('checkin_xp');
            $table->integer('penalty_xp')->default(-5)->after('checkout_xp_multiplier');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendance_rules', function (Blueprint $table) {
            $table->dropColumn(['checkin_xp', 'checkout_xp_multiplier', 'penalty_xp']);
        });
    }
};
