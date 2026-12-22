<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Lookup;

class LookupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $data = [
            [
                'city_name'   => 'Houston',
                'city_code'   => 'HTX',
                'lookup_url'  => 'https://findmytowedcar.com/',
                'button_text' => 'Go to Houston towed car site',
                'tips'        => json_encode([
                    "Call the Houston Police Department at (713) 884-3131",
                    "Check with local towing companies",
                    "Verify the vehicle wasn’t stolen by filing a police report",
                    "Ask nearby businesses/friends/family if they saw anything",
                ]),
                'type'        => 'info',
            ],
            [
                'city_name'   => 'Dallas',
                'city_code'   => 'DTX',
                'lookup_url'  => 'https://www.dallasautoreturn.com/',
                'button_text' => 'Go to Dallas towed car site',
                'tips'        => json_encode([
                    "Call Dallas Non-Emergency Dispatch at (214) 744-4444",
                    "Contact local towing companies",
                    "Confirm your car wasn’t stolen (file a report)",
                    "Double-check nearby parking areas",
                ]),
                'type'        => 'alert',
            ],
            [
                'city_name'   => 'Austin',
                'city_code'   => 'ATX',
                'lookup_url'  => 'https://www.austinautoreturn.com/',
                'button_text' => 'Go to Austin towed car site',
                'tips'        => json_encode([
                    "Call Travis County Non-Emergency Dispatch at (512) 974-0845, Option 3",
                    "Check with towing companies in your area",
                    "Report the vehicle as stolen if needed",
                    "Ask neighbors/friends if they saw anything",
                ]),
                'type'        => 'success',
            ],
        ];

        foreach ($data as $item) {
            Lookup::updateOrCreate(
                ['city_code' => $item['city_code']],
                $item
            );
        }
    }
}
