<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // @role('admin') ... @endrole
        Blade::if('role', function (string ...$roles) {
            $u = auth()->user();
            if (!$u) return false;
            if (empty($roles)) return true;
            return in_array($u->role, $roles, true);
        });
    }
}
