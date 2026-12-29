<?php

namespace App\\Http\\Controllers\\Admin;

use App\\Http\\Controllers\\Controller;
use App\\Models\\TowingPattern;
use Illuminate\\Http\\Request;
use Illuminate\\Support\\Facades\\DB;
use Illuminate\\Support\\Facades\\Validator;
use Illuminate\\Validation\\ValidationException;

class TowingPatternController extends Controller
{
    public function index(Request $request)
    {
        $cities = TowingPattern::query()->select('city')->distinct()->orderBy('city')->pluck('city');
        $city = $request->query('city', $cities->first() ?? 'Houston');
        $patterns = TowingPattern::byCity($city)->orderBy('zip_code')->get();

        return view('admin.towing-patterns.index', [
            'cities' => $cities,
            'city' => $city,
            'patterns' => $patterns,
            'patternsJson' => json_encode(
                $patterns->map(fn (TowingPattern $pattern) => [
                    'zip_code' => $pattern->zip_code,
                    'intensity' => $pattern->intensity,
                    'boundary' => $pattern->zip_boundary,
                ])->values(),
                JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
            ),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'city' => 'required|string|max:100',
            'patterns_json' => 'required|string|max:200000',
        ]);

        $patterns = json_decode($data['patterns_json'], true);
        if (!is_array($patterns) || array_is_list($patterns) === false) {
            throw ValidationException::withMessages([
                'patterns_json' => 'Enter a JSON array of zone objects.',
            ]);
        }

        $validated = Validator::make(['patterns' => $patterns], [
            'patterns' => 'required|array|min:1',
            'patterns.*' => 'required|array',
            'patterns.*.zip_code' => 'required|string|max:10|distinct',
            'patterns.*.intensity' => 'required|in:high,medium,low',
            'patterns.*.boundary' => 'nullable|array|min:3|max:500',
        ])->validate();

        foreach ($validated['patterns'] as $index => $pattern) {
            foreach ($pattern['boundary'] ?? [] as $point) {
                if (!is_array($point) || count($point) !== 2 ||
                    !is_numeric($point[0] ?? null) || !is_numeric($point[1] ?? null) ||
                    $point[0] < -90 || $point[0] > 90 || $point[1] < -180 || $point[1] > 180) {
                    throw ValidationException::withMessages([
                        'patterns_json' => 'Each boundary point must be [latitude, longitude] within valid coordinate ranges (zone ' . ($index + 1) . ').',
                    ]);
                }
            }
        }

        DB::transaction(function () use ($data, $validated) {
            foreach ($validated['patterns'] as $pattern) {
                TowingPattern::updateOrCreate(
                    ['city' => $data['city'], 'zip_code' => $pattern['zip_code']],
                    [
                        'intensity' => $pattern['intensity'],
                        'zip_boundary' => $pattern['boundary'] ?? null,
                        'last_updated' => now(),
                    ]
                );
            }
        });

        return redirect()->route('admin.towing-patterns.index', ['city' => $data['city']])
            ->with('success', 'Towing pattern zones saved.');
    }
}
