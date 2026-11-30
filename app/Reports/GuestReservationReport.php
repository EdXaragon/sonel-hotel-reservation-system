<?php

namespace App\Reports;

use App\Models\Reservation;
use Illuminate\Support\Collection;

class GuestReservationReport
{
    /**
     * Generate a reservation summary for one guest.
     */
    public function generate(int $guestId): array
    {
        $reservations = Reservation::query()
            ->where('guest_id', $guestId)
            ->select(['id', 'guest_id', 'status'])
            ->get();

        return $this->summarize($reservations);
    }

    /**
     * Summarize reservations using their current status.
     */
    public function summarize(Collection $reservations): array
    {
        $statuses = [
            'pending',
            'approved',
            'confirmed',
            'checked_in',
            'checked_out',
            'cancellation_requested',
            'cancelled',
            'rejected',
        ];

        $summary = [
            'total_reservations' => $reservations->count(),
        ];

        foreach ($statuses as $status) {
            $summary[$status] = $reservations
                ->where('status', $status)
                ->count();
        }

        return $summary;
    }
}
