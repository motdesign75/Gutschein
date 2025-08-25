<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\User;

class Merchant extends Model
{
    protected $fillable = ['name','iban','bic','address','active','settlement_cycle'];

    protected $casts = [
        'address' => 'array',
        'active'  => 'boolean',
    ];

    /**
     * Verknüpfte Benutzer (Pivot-Tabelle: merchant_user)
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'merchant_user')
            ->withTimestamps()
            ->withPivot('role');
    }
}
