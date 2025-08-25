<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class MerchantController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = $request->user();

        // 1:1 Beziehung – User gehört zu genau EINEM Merchant (belongsTo)
        $merchant = $user->merchant; // statt $user->merchants()->...
        if (!$merchant) {
            // Sanfter Fallback, wenn keine Zuordnung vorhanden
            return response()->view('merchant.dashboard_empty', ['user' => $user], 200);
        }

        $merchantId = $merchant->id;

        // Zeitfenster
        $since30 = Carbon::now()->subDays(30);
        $today   = Carbon::today();

        // Summen/Anzahl letzte 30 Tage (Einlösungen am POS beim Händler)
        $redeemSum30 = (int) DB::table('transactions')
            ->where('merchant_id', $merchantId)
            ->where('type', 'REDEEM')
            ->where('created_at', '>=', $since30)
            ->sum('amount_minor');

        $redeemCount30 = (int) DB::table('transactions')
            ->where('merchant_id', $merchantId)
            ->where('type', 'REDEEM')
            ->where('created_at', '>=', $since30)
            ->count();

        // Heutige Einlösungen
        $redeemToday = (int) DB::table('transactions')
            ->where('merchant_id', $merchantId)
            ->where('type', 'REDEEM')
            ->whereDate('created_at', $today)
            ->sum('amount_minor');

        // Durchschnittlicher Bon (nur letzten 30T)
        $avgTicketMinor = $redeemCount30 ? (int) round(abs($redeemSum30) / $redeemCount30) : 0;

        // Chart: letzte 14 Tage (positive EUR)
        $labels = [];
        $values = [];
        for ($i = 13; $i >= 0; $i--) {
            $d = Carbon::today()->subDays($i);
            $labels[] = $d->format('d.m.');
            $sum = (int) DB::table('transactions')
                ->where('merchant_id', $merchantId)
                ->where('type', 'REDEEM')
                ->whereDate('created_at', $d)
                ->sum('amount_minor');
            $values[] = round(abs($sum) / 100, 2);
        }

        // Letzte 20 Transaktionen des Händlers
        $latest = DB::table('transactions')
            ->where('merchant_id', $merchantId)
            ->orderByDesc('id')
            ->limit(20)
            ->get();

        // KPI-Anzeige in EUR (positiv)
        $kpis = [
            'redeemSum30'   => number_format(abs($redeemSum30) / 100, 2, ',', '.'),
            'redeemCount30' => $redeemCount30,
            'redeemToday'   => number_format(abs($redeemToday) / 100, 2, ',', '.'),
            'avgTicket'     => number_format($avgTicketMinor / 100, 2, ',', '.'),
        ];

        return view('merchant.dashboard', compact(
            'user', 'merchant', 'kpis', 'labels', 'values', 'latest'
        ));
    }
}
