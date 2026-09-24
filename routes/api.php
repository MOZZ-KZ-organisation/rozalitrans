<?php

use App\Enums\UserRole;
use App\Http\Controllers\API;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Middleware\RoleMiddleware;

Route::prefix('auth')
    ->controller(API\AuthController::class)
    ->group(function () {
        Route::post('/register', 'register');
        Route::post('/login', 'login');
        Route::get('/me', 'profile')->middleware('auth:sanctum');
    });

Route::get('/news', [API\NewsController::class, 'index']);

Route::post('/fcm-token', API\FcmTokenController::class)
    ->middleware('auth:sanctum');

Route::prefix('trips/driver')
    ->controller(API\DriverBusTripController::class)
    ->middleware([
        'auth:sanctum',
        RoleMiddleware::using(UserRole::Driver),
    ])
    ->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'store');
        Route::put('/', 'update');
        Route::patch('/{busStop}', 'arrivedToStop');
    });

Route::prefix('trips/passenger')
    ->controller(API\PassengerTripController::class)
    ->middleware([
        'auth:sanctum',
        RoleMiddleware::using(UserRole::Passenger),
    ])
    ->group(function () {
        Route::get('/', 'index');
        Route::post('/plannedGo', 'plannedGo');
        Route::post('/boarded', 'boarded');
        Route::post('/feedback', 'feedback');
        Route::delete('/', 'cancel');
    });

Route::prefix('companies')
    ->controller(API\CompanyController::class)
    ->middleware('auth:sanctum')
    ->group(function () {
        Route::get('/', 'show');
        Route::post('/select-route', 'selectRoute');
        Route::post('/select-stop', 'selectStop');
    });
