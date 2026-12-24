<?php

namespace Database\\Seeders;

use App\\Models\\SignExplanation;
use App\\Models\\User;
use Illuminate\\Database\\Seeder;
use RuntimeException;

class SignExplanationDemoSeeder extends Seeder
{
    /**
     * Seed clearly labeled explanation examples for one existing demo account.
     *
     * Run with SIGN_EXPLANATION_DEMO_EMAIL set to the account that should see them.
     */
    public function run(): void
    {
        $email = trim((string) getenv('SIGN_EXPLANATION_DEMO_EMAIL'));

        if ($email === '') {
            throw new RuntimeException(
                'Set SIGN_EXPLANATION_DEMO_EMAIL to an existing demo account before running this seeder.'
            );
        }

        $user = User::query()->where('email', $email)->first();

        if (!$user) {
            throw new RuntimeException(
                'No TowTrack user exists for SIGN_EXPLANATION_DEMO_EMAIL. Create or register that demo account first.'
            );
        }

        $examples = [
            [
                'question' => '[DEMO] What does a weekday no-parking sign mean?',
                'explanation' => 'DEMO ONLY — This sample sign prohibits parking during the weekdays and hours printed on it. Outside that period, another sign, curb marking, permit condition, or local rule may still prohibit parking. Check the complete sign, arrows, and nearby panels.',
            ],
            [
                'question' => '[DEMO] How long can I park in a 2-hour zone?',
                'explanation' => 'DEMO ONLY — A 2-hour limit generally allows a vehicle to remain for up to two hours during the posted enforcement period. Check the exact days and hours, and look for meters, permit requirements, street-cleaning notices, or other nearby restrictions.',
            ],
            [
                'question' => '[DEMO] What does a tow-away sign mean?',
                'explanation' => 'DEMO ONLY — A tow-away notice warns that stopping or parking in the signed area may result in vehicle removal. Read the exact times, arrows, exceptions, and contact details on the sign. This sample is not legal advice and does not describe a specific city rule.',
            ],
        ];

        foreach ($examples as $example) {
            SignExplanation::query()->updateOrCreate(
                [
                    'user_id' => $user->id,
                    'question' => $example['question'],
                ],
                [
                    'image_path' => null,
                    'explanation' => $example['explanation'],
                ],
            );
        }

        $this->command?->info(
            'Seeded ' . count($examples) . ' sign explanation demos for ' . $user->email . '.'
        );
    }
}
