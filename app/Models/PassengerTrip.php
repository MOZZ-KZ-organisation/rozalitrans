<?php

namespace App\Models;

use App\Enums\PassengerTripStatus;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PassengerTrip extends Model
{
    protected $casts = [
        'status' => PassengerTripStatus::class,
        'boarded_at' => 'datetime',
        'canceled_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'passenger_id');
    }

    public function busTrip(): BelongsTo
    {
        return $this->belongsTo(BusTrip::class);
    }

    #[Scope]
    protected function active(Builder $query): void
    {
        $query->whereIn('status', [
            PassengerTripStatus::Pending,
            PassengerTripStatus::InProgress,
        ]);
    }
}
