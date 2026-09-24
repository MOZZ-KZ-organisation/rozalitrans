<?php

namespace App\Http\Resources;

use App\Models\BusRoute;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin BusRoute
 */
class BusRouteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'stops' => BusStopResource::collection(
                $this->whenLoaded('stops')
            ),
        ];
    }
}
