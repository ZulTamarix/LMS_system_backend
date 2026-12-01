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
        Schema::create('enrollment_material', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mat_erl_id')->constrained('enrollment')->cascadeOnDelete();
            $table->foreignId('mat_fil_id')->constrained('course_file')->cascadeOnDelete();
            $table->string('mat_status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollment_material');
    }
};
