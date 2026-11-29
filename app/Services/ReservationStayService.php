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
        protected AuditLogService $auditLogService
    ) {}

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
                    'check_in' => 'Check-in is not allowed before the scheduled check-in date.',
                ]);
            }

            if ($today >= $checkOutDate) {
                throw ValidationException::withMessages([
                    'check_in' => 'The scheduled check-out date has already arrived. Check-in is no longer allowed.',
                ]);
            }

            $room = Room::query()
                ->lockForUpdate()
                ->findOrFail($reservation->room_id);

            if ($room->status !== 'available') {
                throw ValidationException::withMessages([
                    'room' => 'This room is not available for check-in.',
                ]);
            }

            $hasOtherOverlappingReservation = $room->reservations()
                ->where('id', '!=', $reservation->id)
                ->whereIn('status', [
                    'pending',
                    'approved',
                    'confirmed',
                    'checked_in',
                    'cancellation_requested',
                ])
                ->whereDate('check_in', '<', $checkOutDate)
                ->whereDate('check_out', '>', $checkInDate)
                ->exists();

            if ($hasOtherOverlappingReservation) {
                throw ValidationException::withMessages([
                    'room' => 'Another active reservation overlaps with this stay.',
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

            if ($reservation->status !== 'checked_in') {
                throw ValidationException::withMessages([
                    'reservation' => 'Only checked-in reservations can be checked out.',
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

            if ($room->status !== 'occupied') {
                throw ValidationException::withMessages([
                    'room' => 'The room must be occupied before check-out.',
                ]);
            }

            $oldStatus = $reservation->status;

            $reservation->update([
                'status' => 'checked_out',
            ]);

            $room->update([
                'status' => 'needs_cleaning',
            ]);

            $this->auditLogService->record(
                $staff,
                'reservation_checked_out',
                'reservations',
                $reservation,
                'Guest checked out for reservation ' . $reservation->booking_reference,
                [
                    'reservation_status' => $oldStatus,
                    'room_status' => 'occupied',
                ],
                [
                    'reservation_status' => 'checked_out',
                    'room_status' => 'needs_cleaning',
                ]
            );

            return $reservation->fresh();
        }, 3);
    }

    private function authorizeStaff(User $staff): void
    {
        if (!in_array($staff->role, ['staff', 'admin'], true)) {
            throw ValidationException::withMessages([
                'authorization' => 'Only Staff or Admin can process check-in and check-out.',
            ]);
        }
    }
}
