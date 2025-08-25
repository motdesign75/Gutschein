<?php

namespace App\Http\Controllers\Outlet;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OutletAuthController extends Controller
{
    public function showLogin()
    {
        return view('outlet.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required','email'],
            'password' => ['required'],
        ]);

        if (Auth::guard('outlet')->attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::guard('outlet')->user();

            // ohne Outlet-Zuweisung kein Zugriff
            if ($user->outlets()->count() === 0) {
                Auth::guard('outlet')->logout();
                return back()->withErrors(['email' => 'Diesem Benutzer ist keine Ausgabestelle zugeordnet.']);
            }

            $request->session()->regenerate();
            return redirect()->intended(route('outlet.dashboard'));
        }

        return back()->withErrors(['email' => 'Ungültige Zugangsdaten.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::guard('outlet')->logout();
        $request->session()->forget('outlet_id');
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('outlet.login')->with('status','Abgemeldet.');
    }
}
