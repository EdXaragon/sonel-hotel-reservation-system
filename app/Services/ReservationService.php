<?php

namespace App\Services;

use App\Models\Guest;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ReservationService
{
    public function __construct(
        private BillingService $billingService
    ) {}

    public function createOnlineReservation(
        User $user,
        int $roomId,
        string $checkIn,
        string $checkOut,
        int $guestCount,
        bool $hasAircon
    ): Reservation {
        if ($checkOut <= $checkIn) {
            throw ValidationException::withMessages([
                'check_out' => 'Check-out must be after check-in.',
            ]);
        }

        return DB::transaction(function () use (
            $user,
            $roomId,
            $checkIn,
            $checkOut,
            $guestCount,
            $hasAircon
        ) {
            $room = Room::query()
                ->with('roomType.prices')
                ->lockForUpdate()
                ->findOrFail($roomId);

            if ($user->role !== 'guest') {
                throw ValidationException::withMessages([
                    'room' => 'Only guest accounts can make online reservations.',
                ]);
            }

            if (!$room->roomType) {
                throw ValidationException::withMessages([
                    'room' => 'Room type is not configured.',
                ]);
            }

            if ($room->status !== 'available') {
                throw ValidationException::withMessages([
                    'room' => 'This room is not currently available.',
                ]);
            }

            if ($guestCount < 1 || $guestCount > $room->capacity) {
                throw ValidationException::withMessages([
                    'guest_count' => 'Guest count exceeds this room capacity.',
                ]);
            }

            $hasConflict = Reservation::query()
                ->where('room_id', $room->id)
                ->whereNotIn('status', ['cancelled', 'rejected'])
                ->whereDate('check_in', '<', $checkOut)
                ->whereDate('check_out', '>', $checkIn)
                ->lockForUpdate()
                ->exists();

            if ($hasConflict) {
                throw ValidationException::withMessages([
                    'room' => 'This room has already been reserved for those dates.',
                ]);
            }

            $price = $room->roomType->prices
                ->firstWhere('has_aircon', $hasAircon);

            if (!$price) {
                throw ValidationException::withMessages([
                    'has_aircon' => 'The selected room option has no configured price.',
                ]);
            }

            $nights = Carbon::parse($checkIn)->diffInDays(
                Carbon::parse($checkOut)
            );

            $nightlyRate = (float) $price->nightly_rate;
            $totalAmount = $nightlyRate * $nights;

            $guest = $user->guestProfile;

            if (!$guest) {
                throw ValidationException::withMessages([
                    'guest' => 'Your guest profile could not be found.',
                ]);
            }

            do {
                $reference = 'SONEL-' . now()->format('Y') . '-'
                    . strtoupper(Str::random(8));
            } while (
                Reservation::where('booking_reference', $reference)->exists()
            );

            return Reservation::create([
                'booking_reference' => $reference,
                'guest_id' => $guest->id,
                'room_id' => $room->id,
                'created_by' => null,
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'guest_count' => $guestCount,
                'has_aircon' => $hasAircon,
                'nightly_rate' => $nightlyRate,
                'total_amount' => $totalAmount,
                'booking_source' => 'online',
                'status' => 'pending',
            ]);
        }, 3);
    }

    public function createWalkInReservation(
        User $staff,
        array $guestDetails,
        int $roomId,
        string $checkIn,
        string $checkOut,
        int $guestCount,
        bool $hasAircon
    ): Reservation {
        if (!in_array($staff->role, ['staff', 'admin'], true)) {
            throw ValidationException::withMessages([
                'staff' => 'Only staff can create walk-in reservations.',
            ]);
        }

        if ($checkOut <= $checkIn) {
            throw ValidationException::withMessages([
                'check_out' => 'Check-out must be after check-in.',
            ]);
        }

        return DB::transaction(function () use (
            $staff,
            $guestDetails,
            $roomId,
            $checkIn,
            $checkOut,
            $guestCount,
            $hasAircon
        ) {
            $room = Room::query()
                ->with('roomType.prices')
                ->lockForUpdate()
                ->findOrFail($roomId);

            if (!$room->roomType) {
                throw ValidationException::withMessages([
                    'room' => 'Room type is not configured.',
                ]);
            }

            if ($room->status !== 'available') {
                throw ValidationException::withMessages([
                    'room' => 'This room is not currently available.',
                ]);
            }

            if ($guestCount < 1 || $guestCount > $room->capacity) {
                throw ValidationException::withMessages([
                    'guest_count' => 'Guest count exceeds this room capacity.',
                ]);
            }

            $hasConflict = Reservation::query()
                ->where('room_id', $room->id)
                ->whereNotIn('status', ['cancelled', 'rejected'])
                ->whereDate('check_in', '<', $checkOut)
                ->whereDate('check_out', '>', $checkIn)
                ->lockForUpdate()
                ->exists();

            if ($hasConflict) {
                throw ValidationException::withMessages([
                    'room' => 'This room has already been reserved for those dates.',
                ]);
            }

            $price = $room->roomType->prices
                ->firstWhere('has_aircon', $hasAircon);

            if (!$price) {
                throw ValidationException::withMessages([
                    'has_aircon' => 'The selected room option has no configured price.',
                ]);
            }

            $nights = Carbon::parse($checkIn)->diffInDays(
                Carbon::parse($checkOut)
            );

            $nightlyRate = (float) $price->nightly_rate;
            $totalAmount = $nightlyRate * $nights;

            $guest = Guest::create([
                'user_id' => null,
                'full_name' => $guestDetails['full_name'],
                'email' => $guestDetails['email'] ?? null,
                'contact_number' => $guestDetails['contact_number'] ?? null,
                'address' => $guestDetails['address'] ?? null,
            ]);

            do {
                $reference = 'SONEL-' . now()->format('Y') . '-'
                    . strtoupper(Str::random(8));
            } while (
                Reservation::where('booking_reference', $reference)->exists()
            );

            $reservation = Reservation::create([
                'booking_reference' => $reference,
                'guest_id' => $guest->id,
                'room_id' => $room->id,
                'created_by' => $staff->id,
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'guest_count' => $guestCount,
                'has_aircon' => $hasAircon,
                'nightly_rate' => $nightlyRate,
                'total_amount' => $totalAmount,
                'booking_source' => 'walk_in',
                'status' => 'approved',
            ]);

            $this->billingService->createForReservation($reservation->id);

            return $reservation;
        }, 3);
    }
}
