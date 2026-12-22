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
        Schema::table('payout_requests', function (Blueprint $table) {
             // PayPal
            $table->string('method_id')->nullable();
            $table->string('payout_handle')->nullable();
            $table->string('paypal_email')->nullable()->after('payout_method');

            // Payoneer
            $table->string('payoneer_email')->nullable()->after('paypal_email');
            $table->string('payoneer_customer_id')->nullable()->after('payoneer_email');

            // Bank Transfer
            $table->string('account_holder')->nullable()->after('payoneer_customer_id');
            $table->string('bank_name')->nullable()->after('account_holder');
            $table->string('account_number')->nullable()->after('bank_name');
            $table->string('routing_number')->nullable()->after('account_number');
            $table->string('account_type')->nullable()->after('routing_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payout_requests', function (Blueprint $table) {
               $table->dropColumn([
                'payout_handle',
                'method_id',
                'paypal_email',
                'payoneer_email',
                'payoneer_customer_id',
                'account_holder',
                'bank_name',
                'account_number',
                'routing_number',
                'account_type',
            ]);
        });
    }
};
