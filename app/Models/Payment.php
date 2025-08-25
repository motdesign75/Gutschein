<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'outlet_id','user_id','transaction_id','method','amount_minor',
        'fee_minor','reference','meta',
    ];
    protected $casts = ['meta' => 'array'];
    public function outlet(){ return $this->belongsTo(\App\Models\Outlet::class); }
    public function user(){ return $this->belongsTo(\App\Models\User::class); }
    public function transaction(){ return $this->belongsTo(\App\Models\Transaction::class); }
}
