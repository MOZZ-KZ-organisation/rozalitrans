<?php

use App\Models\BusRoute;
use App\Models\BusStop;
use App\Models\User;
use Database\Seeders\BusRouteSeeder;

const TripJsonStructure = [
    'id',
    'started_at',
    'driver_latitude',
    'driver_longitude',
    'current_stop' => [
        'id',
        'address',
        'latitude',
        'longitude',
        'passengers' => [
            '*' => [
                'first_name',
                'last_name',
                'address',
                'role',
            ],
        ],
        'is_end',
    ],
    'route' => [
        'id',
        'number',
        'driver' => [
            'first_name',
            'last_name',
            'address',
            'role',
        ],
        'stops' => [
            '*' => [
                'id',
                'address',
                'latitude',
                'longitude',
                'passengers' => [
                    '*' => [
                        'first_name',
                        'last_name',
                        'address',
                        'role',
                    ],
                ],
                'is_end',
            ],
        ],
    ],
];

describe('driver without an assigned route', function () {
    test('cannot access a trip', function () {
        $user = User::factory()->driver()->create();
        $this->actingAs($user);

        $this->get('/api/trips/driver')->assertStatus(403);
        $this->post('/api/trips/driver')->assertStatus(403);
    });
});

describe('driver with an assigned route', function () {
    beforeEach(function () {
        $this->seed(BusRouteSeeder::class);

        $this->driver = User::first();
        $this->actingAs($this->driver);
    });

    test('can start a new trip and get it', function () {
        $this
            ->post('/api/trips/driver')
            ->assertJsonStructure(TripJsonStructure);

        $this
            ->get('/api/trips/driver')
            ->assertJsonStructure(TripJsonStructure);
    });

    test('cannot create more than one trip at a time', function () {
        $this
            ->post('/api/trips/driver')
            ->assertJsonStructure(TripJsonStructure);

        $this
            ->post('/api/trips/driver')
            ->assertStatus(400);
    });

    test('can update its own coordinates', function () {
        $this->post('/api/trips/driver');

        $latitude = fake()->latitude;
        $longitude = fake()->longitude;

        $this
            ->put('/api/trips/driver', compact('latitude', 'longitude'))
            ->assertJson([
                'driver_latitude' => $latitude,
                'driver_longitude' => $longitude,
            ]);
    });

    test('can arrive to the next stop', function () {
        $this
            ->patch('/api/trips/driver/1')
            ->assertStatus(400)
            ->assertJson([
                'message' => 'There are no active trips on this route',
            ]);

        $this->post('/api/trips/driver');

        $this
            ->patch('/api/trips/driver/1')
            ->assertJsonPath('current_stop.id', 2);
    });

    test("cannot arrive at someone else's stop", function () {
        $this->seed(BusRouteSeeder::class);

        $this
            ->patch('/api/trips/driver/6')
            ->assertStatus(403)
            ->assertJson([
                'message' => 'You do not have access to a stop on this bus route',
            ]);
    });

    test('can complete the trip', function () {
        $this->post('/api/trips/driver');

        $stops = BusRoute::first()->stops()->get();

        /** @var BusStop $stop */
        foreach ($stops as $stop) {
            $response = $this->patch('/api/trips/driver/'.$stop->id);

            if ($stop->is_end) {
                $response->assertStatus(204);

                $this->assertDatabaseMissing('bus_trips', [
                    'finished_at' => null,
                ]);

                return;
            }

            $this->get('/api/trips/driver')
                ->assertJsonPath('current_stop.id', $stop->id + 1);
        }
    });
});
