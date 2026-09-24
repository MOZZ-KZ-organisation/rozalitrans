<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedRoles();
    }

    protected function seedRoles(): void
    {
        foreach (UserRole::cases() as $role) {
            Role::create([
                'name' => $role->value,
            ]);
        }
    }
}
