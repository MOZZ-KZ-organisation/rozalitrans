<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PassengerTripResource\Pages;
use App\Models\PassengerTrip;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PassengerTripResource extends Resource
{
    protected static ?string $model = PassengerTrip::class;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationLabel = 'Аналитика';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID'),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Пассажир'),

                Tables\Columns\TextColumn::make('status')
                    ->label('Статус'),

                Tables\Columns\TextColumn::make('boarded_at')
                    ->label('Сел в автобус')
                    ->dateTime(),

                Tables\Columns\TextColumn::make('canceled_at')
                    ->label('Отменил поездку')
                    ->dateTime(),

                Tables\Columns\TextColumn::make('cancel_reason')
                    ->label('Причина отмены'),

                Tables\Columns\TextColumn::make('rating')
                    ->label('Оценка поездки')
                    ->formatStateUsing(function (PassengerTrip $record) {
                        return "$record->rating/5";
                    })
                    ->placeholder('Ещё не оценена'),

                Tables\Columns\TextColumn::make('comment')
                    ->label('Примечание к оценке'),
            ])
            ->filters([
                //
            ])
            ->actions([
                // Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPassengerTrips::route('/'),
        ];
    }

    /**
     * Отключает доступ к ресурсу и скрывает его из навигации
     */
    public static function canViewAny(): bool
    {
        return false;
    }
}
