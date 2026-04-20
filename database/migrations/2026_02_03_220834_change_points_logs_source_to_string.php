<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('points_logs', function (Blueprint $table) {
            $table->string('source')->change();
        });
    }

    public function down(): void
    {
        Schema::table('points_logs', function (Blueprint $table) {
            $table->enum('source', ['attendance','mission','farewell_contribution'])->change();
        });
    }
};
