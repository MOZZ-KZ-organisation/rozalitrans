<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BusRouteResource\Pages;
use App\Forms\Components\Map;
use App\Models\BusRoute;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Http;

class BusRouteResource extends Resource
{
    protected static ?string $model = BusRoute::class;

    protected static ?string $navigationIcon = 'heroicon-o-globe-europe-africa';

    protected static ?string $modelLabel = 'маршрут';

    protected static ?string $pluralModelLabel = 'маршруты';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Map::make('map'),

                TextInput::make('name')
                    ->label('Название')
                    ->required(),

                TimePicker::make('planned_time')
                    ->label('Время отправки уведомления')
                    ->seconds(false),

                Select::make('company_id')
                    ->label('Компания')
                    ->relationship('company', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                Repeater::make('stops')
                    ->label('Остановки')
                    ->addActionLabel('Добавить остановку')
                    ->relationship('stops', function (Builder $query) {
                        $query->where('is_end', false);
                    })
                    ->orderColumn()
                    ->reorderableWithButtons()
                    ->columnSpanFull()
                    ->required()
                    ->minItems(2)
                    ->schema(
                        static::getBusStopFormSchema(false)
                    )
                    ->afterStateUpdated(function ($state, Set $set) {
                        $points = collect($state)
                            ->map(fn (array $stop) => [
                                (float) $stop['longitude'],
                                (float) $stop['latitude'],
                            ])
                            ->filter(fn (array $stop) => $stop[0] != 0 && $stop[1] != 0)
                            ->values();

                        $set('map', $points);
                    }),

                Repeater::make('end_stop')
                    ->label('Конечная')
                    ->addable(false)
                    ->deletable(false)
                    ->relationship('stops', function (Builder $query) {
                        $query->where('is_end', true);
                    })
                    ->columnSpanFull()
                    ->required()
                    ->minItems(1)
                    ->schema(
                        static::getBusStopFormSchema(true)
                    ),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Название'),

                TextColumn::make('drivers.name')
                    ->label('Водители')
                    ->searchable()
                    ->wrap(),

                TextColumn::make('stops.name')
                    ->label('Остановки')
                    ->searchable()
                    ->wrap(),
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
            'index' => Pages\ListBusRoutes::route('/'),
            'create' => Pages\CreateBusRoute::route('/create'),
            'edit' => Pages\EditBusRoute::route('/{record}/edit'),
        ];
    }

    private static function getBusStopFormSchema(bool $isEnd): array
    {
        return [
            Hidden::make('is_end')->default($isEnd),

            TextInput::make('name')
                ->label('Название')
                ->required(),

            Group::make([
                TextInput::make('latitude')
                    ->label('Широта')
                    ->required()
                    ->numeric()
                    ->minValue(-90)
                    ->maxValue(90)
                    ->live(),

                TextInput::make('longitude')
                    ->label('Долгота')
                    ->required()
                    ->numeric()
                    ->minValue(-180)
                    ->maxValue(180)
                    ->live(),
            ])->columns(2),

            Select::make('search_address')
                ->hiddenLabel()
                ->placeholder('Поиск адреса')
                ->searchable()
                ->getSearchResultsUsing(static::searchAddress(...))
                ->live()
                ->dehydrated(false)
                ->afterStateUpdated(function ($state, Set $set) {
                    if (blank($state)) {
                        return;
                    }

                    $location = explode(' ', $state);

                    $set('latitude', $location[1]);
                    $set('longitude', $location[0]);
                }),
        ];
    }

    private static function searchAddress(string $search): array
    {
        $response = Http::withHeaders([
            'Referer' => config('app.url'),
        ])->get('https://geocode-maps.yandex.ru/v1', [
            'apikey' => config('services.yandex_maps.geocoder_key'),
            'geocode' => $search,
            'format' => 'json',
        ]);

        $places = $response->collect('response.GeoObjectCollection.featureMember');

        return $places->mapWithKeys(function ($place) {
            $location = data_get($place, 'GeoObject.Point.pos');
            $address = data_get($place, 'GeoObject.metaDataProperty.GeocoderMetaData.text');

            return [$location => $address];
        })->toArray();
    }
}
