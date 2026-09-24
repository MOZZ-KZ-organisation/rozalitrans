<?php

namespace App\Notifications;

use App\Models\PassengerTrip;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use NotificationChannels\Fcm\FcmChannel;
use NotificationChannels\Fcm\FcmMessage;
use NotificationChannels\Fcm\Resources\Notification as FcmNotification;

class TripPlannedNotification extends Notification
{
    use Queueable;

    public function __construct(private readonly PassengerTrip $trip) {}

    public function via(object $notifiable): array
    {
        return [FcmChannel::class];
    }

    public function toFcm(User $notifiable): FcmMessage
    {
        $busRoute = $this->trip->busTrip->busRoute;
        $time = Carbon::parse($busRoute->planned_time)->format('H:i');

        $startStop = $notifiable->busStop()->first();
        $finishStop = $busRoute->stops()->where('is_end', true)->first();

        return new FcmMessage(
            notification: new FcmNotification(
                title: 'Запланирована поездка',
                body: "Здравствуйте! На $time у Вас запланирована поездка по маршруту $startStop->address-$finishStop->address. Вы поедите?"
            )
        );
    }
}
