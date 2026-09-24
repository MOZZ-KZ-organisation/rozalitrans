<?php

namespace App\Filament\Resources\PassengerTripResource\Pages;

use App\Filament\Resources\PassengerTripResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPassengerTrips extends ListRecords
{
    protected static string $resource = PassengerTripResource::class;

    protected ?string $heading = 'Аналитика';

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
