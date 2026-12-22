<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Alert;
use App\Models\AlertVerification;
use App\Services\AlertVerificationService;
use Illuminate\Validation\Rule;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;

class AlertVerificationController extends Controller
{
    public function verify(Request $request,AlertVerificationService $verificationService)
    {

        try {
                $data =  $request->validate([
                    'vote_type' => ['required', Rule::in(['upvote','downvote'])],
                    'alert_id' => ['required'],
                    'device_id' => ['nullable','string','max:100'],
                ]);
            } catch (ValidationException $e) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validation failed',
                    'errors'  => Arr::flatten($e->errors()), // ✅ sirf values array
                ], 422);
            }


        $alert = Alert::where('id',$request->alert_id)->first();
        if(!$alert)
        {
            return response()->json([
                'status' => 'error',
                'errors' => 'Alert Do not find',
            ], 422);
        }

        $v = AlertVerification::where('alert_id',$alert->id)->where('user_id',$request->user()->id)->first();
        if($v)
        {
            return response()->json([
                'status' => 'warning',
                'errors' => 'You have already voted on this alert.',
            ], 422);
        }

        // Self-confirmation not allowed
        if ($alert->user_id == $request->user()->id) {
            return response()->json([
                'status' => 'error',
                'errors' => 'You cannot confirm your own alert.'
            ], 422);
        }

        // Create or update the vote (unique by alert_id + user_id)
        $verification = AlertVerification::updateOrCreate(
            ['alert_id' => $alert->id, 'user_id' => $request->user()->id],
            ['vote_type' => $data['vote_type'], 'device_id' => $data['device_id'] ?? null]
        );

        // (Optional) If you also want to block duplicate by device_id, enforce it in validation/query.

        // Recalculate verification + rewards
        $result = $verificationService->recalculate($alert->fresh(),$request->user()->id);

        return response()->json([
            'status' => 'success',
            'message' => 'Vote recorded.',
            'verification' => $verification,
            'alert_status' => $result['status'],
            'upvotes' => $result['upvotes'],
            'downvotes' => $result['downvotes'],
            'reward_action' => $result['reward_action'], // e.g., "verified_full_0_50" or "verified_topup_0_40" or null
        ]);
    }



}
