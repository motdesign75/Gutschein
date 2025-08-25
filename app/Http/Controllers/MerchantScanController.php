<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MerchantScanController extends Controller
{
    public function scan(Request $request)
    {
        // Nur Ansicht. Die Einlösung erfolgt weiter über POST /redeem
        return view('merchant.scan');
    }
}
