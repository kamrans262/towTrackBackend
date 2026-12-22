<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\Auth\Events\Registered;
use Illuminate\Validation\ValidationException;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
          try {
        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'email'            => 'nullable|email|unique:users,email',
            'password'         => 'required|string|min:8',
            'confirm_password' => 'required|same:password',
        ]);
    } catch (ValidationException $e) {
        return back()
            ->withErrors($e->errors())
            ->withInput()
            ->with('error', 'Validation failed. Please check the form and try again.');
    }

    // ✅ Create the user
    $user = User::create([
        'name'     => $request->name,
        'email'    => $request->email,
        'role'     => 'user',
        'password' => Hash::make($request->password),
    ]);

    // ✅ Send Welcome Email (optional)
    if (!empty($request->email)) {
        sendMail([
            'view' => 'emails.welcome',
            'to' => $request->email,
            'subject' => 'Welcome to Our Platform!',
            'data' => [
                'email' => $request->email,
                'name' => $request->name,
            ]
        ]);
    }

    // ✅ Auto-login after registration
    Auth::login($user);

    // ✅ Redirect with success message
    return redirect()
        ->route('dashboard')
        ->with('success', 'Account created successfully! Welcome aboard, ' . $user->name . '.');
    }
}
