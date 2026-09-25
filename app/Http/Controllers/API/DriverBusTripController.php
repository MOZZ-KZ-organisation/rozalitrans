<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\BusTrip\UpdateBusTripRequest;
use App\Http\Resources\BusTripResource;
use App\Models\BusStop;
use App\Models\BusTrip;
use App\Services\BusRouteService;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Auth;

class DriverBusTripController extends Controller implements HasMiddleware
{
    public function index()
    {
        $busRoute = Auth::user()->busRoute;
        $trip = $busRoute->trips()->active()->with([
            'currentStop.passengers' => function (HasMany $query) {
                $query->whereHas(
                    'passengerTrips',
                    fn (Builder $q) => $q->active()
                );
            },
            'busRoute.stops' => function (HasMany $query) {
                $query->whereHas(
                    'passengers.passengerTrips',
                    fn (Builder $q) => $q->active()
                )->orWhere('is_end', true);
            },
            'busRoute.stops.passengers' => function (HasMany $query) {
                $query->whereHas(
                    'passengerTrips',
                    fn (Builder $q) => $q->active()
                );
            },
        ])->first();

        if (! $trip) {
            return response()->noContent();
        }

        return new BusTripResource($trip);
    }

    public function store(): Response
    {
        $busRoute = Auth::user()->busRoute()->with([
            'stops.passengers',
        ])->first();

        $service = new BusRouteService($busRoute);
        $trip = $service->startNewOrPlannedTrip(Auth::user());

        abort_if(
            boolean: is_null($trip),
            code: 400,
            message: 'Active trip exists. Finish it before creating a new one.'
        );

        return response()->noContent();
    }

    public function update(UpdateBusTripRequest $request): Response
    {
        $query = Auth::user()->busRoute->trips()->active();

        $query->update([
            'driver_latitude' => $request->input('latitude'),
            'driver_longitude' => $request->input('longitude'),
        ]);

        return response()->noContent();
    }

    public function arrivedToStop(BusStop $busStop): Response
    {
        $busRoute = Auth::user()->busRoute;

        abort_if(
            boolean: $busStop->bus_route_id != $busRoute->id,
            code: 403,
            message: 'You do not have access to a stop on this bus route'
        );

        abort_if(
            boolean: ! $busRoute->trips()->active()->exists(),
            code: 400,
            message: 'There are no active trips on this route'
        );

        // End the trip if the bus stop was the final stop
        if ($busStop->is_end) {
            $busRoute->trips()->active()->each(function (BusTrip $trip) {
                $trip->finalize();
            });

            return response()->noContent();
        }

        // Update the bus stop at the next one
        $nextStopId = $busRoute->stops()
            ->where('sort', '>', $busStop->sort)
            ->value('id');

        if (! $nextStopId) {
            $nextStopId = $busRoute->stops()
                ->where('is_end', true)
                ->value('id');
        }

        $busRoute->trips()->active()->get()->each(
            fn (BusTrip $trip) => $trip->update(['current_stop_id' => $nextStopId])
        );

        return response()->noContent();
    }

    public static function middleware(): array
    {
        return [
            function (Request $request, Closure $next) {
                if (! $request->user()->bus_route_id) {
                    abort(403, 'No bus route selected');
                }

                return $next($request);
            },
        ];
    }
}