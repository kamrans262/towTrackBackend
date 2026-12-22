<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TowingPattern;

class TowingPatternSeeder extends Seeder
{
    /**
     * Seed Houston ZIP code towing patterns
     */
    public function run(): void
    {
        $houstonPatterns = [
            // High intensity areas
            ['zip_code' => '77002', 'intensity' => 'high', 'area' => 'Downtown'],
            ['zip_code' => '77036', 'intensity' => 'high', 'area' => 'Sharpstown'],
            ['zip_code' => '77099', 'intensity' => 'high', 'area' => 'West Chase'],
            ['zip_code' => '77057', 'intensity' => 'high', 'area' => 'Galleria'],
            ['zip_code' => '77019', 'intensity' => 'high', 'area' => 'River Oaks'],

            // Medium intensity areas
            ['zip_code' => '77004', 'intensity' => 'medium', 'area' => 'Midtown'],
            ['zip_code' => '77006', 'intensity' => 'medium', 'area' => 'Montrose'],
            ['zip_code' => '77088', 'intensity' => 'medium', 'area' => 'North Houston'],
            ['zip_code' => '77061', 'intensity' => 'medium', 'area' => 'South Houston'],
            ['zip_code' => '77023', 'intensity' => 'medium', 'area' => 'East End'],

            // Low intensity areas
            ['zip_code' => '77007', 'intensity' => 'low', 'area' => 'Heights'],
            ['zip_code' => '77024', 'intensity' => 'low', 'area' => 'Memorial'],
            ['zip_code' => '77034', 'intensity' => 'low', 'area' => 'South Belt'],
            ['zip_code' => '77070', 'intensity' => 'low', 'area' => 'Northwest Houston'],
            ['zip_code' => '77339', 'intensity' => 'low', 'area' => 'Humble'],
        ];

        foreach ($houstonPatterns as $pattern) {
            TowingPattern::updateOrCreate(
                [
                    'city' => 'Houston',
                    'zip_code' => $pattern['zip_code']
                ],
                [
                    'intensity' => $pattern['intensity'],
                    'last_updated' => now(),
                ]
            );
        }

        $this->command->info('Seeded ' . count($houstonPatterns) . ' Houston towing patterns');
    }
}