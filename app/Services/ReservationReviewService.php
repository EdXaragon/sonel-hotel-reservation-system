<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReservationReviewService
{
    public function __construct(
        protected BillingService $billingService,
        protected AuditLogService $auditLogService,
        protected NotificationService $notificationService
    ) {
    }

    public function approve(
        int $reservationId,
        User $staff
    ): Reservation {
        $this->authorizeStaff($staff);

        return DB::transaction(function () use ($reservationId, $staff) {
            $reservation = Reservation::query()
                ->with(['guest.user', 'room.roomType'])
                ->lockForUpdate()
                ->findOrFail($reservationId);

            if ($reservation->status !== 'pending') {
                throw ValidationException::withMessages([
                    'reservation' => 'Only pending reservations can be approved.',
                ]);
            }

            $oldStatus = $reservation->status;

            $reservation->update([
                'status' => 'approved',
            ]);

            $this->billingService->createForReservation($reservation->id);

            $this->auditLogService->record(
                $staff,
                'approved',
                'reservations',
                $reservation,
                'Staff approved reservation ' . $reservation->booking_reference,
                ['status' => $oldStatus],
                ['status' => 'approved']
            );

            $this->notificationService->notifyBookingApproved(
                $reservation->fresh(['guest.user', 'room.roomType'])
            );

            return $reservation->fresh();
        }, 3);
    }

    public function reject(
        int $reservationId,
        User $staff,
        string $reason
    ): Reservation {
        $this->authorizeStaff($staff);

        return DB::transaction(function () use (
            $reservationId,
            $staff,
            $reason
        ) {
            $reservation = Reservation::query()
                ->with('guest.user')
                ->lockForUpdate()
                ->findOrFail($reservationId);

            if ($reservation->status !== 'pending') {
                throw ValidationException::withMessages([
                    'reservation' => 'Only pending reservations can be rejected.',
                ]);
            }

            if (trim($reason) === '') {
                throw ValidationException::withMessages([
                    'reason' => 'A rejection reason is required.',
                ]);
            }

            $oldStatus = $reservation->status;

            $reservation->update([
                'status' => 'rejected',
            ]);

            $this->auditLogService->record(
                $staff,
                'rejected',
                'reservations',
                $reservation,
                'Reservation rejected: ' . $reason,
                ['status' => $oldStatus],
                ['status' => 'rejected']
            );

            $this->notificationService->notifyGuest(
                $reservation,
                'Your reservation was rejected. Reason: ' . $reason
            );

            return $reservation->fresh();
        }, 3);
    }

    private function authorizeStaff(User $staff): void
    {
        if (!in_array($staff->role, ['staff', 'admin'], true)) {
            throw ValidationException::withMessages([
                'authorization' => 'Only Staff or Admin can review reservations.',
            ]);
        }
    }
}
