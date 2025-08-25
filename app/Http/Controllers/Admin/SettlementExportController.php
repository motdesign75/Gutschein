<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Settlement;
use App\Services\SepaPain001Service;

class SettlementExportController extends Controller
{
    public function sepa(Settlement $settlement)
    {
        $creditor = [
            'name' => config('app.name').' Abrechnung',
            'iban' => env('CREDITOR_IBAN', 'DE00000000000000000000'),
            'bic'  => env('CREDITOR_BIC', 'BANKDEFFXXX'),
        ];

        $service = new SepaPain001Service();
        $xml = $service->generate($settlement, $creditor);

        // Datei-Name protokollieren & Status setzen
        $filename = 'settlement-'.$settlement->id.'-'.now()->format('Ymd-His').'.xml';
        $meta = $settlement->meta ?? [];
        $meta['exported_filename'] = $filename;
        $meta['exported_at'] = now()->toIso8601String();

        $settlement->status = 'exported';
        $settlement->meta = $meta;
        $settlement->save();

        return response($xml)
            ->header('Content-Type', 'application/xml')
            ->header('Content-Disposition', 'attachment; filename="'.$filename.'"');
    }
}
