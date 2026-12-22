<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('front.auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        if(Auth::User()->status == 'active')
        {
            return redirect()->route('dashboard');
        }
        if(Auth::User()->status == 'pending')
        {
            Auth::guard('web')->logout();
            return redirect()->route('index')->with('error', 'Sorry! You are not an active user.');
        }
        if(Auth::User()->status == 'inactive')
        {
            Auth::guard('web')->logout();
            return redirect()->route('index')->with('error',  'Sorry! You are not an active user.');
        }

        Auth::guard('web')->logout();
        return redirect()->route('index');
    }
    /**
     * Handle an incoming authentication request.
     */
    public function dashboard()
    {
        $user = Auth::user(); // Get the authenticated user
        if ($user->role == 'admin') 
        {
            return redirect()->route('admin.dashboard'); // Redirect to admin route
        }
        if ($user->role == 'user') 
        {
            return redirect()->route('index'); // Redirect to admin route
        } 
        
        return redirect()->route('index'); // Default fallback route
    }
    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('logout'); 
    }
}
