<?php

namespace App\Console\Commands;

use App\Models\Alert;
use App\Models\TowingPattern;
use Carbon\Carbon;
use Illuminate\Console\Command;

class RefreshTowingPatterns extends Command
{
    protected $signature = 'towing-patterns:refresh {--city= : Refresh a single city} {--latitude= : Refresh only the zone containing this latitude} {--longitude= : Refresh only the zone containing this longitude}';

    protected $description = 'Aggregate recent community tow reports into towing pattern zones';

    public function handle(): int
    {
        $windowDays = max(1, (int) config('towing_patterns.window_days', 90));
        $mediumMinimum = max(1, (int) config('towing_patterns.medium_min_reports', 5));
        $highMinimum = max($mediumMinimum + 1, (int) config('towing_patterns.high_min_reports', 20));
        $since = now()->subDays($windowDays);
        $city = $this->option('city');
        $latitudeOption = $this->option('latitude');
        $longitudeOption = $this->option('longitude');

        if (($latitudeOption === null) !== ($longitudeOption === null) ||
            ($latitudeOption !== null && (!is_numeric($latitudeOption) || !is_numeric($longitudeOption)))) {
            $this->error('Latitude and longitude must both be valid numbers.');
            return self::FAILURE;
        }

        $targetLatitude = $latitudeOption === null ? null : (float) $latitudeOption;
        $targetLongitude = $longitudeOption === null ? null : (float) $longitudeOption;

        $zones = TowingPattern::query()
            ->whereNotNull('zip_boundary')
            ->when($city, fn ($query) => $query->byCity($city))
            ->orderBy('city')
            ->orderBy('zip_code')
            ->get();

        if ($zones->isEmpty()) {
            $this->warn('No towing pattern zones with boundaries were found.');
            return self::SUCCESS;
        }

        $refreshedZones = 0;

        foreach ($zones as $zone) {
            $polygon = $this->validPolygon($zone->zip_boundary);
            if (count($polygon) < 3) {
                $this->warn("Skipped {$zone->city} {$zone->zip_code}: boundary is invalid.");
                continue;
            }

            if ($targetLatitude !== null &&
                !$this->containsPoint($polygon, $targetLatitude, $targetLongitude)) {
                continue;
            }

            $latitudes = array_column($polygon, 0);
            $longitudes = array_column($polygon, 1);
            $reports = Alert::query()
                ->select(['latitude', 'longitude', 'created_at'])
                ->where('created_at', '>=', $since)
                ->whereIn('alert_type', ['tow_truck_seen', 'car_being_towed'])
                ->whereBetween('latitude', [min($latitudes), max($latitudes)])
                ->whereBetween('longitude', [min($longitudes), max($longitudes)])
                ->get();

            $periods = [];
            $communityCount = 0;

            foreach ($reports as $report) {
                if (!$this->containsPoint($polygon, (float) $report->latitude, (float) $report->longitude)) {
                    continue;
                }

                $communityCount++;
                $period = $this->timePeriod(Carbon::parse($report->created_at), $this->cityTimezone($zone->city));
                $periods[$period] = ($periods[$period] ?? 0) + 1;
            }

            arsort($periods);
            $peakPeriod = $periods ? array_key_first($periods) : null;
            $total = $communityCount + (int) $zone->public_report_count;
            $intensity = match (true) {
                $total >= $highMinimum => 'high',
                $total >= $mediumMinimum => 'medium',
                $total >= 1 => 'low',
                default => 'low',
            };

            $zone->community_report_count = $communityCount;
            $zone->peak_period = $peakPeriod;
            $zone->intensity = $intensity;
            $zone->last_updated = now();
            $zone->save();
            $refreshedZones++;
        }

        if ($targetLatitude !== null && $refreshedZones === 0) {
            $this->info('No towing pattern zone contains the supplied coordinates.');
            return self::SUCCESS;
        }

        $this->info("Refreshed {$refreshedZones} towing pattern zones using reports from the last {$windowDays} days.");
        return self::SUCCESS;
    }

    private function validPolygon(mixed $boundary): array
    {
        if (!is_array($boundary)) {
            return [];
        }

        $points = [];
        foreach ($boundary as $point) {
            if (!is_array($point) || count($point) !== 2 ||
                !is_numeric($point[0] ?? null) || !is_numeric($point[1] ?? null)) {
                continue;
            }

            $lat = (float) $point[0];
            $lng = (float) $point[1];
            if ($lat >= -90 && $lat <= 90 && $lng >= -180 && $lng <= 180) {
                $points[] = [$lat, $lng];
            }
        }

        return $points;
    }

    private function containsPoint(array $polygon, float $latitude, float $longitude): bool
    {
        $inside = false;
        $count = count($polygon);

        for ($i = 0, $j = $count - 1; $i < $count; $j = $i++) {
            [$latI, $lngI] = $polygon[$i];
            [$latJ, $lngJ] = $polygon[$j];

            $cross = ($longitude - $lngI) * ($latJ - $latI) - ($latitude - $latI) * ($lngJ - $lngI);
            if (abs($cross) < 1e-10 &&
                $longitude >= min($lngI, $lngJ) && $longitude <= max($lngI, $lngJ) &&
                $latitude >= min($latI, $latJ) && $latitude <= max($latI, $latJ)) {
                return true;
            }

            if (($latI > $latitude) !== ($latJ > $latitude)) {
                $intersection = ($lngJ - $lngI) * ($latitude - $latI) / (($latJ - $latI) ?: 1e-12) + $lngI;
                if ($longitude < $intersection) {
                    $inside = !$inside;
                }
            }
        }

        return $inside;
    }

    private function cityTimezone(string $city): string
    {
        $key = mb_strtolower(trim($city));
        return config('towing_patterns.city_timezones.' . $key, config('app.timezone', 'UTC'));
    }

    private function timePeriod(Carbon $createdAt, string $timezone): string
    {
        $createdAt = $createdAt->copy()->setTimezone($timezone);
        $day = $createdAt->isWeekend() ? 'weekend' : 'weekday';
        $hour = $createdAt->hour;
        $time = match (true) {
            $hour >= 5 && $hour < 12 => 'mornings',
            $hour >= 12 && $hour < 17 => 'afternoons',
            $hour >= 17 && $hour < 23 => 'evenings',
            default => 'overnight',
        };

        return "{$day} {$time}";
    }
}
