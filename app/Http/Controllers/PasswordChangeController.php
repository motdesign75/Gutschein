<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class PasswordChangeController extends Controller
{
    public function show()
    {
        return view('auth.password-change');
    }

    public function update(Request $request)
    {
        $user = $request->user();

        // Validierung: E-Mail immer prüfen, Passwort nur wenn ausgefüllt
        $validated = $request->validate([
            'email'             => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'current_password'  => ['required', 'string'],
            'password'          => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        // Aktuelles Passwort prüfen
        if (! Hash::check($validated['current_password'], $user->password)) {
            return back()
                ->withErrors(['current_password' => 'Aktuelles Passwort ist falsch.'])
                ->withInput($request->except('current_password', 'password', 'password_confirmation'));
        }

        $changed = false;

        // E-Mail ändern, wenn sie sich unterscheidet
        if ($validated['email'] !== $user->email) {
            $user->email = $validated['email'];
            $changed = true;
        }

        // Passwort nur ändern, wenn ein neues angegeben wurde
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
            // Falls vorhanden, hilfreiche Felder setzen
            if (property_exists($user, 'must_change_password') || array_key_exists('must_change_password', $user->getAttributes())) {
                $user->must_change_password = false;
            }
            if (array_key_exists('password_set_at', $user->getAttributes())) {
                $user->password_set_at = now();
            }
            $changed = true;
        }

        if ($changed) {
            // Remember-Me-Tokens invalidieren & Session frisch halten
            $user->remember_token = Str::random(60);
            $user->save();
            Auth::login($user);
        }

        return back()->with('status', 'Zugangsdaten wurden aktualisiert.');
    }
}
