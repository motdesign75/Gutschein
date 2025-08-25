<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\{VoucherAccount, Transaction};

class TopUpController extends Controller
{
    public function topup(Request $r)
    {
        // --- Zahlungsart validieren ---
        $paymentMethod = request()->input('payment_method');
        if (!in_array($paymentMethod, ['cash','card','sepa','online'], true)) {
            $paymentMethod = 'cash';
        }

        // --- Payment erfassen (ISSUE/TOPUP)
        \App\Models\Payment::create([
            'outlet_id'      => session('current_outlet_id'),
            'user_id'        => auth()->id(),
            'transaction_id' => isset($tx) ? ($tx->id ?? null) : null, // falls $tx existiert
            'method'         => $paymentMethod,
            'amount_minor'   => (int) round(($amountMinor ?? 0)),      // erwarte $amountMinor in Cent
            'fee_minor'      => null,                                  // optional setzen, z.B. Kartenfee
            'reference'      => request()->input('payment_ref'),       // optional Terminal-Ref
            'meta'           => null,
        ]);

        // 1) Validierung (freundlich) – erlaubt auch Kommazahlen
        $data = $r->validate([
            'public_code' => ['required', 'string'],
            'amount_eur'  => ['required', 'string'], // wir parsen selber, um Komma zu erlauben
        ], [
            'public_code.required' => 'Bitte gib den Public Code ein (z. B. SRS-XXXX-XXXX).',
            'amount_eur.required'  => 'Bitte gib einen Betrag ein.',
        ]);

        // 2) Trimmen & Normalisieren (Komma -> Punkt)
        $publicCode = trim($data['public_code']);
        $amountStr  = str_replace([' ', ',', '€'], ['','.', ''], trim($data['amount_eur']));

        // Wenn jemand "10,50" eingibt, wird daraus "10.50"; "10" bleibt "10"
        if ($amountStr === '' || !is_numeric($amountStr)) {
            return back()->withErrors(['amount_eur' => 'Betrag ist ungültig.'])->withInput();
        }

        // 3) In Cent umrechnen
        $amount = (int) round(((float) $amountStr) * 100);
        if ($amount <= 0) {
            return back()->withErrors(['amount_eur' => 'Betrag muss größer als 0 sein.'])->withInput();
        }

        // 4) Konto finden
        $account = VoucherAccount::where('public_code', $publicCode)->first();
        if (!$account) {
            return back()->withErrors(['public_code' => 'Public Code wurde nicht gefunden.'])->withInput();
        }

        // 5) Buchung durchführen (TOPUP)
        DB::transaction(function () use ($account, $amount) {
            $balance    = (int) $account->tx()->sum('amount_minor');
            $newBalance = $balance + $amount;

            Transaction::create([
                'account_id'            => $account->id,
                'type'                  => 'TOPUP',
                'amount_minor'          => $amount,
                'balance_after_minor'   => $newBalance,
                'ref'                   => 'manual-topup',
            ]);

            $account->balance_minor = $newBalance;
            $account->save();
        });

        return back()->with('ok', 'Aufladung erfolgreich.');
    }
}
