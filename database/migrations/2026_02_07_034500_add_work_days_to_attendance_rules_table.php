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
            $table->json('work_days')->nullable()->after('radius_meters');
        });

        // Set default work days (Monday to Friday)
        $defaultWorkDays = json_encode(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday']);
        DB::table('attendance_rules')->update(['work_days' => $defaultWorkDays]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendance_rules', function (Blueprint $table) {
            $table->dropColumn('work_days');
        });
    }
};
