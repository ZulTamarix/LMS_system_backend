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
        Schema::create('enrollment_certificate', function (Blueprint $table) {
            $table->id();
            $table->foreignId('crt_erl_id')->constrained('enrollment')->cascadeOnDelete();
            $table->string('crt_no', 8)->unique();
            $table->string('crt_date_completed');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificate');
    }
};
