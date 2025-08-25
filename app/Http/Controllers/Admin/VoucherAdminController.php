<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\VoucherAccount;
use App\Models\Transaction;

class VoucherAdminController extends Controller
{
    public function index()
    {
        $vouchers = VoucherAccount::orderByDesc('id')->paginate(20);
        return view('admin.vouchers.index', compact('vouchers'));
    }

    public function create()
    {
        return view('admin.vouchers.create');
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'amount_eur' => ['required','numeric','min:0.01','max:10000'],
            'status'     => ['nullable','in:active,blocked'],
            'note'       => ['nullable','string','max:190'],
        ]);

        $amount = (int) round(((float)$data['amount_eur']) * 100);
        $status = $data['status'] ?? 'active';

        $voucher = DB::transaction(function() use ($amount, $status, $data) {
            // Eindeutige Codes erzeugen
            do {
                $public = VoucherAccount::generatePublicCode();
            } while (VoucherAccount::where('public_code', $public)->exists());

            do {
                $token = VoucherAccount::generateQrToken();
            } while (VoucherAccount::where('qr_token', $token)->exists());

            $account = VoucherAccount::create([
                'public_code'   => $public,
                'qr_token'      => $token,
                'status'        => $status,
                'balance_minor' => 0,
                'meta'          => ['note' => $data['note'] ?? null],
            ]);

            // Startbuchung: ISSUE (positiv)
            $newBalance = $amount;
            Transaction::create([
                'account_id'          => $account->id,
                'merchant_id'         => null,
                'type'                => 'ISSUE',
                'amount_minor'        => $amount,
                'balance_after_minor' => $newBalance,
                'idempotency_key'     => null,
                'created_by'          => auth()->id(),
            ]);

            $account->balance_minor = $newBalance;
            $account->save();

            return $account;
        });

        return redirect()
            ->route('admin.vouchers.index')
            ->with('ok', 'Gutschein erstellt: '.$voucher->public_code);
    }

    // ========= Neu: Sperren =========
    public function block(VoucherAccount $voucher)
    {
        if ($voucher->status === 'void') {
            return back()->withErrors(['Dieser Gutschein ist bereits ungültig (void).']);
        }
        $voucher->status = 'blocked';
        $voucher->save();

        return back()->with('ok', 'Gutschein '.$voucher->public_code.' wurde gesperrt.');
    }

    // ========= Neu: Entsperren =========
    public function unblock(VoucherAccount $voucher)
    {
        if ($voucher->status === 'void') {
            return back()->withErrors(['Dieser Gutschein ist ungültig (void) und kann nicht entsperrt werden.']);
        }
        $voucher->status = 'active';
        $voucher->save();

        return back()->with('ok', 'Gutschein '.$voucher->public_code.' wurde entsperrt.');
    }

    // ========= Neu: Aufladen (TOPUP) =========
    public function topup(VoucherAccount $voucher, Request $r)
    {
        $data = $r->validate([
            'amount_eur' => ['required','numeric','min:0.01','max:10000'],
        ]);
        if ($voucher->status !== 'active') {
            return back()->withErrors(['Gutschein ist nicht aktiv (Status: '.$voucher->status.').']);
        }

        $amount = (int) round(((float) $data['amount_eur']) * 100);

        DB::transaction(function() use ($voucher, $amount) {
            // aktuellen Saldo sicher aus Transaktionen ermitteln (falls jemals inkonsistent)
            $balance = (int) Transaction::where('account_id', $voucher->id)->sum('amount_minor');
            $newBalance = $balance + $amount;

            Transaction::create([
                'account_id'          => $voucher->id,
                'merchant_id'         => null,
                'type'                => 'TOPUP',
                'amount_minor'        => $amount,
                'balance_after_minor' => $newBalance,
                'idempotency_key'     => null,
                'created_by'          => auth()->id(),
            ]);

            $voucher->balance_minor = $newBalance;
            $voucher->save();
        });

        return back()->with('ok', 'Aufladung erfolgreich ('.$data['amount_eur'].' €) für '.$voucher->public_code);
    }
}
