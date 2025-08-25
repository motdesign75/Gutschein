<?php

namespace App\Http\Controllers;

use App\Models\VoucherAccount;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Picqer\Barcode\BarcodeGeneratorPNG;

class PdfController extends Controller
{
    /**
     * Druck-PDF für einen Gutschein erzeugen (A4-Seite mit „Plastikkarte“-Kachel).
     * URL: /voucher/pdf/{publicCode}
     */
    public function voucherPdf(string $publicCode)
    {
        $voucher = VoucherAccount::where('public_code', $publicCode)->firstOrFail();

        // QR als PNG (base64)
        $qrPng = base64_encode(
            QrCode::format('png')->size(360)->margin(1)->generate($voucher->qr_token)
        );

        // Code128-Barcode vom Public Code (PNG, base64)
        $generator = new BarcodeGeneratorPNG();
        $barcodePng = base64_encode(
            $generator->getBarcode($voucher->public_code, $generator::TYPE_CODE_128, 2.2, 70)
        );

        $balanceEur = number_format($voucher->balance_minor / 100, 2, ',', '.');

        $pdf = Pdf::loadView('pdf.voucher', [
            'voucher'    => $voucher,
            'qrPng'      => $qrPng,
            'barcodePng' => $barcodePng,
            'balanceEur' => $balanceEur,
        ])->setPaper('a4');

        $filename = 'voucher-'.$voucher->public_code.'.pdf';
        return $pdf->download($filename);
    }
}
