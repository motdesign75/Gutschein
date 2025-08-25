<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MerchantReportController extends Controller
{
    /**
     * Liste + KPIs für den Händler im Zeitraum (Default: letzte 30 Tage).
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $merchant = $user?->merchant;
        abort_unless($merchant, 403, 'Kein Händlerkonto verknüpft.');

        // Zeitraum bestimmen
        $from = $request->filled('from')
            ? Carbon::parse($request->input('from'))->startOfDay()
            : Carbon::today()->subDays(30)->startOfDay();

        $to = $request->filled('to')
            ? Carbon::parse($request->input('to'))->endOfDay()
            : Carbon::today()->endOfDay();

        // Für Abwärtskompatibilität mit dem Blade:
        // $month wird oft als "YYYY-MM" erwartet (z. B. 2025-08)
        $month = $request->input('month', $from->format('Y-m'));
        // Optional hübsches Label, falls im View verwendet
        $month_label = $from->format('F Y'); // z.B. "August 2025"

        // Transaktionen (nur REDEEM für Händler-Reports)
        $query = DB::table('transactions')
            ->where('merchant_id', $merchant->id)
            ->where('type', 'REDEEM')
            ->whereBetween('created_at', [$from, $to])
            ->orderByDesc('id');

        // Pagination (anpassbar)
        $transactions = $query->paginate(50)->withQueryString();

        // KPIs
        $sumMinor = (int) DB::table('transactions')
            ->where('merchant_id', $merchant->id)
            ->where('type', 'REDEEM')
            ->whereBetween('created_at', [$from, $to])
            ->sum('amount_minor'); // REDEEM ist negativ → für Anzeige invertieren

        $count = (int) DB::table('transactions')
            ->where('merchant_id', $merchant->id)
            ->where('type', 'REDEEM')
            ->whereBetween('created_at', [$from, $to])
            ->count();

        $kpis = [
            'sum_eur'   => number_format(abs($sumMinor) / 100, 2, ',', '.'),
            'count'     => $count,
            'from'      => $from->toDateString(),
            'to'        => $to->toDateString(),
        ];

        return view('merchant.reports.index', [
            'merchant'     => $merchant,
            'transactions' => $transactions,
            'kpis'         => $kpis,
            'from'         => $from->toDateString(),
            'to'           => $to->toDateString(),
            'month'        => $month,
            'month_label'  => $month_label,
        ]);
    }

    /**
     * CSV-Export für den gleichen Filter (Default: letzte 30 Tage).
     */
    public function csv(Request $request): StreamedResponse
    {
        $user = $request->user();
        $merchant = $user?->merchant;
        abort_unless($merchant, 403, 'Kein Händlerkonto verknüpft.');

        $from = $request->filled('from')
            ? Carbon::parse($request->input('from'))->startOfDay()
            : Carbon::today()->subDays(30)->startOfDay();

        $to = $request->filled('to')
            ? Carbon::parse($request->input('to'))->endOfDay()
            : Carbon::today()->endOfDay();

        $filename = sprintf(
            'merchant_%d_redeems_%s_%s.csv',
            $merchant->id,
            $from->toDateString(),
            $to->toDateString()
        );

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        return response()->streamDownload(function () use ($merchant, $from, $to) {
            $out = fopen('php://output', 'w');

            // UTF-8 BOM für Excel
            fwrite($out, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Kopfzeile
            fputcsv($out, [
                'ID',
                'Datum/Uhrzeit',
                'Typ',
                'Betrag EUR',
                'Saldo nach EUR',
                'Account-ID',
                'Merchant-ID',
            ], ';');

            // Chunked export
            DB::table('transactions')
                ->where('merchant_id', $merchant->id)
                ->where('type', 'REDEEM')
                ->whereBetween('created_at', [$from, $to])
                ->orderBy('id')
                ->chunk(1000, function ($rows) use ($out) {
                    foreach ($rows as $r) {
                        fputcsv($out, [
                            $r->id,
                            (string) $r->created_at,
                            $r->type,
                            number_format(abs((int) $r->amount_minor) / 100, 2, ',', '.'),
                            number_format(((int) ($r->balance_after_minor ?? 0)) / 100, 2, ',', '.'),
                            $r->account_id,
                            $r->merchant_id,
                        ], ';');
                    }
                });

            fclose($out);
        }, $filename, $headers);
    }
}
