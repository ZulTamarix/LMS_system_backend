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
        Schema::create('enrollment_score', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scr_erl_id')->constrained('enrollment')->cascadeOnDelete();
            $table->foreignId('scr_asm_id')->constrained('course_assessment')->cascadeOnDelete();
            $table->integer('scr_attempt');
            $table->integer('scr_score');
            $table->string('scr_status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollment_score');
    }
};
