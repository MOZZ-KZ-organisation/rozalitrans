<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum PassengerTripStatus: string implements HasLabel
{
    case Planned = 'planned';
    case Pending = 'pending';
    case InProgress = 'in_progress';
    case WaitFeedback = 'wait_feedback';
    case Completed = 'completed';
    case Canceled = 'canceled';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Planned => 'Запланирована',
            self::Pending => 'Ожидает посадки',
            self::InProgress => 'В пути',
            self::WaitFeedback => 'Ожидает оценки',
            self::Completed => 'Завершена',
            self::Canceled => 'Отменена',
        };
    }
}
