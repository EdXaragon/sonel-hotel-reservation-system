<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReservationStayService
{
    public function __construct(
        private AuditLogService $auditLogService
    ) {
    }

    public function checkIn(int $reservationId, User $staff): Reservation
    {
        $this->authorizeStaff($staff);

        return DB::transaction(function () use ($reservationId, $staff) {
            $reservation = Reservation::query()
                ->lockForUpdate()
                ->findOrFail($reservationId);

            if ($reservation->status !== 'confirmed') {
                throw ValidationException::withMessages([
                    'reservation' => 'Only confirmed reservations can be checked in.',
                ]);
            }

            $today = now('Asia/Manila')->toDateString();
            $checkInDate = $reservation->check_in->toDateString();
            $checkOutDate = $reservation->check_out->toDateString();

            if ($today < $checkInDate) {
                throw ValidationException::withMessages([
                    'check_in' => 'Check-in is only allowed on or after the scheduled check-in date.',
                ]);
            }

            if ($today >= $checkOutDate) {
                throw ValidationException::withMessages([
                    'check_in' => 'Check-in is no longer allowed on or after the scheduled check-out date.',
                ]);
            }

            $room = Room::query()
                ->lockForUpdate()
                ->findOrFail($reservation->room_id);

            if ($room->status !== 'available') {
                throw ValidationException::withMessages([
                    'room' => 'The room must be available before check-in.',
                ]);
            }

            $hasConflictingReservation = Reservation::query()
                ->where('room_id', $reservation->room_id)
                ->where('id', '!=', $reservation->id)
                ->whereIn('status', ['confirmed', 'checked_in'])
                ->whereDate('check_in', '<', $checkOutDate)
                ->whereDate('check_out', '>', $checkInDate)
                ->exists();

            if ($hasConflictingReservation) {
                throw ValidationException::withMessages([
                    'room' => 'The room has another conflicting reservation.',
                ]);
            }

            $oldStatus = $reservation->status;

            $reservation->update([
                'status' => 'checked_in',
            ]);

            $room->update([
                'status' => 'occupied',
            ]);

            $this->auditLogService->record(
                $staff,
                'reservation_checked_in',
                'reservations',
                $reservation,
                'Guest checked in for reservation ' . $reservation->booking_reference,
                [
                    'reservation_status' => $oldStatus,
                    'room_status' => 'available',
                ],
                [
                    'reservation_status' => 'checked_in',
                    'room_status' => 'occupied',
                ]
            );

            return $reservation->fresh();
        }, 3);
    }

    public function checkOut(int $reservationId, User $staff): Reservation
    {
        $this->authorizeStaff($staff);

        return DB::transaction(function () use ($reservationId, $staff) {
            $reservation = Reservation::query()
                ->lockForUpdate()
                ->findOrFail($reservationId);

            $wasCheckedIn = $reservation->status === 'checked_in';
            $wasMissedCheckIn = $reservation->status === 'confirmed';

            if (! $wasCheckedIn && ! $wasMissedCheckIn) {
                throw ValidationException::withMessages([
                    'reservation' => 'Only checked-in or overdue confirmed reservations can be checked out.',
                ]);
            }

            $today = now('Asia/Manila')->toDateString();
            $checkOutDate = $reservation->check_out->toDateString();

            if ($today < $checkOutDate) {
                throw ValidationException::withMessages([
                    'check_out' => 'Check-out is only allowed on or after the scheduled check-out date.',
                ]);
            }

            $room = Room::query()
                ->lockForUpdate()
                ->findOrFail($reservation->room_id);

            if ($wasCheckedIn && $room->status !== 'occupied') {
                throw ValidationException::withMessages([
                    'room' => 'The room must be occupied before check-out.',
                ]);
            }

            $oldStatus = $reservation->status;
            $oldRoomStatus = $room->status;

            $reservation->update([
                'status' => 'checked_out',
            ]);

            // Only update the room if this reservation was actually checked in.
            // A missed check-in must not affect a room possibly used by another guest.
            if ($wasCheckedIn) {
                $room->update([
                    'status' => 'needs_cleaning',
                ]);
            }

            $this->auditLogService->record(
                $staff,
                'reservation_checked_out',
                'reservations',
                $reservation,
                'Guest checked out for reservation ' . $reservation->booking_reference,
                [
                    'reservation_status' => $oldStatus,
                    'room_status' => $oldRoomStatus,
                ],
                [
                    'reservation_status' => 'checked_out',
                    'room_status' => $room->fresh()->status,
                ]
            );

            return $reservation->fresh();
        }, 3);
    }

    private function authorizeStaff(User $user): void
    {
        if (! in_array($user->role, ['staff', 'admin'], true)) {
            throw ValidationException::withMessages([
                'authorization' => 'Only staff or administrators can process guest stays.',
            ]);
        }
    }
}
