<?php

namespace App\Observers;

use App\Models\BusTrip;
use App\Models\PassengerTrip;
use App\Notifications\BusComingToStopNotification;
use App\Notifications\BusTripStartedNotification;

class BusTripObserver
{
    public function created(BusTrip $trip): void
    {
        //
    }

    public function updated(BusTrip $trip): void
    {
        $query = $trip->passengerTrips()->active()->with('user');

        // Notify passengers that the trip has started
        if ($trip->wasChanged('started_at') && $trip->started_at) {
            $query->each(function (PassengerTrip $passengerTrip) use ($trip) {
                $passengerTrip->user->notify(
                    new BusTripStartedNotification($trip)
                );
            });
        }

        // Notify passengers that the bus is coming to their stop
        if ($trip->wasChanged('current_stop_id') && ! $trip->currentStop->is_end) {
            $query
                ->whereRelation('user', 'bus_stop_id', $trip->currentStop->id)
                ->each(function (PassengerTrip $passengerTrip) use ($trip) {
                    $passengerTrip->user->notify(
                        new BusComingToStopNotification($trip)
                    );
                });
        }
    }

    public function deleted(BusTrip $busTrip): void
    {
        //
    }
}
