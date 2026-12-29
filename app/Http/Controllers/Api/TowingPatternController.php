<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TowingPattern;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;

class TowingPatternController extends Controller
{
    /**
     * Get towing patterns for a specific city (default: Houston)
     * GET /api/towing-patterns
     */
    public function index(Request $request)
    {
        try {
            $validated = $request->validate([
                'city' => 'nullable|string|max:100',
                'intensity' => 'nullable|in:high,medium,low',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => Arr::flatten($e->errors()),
            ], 422);
        }

        $city = $request->input('city', 'Houston');
        
        $query = TowingPattern::byCity($city);

        if ($request->has('intensity')) {
            $query->byIntensity($request->intensity);
        }

        $patterns = $query->get();

        return response()->json([
            'status' => true,
            'message' => 'Towing patterns retrieved successfully',
            'city' => $city,
            'last_updated' => $patterns->max('last_updated'),
            'patterns' => $patterns->map(function ($pattern) {
                return [
                    'zip_code' => $pattern->zip_code,
                    'intensity' => $pattern->intensity,
                    'boundary' => $pattern->zip_boundary,
                    'report_count' => (int) $pattern->community_report_count + (int) $pattern->public_report_count,
                    'community_report_count' => (int) $pattern->community_report_count,
                    'public_report_count' => (int) $pattern->public_report_count,
                    'peak_period' => $pattern->peak_period,
                    'window_days' => (int) config('towing_patterns.window_days', 90),
                ];
            }),
        ]);
    }

    /**
     * Get specific ZIP code pattern
     * GET /api/towing-patterns/{zipCode}
     */
    public function show($zipCode)
    {
        $pattern = TowingPattern::where('zip_code', $zipCode)->first();

        if (!$pattern) {
            return response()->json([
                'status' => false,
                'message' => 'Pattern not found for this ZIP code',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Pattern retrieved successfully',
            'data' => [
                'zip_code' => $pattern->zip_code,
                'city' => $pattern->city,
                'intensity' => $pattern->intensity,
                'boundary' => $pattern->zip_boundary,
                'last_updated' => $pattern->last_updated,
                'report_count' => (int) $pattern->community_report_count + (int) $pattern->public_report_count,
                'community_report_count' => (int) $pattern->community_report_count,
                'public_report_count' => (int) $pattern->public_report_count,
                'peak_period' => $pattern->peak_period,
                'window_days' => (int) config('towing_patterns.window_days', 90),
            ],
        ]);
    }

    /**
     * Admin endpoint to update patterns (weekly updates)
     * POST /api/towing-patterns/bulk-update
     * 
     * Expected format:
     * {
     *   "city": "Houston",
     *   "patterns": [
     *     {"zip_code": "77002", "intensity": "high"},
     *     {"zip_code": "77004", "intensity": "medium"},
     *     ...
     *   ]
     * }
     */
    public function bulkUpdate(Request $request)
    {
        try {
            $validated = $request->validate([
                'city' => 'required|string|max:100',
                'patterns' => 'required|array|min:1',
                'patterns.*.zip_code' => 'required|string|max:10',
                'patterns.*.intensity' => 'required|in:high,medium,low',
                'patterns.*.boundary' => 'nullable|array',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => Arr::flatten($e->errors()),
            ], 422);
        }

        $city = $validated['city'];
        $updated = 0;
        $created = 0;

        foreach ($validated['patterns'] as $patternData) {
            $pattern = TowingPattern::updateOrCreate(
                [
                    'city' => $city,
                    'zip_code' => $patternData['zip_code']
                ],
                [
                    'intensity' => $patternData['intensity'],
                    'zip_boundary' => $patternData['boundary'] ?? null,
                    'last_updated' => now(),
                ]
            );

            if ($pattern->wasRecentlyCreated) {
                $created++;
            } else {
                $updated++;
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Patterns updated successfully',
            'city' => $city,
            'created' => $created,
            'updated' => $updated,
            'total' => $created + $updated,
        ]);
    }

    /**
     * Get statistics about patterns
     * GET /api/towing-patterns/stats
     */
    public function stats(Request $request)
    {
        $city = $request->input('city', 'Houston');

        $stats = TowingPattern::byCity($city)
            ->selectRaw('intensity, COUNT(*) as count')
            ->groupBy('intensity')
            ->get()
            ->pluck('count', 'intensity');

        return response()->json([
            'status' => true,
            'city' => $city,
            'stats' => [
                'high' => $stats['high'] ?? 0,
                'medium' => $stats['medium'] ?? 0,
                'low' => $stats['low'] ?? 0,
                'total' => $stats->sum(),
            ],
        ]);
    }
}