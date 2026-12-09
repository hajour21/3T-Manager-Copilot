<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

final class AdminUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === UserRole::ADMIN->value;
    }

    public function rules(): array
    {
        return ['name' => ['required', 'string', 'max:150'], 'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->route('id'))], 'password' => [$this->isMethod('POST') ? 'required' : 'sometimes', Password::min(12)], 'role' => ['sometimes', Rule::in(array_column(UserRole::cases(), 'value'))], 'agency_id' => ['nullable', 'integer', 'min:1'], 'is_active' => ['sometimes', 'boolean']];
    }
}
