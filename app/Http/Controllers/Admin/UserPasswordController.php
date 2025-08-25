<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserPasswordController extends Controller
{
    // Passwort per User-ID setzen
    public function setById(Request $request, User $user)
    {
        if (($user->role ?? null) !== 'merchant') {
            return back()->withErrors(['password' => 'Nur Händler-Benutzer dürfen hier ein Passwort erhalten.']);
        }

        $data = $request->validate([
            'password' => ['required','string','min:8','confirmed'],
        ]);

        $this->applyPassword($user, $data['password']);

        return back()->with('status', "Passwort für {$user->email} gesetzt.");
    }

    // Passwort per E-Mail setzen
    public function setByEmail(Request $request)
    {
        $data = $request->validate([
            'email'    => ['required','email'],
            'password' => ['required','string','min:8','confirmed'],
        ]);

        $user = User::where('email', $data['email'])->first();
        if (! $user) {
            return back()->withErrors(['email' => 'Kein Benutzer mit dieser E-Mail gefunden.']);
        }
        if (($user->role ?? null) !== 'merchant') {
            return back()->withErrors(['email' => 'Dieser Benutzer ist kein Händler.']);
        }

        $this->applyPassword($user, $data['password']);

        return back()->with('status', "Passwort für {$user->email} gesetzt.");
    }

    protected function applyPassword(User $user, string $plain)
    {
        $user->password = Hash::make($plain);
        if (\Schema::hasColumn('users','must_change_password')) {
            $user->must_change_password = true;
        }
        if (\Schema::hasColumn('users','password_set_at')) {
            $user->password_set_at = now();
        }
        $user->save();
    }
}
