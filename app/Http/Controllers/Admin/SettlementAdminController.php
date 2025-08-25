<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Settlement;
use App\Models\SettlementLine;
use App\Models\Transaction;

class SettlementAdminController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->string('month')->trim()->toString();
        if (!$month || !preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = now()->format('Y-m');
        }
        $status = $request->string('status')->trim()->toString();
        if (!in_array($status, ['open','exported','paid','all',''], true)) {
            $status = 'all';
        }

        [$from, $to] = $this->monthBounds($month);

        $query = Settlement::with('merchant')->where('month', $month);
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }
        $settlements = $query->orderBy('merchant_id')->get();

        // Kennzahlen je Status
        $counts = [
            'open'     => Settlement::where('month',$month)->where('status','open')->count(),
            'exported' => Settlement::where('month',$month)->where('status','exported')->count(),
            'paid'     => Settlement::where('month',$month)->where('status','paid')->count(),
            'all'      => Settlement::where('month',$month)->count(),
        ];
        $sum_minor = (int) $query->sum('total_minor');

        return view('admin.settlements.index', [
            'month'       => $month,
            'from'        => $from,
            'to'          => $to,
            'settlements' => $settlements,
            'status'      => $status ?: 'all',
            'counts'      => $counts,
            'sum_minor'   => $sum_minor,
        ]);
    }

    public function generate(Request $request)
    {
        $data = $request->validate([
            'month' => ['required','regex:/^\d{4}-\d{2}$/'],
        ]);
        $month = $data['month'];
        [$from, $to] = $this->monthBounds($month);

        // REDEEM-Transaktionen je Händler
        $redeems = Transaction::query()
            ->where('type', 'REDEEM')
            ->whereNotNull('merchant_id')
            ->whereBetween('created_at', [$from, $to])
            ->orderBy('id')
            ->get(['id','merchant_id','amount_minor'])
            ->groupBy('merchant_id');

        DB::transaction(function () use ($redeems, $month) {
            foreach ($redeems as $merchantId => $txs) {
                $sumAbs = (int) $txs->sum(fn($t) => -1 * (int)$t->amount_minor);

                $settlement = Settlement::updateOrCreate(
                    ['merchant_id' => $merchantId, 'month' => $month],
                    ['total_minor' => $sumAbs, 'status' => 'open']
                );

                foreach ($txs as $t) {
                    SettlementLine::firstOrCreate(
                        ['settlement_id' => $settlement->id, 'transaction_id' => $t->id],
                        ['amount_minor' => -1 * (int)$t->amount_minor]
                    );
                }
            }
        });

        return redirect()
            ->route('admin.settlements.index', ['month' => $month])
            ->with('ok', 'Settlements für '.$month.' erstellt/aktualisiert.');
    }

    // Detailansicht eines Settlements (mit Lines)
    public function show(Settlement $settlement)
    {
        $settlement->load(['merchant', 'lines' => function($q){
            $q->orderBy('id');
        }]);

        $txIds = $settlement->lines->pluck('transaction_id')->all();
        $txMap = Transaction::whereIn('id', $txIds)
            ->get(['id','account_id','amount_minor','balance_after_minor','created_at'])
            ->keyBy('id');

        $sum_minor = (int) $settlement->lines->sum('amount_minor');

        return view('admin.settlements.show', [
            's'         => $settlement,
            'txMap'     => $txMap,
            'sum_minor' => $sum_minor,
        ]);
    }

    // CSV-Export der Settlement-Lines (Detail)
    public function csv(Settlement $settlement)
    {
        $settlement->load('lines');
        $filename = "settlement-{$settlement->id}-lines.csv";

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($settlement) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($out, ['line_id','tx_id','account_id','tx_amount_eur','line_amount_eur','created_at']);

            $txIds = $settlement->lines->pluck('transaction_id')->all();
            $txMap = Transaction::whereIn('id', $txIds)
                ->get(['id','account_id','amount_minor','created_at'])
                ->keyBy('id');

            foreach ($settlement->lines as $line) {
                $tx = $txMap->get($line->transaction_id);
                fputcsv($out, [
                    $line->id,
                    $line->transaction_id,
                    $tx?->account_id,
                    $tx ? number_format($tx->amount_minor/100, 2, '.', '') : '',
                    number_format($line->amount_minor/100, 2, '.', ''),
                    $tx?->created_at,
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function monthBounds(string $ym): array
    {
        $from = Carbon::createFromFormat('Y-m-d H:i:s', $ym.'-01 00:00:00');
        $to   = (clone $from)->endOfMonth()->setTime(23,59,59);
        return [$from, $to];
    }
}
