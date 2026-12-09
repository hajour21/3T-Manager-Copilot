<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

final class ChatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'question' => ['required', 'string', 'min:1', 'max:4000'],
            'conversation_id' => ['nullable', 'uuid'],
            'preferred_currency' => ['nullable', 'in:EUR,USD,TND'],
            'visualization' => ['nullable', 'in:auto,table,chart,none'],
            'include_trace' => ['nullable', 'boolean'],
            'clarification_response' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
