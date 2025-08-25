<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'type',              // online | pos
        'gross_minor',
        'payment_status',    // paid | pending | failed
        'payment_provider',  // z.B. dummy | stripe | paypal
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
