<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Settlement;
use Illuminate\Http\Request;

class SettlementStateController extends Controller
{
    public function markPaid(Settlement $settlement, Request $request)
    {
        $meta = $settlement->meta ?? [];
        $meta['paid_at'] = now()->toIso8601String();

        $settlement->status = 'paid';
        $settlement->meta = $meta;
        $settlement->save();

        return redirect()
            ->route('admin.settlements.index', ['month' => $settlement->month])
            ->with('ok', 'Settlement #'.$settlement->id.' als bezahlt markiert.');
    }
}
