<?php

namespace App\Services;

use App\Enums\PassengerTripStatus;
use App\Models\BusRoute;
use App\Models\BusStop;
use App\Models\BusTrip;
use App\Models\User;
use App\Notifications\TripPlannedNotification;
use Illuminate\Database\Eloquent\Builder;

readonly class BusRouteService
{
    public function __construct(
        public BusRoute $route,
    ) {}

    public function canStartNewTrip(): bool
    {
        // Trip already started
        if ($this->route->trips()->active()->exists()) {
            return false;
        }

        // There is a planned trip
        if ($this->route->trips()->where([
            'started_at' => null, 'finished_at' => null,
        ])->exists()) {
            return false;
        }

        return true;
    }

    public function startNewOrPlannedTrip(User $driver): ?BusTrip
    {
        $plannedTrip = $this->route->trips()->where([
            'started_at' => null, 'finished_at' => null,
        ])->first();

        if ($plannedTrip) {
            $plannedTrip->update([
                'started_at' => now(),
                'driver_id' => $driver->id,
                'current_stop_id' => $this->getFirstStopWithPassengers($plannedTrip)?->id,
            ]);

            return $plannedTrip;
        }

        if (! $this->canStartNewTrip()) {
            return null;
        }

        $trip = $this->route->trips()->create();

        $this->route->stops->each(
            fn (BusStop $stop) => $stop->passengers->each(function (User $user) use ($trip) {
                $user->passengerTrips()->create([
                    'bus_trip_id' => $trip->id,
                    'status' => PassengerTripStatus::Pending,
                ]);
            }),
        );

        $trip->update([
            'started_at' => now(),
            'driver_id' => $driver->id,
            'current_stop_id' => $this->route->stops->first()->id,
        ]);

        return $trip;
    }

    public function planTrip(): ?BusTrip
    {
        if (! $this->canStartNewTrip()) {
            return null;
        }

        $trip = $this->route->trips()->create();

        $this->route->stops->each(
            fn (BusStop $stop) => $stop->passengers->each(function (User $user) use ($trip) {
                $passengerTrip = $user->passengerTrips()->create([
                    'bus_trip_id' => $trip->id,
                    'status' => PassengerTripStatus::Planned,
                ]);

                $user->notify(
                    new TripPlannedNotification($passengerTrip)
                );
            })
        );

        return $trip;
    }

    public function getFirstStopWithPassengers(BusTrip $trip): ?BusStop
    {
        return $trip->busRoute
            ->stops()
            ->whereHas('passengers', function (Builder $query) {
                $query->whereHas(
                    'passengerTrips',
                    fn (Builder $q) => $q->active()
                );
            })
            ->first();
    }
}
