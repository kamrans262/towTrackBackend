<?php

namespace App\Http\Controllers\Front;

use Illuminate\Http\Request;
use App\Models\EmailSubscription;
use App\Http\Controllers\Controller;

class EmailSubscriptionController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|max:255|unique:email_subscriptions,email',
        ]);

        $subscription = EmailSubscription::create([
            'email' => $validated['email'],
            'is_active' => true,
        ]);

        return response()->json([
            'message' => 'Thank you for subscribing!',
            'data' => $subscription,
        ], 201);
    }

    public function unsubscribe(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|exists:email_subscriptions,email',
        ]);

        $subscription = EmailSubscription::where('email', $validated['email'])->first();
        $subscription->update(['is_active' => false]);

        return response()->json([
            'message' => 'You have been unsubscribed successfully.',
        ], 200);
    }
}
