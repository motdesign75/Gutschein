<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\VoucherAccount;
use App\Models\Merchant;
use Illuminate\View\View;

class MerchantReceiptController extends Controller
{
    public function show(Transaction $transaction): View
    {
        // Sicherheits-Check: Nur REDEEM-Quittungen im Händlerkontext
        abort_unless($transaction->type === 'REDEEM', 404);

        $account = VoucherAccount::findOrFail($transaction->account_id);
        $merchant = $transaction->merchant_id ? Merchant::find($transaction->merchant_id) : null;

        $data = [
            'tx'       => $transaction,
            'voucher'  => $account,
            'merchant' => $merchant,
            'amount_eur' => number_format(abs($transaction->amount_minor)/100, 2, ',', '.'),
            'balance_eur' => number_format($transaction->balance_after_minor/100, 2, ',', '.'),
        ];

        return view('merchant/receipt', $data);
    }
}
