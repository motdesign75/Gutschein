<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Outlet extends Model
{
    protected $fillable = ['code','name','address','active'];
    protected $casts = [
        'address' => 'array',
        'active'  => 'boolean',
    ];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(\App\Models\User::class, 'outlet_user')
            ->withTimestamps()
            ->withPivot('role');
    }
}
