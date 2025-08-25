<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VoucherAccount extends Model
{
    protected $fillable = [
        'public_code',       // z.B. SRS-ABCD-EFGH
        'qr_token',          // langes zufälliges Token
        'status',            // active|blocked|void
        'balance_minor',     // Cent
        'meta',              // json
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function tx(): HasMany
    {
        return $this->hasMany(Transaction::class, 'account_id');
    }

    public static function generatePublicCode(): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $part = function() use ($alphabet) {
            $s=''; for ($i=0; $i<4; $i++) { $s .= $alphabet[random_int(0, strlen($alphabet)-1)]; }
            return $s;
        };
        return 'SRS-'.$part().'-'.$part();
    }

    public static function generateQrToken(): string
    {
        return bin2hex(random_bytes(20));
    }
}
