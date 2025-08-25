<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OutletClosure extends Model
{
    protected $fillable = [
        'outlet_id','user_id','business_date','cash_expected_minor',
        'cash_counted_minor','cash_diff_minor','card_total_minor','notes','closed_at'
    ];
    protected $casts = ['business_date'=>'date','closed_at'=>'datetime'];
    public function outlet(){ return $this->belongsTo(\App\Models\Outlet::class); }
    public function user(){ return $this->belongsTo(\App\Models\User::class); }
}
