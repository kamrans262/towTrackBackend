<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vehicle;
use Yajra\DataTables\Facades\DataTables;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $vehicles = Vehicle::with('user')->latest();

            return DataTables::of($vehicles)
                ->addIndexColumn()
                ->addColumn('color', function ($vehicle) {
                    return '<span style="display:inline-block; width:20px; height:20px; border-radius:4px; background-color: ' . $vehicle->color . ';"></span>';
                })
                ->addColumn('status', function ($vehicle) {
                    $badge = $vehicle->status == 'active' ? 'success' : 'danger';
                    return '<span class="badge bg-' . $badge . '">' . ucfirst($vehicle->status) . '</span>';
                })
                ->addColumn('assigned_to', function ($vehicle) {
                    return $vehicle->user->name ?? '-';
                })
                ->rawColumns(['color', 'status'])
                ->make(true);
        }

        return view('admin.vehicles.index');
    }
}
