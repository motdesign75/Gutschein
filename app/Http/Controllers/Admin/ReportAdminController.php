<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Response;
use App\Models\Transaction;
use App\Models\Merchant;

class ReportAdminController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->string('month')->trim()->toString();
        if (!$month || !preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = now()->format('Y-m');
        }
        [$from, $to] = $this->monthBounds($month);

        $rows = Transaction::query()
            ->selectRaw('merchant_id, COUNT(*) as cnt, SUM(amount_minor) as sum_minor')
            ->where('type', 'REDEEM')
            ->whereBetween('created_at', [$from, $to])
            ->whereNotNull('merchant_id')
            ->groupBy('merchant_id')
            ->orderBy('merchant_id')
            ->get()
            ->map(function($r){
                $r->sum_abs_minor = -1 * (int)$r->sum_minor;
                $r->merchant_name = optional(Merchant::find($r->merchant_id))->name ?: ('#'.$r->merchant_id);
                return $r;
            });

        $total_abs_minor = $rows->sum('sum_abs_minor');
        $total_cnt = $rows->sum('cnt');

        return view('admin.reports.index', [
            'month' => $month,
            'from' => $from,
            'to'   => $to,
            'rows' => $rows,
            'total_abs_minor' => $total_abs_minor,
            'total_cnt' => $total_cnt,
        ]);
    }

    public function csv(Request $request)
    {
        $month = $request->string('month')->trim()->toString();
        if (!$month || !preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = now()->format('Y-m');
        }
        [$from, $to] = $this->monthBounds($month);

        $rows = Transaction::query()
            ->selectRaw('merchant_id, COUNT(*) as cnt, SUM(amount_minor) as sum_minor')
            ->where('type', 'REDEEM')
            ->whereBetween('created_at', [$from, $to])
            ->whereNotNull('merchant_id')
            ->groupBy('merchant_id')
            ->orderBy('merchant_id')
            ->get();

        $filename = "admin-redeems-{$month}.csv";
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($rows) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($out, ['merchant_id','redeem_count','redeem_sum_eur']);
            foreach ($rows as $r) {
                fputcsv($out, [
                    $r->merchant_id,
                    $r->cnt,
                    number_format((-1 * (int)$r->sum_minor)/100, 2, '.', ''),
                ]);
            }
            fclose($out);
        };

        return Response::stream($callback, 200, $headers);
    }

    private function monthBounds(string $ym): array
    {
        $from = Carbon::createFromFormat('Y-m-d H:i:s', $ym.'-01 00:00:00');
        $to   = (clone $from)->endOfMonth()->setTime(23,59,59);
        return [$from, $to];
    }
}
