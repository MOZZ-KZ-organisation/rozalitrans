<?php

namespace App\Notifications;

use App\Models\BusTrip;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use NotificationChannels\Fcm\FcmChannel;
use NotificationChannels\Fcm\FcmMessage;
use NotificationChannels\Fcm\Resources\Notification as FcmNotification;

class BusComingToStopNotification extends Notification
{
    use Queueable;

    public function __construct(private readonly BusTrip $trip) {}

    public function via(object $notifiable): array
    {
        return [FcmChannel::class];
    }

    public function toFcm($notifiable): FcmMessage
    {
        return new FcmMessage(
            notification: new FcmNotification(
                title: 'Автобус на пути к вам',
                body: "Номер автобуса: {$this->trip->driver->bus_number}"
            )
        );
    }
}
