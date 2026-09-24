<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Enums\UserRole;
use App\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'passengers' => Tab::make('Пассажиры')
                ->modifyQueryUsing(function (Builder $query) {
                    $query->role(UserRole::Passenger);
                }),
            'drivers' => Tab::make('Водители')
                ->modifyQueryUsing(function (Builder $query) {
                    $query->role(UserRole::Driver);
                }),
        ];
    }
}
