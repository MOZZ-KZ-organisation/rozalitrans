<?php

namespace Database\Seeders;

use App\Models\BusRoute;
use App\Models\BusStop;
use App\Models\Company;
use App\Models\User;
use Database\Factories\BusStopFactory;
use Illuminate\Database\Seeder;

class BusRouteSeeder extends Seeder
{
    protected static array $stops = [
        ['name' => 'Тракторный завод Ростсельмаш', 'latitude' => 47.274930, 'longitude' => 39.763695],
        ['name' => 'Домики', 'latitude' => 47.274256, 'longitude' => 39.756156],
        ['name' => 'Площадь Чкалова', 'latitude' => 47.275612, 'longitude' => 39.748623],
        ['name' => 'Казахская улица', 'latitude' => 47.273212, 'longitude' => 39.746830],
        ['name' => 'Обский переулок', 'latitude' => 47.274827, 'longitude' => 39.740506],
    ];

    public function run(): void
    {
        $company = Company::factory()->create();

        $busRoute = BusRoute::factory()
            ->for($company)
            ->has(User::factory()->driver(), 'drivers')
            ->create();

        foreach (static::$stops as $index => $stop) {
            $isLast = array_key_last(static::$stops) == $index;

            BusStop::factory()
                ->for($busRoute)
                ->when(! $isLast, fn (BusStopFactory $factory) => $factory->has(
                    User::factory(rand(1, 2))->passenger(),
                    'passengers'
                ))
                ->create([
                    ...$stop,
                    'sort' => $isLast ? null : $index + 1,
                    'is_end' => $isLast,
                ]);
        }

        $token = $busRoute->drivers()->first()->createToken('seeder');
        $this->command->info("Driver token: $token->plainTextToken");
    }
}
