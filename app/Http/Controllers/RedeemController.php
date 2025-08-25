<?php

namespace App\Http\Controllers;

use App\Http\Requests\RedeemRequest;
use App\Models\Transaction;
use App\Models\VoucherAccount;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;

class RedeemController extends Controller
{
    public function redeem(RedeemRequest $r): RedirectResponse
    {
        $user = $r->user();

        // Korrekt: 1:1 Beziehung (belongsTo) statt merchants()
        $merchant = $user?->merchant;
        abort_unless($merchant, 403, 'Kein Händlerkonto verknüpft.');
        $merchantId = (int) $merchant->id;

        $needle = trim($r->validated('token_or_code'));
        $amountMinor = (int) round((float) $r->validated('amount_eur') * 100);
        $idem = $r->validated('idem'); // optionaler Idempotency-Key

        // Gutschein suchen
        $account = VoucherAccount::where('public_code', $needle)
            ->orWhere('qr_token', $needle)
            ->first();

        if (!$account) {
            return back()->withErrors(['Gutschein wurde nicht gefunden.'])->withInput();
        }
        if ($account->status !== 'active') {
            return back()->withErrors(['Gutschein ist nicht aktiv (Status: ' . $account->status . ').'])->withInput();
        }

        try {
            $tx = DB::transaction(function () use ($account, $merchantId, $amountMinor, $user, $idem) {
                // Idempotenz (optional): Falls ein gleicher Einlöseversuch schon gebucht wurde
                if ($idem) {
                    $dup = Transaction::where('account_id', $account->id)
                        ->where('merchant_id', $merchantId)
                        ->where('type', 'REDEEM')
                        ->where('idempotency_key', $idem)
                        ->first();
                    if ($dup) {
                        return $dup; // bereits verbucht → Quittung zeigen
                    }
                }

                // Konto für Einlösung sperren
                $locked = VoucherAccount::where('id', $account->id)->lockForUpdate()->first();

                // Saldo sicher anhand aller Buchungen bestimmen
                $currentBalance = (int) Transaction::where('account_id', $locked->id)->sum('amount_minor');

                if ($amountMinor > $currentBalance) {
                    abort(422, 'Betrag übersteigt den verfügbaren Saldo.');
                }

                $newBalance = $currentBalance - $amountMinor;

                $tx = Transaction::create([
                    'account_id'          => $locked->id,
                    'merchant_id'         => $merchantId,
                    'type'                => 'REDEEM',
                    'amount_minor'        => -1 * $amountMinor,
                    'balance_after_minor' => $newBalance,
                    'idempotency_key'     => $idem,
                    'created_by'          => $user?->id,
                ]);

                // Schnell-Saldo auf Account spiegeln (Quelle bleibt Transaktionssumme)
                $locked->balance_minor = $newBalance;
                $locked->save();

                return $tx;
            });
        } catch (\Throwable $e) {
            return back()->withErrors([$e->getMessage()])->withInput();
        }

        // → Quittungsseite
        return redirect()->route('merchant.redeem.receipt', ['transaction' => $tx->id]);
    }
}
