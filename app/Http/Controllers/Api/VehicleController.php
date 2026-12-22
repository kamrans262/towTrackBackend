<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vehicle;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        $vehicles = Vehicle::where('user_id', $request->user()->id)->get();
        return response()->json([
            'status' => 'success',
            'vehicles' => $vehicles
        ]);
    }

    public function store(Request $request)
    {
        try {
                $data = $request->validate([
                    'license_plate' => 'required|string|max:20',
                    'make' => 'nullable|string|max:50',
                    'model' => 'nullable|string|max:50',
                    'year' => 'nullable|integer|min:1900|max:' . date('Y'),
                    'color' => 'nullable|string|max:30',
                    'registration_state' => 'nullable|string',
                ]);
            } catch (ValidationException $e) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validation failed',
                    'errors'  => Arr::flatten($e->errors()), // ✅ sirf values array
                ], 422);
            }


        $data['user_id'] = $request->user()->id;

        $vehicle = Vehicle::create($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Vehicle added successfully',
            'vehicle' => $vehicle
        ]);
    }

    // PUT /api/vehicles/{id} - Update vehicle
    public function update(Request $request, $id)
    {
        $vehicle = Vehicle::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        // return $request->all();
                try {
                $data = $request->validate([
                    'license_plate' => 'required|string|max:20',
                    'make' => 'nullable|string|max:50',
                    'model' => 'nullable|string|max:50',
                    'year' => 'nullable|integer|min:1900|max:' . date('Y'),
                    'color' => 'nullable|string|max:30',
                    'registration_state' => 'nullable|string',
                ]);
            } catch (ValidationException $e) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validation failed',
                    'errors'  => Arr::flatten($e->errors()), // ✅ sirf values array
                ], 422);
            }

        $vehicle->update($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Vehicle updated successfully',
            'vehicle' => $vehicle
        ]);
    }

    // DELETE /api/vehicles/{id} - Delete vehicle
    public function show($id)
    {
        $vehicle = Vehicle::where('id', $id)
            ->first();
        if(!$vehicle)
        {
            return response()->json([
                'status' => 'error',
                'errors' => 'Vehicle Not Found'
            ], 422);
        }

        return response()->json([
            'status' => 'success',
            'vehicle' => $vehicle
        ]);
    }

    // DELETE /api/vehicles/{id} - Delete vehicle
    public function destroy(Request $request, $id)
    {
        $vehicle = Vehicle::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        $vehicle->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Vehicle deleted successfully'
        ]);
    }
}
