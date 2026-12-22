<?php

namespace App\Http\Controllers\Front;

use App\Models\Lookup;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Api\AlertController;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $vehicles = collect(); // default empty collection

        if (Auth::check()) {
            $vehicles = Vehicle::where('user_id', Auth::id())
                ->latest()
                ->take(3)
                ->get();
        }
         $alerts = collect();

        // ✅ Only fetch alerts if coordinates are provided
        if ($request->has(['latitude', 'longitude'])) {
            $alertsObj = new AlertController();
            $alerts = $alertsObj->getCommunityAlerts(
                $request->latitude,
                $request->longitude
            );
        }

        return view('front.home', compact('vehicles', 'alerts'));
    }
}
