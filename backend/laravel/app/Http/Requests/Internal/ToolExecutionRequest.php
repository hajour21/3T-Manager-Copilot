<?php

namespace App\Http\Requests\Internal;

use Illuminate\Foundation\Http\FormRequest;

final class ToolExecutionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['parameters' => ['required', 'array', 'max:20']];
    }
}
