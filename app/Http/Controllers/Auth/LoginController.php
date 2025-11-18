<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\ActivityLogger;



class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

public function login(Request $request)
{
    $credentials = $request->validate([
        'email'    => ['required', 'email'],
        'password' => ['required'],
    ]);

if (Auth::attempt($credentials, $request->boolean('remember'))) {
    $request->session()->regenerate();

    $user = Auth::user();

    // Audit: log login event
    ActivityLogger::log('auth.login', $user, [
        'email' => $user->email,
    ], $request);

    // Super admin goes to admin dashboard
    if ($user->hasRole('super-admin')) {
        return redirect()->intended(route('admin.dashboard'));
    }

    // All other authenticated users go to the portal
    return redirect()->intended(route('portal.dashboard'));
}
    return back()->withErrors([
        'email' => 'These credentials do not match our records.',
    ])->onlyInput('email');
}

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}

