<?php

namespace App\Http\Controllers\Front;

use App\Models\Reward;
use Illuminate\Http\Request;
use App\Models\PaymentMethod;
use App\Models\PayoutRequest;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;

class PayoutController extends Controller
{
    // Show all user payout requests
    public function index(Request $request)
    {
        $payouts = PayoutRequest::where('user_id', $request->user()->id)
            ->latest()
            ->get();

        $methods = PaymentMethod::all();

        return view('front.payouts.index', compact('payouts', 'methods'));
    }

    // Handle payout form submission
    public function store(Request $request)
    {
        $method = PaymentMethod::findOrFail($request->method_id);
        $validated = $request->validate($this->rules($method->code));

        $user = $request->user();
        $cycle = getCurrentCycle();

        // Find current reward for this user and cycle
        $reward = Reward::where('user_id', $user->id)
            ->where('cycle', $cycle)
            ->first();

        // Check if user has enough reward balance
        if (!$reward || $reward->amount < $request->amount || $reward->amount < 10) {
            return back()->withErrors([
                'amount' => 'Insufficient reward balance for this payout request.',
            ]);
        }

        // Prepare payout details
        $validated['user_id'] = $user->id;
        $validated['payout_method'] = $method->code;
        $validated['payout_details'] = json_encode($request->only(array_keys($validated)));

        // Create payout request
        $payout = PayoutRequest::create($validated);

        // Deduct payout amount from user's reward
        $reward->amount -= $request->amount;
        $reward->type = 'pending';
        $reward->payout_id = $payout->id;
        $reward->save();

        return redirect()
            ->route('payouts.index')
            ->with('success', 'Payout request submitted successfully!');
    }


    private function rules($methodCode)
    {
        $rules = [
            'amount' => ['required', 'numeric', 'min:1'],
            'method_id' => ['required', 'exists:payment_methods,id'],
            'notes' => ['nullable', 'string'],
        ];

        if ($methodCode === 'paypal') {
            $rules['paypal_email'] = ['required', 'email'];
        }

        if ($methodCode === 'payoneer') {
            $rules['payoneer_email'] = ['required', 'email'];
            $rules['payoneer_customer_id'] = ['nullable', 'string'];
        }

        if ($methodCode === 'bank') {
            $rules['account_holder'] = ['required', 'string'];
            $rules['bank_name'] = ['required', 'string'];
            $rules['account_number'] = ['nullable', 'string'];
            $rules['routing_number'] = ['required', 'string'];
            $rules['account_type'] = ['nullable', Rule::in(['checking', 'savings'])];
        }

        if (in_array($methodCode, ['zelle', 'cashapp'])) {
            $rules['payout_handle'] = ['required', 'string'];
        }

        return $rules;
    }
}
