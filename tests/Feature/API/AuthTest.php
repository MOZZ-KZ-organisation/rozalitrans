<?php

use App\Enums\UserRole;
use App\Models\User;

test('user can register', function (UserRole $role) {
    $data = [
        'first_name' => fake()->firstName,
        'last_name' => fake()->lastName,
        'phone' => fake()->phoneNumber,
        'password' => 'password',
        'role' => $role->value,
    ];

    $this
        ->post('/api/auth/register', $data)
        ->assertJsonStructure(['token']);
})->with('roles');

test('user can login', function () {
    $user = User::factory()->create();

    $this
        ->post('/api/auth/login', [
            'phone' => $user->phone,
            'password' => 'password',
        ])
        ->assertJsonStructure(['token']);
});

test('user cannot register with existing phone number', function () {
    $user = User::factory()->create();

    $this
        ->post('/api/auth/register', [
            'first_name' => fake()->firstName,
            'last_name' => fake()->lastName,
            'phone' => $user->phone,
            'password' => 'password',
            'role' => UserRole::Driver->value,
        ])
        ->assertStatus(422)
        ->assertJsonStructure([
            'errors' => [
                'phone',
            ],
        ]);
});

test('user can get his profile', function (UserRole $role) {
    $user = User::factory()->create();
    $user->assignRole($role);

    $this
        ->actingAs($user)
        ->get('/api/auth/me')
        ->assertJson([
            ...$user->only(['first_name', 'last_name']),
            'role' => $role->value,
        ]);
})->with('roles');
