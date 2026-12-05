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
        Schema::create('enrollment_payment', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pym_erl_id')->constrained('enrollment')->cascadeOnDelete();
            $table->foreignId('pym_asm_id')->nullable()->constrained('course_assessment')->cascadeOnDelete();
            $table->decimal('pym_price', 10, 2);
            $table->string('pym_reason');
            $table->string('pym_status');
            $table->string('pym_payment_method')->nullable();
            $table->string('pym_payment_no', 8)->nullable()->unique();
            $table->string('pym_payment_date')->nullable();
            $table->string('pym_payment_time')->nullable();
            $table->timestamps();
        });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment');
    }
};
