<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    protected $fillable = ['account_id','card_number','qr_token','active','issued_at'];

    public function account(){ return $this->belongsTo(VoucherAccount::class, 'account_id'); }
}
