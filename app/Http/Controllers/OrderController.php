<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\{VoucherAccount, Transaction, Order, OrderItem};

class OrderController extends Controller
{
    public function buy(Request $r)
    {
        $amount = (int) round(((float) $r->input('amount_eur', 25)) * 100);
        abort_if($amount <= 0, 422, 'Betrag ungültig');

        $account = null;
        $order = DB::transaction(function() use (&$account, $amount){
            $account = VoucherAccount::create([
                'public_code' => 'SRS-'.Str::upper(Str::random(4)).'-'.Str::upper(Str::random(4)),
                'qr_token'    => (string) Str::uuid(),
                'currency'    => 'EUR',
                'status'      => 'active',
                'balance_minor' => 0,
            ]);

            $order = Order::create([
                'type' => 'online',
                'gross_minor' => $amount,
                'payment_status' => 'paid',
                'payment_provider' => 'dummy',
                'meta' => [],
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'account_id' => $account->id,
                'kind' => 'ISSUE',
                'amount_minor' => $amount,
            ]);

            $newBalance = $amount;
            Transaction::create([
                'account_id' => $account->id,
                'type' => 'ISSUE',
                'amount_minor' => $amount,
                'balance_after_minor' => $newBalance,
                'ref' => 'order:'.$order->id,
            ]);
            $account->balance_minor = $newBalance;
            $account->save();

            return $order;
        });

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
        return redirect()->route('voucher.pdf', ['publicCode' => $account->public_code]);
    }
}
