<?php

namespace App\Http\Controllers\Front;

use App\Models\Reward;
use Illuminate\Http\Request;
use App\Models\PaymentMethod;
use App\Http\Controllers\Controller;

class PaymentController extends Controller
{
    public function getPayments(Request $request)
    {
        $userId = auth()->id();
        $cycle = getCurrentCycle();

        $payment = Reward::where('user_id', $userId)
            ->where('cycle', $cycle)
            ->first();

        $totalEarning = Reward::where('user_id', $userId)->sum('amount');

        // Rank within current cycle
        $rank = Reward::selectRaw('user_id, SUM(amount) as total')
            ->where('cycle', $cycle)
            ->groupBy('user_id')
            ->orderByDesc('total')
            ->pluck('user_id')
            ->search($userId);

        $rank = $rank !== false ? $rank + 1 : null;
        $cycleEarning = Reward::where('user_id', $userId)
            ->where('cycle', $cycle)
            ->sum('amount') ?? 0;        
        return view('front.dashboard.payments', [
            'payment'        => $payment,
            'rank'           => $rank,
            'totalEarning'   => $totalEarning,
            'cycleEarning'   => $cycleEarning,
            'cycle'          => $cycle,
        ]);
    }

    public function methods(Request $request)
    {
        $methods = PaymentMethod::select('id', 'code', 'name')->get();

        return view('front.dashboard.methods', compact('methods'));
    }


}
