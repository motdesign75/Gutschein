<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'account_id','merchant_id','type','amount_minor','balance_after_minor',
        'ref','idempotency_key','meta','created_by'
    ];

    protected $casts = ['meta' => 'array'];

    public function account(){ return $this->belongsTo(VoucherAccount::class); }
}
