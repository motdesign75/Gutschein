<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Login-Form anzeigen
     */
    public function showLogin()
    {
        // Passe den View-Namen an, falls dein Template anders heißt
        return view('auth.login');
    }

    /**
     * Login durchführen + Redirect nach Rolle
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Optional: kannst du per config('auth.defaults.guard') einen anderen Guard wählen
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => __('Diese Zugangsdaten sind nicht korrekt.')])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $user = $request->user();

        // Saubere Redirects nach Rolle
        switch ($user->role) {
            case 'admin':
                return redirect()->intended(route('admin.dashboard'));
            case 'merchant':
                return redirect()->intended(route('merchant.dashboard'));
            case 'customer':
                return redirect()->intended(route('customer.home'));
            default:
                // Fallback: Landing
                return redirect()->intended(route('landing'));
        }
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    }
}
