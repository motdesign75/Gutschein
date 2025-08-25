<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ForcePasswordChange
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        // Wenn eingeloggt und Flag gesetzt: nur Passwort-Änderung & Logout erlauben.
        if ($user && ($user->must_change_password ?? false)) {
            if (! $request->routeIs('password.change.*') && ! $request->routeIs('logout')) {
                return redirect()->route('password.change.form')
                    ->with('warning', 'Bitte setze ein eigenes Passwort, um fortzufahren.');
            }
        }

        return $next($request);
    }
}
