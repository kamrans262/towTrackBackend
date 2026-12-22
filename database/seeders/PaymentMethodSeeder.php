<?php

// database/seeders/PaymentMethodSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PaymentMethod;

class PaymentMethodSeeder extends Seeder
{
    public function run()
    {
        PaymentMethod::truncate();

        PaymentMethod::create([
            'name' => 'PayPal',
            'code' => 'paypal',
            'fields' => [
                ['name' => 'paypal_email', 'type' => 'email', 'label' => 'PayPal Email']
            ]
        ]);

        PaymentMethod::create([
            'name' => 'Payoneer',
            'code' => 'payoneer',
            'fields' => [
                ['name' => 'payoneer_email', 'type' => 'email', 'label' => 'Payoneer Email'],
                ['name' => 'payoneer_customer_id', 'type' => 'text', 'label' => 'Customer ID (optional)']
            ]
        ]);

        PaymentMethod::create([
            'name' => 'CashApp',
            'code' => 'cashapp',
            'fields' => [

            ]
        ]);

        PaymentMethod::create([
            'name' => 'Zelle',
            'code' => 'zelle',
            'fields' => [

            ]
        ]);

        PaymentMethod::create([
            'name' => 'Bank Transfer',
            'code' => 'bank',
            'fields' => [
                ['name' => 'account_holder', 'type' => 'text', 'label' => 'Account Holder'],
                ['name' => 'bank_name', 'type' => 'text', 'label' => 'Bank Name'],
                ['name' => 'account_number', 'type' => 'text', 'label' => 'Account Number'],
                ['name' => 'routing_number', 'type' => 'text', 'label' => 'Routing Number'],
                ['name' => 'account_type', 'type' => 'select', 'options' => ['checking', 'savings'], 'label' => 'Account Type']
            ]
        ]);
    }
}

