<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RedeemRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Händler-Middleware schützt bereits; hier zusätzlich true
        return true;
    }

    public function rules(): array
    {
        return [
            'token_or_code' => ['required','string','max:150'],
            'amount_eur'    => ['required','numeric','min:0.01','max:10000'],
            // optional: Client-Idempotenz
            'idem'          => ['nullable','string','max:120'],
        ];
    }

    public function attributes(): array
    {
        return [
            'token_or_code' => 'Token/Code',
            'amount_eur'    => 'Betrag (EUR)',
        ];
    }
}
