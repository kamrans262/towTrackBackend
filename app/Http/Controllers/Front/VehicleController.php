<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vehicle;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;

class VehicleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vehicles = Vehicle::where('user_id', auth()->id())->get();
        return view('front.vehicles.index', compact('vehicles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('front.vehicles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                'license_plate' => 'required|string|max:20|unique:vehicles,license_plate',
                'make' => 'required|string|max:50',
                'model' => 'required|string|max:50',
                'year' => 'required|integer|min:1900|max:' . date('Y'),
                'color' => 'required|string|max:30',
                'registration_state' => 'required|string|max:50',
            ]);
        } catch (ValidationException $e) {
            return back()
                ->withErrors($e->errors())
                ->withInput();
        }

        $data['user_id'] = auth()->id();

        Vehicle::create($data);

        return redirect()->route('vehicles.index')->with('success', 'Vehicle added successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $vehicle = Vehicle::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();

        if (!$vehicle) {
            return redirect()->route('vehicles.index')->with('error', 'Vehicle not found');
        }

        return view('front.vehicles.show', compact('vehicle'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $vehicle = Vehicle::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('front.vehicles.edit', compact('vehicle'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $vehicle = Vehicle::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        try {
            $data = $request->validate([
                'license_plate' => 'required|string|max:20',
                'make' => 'nullable|string|max:50',
                'model' => 'nullable|string|max:50',
                'year' => 'nullable|integer|min:1900|max:' . date('Y'),
                'color' => 'nullable|string|max:30',
                'registration_state' => 'nullable|string|max:50',
            ]);
        } catch (ValidationException $e) {
            return back()
                ->withErrors($e->errors())
                ->withInput();
        }

        $vehicle->update($data);

        return redirect()->route('vehicles.index')->with('success', 'Vehicle updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $vehicle = Vehicle::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $vehicle->delete();

        return redirect()->route('vehicles.index')->with('success', 'Vehicle deleted successfully');
    }
}
