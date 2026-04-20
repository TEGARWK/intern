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
        Schema::table('points_logs', function (Blueprint $table) {
            $table->string('reference_id')->nullable()->change();
            $table->string('source')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('points_logs', function (Blueprint $table) {
            $table->unsignedBigInteger('reference_id')->nullable()->change();
            $table->enum('source', ['attendance','mission','farewell_contribution'])->change();
        });
    }
};
