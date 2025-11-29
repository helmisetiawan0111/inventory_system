<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (auth()->attempt($credentials, $request->remember)) {
            $request->session()->regenerate();

            // Log aktivitas login
            ActivityLog::log(
                auth()->id(),
                'login',
                'User',
                auth()->id(),
                'User ' . auth()->user()->name . ' berhasil login'
            );

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        // Log aktivitas logout sebelum logout
        if (auth()->check()) {
            ActivityLog::log(
                auth()->id(),
                'logout',
                'User',
                auth()->id(),
                'User ' . auth()->user()->name . ' logout'
            );
        }

        auth()->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
