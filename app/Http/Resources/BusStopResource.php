<?php

namespace App\Http\Resources;

use App\Models\BusStop;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin BusStop
 */
class BusStopResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'sort' => $this->when($this->is_end, function () {
                $maxSort = BusStop::where('bus_route_id', $this->bus_route_id)->max('sort');

                return $maxSort + 1;
            }, $this->sort),
            'passengers' => UserResource::collection(
                $this->whenLoaded('passengers')
            ),
            'is_end' => $this->is_end,
        ];
    }
}
