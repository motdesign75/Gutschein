<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VoucherCode extends Model
{
    protected $fillable = ['account_id','code_token','kind','active','issued_at'];

    public function account(){ return $this->belongsTo(VoucherAccount::class, 'account_id'); }
}
