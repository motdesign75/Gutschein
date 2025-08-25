<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // Nicht eingeloggt → zur Login-Seite
        if (!$user) {
            return redirect()->guest('/login');
        }

        // Hat passende Rolle → durchlassen
        if (!$roles || in_array($user->role, $roles, true)) {
            return $next($request);
        }

        // Falsche Rolle → sanft umleiten zum "Home" der tatsächlichen Rolle
        $target = match ($user->role) {
            'admin'    => route('admin.merchants.index'),
            'merchant' => route('merchant.dashboard'),
            default    => route('customer.home'),
        };

        return redirect($target)->with('ok', 'Du wurdest umgeleitet: Bereich nicht für deine Rolle.');
    }
}
