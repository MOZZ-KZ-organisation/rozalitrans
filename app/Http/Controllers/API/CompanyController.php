<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\CompanyResource;
use App\Models\BusRoute;
use App\Models\BusStop;
use App\Models\Company;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CompanyController extends Controller
{
    public function show(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:255',
        ]);

        $company = Company::where($validated)->with([
            'busRoutes.stops' => function (HasMany $query) {
                $query->where('is_end', false);
            },
            'busRoutes.stops.passengers',
        ])->first();

        if (! $company) {
            abort(404);
        }

        return new CompanyResource($company);
    }

    public function selectRoute(Request $request): void
    {
        $validated = $request->validate([
            'route_id' => ['required', 'integer', Rule::exists(BusRoute::class, 'id')],
        ]);

        Auth::user()->update([
            'bus_route_id' => $validated['route_id'],
        ]);
    }

    public function selectStop(Request $request): void
    {
        $validated = $request->validate([
            'stop_id' => ['required', 'integer', Rule::exists(BusStop::class, 'id')],
        ]);

        Auth::user()->update([
            'bus_stop_id' => $validated['stop_id'],
        ]);
    }
}
