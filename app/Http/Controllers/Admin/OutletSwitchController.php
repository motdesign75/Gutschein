<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Outlet;
use Illuminate\Http\Request;

class OutletSwitchController extends Controller
{
    public function switch(Request $request)
    {
        $data = $request->validate([
            'outlet_id' => ['required','integer','exists:outlets,id'],
        ]);

        $outlet = Outlet::findOrFail($data['outlet_id']);

        // Admin muss der Ausgabestelle zugeordnet sein
        if (! $request->user()->outlets()->where('outlet_id', $outlet->id)->exists()) {
            return back()->withErrors(['outlet_id' => 'Keine Berechtigung für diese Ausgabestelle.']);
        }

        session(['current_outlet_id' => $outlet->id]);
        return back()->with('status', 'Ausgabestelle gewechselt zu: '.$outlet->name);
    }
}
