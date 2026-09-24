<?php

namespace App\Jobs;

use App\Models\BusRoute;
use App\Services\BusRouteService;
use Illuminate\Foundation\Queue\Queueable;

class PlanBusTrips
{
    use Queueable;

    public function handle(): void
    {
        BusRoute::query()
            ->where('planned_time', now()->format('H:i'))
            ->get()
            ->each(function (BusRoute $busRoute) {
                $service = new BusRouteService($busRoute);
                $service->planTrip();
            });
    }
}
