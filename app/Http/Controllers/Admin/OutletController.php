<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Outlet;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OutletController extends Controller
{
    public function index()
    {
        $outlets = Outlet::orderBy('name')->paginate(20);
        return view('admin.outlets.index', compact('outlets'));
    }

    public function create()
    {
        $outlet = new Outlet();
        return view('admin.outlets.create', compact('outlet'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code'    => ['required','alpha_dash','max:50','unique:outlets,code'],
            'name'    => ['required','string','max:255'],
            'address.street'  => ['nullable','string','max:255'],
            'address.zip'     => ['nullable','string','max:20'],
            'address.city'    => ['nullable','string','max:255'],
            'address.country' => ['nullable','string','max:2'],
            'active'  => ['nullable','boolean'],
        ]);

        $outlet = Outlet::create([
            'code'    => $data['code'],
            'name'    => $data['name'],
            'address' => $data['address'] ?? [],
            'active'  => (bool)($data['active'] ?? false),
        ]);

        return redirect()->route('admin.outlets.edit', $outlet)
            ->with('status', 'Ausgabestelle angelegt.');
    }

    
    public function show(\App\Models\Outlet $outlet)
    {
        return redirect()->route('admin.outlets.edit', $outlet);
    }
public function edit(Outlet $outlet)
    {
        return view('admin.outlets.edit', compact('outlet'));
    }

    public function update(Request $request, Outlet $outlet)
    {
        $data = $request->validate([
            'code'    => ['required','alpha_dash','max:50', Rule::unique('outlets','code')->ignore($outlet->id)],
            'name'    => ['required','string','max:255'],
            'address.street'  => ['nullable','string','max:255'],
            'address.zip'     => ['nullable','string','max:20'],
            'address.city'    => ['nullable','string','max:255'],
            'address.country' => ['nullable','string','max:2'],
            'active'  => ['nullable','boolean'],
        ]);

        $outlet->code    = $data['code'];
        $outlet->name    = $data['name'];
        $outlet->address = $data['address'] ?? [];
        $outlet->active  = (bool)($data['active'] ?? false);
        $outlet->save();

        return back()->with('status', 'Ausgabestelle gespeichert.');
    }

    public function destroy(Outlet $outlet)
    {
        $outlet->delete();
        return redirect()->route('admin.outlets.index')->with('status', 'Ausgabestelle gelöscht.');
    }
}
