<?php

namespace App\Services;

use App\Models\Reservation;
use App\Notifications\ReservationStatusNotification;

class NotificationService
{
    public function notifyGuest(
        Reservation $reservation,
        string $message
    ): void {
        $guest = $reservation->guest;
        $user = $guest?->user;

        if (!$user) {
            return;
        }

        $user->notify(
            new ReservationStatusNotification(
                $message,
                $reservation->id,
                $reservation->booking_reference
            )
        );
    }

    public function notifyBookingApproved(
        Reservation $reservation
    ): void {
        $guest = $reservation->guest;
        $firstName = $guest?->full_name
            ?? $guest?->user?->name
            ?? 'Guest';

        $firstName = explode(' ', trim($firstName))[0];

        $room = $reservation->room;
        $roomType = $room?->roomType?->name ?? 'Room';

        $aircon = $reservation->has_aircon
            ? 'with Aircon'
            : 'without Aircon';

        $roomDetails = ($room?->room_number ?? 'N/A')
            . ' — ' . $roomType . ' ' . $aircon;

        $message = implode("\n", [
            'Sonel Hotel Notification',
            '',
            'Booking Approved',
            '',
            "Good day, {$firstName}!",
            '',
            'Your reservation has been approved!',
            '',
            'Booking Details',
            '',
            'Booking Reference: ' . $reservation->booking_reference,
            'Room: ' . $roomDetails,
            'Check-in: ' . $reservation->check_in->format('F d, Y') . ' — 2:00 PM',
            'Check-out: ' . $reservation->check_out->format('F d, Y') . ' — 12:00 PM',
            '',
            'Please arrive at the hotel on your scheduled check-in time.',
            '',
            'Thank you for choosing Sonel Hotel!',
        ]);

        $this->notifyGuest($reservation, $message);
    }
}
