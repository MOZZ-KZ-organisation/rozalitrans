<?php

namespace App\Http\Requests\Auth;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Validation\Rule;

class RegisterRequest extends BaseAuthRequest
{
    public function rules(): array
    {
        $nameRule = ['required', 'string', 'max:30'];

        return [
            'first_name' => $nameRule,
            'last_name' => $nameRule,
            'phone' => ['required', 'integer', Rule::unique(User::class)],
            'bus_number' => ['required_if:role,'.UserRole::Driver->value, 'string', 'max:10'],
            'password' => $this->passwordRules(),
            'role' => ['required', Rule::enum(UserRole::class)],
        ];
    }
}
