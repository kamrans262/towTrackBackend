<?php

namespace App\Http\Controllers\Front;

use App\Models\Alert;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\AlertVerification;
use App\Http\Controllers\Controller;
use App\Services\AlertVerificationService;
use Illuminate\Validation\ValidationException;

class AlertVerificationController extends Controller
{
    public function verify(Request $request, AlertVerificationService $verificationService)
    {
        try {
            $data = $request->validate([
                'vote_type' => ['required', Rule::in(['upvote', 'downvote'])],
                'alert_id'  => ['required', 'integer'],
                'device_id' => ['nullable', 'string', 'max:100'],
            ]);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }
        $alert = Alert::find($request->alert_id);
        if (!$alert) {
            return back()->with('error', 'Alert not found.');
        }

        // Check if user already voted
        $existingVote = AlertVerification::where('alert_id', $alert->id)
            ->where('user_id', $request->user()->id)
            ->first();

        if ($existingVote) {
            return back()->with('warning', 'You have already voted on this alert.');
        }

        // Prevent self-verification
        if ($alert->user_id == $request->user()->id) {
            return back()->with('error', 'You cannot confirm your own alert.');
        }

        // Create or update vote
        $verification = AlertVerification::updateOrCreate(
            ['alert_id' => $alert->id, 'user_id' => $request->user()->id],
            [
                'vote_type' => $data['vote_type'],
                'device_id' => $data['device_id'] ?? null,
            ]
        );

        // Recalculate alert verification stats
        $result = $verificationService->recalculate($alert->fresh(), $request->user()->id);

        // Flash success message
        return back()->with('success', 'Your vote has been recorded successfully!')
            ->with([
                'alert_status' => $result['status'],
                'upvotes' => $result['upvotes'],
                'downvotes' => $result['downvotes'],
                'reward_action' => $result['reward_action'],
            ]);
    }
}
