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
        Schema::create('towing_patterns', function (Blueprint $table) {
            $table->id();
            $table->string('city', 100)->default('Houston');
            $table->string('zip_code', 10);
            $table->enum('intensity', ['high', 'medium', 'low']);
            $table->json('zip_boundary')->nullable(); // Store GeoJSON coordinates
            $table->timestamp('last_updated')->nullable();
            $table->timestamps();
            
            $table->unique(['city', 'zip_code']);
            $table->index('city');
            $table->index('intensity');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('towing_patterns');
    }
};
