<?php

namespace App\Http\Controllers\Outlet;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OutletDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user('outlet');

        // vorerst: nimm das erste Outlet aus der Pivot (Auswahl/Context folgt in Schritt 4)
        $outlet = $user->outlets()->select('outlets.*')->first();

        return view('outlet.dashboard', [
            'outletUser' => $user,
            'outlet'     => $outlet,
        ]);
    }
}
