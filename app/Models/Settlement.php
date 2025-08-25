<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Settlement extends Model
{
    protected $fillable = [
        'merchant_id',
        'month',
        'total_minor',
        'status',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function lines(): HasMany
    {
        return $this->hasMany(SettlementLine::class);
    }

    public function merchant(): BelongsTo
    {
        return $this->belongsTo(Merchant::class);
    }
}
