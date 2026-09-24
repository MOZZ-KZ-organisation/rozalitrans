<?php

namespace App\Filament\Resources\BusTripResource\Pages;

use App\Filament\Resources\BusTripResource;
use Filament\Resources\Pages\ViewRecord;

class ViewBusTrip extends ViewRecord
{
    protected static string $resource = BusTripResource::class;

    protected static ?string $title = 'Просмотр поездки';
}
