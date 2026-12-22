<?php

namespace App\Http\Controllers;


use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class GooglePlayWebhookController extends Controller
{
    public function handleAccountDeletion(Request $request)
    {
        // Log the incoming payload for debugging
        Log::info('Google Play Account Deletion Request:', $request->all());

        // Validate the incoming data
        $request->validate([
            'user_id' => 'required_without:email',
            'email' => 'nullable|email',
        ]);

        // Find the user by ID or email
        $user = User::where('id', $request->user_id)
            ->orWhere('email', $request->email)
            ->first();

        if (!$user) {
            Log::warning('Account deletion request for non-existent user', ['email' => $request->email]);
            return response()->json(['message' => 'User not found'], 404);
        }

        // Example: delete or anonymize the account
        $user->delete(); // or soft delete if you use SoftDeletes

        Log::info('User deleted successfully', ['user_id' => $user->id]);

        return response()->json(['message' => 'Account deleted successfully'], 200);
    }
}
