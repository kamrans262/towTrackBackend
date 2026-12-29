<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TowingPattern;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TowingPatternController extends Controller
{
    public function index(Request $request)
    {
        $cities = TowingPattern::query()->select('city')->distinct()->orderBy('city')->pluck('city');
        $city = $request->query('city', $cities->first() ?? 'Houston');
        $patterns = TowingPattern::byCity($city)->orderBy('zip_code')->get();

        $zoneRows = $patterns->map(fn (TowingPattern $pattern) => [
            'zip_code' => $pattern->zip_code,
            'intensity' => $pattern->intensity,
            'boundary_text' => collect($pattern->zip_boundary ?? [])
                ->map(fn ($point) => implode(',', $point))
                ->implode("\n"),
        ])->values()->all();

        if (!$zoneRows) {
            $zoneRows[] = ['zip_code' => '', 'intensity' => 'medium', 'boundary_text' => ''];
        }

        return view('admin.towing-patterns.index', compact('cities', 'city', 'zoneRows'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'city' => 'required|string|max:100',
            'patterns' => 'required|array|min:1',
            'patterns.*.zip_code' => 'required|string|max:10|distinct',
            'patterns.*.intensity' => 'required|in:high,medium,low',
            'patterns.*.boundary_text' => 'nullable|string|max:30000',
            'removed_zip_codes' => 'nullable|array',
            'removed_zip_codes.*' => 'required|string|max:10|distinct',
        ]);

        $zones = [];
        foreach ($data['patterns'] as $index => $pattern) {
            $boundary = [];
            $text = trim($pattern['boundary_text'] ?? '');

            if ($text !== '') {
                foreach (preg_split('/\r\n|\r|\n/', $text) as $line) {
                    $line = trim($line);
                    if ($line === '') {
                        continue;
                    }

                    $coordinates = array_map('trim', explode(',', $line));
                    if (count($coordinates) !== 2 ||
                        !is_numeric($coordinates[0]) || !is_numeric($coordinates[1]) ||
                        $coordinates[0] < -90 || $coordinates[0] > 90 ||
                        $coordinates[1] < -180 || $coordinates[1] > 180) {
                        throw ValidationException::withMessages([
                            "patterns.$index.boundary_text" => 'Enter one valid latitude,longitude pair per line.',
                        ]);
                    }

                    $boundary[] = [(float) $coordinates[0], (float) $coordinates[1]];
                }

                if (count($boundary) < 3) {
                    throw ValidationException::withMessages([
                        "patterns.$index.boundary_text" => 'A zone boundary needs at least three coordinate lines.',
                    ]);
                }
            }

            $zones[] = [
                'zip_code' => $pattern['zip_code'],
                'intensity' => $pattern['intensity'],
                'boundary' => $boundary ?: null,
            ];
        }

        DB::transaction(function () use ($data, $zones) {
            TowingPattern::where('city', $data['city'])
                ->whereIn('zip_code', $data['removed_zip_codes'] ?? [])
                ->delete();

            foreach ($zones as $zone) {
                TowingPattern::updateOrCreate(
                    ['city' => $data['city'], 'zip_code' => $zone['zip_code']],
                    [
                        'intensity' => $zone['intensity'],
                        'zip_boundary' => $zone['boundary'],
                        'last_updated' => now(),
                    ]
                );
            }
        });

        return redirect()->route('admin.towing-patterns.index', ['city' => $data['city']])
            ->with('success', 'Towing pattern zones saved.');
    }
}
