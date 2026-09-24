<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFcmTokenRequest;
use Illuminate\Support\Facades\Auth;

class FcmTokenController extends Controller
{
    public function __invoke(StoreFcmTokenRequest $request)
    {
        Auth::user()
            ->fcmTokens()
            ->firstOrCreate(
                $request->safe()->only(['token'])
            );
    }
}
