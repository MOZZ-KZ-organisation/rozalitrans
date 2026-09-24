<?php

namespace App\Filament\Resources;

use App\Enums\PassengerTripStatus;
use App\Filament\Resources\BusTripResource\Actions\EndTripAction;
use App\Filament\Resources\BusTripResource\Pages;
use App\Filament\Resources\BusTripResource\RelationManagers\PassengerTripsRelationManager;
use App\Models\BusTrip;
use Filament\Forms\Components\DatePicker;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BusTripResource extends Resource
{
    protected static ?string $model = BusTrip::class;

    protected static ?string $navigationIcon = 'heroicon-o-map';

    protected static ?string $modelLabel = 'поездка';

    protected static ?string $pluralModelLabel = 'поездки';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('busRoute.name')
                    ->label('Маршрут'),

                Tables\Columns\TextColumn::make('driver.name')
                    ->label('Водитель'),

                Tables\Columns\TextColumn::make('started_at')
                    ->label('Начало поездки')
                    ->dateTime()
                    ->sortable(),

                Tables\Columns\TextColumn::make('finished_at')
                    ->label('Конец поездки')
                    ->placeholder(function (BusTrip $record) {
                        return $record->currentStop?->address;
                    })
                    ->dateTime()
                    ->sortable(),

                Tables\Columns\TextColumn::make('passengers_count')
                    ->label('Всего пассажиров')
                    ->getStateUsing(function (BusTrip $record) {
                        return $record->passengerTrips()->count();
                    }),

                Tables\Columns\TextColumn::make('cancel_trip_count')
                    ->label('Отменили поездку')
                    ->getStateUsing(function (BusTrip $record) {
                        return $record
                            ->passengerTrips()
                            ->where('status', PassengerTripStatus::Canceled)
                            ->count();
                    }),
            ])
            ->filters([
                Tables\Filters\Filter::make('date')
                    ->form([
                        DatePicker::make('from')
                            ->label('От')
                            ->default(today())
                            ->required(),

                        DatePicker::make('to')
                            ->label('До (необязательно)'),
                    ])
                    ->query(function (Builder $query, array $data) {
                        /** @var Builder<BusTrip> $query */
                        if (blank($data['to'])) {
                            return $query->whereDate('started_at', $data['from']);
                        }

                        return $query
                            ->whereDate('started_at', '>=', $data['from'])
                            ->whereDate('started_at', '<=', $data['to']);
                    }),
            ])
            ->actions([
                EndTripAction::make(),
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('started_at', 'desc')
            ->poll('5s')
            ->emptyStateHeading('Сегодня ещё не было поездок')
            ->filtersTriggerAction(function (Tables\Actions\Action $action) {
                return $action->icon('heroicon-o-calendar');
            });
    }

    public static function getRelations(): array
    {
        return [
            PassengerTripsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBusTrips::route('/'),
            'view' => Pages\ViewBusTrip::route('/{record}'),
        ];
    }
}
