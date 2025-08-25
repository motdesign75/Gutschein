<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VoucherAccount;
use App\Models\Transaction;
use App\Models\Merchant;
use App\Models\Settlement;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $voucherCount  = VoucherAccount::count();
        $merchantCount = Merchant::count();
        $txCount       = Transaction::with('account:id,name','merchant:id,name')->count();

        // letzte 30 Tage Summen
        $since = now()->subDays(30);
        $sumIssueTopup = (int) Transaction::whereIn('type', ['ISSUE','TOPUP'])
            ->where('created_at', '>=', $since)
            ->sum('amount_minor');

        $sumRedeem = (int) Transaction::where('type', 'REDEEM')
            ->where('created_at', '>=', $since)
            ->sum(DB::raw('ABS(amount_minor)'));

        // Aktueller Gesamtsaldo (Summe aller Transaktionen)
        $totalBalance = (int) Transaction::sum('amount_minor');

        // Offene Settlements (fallback: alles außer paid)
        $openSettlements = Settlement::where('status', '!=', 'paid')->count();

        // Chart-Daten: letzte 14 Tage Einlösungen pro Tag
        $days = 14;
        $chartRows = Transaction::select(
                DB::raw('DATE(created_at) as d'),
                DB::raw('SUM(ABS(amount_minor)) as cents')
            )
            ->where('type','REDEEM')
            ->where('created_at', '>=', now()->subDays($days))
            ->groupBy('d')
            ->orderBy('d','asc')
            ->get();

        // Labels & Werte in EUR
        $labels = [];
        $values = [];
        $map = $chartRows->keyBy('d');
        for ($i = $days - 13; $i <= $days; $i++) {
            $date = now()->subDays($days - ($i - ($days - 13)))->format('Y-m-d');
            $labels[] = $date;
            $values[] = isset($map[$date]) ? round($map[$date]->cents / 100, 2) : 0;
        }

        // Letzte Transaktionen (10)
                // Letzte Transaktionen inkl. Klarname von Konto & Händler
                // Letzte Transaktionen inkl. Klarname von Konto & Händler (robust, je nach Schema)
        $accountTable   = null;
        $accountNameCol = null;

        // Dynamik: welche Tabelle/Spalte liefert den Kontonamen?
        if (\Illuminate\Support\Facades\Schema::hasTable('accounts')) {
            $accountTable = 'accounts';
            if (\Illuminate\Support\Facades\Schema::hasColumn('accounts','name')) {
                $accountNameCol = 'name';
            } elseif (\Illuminate\Support\Facades\Schema::hasColumn('accounts','title')) {
                $accountNameCol = 'title';
            }
        } elseif (\Illuminate\Support\Facades\Schema::hasTable('voucher_accounts')) {
            $accountTable = 'voucher_accounts';
            if (\Illuminate\Support\Facades\Schema::hasColumn('voucher_accounts','name')) {
                $accountNameCol = 'name';
            } elseif (\Illuminate\Support\Facades\Schema::hasColumn('voucher_accounts','label')) {
                $accountNameCol = 'label';
            } elseif (\Illuminate\Support\Facades\Schema::hasColumn('voucher_accounts','title')) {
                $accountNameCol = 'title';
            }
        }

        $q = \Illuminate\Support\Facades\DB::table('transactions as t')
            ->leftJoin('merchants as m', 'm.id', '=', 't.merchant_id');

        // Optionaler Join auf Kontotabelle, nur wenn gefunden
        if ($accountTable && $accountNameCol) {
            $q->leftJoin($accountTable.' as a', 'a.id', '=', 't.account_id')
              ->selectRaw('t.*, a.'.$accountNameCol.' as account_name, m.name as merchant_name');
        } else {
            // kein Account-Name verfügbar -> auf NULL aliasen
            $q->selectRaw('t.*, NULL as account_name, m.name as merchant_name');
        }

        $latest = $q->orderByDesc('t.id')->limit(50)->get();

        return view('admin.dashboard2', compact(
            'voucherCount','merchantCount','txCount',
            'sumIssueTopup','sumRedeem','totalBalance',
            'openSettlements','labels','values','latest','since'
        ));
    }
}
