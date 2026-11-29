<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ReservationStatusNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $message,
        public int $reservationId,
        public string $bookingReference
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'message' => $this->message,
            'reservation_id' => $this->reservationId,
            'booking_reference' => $this->bookingReference,
        ];
    }
}
