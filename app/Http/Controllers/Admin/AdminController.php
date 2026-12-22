<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Alert;
use App\Models\Reward;
use Carbon\Carbon;
use App\Models\PayoutRequest;
use App\Models\Vehicle;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Write code on Method for Dashboard
     *
     * @return response()
     */
    public function dashboard(Request $request)
    {
        $data = [
            'total_users' => User::count(),
            'verified_users' => User::where('verified', true)->count(),
            'wallet_balance_sum' => Reward::sum('amount'),
            'top_wallet_users' => User::orderBy('wallet_balance', 'desc')->take(5)->get(['name', 'wallet_balance']),

            'total_alerts' => Alert::count(),
            'alerts_by_type' => Alert::select('alert_type', DB::raw('count(*) as total'))
                                        ->groupBy('alert_type')
                                        ->pluck('total', 'alert_type'),
            'verified_alerts' => Alert::where('status', 'verified')->count(),
            'active_alerts' => Alert::where(function($q){
                                        $q->whereNull('expires_at')
                                          ->orWhere('expires_at', '>', now());
                                    })->count(),
            'alerts_last_7_days' => Alert::select(
                    DB::raw('DATE(created_at) as date'),
                    DB::raw('count(*) as total')
                )
                ->where('created_at', '>=', now()->subDays(7))
                ->groupBy(DB::raw('DATE(created_at)'))
                ->pluck('total', 'date'),

            'payout_stats' => [
                'total' => PayoutRequest::count(),
                'pending' => PayoutRequest::where('status', 'pending')->count(),
                'paid' => PayoutRequest::where('status', 'paid')->count(),
                'denied' => PayoutRequest::where('status', 'denied')->count(),
                'total_paid_amount' => PayoutRequest::where('status', 'paid')->sum('amount'),
            ],

            'vehicle_stats' => [
                'total' => Vehicle::count(),
                'by_make' => Vehicle::select('make', DB::raw('count(*) as total'))
                                    ->groupBy('make')
                                    ->pluck('total', 'make')
            ]
        ];

        list($months, $userCounts) = $this->usersChartData();
        list($allmonths, $walletSum) = $this->walletChartData();

        return view('admin.admin-dashboard', get_defined_vars());

    }

    public function walletChartData()
    {
         $year = Carbon::now()->year;

        // Sab months ke naam
        $months = collect(range(1, 12))->map(function ($month) {
            return Carbon::create()->month($month)->format('M'); // Jan, Feb, etc.
        });

        // Database se month wise count
        $userData = Reward::select(
                DB::raw('SUM(amount) as total'),
                DB::raw("MONTH(created_at) as month_number")
            )
            ->where('type','!=', 'outbound')
            ->where('type','!=', 'pending')
            ->whereYear('created_at', $year)
            ->groupBy('month_number')
            ->pluck('total', 'month_number');// [2 => 15, 3 => 20] etc.

        // 12 months ke liye values set karo (agar data nahi hai to 0)
        $userCounts = [];
        foreach (range(1, 12) as $month) {
            $userCounts[] = $userData[$month] ?? 0;
        }

        return [$months, $userCounts];

    }
    public function usersChartData()
    {
         $year = Carbon::now()->year;

        // Sab months ke naam
        $months = collect(range(1, 12))->map(function ($month) {
            return Carbon::create()->month($month)->format('M'); // Jan, Feb, etc.
        });

        // Database se month wise count
        $userData = User::select(
                DB::raw('COUNT(id) as total'),
                DB::raw("MONTH(created_at) as month_number")
            )
            ->whereYear('created_at', $year)
            ->groupBy('month_number')
            ->pluck('total', 'month_number'); // [2 => 15, 3 => 20] etc.

        // 12 months ke liye values set karo (agar data nahi hai to 0)
        $userCounts = [];
        foreach (range(1, 12) as $month) {
            $userCounts[] = $userData[$month] ?? 0;
        }

        return [$months, $userCounts];

    }

    public function profile(Request $request)
    {
        return view('admin.profile.edit', get_defined_vars());
    }

    public function profileUpdate(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'password' => 'nullable|string|min:8|confirmed',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:20048',
        ]);

        $user = auth()->user();

        // Update basic profile information
        $user->name = $request->name;
        $user->phone = $request->phone;

        // Update password if provided
        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        // Handle avatar upload if provided
        if ($request->hasFile('avatar')) {
            $user->avatar = uploadFile($request->avatar);
        }


        $user->save();


        return back()->with('success', 'Profile Updated Successfully.');
    }

}
