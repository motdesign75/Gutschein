<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OutletClosure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OutletAccountingController extends Controller
{
    public function index(Request $req)
    {
        $outletId = session('current_outlet_id');
        $from = $req->input('from', now()->toDateString());
        $to   = $req->input('to', now()->toDateString());

        $rows = DB::table('payments')
            ->selectRaw("DATE(created_at) as d, method, SUM(amount_minor) as sum_minor, COUNT(*) as cnt")
            ->where('outlet_id', $outletId)
            ->whereBetween(DB::raw('DATE(created_at)'), [$from, $to])
            ->groupBy('d','method')
            ->orderBy('d')->orderBy('method')
            ->get();

        $byDay = [];
        foreach ($rows as $r) {
            $byDay[$r->d][$r->method] = (int)$r->sum_minor;
            $byDay[$r->d]['cnt_'.$r->method] = (int)$r->cnt;
        }

        $closures = OutletClosure::where('outlet_id', $outletId)
            ->whereBetween('business_date', [$from, $to])
            ->orderByDesc('business_date')
            ->get();

        return view('admin.outlets.accounting', compact('from','to','byDay','closures'));
    }

    public function closeDay(Request $req)
    {
        $data = $req->validate([
            'business_date'      => ['required','date'],
            // Achtung: Wert in Cent liefern (z.B. 1234 für 12,34 €)
            'cash_counted_minor' => ['required','integer'],
            'notes'              => ['nullable','string','max:1000'],
        ]);

        $outletId = session('current_outlet_id');

        $cashExpected = (int) DB::table('payments')
            ->where('outlet_id', $outletId)
            ->whereDate('created_at', $data['business_date'])
            ->where('method', 'cash')
            ->sum('amount_minor');

        $cardTotal = (int) DB::table('payments')
            ->where('outlet_id', $outletId)
            ->whereDate('created_at', $data['business_date'])
            ->whereIn('method', ['card','sepa','online'])
            ->sum('amount_minor');

        $closure = OutletClosure::updateOrCreate(
            ['outlet_id' => $outletId, 'business_date' => $data['business_date']],
            [
                'user_id'             => $req->user()->id,
                'cash_expected_minor' => $cashExpected,
                'cash_counted_minor'  => (int)$data['cash_counted_minor'],
                'cash_diff_minor'     => (int)$data['cash_counted_minor'] - $cashExpected,
                'card_total_minor'    => $cardTotal,
                'notes'               => $data['notes'] ?? null,
                'closed_at'           => now(),
            ]
        );

        return back()->with('status', 'Kassenabschluss gespeichert für '.$closure->business_date->format('d.m.Y'));
    }

    public function csv(Request $req)
    {
        $outletId = session('current_outlet_id');
        $from = $req->input('from', now()->toDateString());
        $to   = $req->input('to', now()->toDateString());

        $rows = DB::table('payments as p')
            ->leftJoin('users as u', 'u.id', '=', 'p.user_id')
            ->selectRaw("p.id, p.created_at, p.method, p.amount_minor, p.fee_minor, p.reference, u.email as user_email")
            ->where('p.outlet_id', $outletId)
            ->whereBetween(DB::raw('DATE(p.created_at)'), [$from, $to])
            ->orderBy('p.id')
            ->get();

        $fn = 'payments_'.$outletId.'_'.$from.'_'.$to.'.csv';
        $out = fopen('php://output', 'w');
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="'.$fn.'"');

        fputcsv($out, ['ID','Datum','Methode','Betrag EUR','Gebühr EUR','Referenz','Benutzer']);
        foreach ($rows as $r) {
            fputcsv($out, [
                $r->id,
                \Illuminate\Support\Carbon::parse($r->created_at)->timezone('Europe/Berlin')->format('d.m.Y H:i'),
                $r->method,
                number_format(($r->amount_minor ?? 0)/100, 2, ',', '.'),
                number_format(($r->fee_minor ?? 0)/100, 2, ',', '.'),
                $r->reference,
                $r->user_email,
            ]);
        }
        exit;
    }
}
