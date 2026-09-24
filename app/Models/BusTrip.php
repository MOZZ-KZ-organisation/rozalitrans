<?php

namespace App\Models;

use App\Enums\PassengerTripStatus;
use App\Observers\BusTripObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[ObservedBy(BusTripObserver::class)]
class BusTrip extends Model
{
    protected $casts = [
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
        'driver_latitude' => 'float',
        'driver_longitude' => 'float',
    ];

    public function busRoute(): BelongsTo
    {
        return $this->belongsTo(BusRoute::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function currentStop(): BelongsTo
    {
        return $this->belongsTo(BusStop::class, 'current_stop_id');
    }

    public function passengerTrips(): HasMany
    {
        return $this->hasMany(PassengerTrip::class);
    }

    #[Scope]
    public function active(Builder $query, bool $value = true): void
    {
        if ($value) {
            $query->whereNull('finished_at');
        } else {
            $query->whereNotNull('finished_at');
        }
    }

    public function finalize(): void
    {
        $this->passengerTrips()
            ->where('status', PassengerTripStatus::InProgress)
            ->update([
                'status' => PassengerTripStatus::WaitFeedback,
            ]);

        $this->update(['finished_at' => now()]);
    }
}
