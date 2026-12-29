<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('towing_patterns', function (Blueprint $table) {
            $table->unsignedInteger('community_report_count')->default(0);
            $table->unsignedInteger('public_report_count')->default(0);
            $table->string('peak_period', 40)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('towing_patterns', function (Blueprint $table) {
            $table->dropColumn(['community_report_count', 'public_report_count', 'peak_period']);
        });
    }
};
