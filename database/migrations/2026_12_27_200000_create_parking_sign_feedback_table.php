<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // A failed MySQL foreign-key add can leave the table behind.
        // The API is authenticated and always writes the current user ID,
        // so keep the user reference indexed without a schema-level FK.
        if (Schema::hasTable('parking_sign_feedback')) {
            return;
        }

        Schema::create('parking_sign_feedback', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->uuid('request_id');
            $table->tinyInteger('feedback');
            $table->string('verdict', 32)->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'request_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parking_sign_feedback');
    }
};
