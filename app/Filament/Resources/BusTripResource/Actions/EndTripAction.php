<?php

namespace App\Filament\Resources\BusTripResource\Actions;

use App\Models\BusTrip;
use Filament\Tables\Actions\Action;

class EndTripAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'end_trip';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->requiresConfirmation();

        $this->label('Завершить поездку');

        $this->hidden(function (BusTrip $record) {
            return filled($record->finished_at);
        });

        $this->action(function (BusTrip $record) {
            $record->finalize();
        });
    }
}
