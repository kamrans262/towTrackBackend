<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PayoutRequest;
use App\Models\PaymentMethod;
use App\Models\Reward;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PayoutController extends Controller
{
     // User ki sari payout requests
    public function index(Request $request)
    {
        $payouts = PayoutRequest::where('user_id', $request->user()->id)->latest()->get();
        return response()->json($payouts);
    }

    // New payout request create
    public function store(Request $request)
    {
        // payout_method_id se method fetch karo
        $method = PaymentMethod::findOrFail($request->payout_method_id);

        $validated = $request->validate($this->rules($method->code));

        $validated['user_id'] = $request->user()->id; // logged-in user
        $validated['payout_method'] = $method->code; // store code for reference
        $validated['payout_details'] = $method->code; // store code for reference

        $payout = PayoutRequest::create($validated);

        $user = $request->user();
        $amount = -$request->amount;
        $cycle = getCurrentCycle();
        $reward = Reward::create([
            'user_id' => $user->id,
            'cycle'   => $cycle,
            'type' => 'pending',
            'amount' =>$amount,
            'payout_id' =>$payout->id,
        ]);

        return response()->json([
            'message' => 'Payout request submitted successfully',
            'data' => $payout
        ], 201);
    }

    private function rules($methodCode)
    {
        $rules = [
            'amount' => ['required', 'numeric', 'min:1'],
            'payout_method_id' => ['required', 'exists:payment_methods,id'],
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
