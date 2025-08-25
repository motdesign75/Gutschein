<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Merchant;
use App\Models\User;

class MerchantAdminController extends Controller
{
    public function index()
    {
        $merchants = Merchant::orderBy('id','desc')->paginate(25);
        return view('admin.merchants.index', compact('merchants'));
    }

    public function create()
    {
        return view('admin.merchants.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'             => ['required','string','max:255'],
            'iban'             => ['nullable','string','max:34'],
            'bic'              => ['nullable','string','max:11'],
            'settlement_cycle' => ['nullable','string','max:50'],
            'address.street'   => ['nullable','string','max:255'],
            'address.zip'      => ['nullable','string','max:20'],
            'address.city'     => ['nullable','string','max:255'],
            'address.country'  => ['nullable','string','max:2'],
            'active'           => ['nullable','boolean'],
        ]);

        $m = new Merchant();
        $m->name = $data['name'];
        $m->iban = $data['iban'] ?? null;
        $m->bic  = $data['bic'] ?? null;
        $m->settlement_cycle = $data['settlement_cycle'] ?? 'monthly';
        $addr = $data['address'] ?? [];
        $m->address = [
            'street'  => $addr['street']  ?? null,
            'zip'     => $addr['zip']     ?? null,
            'city'    => $addr['city']    ?? null,
            'country' => $addr['country'] ?? null,
        ];
        $m->active = (bool)($data['active'] ?? false);
        $m->save();

        return redirect()->route('admin.merchants.index')->with('status','Händler angelegt.');
    }

    public function edit(Merchant $merchant)
    {
        $merchant->load('users:id,name,email');
        return view('admin.merchants.edit', compact('merchant'));
    }

    public function update(Request $request, Merchant $merchant)
    {
        $validated = $request->validate([
            'name'             => ['required','string','max:255'],
            'iban'             => ['nullable','string','max:34'],
            'bic'              => ['nullable','string','max:11'],
            'settlement_cycle' => ['nullable','string','max:50'],
            'address.street'   => ['nullable','string','max:255'],
            'address.zip'      => ['nullable','string','max:20'],
            'address.city'     => ['nullable','string','max:255'],
            'address.country'  => ['nullable','string','max:2'],
            'active'           => ['nullable','boolean'],
        ]);

        $merchant->name = $validated['name'];
        $merchant->iban = $validated['iban'] ?? null;
        $merchant->bic  = $validated['bic'] ?? null;
        $merchant->settlement_cycle = $validated['settlement_cycle'] ?? 'monthly';

        $addr = $validated['address'] ?? [];
        $merchant->address = [
            'street'  => $addr['street']  ?? data_get($merchant->address,'street'),
            'zip'     => $addr['zip']     ?? data_get($merchant->address,'zip'),
            'city'    => $addr['city']    ?? data_get($merchant->address,'city'),
            'country' => $addr['country'] ?? data_get($merchant->address,'country'),
        ];

        $merchant->active = (bool)($validated['active'] ?? false);
        $merchant->save();

        return redirect()->route('admin.merchants.edit', $merchant)->with('status','Händler gespeichert.');
    }

    public function attachUser(Request $request, Merchant $merchant)
    {
        $data = $request->validate([
            'email'        => ['required','email'],
            'password'     => ['nullable','string','min:8','confirmed'],
            'pivot_role'   => ['nullable','string','max:50'],
        ]);

        $user = User::firstOrCreate(
            ['email' => $data['email']],
            ['name' => $data['email'], 'password' => Hash::make(Str::random(16)), 'role' => 'merchant']
        );

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
            if (\Schema::hasColumn('users','must_change_password')) $user->must_change_password = true;
            if (\Schema::hasColumn('users','password_set_at'))     $user->password_set_at = now();
        }

        if (($user->role ?? null) !== 'merchant') $user->role = 'merchant';
        $user->save();

        $merchant->users()->syncWithoutDetaching([$user->id => ['role' => $data['pivot_role'] ?? 'owner']]);

        return back()->with('status','Benutzer verknüpft.');
    }
}
