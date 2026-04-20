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
        // 1. Fix Attendance Rules
        Schema::table('attendance_rules', function (Blueprint $table) {
            // Add checkout_xp if missing
            if (!Schema::hasColumn('attendance_rules', 'checkout_xp')) {
                $table->integer('checkout_xp')->default(0)->after('checkin_xp');
            }
            
            // Drop geofence columns if they still exist
            if (Schema::hasColumn('attendance_rules', 'latitude')) {
                $table->dropColumn(['latitude', 'longitude', 'radius_meters']);
            }

            // Enlarge multiplier column just in case
            if (Schema::hasColumn('attendance_rules', 'checkout_xp_multiplier')) {
                $table->decimal('checkout_xp_multiplier', 10, 2)->default(2.0)->change();
            }
        });

        // 2. Fix System Settings
        Schema::table('system_settings', function (Blueprint $table) {
            // Ensure value can hold large text or JSON without truncation
            $table->longText('value')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No reverse needed as this is a fix-forward migration
    }
};
