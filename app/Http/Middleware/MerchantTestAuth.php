<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MerchantTestAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $password = env('MERCHANT_PASSWORD');

        if (!$password) {
            return response(
                'Merchant-Test-Auth ist nicht konfiguriert. Bitte MERCHANT_PASSWORD in .env setzen.',
                503
            );
        }

        $user = $request->getUser();
        $pass = $request->getPassword();

        if ($user === 'merchant' && hash_equals($password, (string)$pass)) {
            return $next($request);
        }

        return response('Unauthorized', 401)
            ->header('WWW-Authenticate', 'Basic realm="Merchant Area"');
    }
}
