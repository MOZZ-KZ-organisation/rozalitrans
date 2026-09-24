<?php

namespace App\Filament\Resources\BusTripResource\RelationManagers;

use App\Models\PassengerTrip;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class PassengerTripsRelationManager extends RelationManager
{
    protected static string $relationship = 'passengerTrips';

    protected static ?string $title = '';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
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
            ->headerActions([
                // Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                // Tables\Actions\EditAction::make(),
                // Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                // Tables\Actions\BulkActionGroup::make([
                //     Tables\Actions\DeleteBulkAction::make(),
                // ]),
            ]);
    }
}
