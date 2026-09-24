<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Validation\Rule;

class LoginRequest extends BaseAuthRequest
{
    public function rules(): array
    {
        return [
            'phone' => ['required', 'integer', Rule::exists(User::class)],
            'password' => $this->passwordRules(),
        ];
    }
}
