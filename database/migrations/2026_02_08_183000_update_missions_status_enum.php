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
        // Add 'closed' to the enum
        DB::statement("ALTER TABLE missions MODIFY COLUMN status ENUM('open', 'in_progress', 'completed', 'closed') DEFAULT 'open'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverting might be dangerous if there are 'closed' values, but for strict down:
        DB::statement("ALTER TABLE missions MODIFY COLUMN status ENUM('open', 'in_progress', 'completed') DEFAULT 'open'");
    }
};
