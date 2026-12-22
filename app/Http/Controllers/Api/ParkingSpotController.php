<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ParkingSpot;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;

class ParkingSpotController extends Controller
{
    /**
     * Store a new parking spot (favorite)
     * POST /api/parking-spots/store
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'latitude' => 'required|numeric|between:-90,90',
                'longitude' => 'required|numeric|between:-180,180',
                'location_name' => 'nullable|string|max:255',
                'street_name' => 'nullable|string|max:255',
                'note' => 'nullable|string|max:500',
                'visibility' => 'nullable|in:private,public',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => Arr::flatten($e->errors()),
            ], 422);
        }

        // Auto-fetch location name if not provided
        if (empty($validated['location_name'])) {
            try {
                $validated['location_name'] = getAddressFromLatLng(
                    $validated['latitude'],
                    $validated['longitude']
                );
            } catch (\Exception $e) {
                $validated['location_name'] = 'Unknown Location';
            }
        }

        $validated['user_id'] = auth()->id();
        $validated['visibility'] = $validated['visibility'] ?? 'private';

        $spot = ParkingSpot::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Parking spot saved successfully',
            'data' => $spot,
        ], 201);
    }

    /**
     * Get user's favorite parking spots
     * GET /api/parking-spots/my-favorites
     */
    public function myFavorites(Request $request)
    {
        $spots = ParkingSpot::where('user_id', auth()->id())
            ->latest()
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Favorites retrieved successfully',
            'count' => $spots->count(),
            'data' => $spots,
        ]);
    }

    /**
     * Get public parking spots nearby
     * GET /api/parking-spots/public-nearby
     */
    public function publicNearby(Request $request)
    {
        try {
            $validated = $request->validate([
                'latitude' => 'required|numeric|between:-90,90',
                'longitude' => 'required|numeric|between:-180,180',
                'radius' => 'nullable|numeric|min:0.1|max:50', // km
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => Arr::flatten($e->errors()),
            ], 422);
        }

        $radius = $validated['radius'] ?? 5; // default 5km

        $spots = ParkingSpot::publicSpots()
            ->nearby($validated['latitude'], $validated['longitude'], $radius)
            ->get()
            ->map(function ($spot) {
                return [
                    'id' => $spot->id,
                    'latitude' => $spot->latitude,
                    'longitude' => $spot->longitude,
                    'location_name' => $spot->location_name,
                    'street_name' => $spot->street_name,
                    'note' => $spot->note,
                    'distance' => round($spot->distance, 2), // km
                    'created_at' => $spot->created_at,
                ];
            });

        return response()->json([
            'status' => true,
            'message' => 'Public spots retrieved successfully',
            'count' => $spots->count(),
            'radius_km' => $radius,
            'data' => $spots,
        ]);
    }

    /**
     * Get all public parking spots (with optional filters)
     * GET /api/parking-spots/public
     */
    public function publicSpots(Request $request)
    {
        $query = ParkingSpot::publicSpots()->latest();

        // Optional search by location name
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('location_name', 'like', "%{$search}%")
                  ->orWhere('street_name', 'like', "%{$search}%")
                  ->orWhere('note', 'like', "%{$search}%");
            });
        }

        $spots = $query->get()->map(function ($spot) {
            return [
                'id' => $spot->id,
                'latitude' => $spot->latitude,
                'longitude' => $spot->longitude,
                'location_name' => $spot->location_name,
                'street_name' => $spot->street_name,
                'note' => $spot->note,
                'created_at' => $spot->created_at,
            ];
        });

        return response()->json([
            'status' => true,
            'message' => 'Public spots retrieved successfully',
            'count' => $spots->count(),
            'data' => $spots,
        ]);
    }

    /**
     * Update parking spot
     * PUT /api/parking-spots/{id}/update
     */
    public function update(Request $request, $id)
    {
        $spot = ParkingSpot::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();

        if (!$spot) {
            return response()->json([
                'status' => false,
                'message' => 'Parking spot not found or unauthorized',
            ], 404);
        }

        try {
            $validated = $request->validate([
                'note' => 'nullable|string|max:500',
                'visibility' => 'nullable|in:private,public',
                'location_name' => 'nullable|string|max:255',
                'street_name' => 'nullable|string|max:255',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => Arr::flatten($e->errors()),
            ], 422);
        }

        $spot->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Parking spot updated successfully',
            'data' => $spot->fresh(),
        ]);
    }

    /**
     * Delete parking spot
     * DELETE /api/parking-spots/{id}
     */
    public function destroy($id)
    {
        $spot = ParkingSpot::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();

        if (!$spot) {
            return response()->json([
                'status' => false,
                'message' => 'Parking spot not found or unauthorized',
            ], 404);
        }

        $spot->delete();

        return response()->json([
            'status' => true,
            'message' => 'Parking spot deleted successfully',
        ]);
    }

    /**
     * Get single parking spot details
     * GET /api/parking-spots/{id}
     */
    public function show($id)
    {
        $spot = ParkingSpot::find($id);

        if (!$spot) {
            return response()->json([
                'status' => false,
                'message' => 'Parking spot not found',
            ], 404);
        }

        // Check visibility
        if ($spot->visibility === 'private' && $spot->user_id !== auth()->id()) {
            return response()->json([
                'status' => false,
                'message' => 'This parking spot is private',
            ], 403);
        }

        return response()->json([
            'status' => true,
            'message' => 'Parking spot retrieved successfully',
            'data' => [
                'id' => $spot->id,
                'latitude' => $spot->latitude,
                'longitude' => $spot->longitude,
                'location_name' => $spot->location_name,
                'street_name' => $spot->street_name,
                'note' => $spot->note,
                'visibility' => $spot->visibility,
                'is_mine' => $spot->user_id === auth()->id(),
                'created_at' => $spot->created_at,
                'updated_at' => $spot->updated_at,
            ],
        ]);
    }

    /**
     * Get private parking spot details (authenticated user only)
     * GET /api/parking-spots/{id}/private
     */
    public function showPrivate($id)
    {
        $spot = ParkingSpot::where('id', $id)
            ->where('user_id', auth()->id())
            ->where('visibility', 'private')
            ->first();

        if (!$spot) {
            return response()->json([
                'status' => false,
                'message' => 'Private parking spot not found or unauthorized',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Private parking spot retrieved successfully',
            'data' => [
                'id' => $spot->id,
                'latitude' => $spot->latitude,
                'longitude' => $spot->longitude,
                'location_name' => $spot->location_name,
                'street_name' => $spot->street_name,
                'note' => $spot->note,
                'visibility' => $spot->visibility,
                'created_at' => $spot->created_at,
                'updated_at' => $spot->updated_at,
            ],
        ]);
    }

    /**
     * Toggle visibility of a parking spot
     * POST /api/parking-spots/{id}/toggle-visibility
     */
    public function toggleVisibility($id)
    {
        $spot = ParkingSpot::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();

        if (!$spot) {
            return response()->json([
                'status' => false,
                'message' => 'Parking spot not found or unauthorized',
            ], 404);
        }

        $spot->visibility = $spot->visibility === 'private' ? 'public' : 'private';
        $spot->save();

        return response()->json([
            'status' => true,
            'message' => 'Visibility toggled successfully',
            'data' => [
                'id' => $spot->id,
                'visibility' => $spot->visibility,
            ],
        ]);
    }
}