<?php

namespace App\Notifications;

use App\Models\BusTrip;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use NotificationChannels\Fcm\FcmChannel;
use NotificationChannels\Fcm\FcmMessage;
use NotificationChannels\Fcm\Resources\Notification as FcmNotification;

class BusTripStartedNotification extends Notification
{
    use Queueable;

    public function __construct(private readonly BusTrip $busTrip) {}

    public function via(object $notifiable): array
    {
        return [FcmChannel::class];
    }

    public function toFcm($notifiable)
    {
        return new FcmMessage(
            notification: new FcmNotification(
                title: 'Начата поездка по маршруту',
                body: "Номер автобуса: {$this->busTrip->driver->bus_number}"
            )
        );
    }
}
