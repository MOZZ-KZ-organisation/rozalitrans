<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum UserRole: string implements HasLabel
{
    case Admin = 'admin';
    case Driver = 'driver';
    case Passenger = 'passenger';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Admin => 'Администратор',
            self::Driver => 'Водитель',
            self::Passenger => 'Пассажир',
        };
    }
}
