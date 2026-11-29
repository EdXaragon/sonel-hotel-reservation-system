<?php

namespace App\Services;

use App\Models\Room;
use Illuminate\Database\Eloquent\Collection;

class AvailabilityChecker
{
    public function availableRooms(
        string $checkIn,
        string $checkOut,
        int $guestCount,
        bool $hasAircon
    ): Collection {
        return Room::query()
            ->with([
                'roomType.prices' => function ($query) use ($hasAircon) {
                    $query->where('has_aircon', $hasAircon);
                },
            ])
            ->where('capacity', '>=', $guestCount)
            ->whereHas('roomType.prices', function ($query) use ($hasAircon) {
                $query->where('has_aircon', $hasAircon);
            })
            ->withCount([
                'reservations as has_conflicting_reservation' => function ($query) use ($checkIn, $checkOut) {
                    $query
                        ->whereNotIn('status', ['cancelled', 'rejected'])
                        ->whereDate('check_in', '<', $checkOut)
                        ->whereDate('check_out', '>', $checkIn);
                },
            ])
            ->orderBy('capacity')
            ->orderBy('room_number')
            ->get();
    }
}
