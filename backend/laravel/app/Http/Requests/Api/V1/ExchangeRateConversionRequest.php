<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

final class ExchangeRateConversionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'date' => ['required', 'date_format:Y-m-d'],
            'amount' => ['required', 'numeric', 'min:0'],
            'source_currency' => ['required', 'in:EUR,USD,TND'],
            'target_currency' => ['required', 'in:EUR,USD,TND'],
        ];
    }
}
