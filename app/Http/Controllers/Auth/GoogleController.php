<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    // Redirect to Google
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    // Handle callback from Google
    public function handleGoogleCallback()
    {
        try {
            Log::info('Google callback started.');

            $googleUser = Socialite::driver('google')->user();
            Log::info('Google user fetched.', [
                'id' => $googleUser->getId(),
                'email' => $googleUser->getEmail(),
                'name' => $googleUser->getName(),
            ]);
            User::unguard();
            $user = User::updateOrCreate(
                ['email' => $googleUser->getEmail()],
                [
                    'name' => $googleUser->getName(),
                    'avatar' => $googleUser->getAvatar(),
                    'google_id' => $googleUser->getId(),
                    'password' => bcrypt(str()->random(16)),
                    'email_verified_at' => now(),
                    'auth_type' => 'google',
                ]
            );

            Log::info('User created or updated.', [
                'user_id' => $user->id,
                'email' => $user->email,
            ]);

            Auth::login($user);
            Log::info('User logged in.', ['user_id' => $user->id]);

            return redirect()->route('index')->with('success', 'Logged in successfully!');
        } catch (\Exception $e) {
            Log::error('Google login failed.', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()->route('login')->with('error', 'Something went wrong: '.$e->getMessage());
        }
    }
}
