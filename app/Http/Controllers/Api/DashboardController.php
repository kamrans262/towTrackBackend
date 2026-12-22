<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Alert;
use App\Models\Vehicle;
use App\Models\Reward;
use App\Models\PaymentMethod;
use App\Models\UserLocation;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DashboardController extends Controller
{
    public function getAnalytics(Request $request)
    {
        $user = auth()->user();
        $totalAlerts = Alert::where('user_id',$user->id)->count();
        $totalVehicles = Vehicle::where('user_id',$user->id)->count();
        $verifiedAlerts = Alert::where('user_id',$user->id)->where('status','verified')->count();

        return [
            'success' => true,
            'totalAlerts' => $totalAlerts,
            'totalVehicles' => $totalVehicles,
            'verifiedAlerts' => $verifiedAlerts,
        ];
    }

    public function getPayments(Request $request)
    {
        $userId = auth()->id();
        $cycle = getCurrentCycle();
        $payment = Reward::where('user_id', $userId)->where('cycle',$cycle)->first();
        $totalEarning = Reward::where('user_id', $userId)->sum('amount');

                // Rank (current cycle ke andar hi calculate hoga)
        $rank = Reward::selectRaw('user_id, SUM(amount) as total')
            ->where('cycle', $cycle) // 👈 filter current cycle
            ->groupBy('user_id')
            ->orderByDesc('total')
            ->pluck('user_id')
            ->search($userId);

        $rank = $rank !== false ? $rank + 1 : null;
        $cycleEarning = Reward::where('user_id', $userId)->where('cycle',$cycle)->sum('amount') ?? "0.0";

        return response()->json([
            'status'        => true,
            'message'       => 'Payments fetched successfully',
            'data'          => $payment,
            'rank'          => $rank,
            'total_earning' => $totalEarning,
            'cycle_earning' => $cycleEarning,
        ]);
    }

    public function methods(Request $request)
    {
        return response()->json(
            PaymentMethod::select('id', 'code', 'name')->get()
        );
    }


    public function store(Request $request)
    {
        try {
              $request->validate([
              'user_id'   => 'required|exists:users,id',
              'latitude'  => 'required|numeric',
              'longitude' => 'required|numeric',
          ]);
          } catch (ValidationException $e) {
              return response()->json([
                  'status' => false,
                  'message' => 'Validation failed',
                  'errors'  => Arr::flatten($e->errors()), // ✅ sirf values array
              ], 422);
          }

        DB::table('user_locations')->updateOrInsert(
            ['user_id' => $request->user_id], // condition
            [
                'latitude'  => $request->latitude,
                'longitude' => $request->longitude,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Location updated successfully.',
        ]);
    }

}
