<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $role  Erwartete Rolle (z. B. "admin", "merchant", "customer")
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        // Wenn nicht eingeloggt → zurück zur Login-Seite
        if (! $user) {
            return redirect()->route('login');
        }

        // Wenn Rolle nicht passt → 403 Forbidden
        if (($user->role ?? null) !== $role) {
            logger()->warning('Role denied', [
                'expected' => $role,
                'actual'   => $user->role ?? 'none',
                'user_id'  => $user->id ?? null,
            ]);

            abort(403, 'Bereich nicht für deine Rolle.');
        }

        return $next($request);
    }
}
