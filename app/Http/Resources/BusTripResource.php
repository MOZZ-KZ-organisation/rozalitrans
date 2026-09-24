<?php

namespace App\Http\Resources;

use App\Models\BusTrip;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin BusTrip
 */
class BusTripResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'started_at' => $this->started_at,
            'driver_latitude' => $this->driver_latitude,
            'driver_longitude' => $this->driver_longitude,
            'driver' => new UserResource($this->driver),
            'current_stop' => new BusStopResource($this->currentStop),
            'route' => new BusRouteResource(
                $this->whenLoaded('busRoute')
            ),
        ];
    }
}
