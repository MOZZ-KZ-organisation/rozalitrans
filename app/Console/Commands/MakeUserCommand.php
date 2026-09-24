<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Filament\Commands\MakeUserCommand as BaseMakeUserCommand;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Hash;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

class MakeUserCommand extends BaseMakeUserCommand
{
    protected $signature = 'make:filament-user
                            {--first-name= : The first name of the user}
                            {--last-name= : The first name of the user}
                            {--phone= : A valid and unique phone number}
                            {--password= : The password for the user (min. 8 characters)}';

    protected function getUserData(): array
    {
        return [
            'first_name' => $this->options['first-name'] ?? text(
                label: 'First name',
                required: true,
            ),

            'last_name' => $this->options['last-name'] ?? text(
                label: 'Last name',
                required: true,
            ),

            'phone' => $this->options['phone'] ?? text(
                label: 'Phone number',
                required: true,
                validate: fn (string $phone): ?string => match (true) {
                    ! preg_match('/^[0-9]+$/', $phone) => 'Please enter a valid phone number',
                    static::getUserModel()::where('phone', $phone)->exists() => 'A user with this phone number already exists',
                    default => null,
                },
            ),

            'password' => Hash::make($this->options['password'] ?? password(
                label: 'Password',
                required: true,
            )),
        ];
    }

    protected function createUser(): Authenticatable
    {
        /** @var User $user */
        $user = parent::createUser();
        $user->assignRole(UserRole::Admin);

        return $user;
    }
}
