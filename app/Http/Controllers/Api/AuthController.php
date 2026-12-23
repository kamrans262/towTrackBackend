<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserDevice;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Arr;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        try {
                $validated = $request->validate([
                    'name'             => 'required|string|max:255',
                    'email'            => 'required|email',
                    'password'         => 'required|string|min:8',
                    'confirm_password' => 'required|same:password',
                ]);
            } catch (ValidationException $e) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validation failed',
                    'errors'  => Arr::flatten($e->errors()), // ✅ sirf values array
                ], 422);
            }

        $email = strtolower($validated['email']);
        $existingUser = User::where('email', $email)->first();

        if ($existingUser && $existingUser->email_verified_at !== null) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => ['This email is already registered.'],
            ], 422);
        }

        $code = (string) random_int(100000, 999999);
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'token' => 'signup|' . $code,
                'created_at' => now(),
            ]
        );

        try {
            sendMail([
                'view' => 'emails.otp',
                'to' => $validated['email'],
                'subject' => 'Verify your TowTrackWhiz account',
                'data' => [
                    'name' => $validated['name'],
                    'code' => $code,
                    'purpose' => 'create your account',
                ],
            ]);
        } catch (\Throwable $e) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            \Log::error('Signup OTP email failed', ['exception' => $e]);
            return response()->json([
                'status' => false,
                'message' => 'Unable to send the verification code right now.',
            ], 500);
        }

        return response()->json([
            'status' => true,
            'otp_required' => true,
            'email' => $email,
            'message' => 'A verification code has been sent to your email.',
        ]);
    }

    public function login(Request $request)
    {
        try {
                $validated =   $request->validate([
                    'email'    => 'required|string', // can be email or phone
                    'password' => 'required',
                ]);
            } catch (ValidationException $e) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validation failed',
                    'errors'  => Arr::flatten($e->errors()), // ✅ sirf values array
                ], 422);
            }




        $user = User::where('email', $request->email)
                    ->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
             return response()->json([
                    'status' => false,
                    'message' => 'Validation failed',
                    'errors'  => 'Invalid credentials.', // ✅ sirf values array
                ], 422);
        }

        UserDevice::updateOrCreate([
            'user_id' => $user->id,
            'device_token' => $request->device_token,
        ]);

        $user->device_token = $request->device_token;
        $user->save();

        return response()->json([
            'token'   => $user->createToken('mobile')->plainTextToken,
            'user'    => $user,
        ]);
    }

    public function user(Request $request)
    {
        return response()->json($request->user());
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out']);
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        try {
                $request->validate([
                    'name' => 'required|string|max:255',
                    'email' => ['required','email','max:255', Rule::unique('users')->ignore($user->id)],
                    'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                    'password' => 'nullable|string|min:8',
                    'confirm_password' => 'required_with:password|same:password',
                ]);
            } catch (ValidationException $e) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validation failed',
                    'errors'  => Arr::flatten($e->errors()), // ✅ sirf values array
                ], 422);
            }

        // return $request->all();
        $user->name = $request->name;

        if ($request->hasFile('avatar')) {
            $user->avatar = uploadFile($request->avatar);
        }

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return response()->json([
            'status' => true,
            'message' => 'Profile updated successfully',
            'user' => $user,
        ]);
    }

    public function deleteProfile(Request $request)
    {
        $user = $request->user(); // Logged-in user (via Sanctum)
        // $user->tokens()->delete();
        $user->delete();

        return response()->json([
            'status' => true,
            'message' => 'Profile deleted successfully.',
        ]);
    }

    public function toggleNotification(Request $request)
    {
        $user = auth()->user();
        $user->is_notify = $request->is_notify;
        $user->save();

        return response()->json([
            'success' => true,
            'is_notify' => $user->is_notify,
            'message' => $user->is_notify ? 'Notifications enabled' : 'Notifications disabled',
        ]);
    }

    public function socialLogin(Request $request)
    {
          try {
                $validated = $request->validate([
                    'name'      => 'required|string|max:255',
                    'email'     => 'required|email',
                    'device_token'     => 'required',
                    'auth_type' => 'required|in:google,apple',
                ]);
            } catch (ValidationException $e) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validation failed',
                    'errors'  => Arr::flatten($e->errors()), // ✅ sirf values array
                ], 422);
            }

        try {
            $user = User::withTrashed()->where('email', $request->email)->first();

            if ($user && $user->trashed()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Validation failed',
                    'errors' => 'Your account has been suspended. Please contact support.',
                ], 442);
            }

            if (!$user) {
                // Create new user
                $user = User::create([
                    'name'              => $validated['name'],
                    'email'             => $validated['email'],
                    'email_verified_at' => now(),
                    'password'          => bcrypt(Str::random(16)),
                    'auth_type'         => $validated['auth_type'], // Add this column in migration
                ]);

                sendMail([
                    'view' => 'emails.welcome',
                    'to' => $user->email,
                    'subject' => 'Welcome to Our Platform!',
                    'data' => [
                        'email' => $user->email,
                        'name' => $user->name ?? 'User',
                    ]
                ]);
            } else {
                // Update auth_type if not set or changed
                if ($user->auth_type !== $validated['auth_type']) {
                    $user->auth_type = $validated['auth_type'];
                    $user->save();
                }
            }

            // Generate Sanctum token
            $token = $user->createToken('mobile-app-token')->plainTextToken;

            UserDevice::updateOrCreate([
                'user_id' => $user->id,
                'device_token' => $request->device_token,
            ]);

            $user->device_token = $request->device_token;
            $user->save();

            return response()->json([
                'status'  => true,
                'message' => 'Login successful',
                'token'   => $token,
                'user'    => $user,
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Login failed',
                'errors'   => Arr::flatten($e->errors()),
            ], 422);
        }
    }

    public function appleLogin(Request $request)
    {
        try {
            $validated = $request->validate([
                'userIdentifier' => 'required|string',
                'name'           => 'nullable|string|max:255',
                'email'          => 'nullable|email',
                'device_token'   => 'required|string',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation failed',
                'errors'  => Arr::flatten($e->errors()),
            ], 422);
        }

        try {
            // 1. Check user by Apple identifier
            $user = User::withTrashed()
                ->where('apple_identifier', $validated['userIdentifier'])
                ->first();

            if ($user && $user->trashed()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Your account has been suspended. Please contact support.',
                ], 442);
            }

            // 2. If no user found by Apple ID
            if (!$user) {
                // Apple might not send email after first login
                if (empty($validated['email'])) {
                    $validated['email'] = $validated['userIdentifier'] . '@appleid.apple.com';
                }

                // Check if email already exists
                $existingUser = User::withTrashed()->where('email', $validated['email'])->first();

                if ($existingUser && $existingUser->trashed()) {
                    return response()->json([
                        'status'  => false,
                        'message' => 'Your account has been suspended. Please contact support.',
                    ], 442);
                }

                if ($existingUser) {
                    // Attach Apple identifier to existing user
                    $existingUser->update([
                        'apple_identifier' => $validated['userIdentifier'],
                        'auth_type'        => 'apple',
                    ]);
                    $user = $existingUser;
                } else {
                    // Create a new user
                    $user = User::create([
                        'name'              => $validated['name'] ?? 'Apple User',
                        'email'             => $validated['email'],
                        'apple_identifier'  => $validated['userIdentifier'],
                        'email_verified_at' => now(),
                        'password'          => bcrypt(Str::random(16)),
                        'auth_type'         => 'apple',
                    ]);

                    sendMail([
                        'view' => 'emails.welcome',
                        'to' => $user->email,
                        'subject' => 'Welcome to Our Platform!',
                        'data' => [
                            'email' => $user->email,
                            'name' => $user->name ?? 'User',
                        ]
                    ]);
                }
            }
            else{
                $user->update([
                    'auth_type' => 'apple',
                ]);
            }

            // 3. Generate token (Passport or Sanctum depending on your setup)
            $token = $user->createToken('mobile-app-token')->plainTextToken;

            // 4. Save / update device token
            UserDevice::updateOrCreate(
                [
                    'user_id'      => $user->id,
                    'device_token' => $validated['device_token'],
                ]
            );

            $user->device_token = $validated['device_token'];
            $user->save();

            return response()->json([
                'status'  => true,
                'message' => 'Login successful',
                'token'   => $token,
                'user'    => $user,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Login failed',
                'errors'  => $e->getMessage(),
            ], 500);
        }
    }

    public function _appleLogin(Request $request)
    {
        try {
            $validated = $request->validate([
                'userIdentifier' => 'required|string',
                'name'           => 'nullable|string|max:255',
                'email'          => 'nullable|email',
                'device_token'   => 'required|string',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation failed',
                'errors'  => Arr::flatten($e->errors()),
            ], 422);
        }

        try {
            // 1. Check user by Apple identifier
            $user = User::withTrashed()->where('apple_identifier', $validated['userIdentifier'])->first();

            if ($user && $user->trashed()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Your account has been suspended. Please contact support.',
                ], 442);
            }

            if (!$user) {
                // 2. If no user found, create new one (first time login)
                if (empty($validated['email'])) {
                    // Apple might not send email after first login
                    // Generate dummy unique email to keep record
                    $validated['email'] = $validated['userIdentifier'] . '@appleid.apple.com';
                }

                $user = User::create([
                    'name'              => $validated['name'] ?? 'Apple User',
                    'email'             => $validated['email'],
                    'apple_identifier'  => $validated['userIdentifier'], // ✅ Save identifier in DB
                    'email_verified_at' => now(),
                    'password'          => bcrypt(Str::random(16)),
                    'auth_type'         => 'apple',
                ]);
            }

            // 3. Generate token
            $token = $user->createToken('mobile-app-token')->plainTextToken;

            // 4. Save / update device token
            UserDevice::updateOrCreate(
                [
                    'user_id'      => $user->id,
                    'device_token' => $validated['device_token'],
                ]
            );

            $user->device_token = $validated['device_token'];
            $user->save();

            return response()->json([
                'status'  => true,
                'message' => 'Login successful',
                'token'   => $token,
                'user'    => $user,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Login failed',
                'errors'  => $e->getMessage(),
            ], 500);
        }
    }



    public function _googleLogin(Request $request)
    {
        $request->validate([
            'access_token' => 'required|string',
        ]);

        try {
            // Google user info using token
            $googleUser = Socialite::driver('google')
                ->stateless()
                ->userFromToken($request->access_token);

            // Check if user already exists
            $user = User::where('email', $googleUser->getEmail())->first();

            if (!$user) {
                // Create new user
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'email_verified_at' => now(),
                    'password' => bcrypt(Str::random(16)), // random password
                    'google_id' => $googleUser->getId(),
                ]);
            } else {
                // Update google_id if not set
                if (!$user->google_id) {
                    $user->google_id = $googleUser->getId();
                    $user->save();
                }
            }

            // Generate Sanctum token
            $token = $user->createToken('mobile-app-token')->plainTextToken;

            return response()->json([
                'status' => true,
                'message' => 'Login successful',
                'token' => $token,
                'user' => $user,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid Google token',
                'error' => $e->getMessage(),
            ], 401);
        }
    }

    public function sendResetCode(Request $request)
    {
        try {
            $validated = $request->validate([
                'email' => 'required|email',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => Arr::flatten($e->errors()),
            ], 422);
        }

        $email = strtolower($validated['email']);
        $user = User::where('email', $email)->first();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'No account was found with this email address.',
            ], 422);
        }

        $code = (string) random_int(100000, 999999);
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'token' => 'reset|' . $code,
                'created_at' => now(),
            ]
        );

        try {
            sendMail([
                'view' => 'emails.otp',
                'to' => $email,
                'subject' => 'Your TowTrackWhiz password reset code',
                'data' => [
                    'name' => $user->name,
                    'code' => $code,
                    'purpose' => 'reset your password',
                ],
            ]);
        } catch (\Throwable $e) {
            \Log::error('Password reset OTP email failed', ['exception' => $e]);
            return response()->json([
                'status' => false,
                'message' => 'Unable to send the verification code right now.',
            ], 500);
        }

        return response()->json([
            'status' => true,
            'email' => $email,
            'message' => 'A verification code has been sent to your email.',
        ]);
    }

    public function verifyCode(Request $request)
    {
        try {
            $validated = $request->validate([
                'email' => 'required|email',
                'code' => 'required|digits:6',
                'purpose' => 'required|in:signup,reset',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => Arr::flatten($e->errors()),
            ], 422);
        }

        $email = strtolower($validated['email']);
        $entry = DB::table('password_reset_tokens')->where('email', $email)->first();
        $expectedToken = $validated['purpose'] . '|' . $validated['code'];

        if (!$entry || $entry->token !== $expectedToken || Carbon::parse($entry->created_at)->lt(now()->subMinutes(10))) {
            return response()->json([
                'status' => false,
                'message' => 'The verification code is invalid or expired.',
            ], 422);
        }

        if ($validated['purpose'] === 'reset') {
            return response()->json([
                'status' => true,
                'email' => $email,
                'message' => 'Code verified successfully.',
            ]);
        }

        try {
            $signup = $request->validate([
                'name' => 'required|string|max:255',
                'password' => 'required|string|min:8',
                'confirm_password' => 'required|same:password',
                'device_token' => 'nullable|string',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => Arr::flatten($e->errors()),
            ], 422);
        }

        $existingUser = User::where('email', $email)->first();
        if ($existingUser && $existingUser->email_verified_at !== null) {
            return response()->json([
                'status' => false,
                'message' => 'This email is already registered.',
            ], 422);
        }

        if ($existingUser) {
            $existingUser->name = $signup['name'];
            $existingUser->password = Hash::make($signup['password']);
            $existingUser->email_verified_at = now();
            $existingUser->device_token = $signup['device_token'] ?? null;
            $existingUser->save();
            $user = $existingUser;
        } else {
            $user = User::create([
                'name' => $signup['name'],
                'email' => $email,
                'role' => 'user',
                'password' => Hash::make($signup['password']),
                'email_verified_at' => now(),
                'device_token' => $signup['device_token'] ?? null,
            ]);
        }

        if (!empty($signup['device_token'])) {
            UserDevice::updateOrCreate([
                'user_id' => $user->id,
                'device_token' => $signup['device_token'],
            ]);
        }

        DB::table('password_reset_tokens')->where('email', $email)->delete();

        try {
            sendMail([
                'view' => 'emails.welcome',
                'to' => $email,
                'subject' => 'Welcome to TowTrackWhiz!',
                'data' => [
                    'email' => $email,
                    'name' => $user->name,
                ],
            ]);
        } catch (\Throwable $e) {
            \Log::warning('Welcome email failed after signup', ['exception' => $e]);
        }

        return response()->json([
            'status' => true,
            'token' => $user->createToken('mobile')->plainTextToken,
            'user' => $user,
            'message' => 'Account created successfully.',
        ]);
    }

    public function resetPassword(Request $request)
    {
        try {
            $validated = $request->validate([
                'email' => 'required|email',
                'code' => 'required|digits:6',
                'password' => 'required|string|min:8',
                'confirm_password' => 'required|same:password',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => Arr::flatten($e->errors()),
            ], 422);
        }

        $email = strtolower($validated['email']);
        $entry = DB::table('password_reset_tokens')->where('email', $email)->first();
        $expectedToken = 'reset|' . $validated['code'];

        if (!$entry || $entry->token !== $expectedToken || Carbon::parse($entry->created_at)->lt(now()->subMinutes(10))) {
            return response()->json([
                'status' => false,
                'message' => 'The verification code is invalid or expired.',
            ], 422);
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'No account was found with this email address.',
            ], 422);
        }

        $user->password = Hash::make($validated['password']);
        $user->save();
        DB::table('password_reset_tokens')->where('email', $email)->delete();

        return response()->json([
            'status' => true,
            'message' => 'Password reset successfully. You can now sign in.',
        ]);
    }

}
