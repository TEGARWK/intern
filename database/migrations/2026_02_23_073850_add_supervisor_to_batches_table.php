<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('batches', function (Blueprint $table) {
            $table->string('supervisor_name')->nullable()->after('is_active');
            $table->string('supervisor_title')->nullable()->after('supervisor_name');
        });
    }

    public function down(): void
    {
        Schema::table('batches', function (Blueprint $table) {
            $table->dropColumn(['supervisor_name', 'supervisor_title']);
        });
    }
};
