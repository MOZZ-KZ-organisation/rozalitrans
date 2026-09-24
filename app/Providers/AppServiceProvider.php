<?php

namespace App\Providers;

use Filament\Forms\Components\Select;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::unguard();

        JsonResource::withoutWrapping();

        Blueprint::macro('coordinates', function (?string $prefix = null, bool $nullable = false) {
            $latitudeColumn = $prefix ? "{$prefix}_latitude" : 'latitude';
            $longitudeColumn = $prefix ? "{$prefix}_longitude" : 'longitude';

            $latitude = $this->decimal($latitudeColumn, 10, 8);
            if ($nullable) {
                $latitude->nullable();
            }

            $longitude = $this->decimal($longitudeColumn, 11, 8);
            if ($nullable) {
                $longitude->nullable();
            }
        });

        Select::configureUsing(function (Select $select) {
            $select->native(false);
        });

        Table::$defaultDateTimeDisplayFormat = 'd.m.Y H:i';
    }
}
