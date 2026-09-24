<?php

namespace App\Filament\Resources;

use App\Enums\UserRole;
use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Spatie\Permission\Models\Role;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $modelLabel = 'пользователь';

    protected static ?string $pluralModelLabel = 'пользователи';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('first_name')
                    ->label('Имя')
                    ->required(),

                TextInput::make('last_name')
                    ->label('Фамилия')
                    ->required(),

                TextInput::make('phone')
                    ->label('Номер телефона')
                    ->regex('/^[0-9]+$/')
                    ->required(),

                TextInput::make('password')
                    ->label('Пароль')
                    ->password()
                    ->revealable()
                    ->required(fn (string $operation) => $operation == 'create')
                    ->dehydrated(fn ($state) => filled($state))
                    ->helperText(function ($operation) {
                        return $operation == 'edit'
                            ? 'Оставьте пустым, если не хотите изменить пароль'
                            : '';
                    }),

                Select::make('roles')
                    ->label('Роль')
                    ->options(UserRole::class)
                    ->multiple()
                    ->maxItems(1)
                    ->required()
                    ->relationship('roles', 'name')
                    ->preload()
                    ->getOptionLabelFromRecordUsing(function (Role $role) {
                        return UserRole::from($role->name)->getLabel();
                    }),

                Select::make('bus_route_id')
                    ->label('Маршрут')
                    ->relationship('busRoute', 'name')
                    ->searchable()
                    ->preload()
                    ->visible(fn (?User $record) => $record?->hasRole(UserRole::Driver)),

                Select::make('bus_stop_id')
                    ->label('Остановка')
                    ->relationship('busStop', 'name')
                    ->searchable()
                    ->preload()
                    ->visible(fn (?User $record) => $record?->hasRole(UserRole::Passenger)),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Имя и фамилия')
                    ->searchable(),

                Tables\Columns\TextColumn::make('phone')
                    ->label('Телефон')
                    ->searchable(),

                Tables\Columns\TextColumn::make('roles.name')
                    ->label('Роль')
                    ->sortable()
                    ->formatStateUsing(function (string $state) {
                        return UserRole::from($state)->getLabel();
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Зарегистрирован')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('id', 'desc');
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
