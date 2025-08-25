<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VoucherAccount;

class VoucherController extends Controller
{
    public function showPublic(string $code)
    {
        $account = VoucherAccount::where('public_code', $code)
            ->orWhere('qr_token', $code)
            ->firstOrFail();

        return view('public.voucher', [
            'account' => $account,
            'balance_minor' => (int) $account->tx()->sum('amount_minor'),
        ]);
    }
}
