<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->call([
            PaymentMethodSeeder::class,
            LookupSeeder::class,
        ]);

        if (filled(env('SIGN_EXPLANATION_DEMO_EMAIL'))) {
            $this->call(SignExplanationDemoSeeder::class);
        } else {
            $this->command?->warn(
                'Sign explanation demo data skipped. Set SIGN_EXPLANATION_DEMO_EMAIL to the email of the account used in the app.'
            );
        }
    }
}
