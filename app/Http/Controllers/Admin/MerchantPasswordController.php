<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MerchantPasswordController extends Controller
{
    public function set(Request $request, Merchant $merchant, User $user)
    {
        // prüfen, ob User Händler ist und via Pivot mit Merchant verknüpft
        if ($user->role !== 'merchant' || ! $merchant->users()->where('users.id', $user->id)->exists()) {
            return back()->withErrors(['password' => 'Benutzer ist kein verknüpfter Händler.']);
        }

        $data = $request->validate([
            'password' => ['required','string','min:8','confirmed'],
        ]);

        $user->password = Hash::make($data['password']);

        if (\Schema::hasColumn('users','must_change_password')) {
            $user->must_change_password = true;
        }
        if (\Schema::hasColumn('users','password_set_at')) {
            $user->password_set_at = now();
        }

        $user->save();

        return back()->with('status', 'Passwort gesetzt. Der Händler muss es beim nächsten Login ändern.');
    }
}
