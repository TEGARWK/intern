<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Modify status enum to include 'graduated' and 'inactive'
        DB::statement("ALTER TABLE interns MODIFY COLUMN status ENUM('active', 'alumni', 'inactive', 'graduated') DEFAULT 'active'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE interns MODIFY COLUMN status ENUM('active', 'alumni') DEFAULT 'active'");
    }
};
