<?php

use App\Jobs\PlanBusTrips;
use Illuminate\Support\Facades\Schedule;

Schedule::everyMinute()->job(PlanBusTrips::class);
