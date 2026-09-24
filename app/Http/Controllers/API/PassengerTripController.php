<?php

namespace App\Http\Controllers\API;

use App\Enums\PassengerTripStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\BusTrip\CancelBusTripRequest;
use App\Http\Requests\BusTrip\FeedbackBusTripRequest;
use App\Http\Resources\BusTripResource;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Auth;

class PassengerTripController extends Controller implements HasMiddleware
{
    public function index()
    {
        $busTrip = Auth::user()
            ->passengerTrips()
            ->whereIn('status', [
                PassengerTripStatus::Planned,
                PassengerTripStatus::Pending,
                PassengerTripStatus::InProgress,
            ])
            ->first()
            ?->busTrip;

        $busTrip?->load([
            'busRoute.stops.passengers',
            'currentStop.passengers',
        ]);

        if (! $busTrip) {
            return response()->noContent();
        }

        return new BusTripResource($busTrip);
    }

    public function plannedGo(): void
    {
        Auth::user()
            ->passengerTrips()
            ->where('status', PassengerTripStatus::Planned)
            ->update([
                'status' => PassengerTripStatus::Pending,
            ]);
    }

    public function boarded(): void
    {
        Auth::user()
            ->passengerTrips()
            ->active()
            ->where('status', PassengerTripStatus::Pending)
            ->update([
                'status' => PassengerTripStatus::InProgress,
                'boarded_at' => now(),
            ]);
    }

    public function cancel(CancelBusTripRequest $request): void
    {
        Auth::user()
            ->passengerTrips()
            ->whereIn('status', [
                PassengerTripStatus::Planned,
                PassengerTripStatus::Pending,
            ])
            ->update([
                'status' => PassengerTripStatus::Canceled,
                'canceled_at' => now(),
                'cancel_reason' => $request->safe()->input('reason'),
            ]);
    }

    public function feedback(FeedbackBusTripRequest $request): void
    {
        Auth::user()
            ->passengerTrips()
            ->where('status', PassengerTripStatus::WaitFeedback)
            ->update([
                'status' => PassengerTripStatus::Completed,
                ...$request->safe()->all(),
            ]);
    }

    public static function middleware(): array
    {
        return [
            function (Request $request, Closure $next) {
                if (! $request->user()->bus_stop_id) {
                    abort(403, 'No bus stop selected');
                }

                return $next($request);
            },
        ];
    }
}
