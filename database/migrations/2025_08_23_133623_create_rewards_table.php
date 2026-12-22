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
        Schema::create('rewards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('cycle'); // e.g. "2025-H2" or "2026-H1"
            $table->decimal('amount', 8, 2)->default(0.00); // current balance
            $table->boolean('eligible')->default(false);   // payout eligibility
            $table->timestamps();

            $table->unique(['user_id', 'cycle']); // ek user ek cycle ka sirf 1 record
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rewards');
    }
};
