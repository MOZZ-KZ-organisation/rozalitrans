<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BusStop extends Model
{
    use HasFactory;

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'is_end' => 'boolean',
    ];

    public function newQuery(): Builder
    {
        return parent::newQuery()->orderByRaw('sort IS NULL, sort ASC');
    }

    public function busRoute(): BelongsTo
    {
        return $this->belongsTo(BusRoute::class);
    }

    public function passengers(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function activeTrips(): HasMany
    {
        return $this->hasMany(BusTrip::class, 'current_stop_id');
    }
}
