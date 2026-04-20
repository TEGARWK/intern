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
        Schema::create('mission_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mission_member_id')->constrained()->cascadeOnDelete();
            $table->text('submission_text')->nullable();
            $table->string('submission_link')->nullable();
            $table->timestamp('submitted_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mission_submissions');
    }
};
