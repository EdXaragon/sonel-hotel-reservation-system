<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\ReservationCancellation;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CancellationService
{
    public function __construct(
        protected AuditLogService $auditLogService,
        protected NotificationService $notificationService
    ) {}

    public function requestCancellation(
        int $reservationId,
        User $guest,
        string $reason
    ): ReservationCancellation {
        if ($guest->role !== 'guest') {
            throw ValidationException::withMessages([
                'reservation' => 'Only guests can request cancellation.',
            ]);
        }

        if (trim($reason) === '') {
            throw ValidationException::withMessages([
                'reason' => 'Cancellation reason is required.',
            ]);
        }

        return DB::transaction(function () use ($reservationId, $guest, $reason) {
            $reservation = Reservation::query()
                ->with('guest')
                ->lockForUpdate()
                ->findOrFail($reservationId);

            if (
                !$reservation->guest ||
                (int) $reservation->guest->user_id !== (int) $guest->id
            ) {
                throw ValidationException::withMessages([
                    'reservation' => 'You cannot cancel this reservation.',
                ]);
            }

            if (!in_array($reservation->status, [
                'pending',
                'approved',
                'confirmed',
            ], true)) {
                throw ValidationException::withMessages([
                    'reservation' => 'This reservation cannot be cancelled.',
                ]);
            }

            $existingRequest = ReservationCancellation::query()
                ->where('reservation_id', $reservation->id)
                ->where('status', 'pending')
                ->exists();

            if ($existingRequest) {
                throw ValidationException::withMessages([
                    'reservation' => 'A cancellation request is already pending.',
                ]);
            }

            $reservation->load('billing');

            if (
                $reservation->billing &&
                (float) $reservation->billing->paid_amount > 0
            ) {
                throw ValidationException::withMessages([
                    'reservation' => 'Please contact staff for cancellation and refund review of a paid reservation.',
                ]);
            }

            $previousStatus = $reservation->status;

            $reservation->update([
                'status' => 'cancellation_requested',
            ]);

            $cancellation = ReservationCancellation::create([
                'reservation_id' => $reservation->id,
                'requested_by' => $guest->id,
                'reason' => trim($reason),
                'previous_status' => $previousStatus,
                'status' => 'pending',
            ]);

            $this->auditLogService->record(
                $guest,
                'cancellation_requested',
                'reservations',
                $reservation,
                'Guest requested reservation cancellation.',
                ['status' => $previousStatus],
                ['status' => 'cancellation_requested']
            );

            $this->notificationService->notifyGuest(
                $reservation,
                'Your cancellation request has been submitted and is waiting for staff review.'
            );

            return $cancellation;
        }, 3);
    }

    public function reviewCancellation(
        int $cancellationId,
        User $staff,
        bool $approve,
        ?string $reviewNotes = null
    ): ReservationCancellation {
        if (!in_array($staff->role, ['staff', 'admin'], true)) {
            throw ValidationException::withMessages([
                'authorization' => 'You are not authorized to review cancellations.',
            ]);
        }

        return DB::transaction(function () use (
            $cancellationId,
            $staff,
            $approve,
            $reviewNotes
        ) {
            $existingCancellation = ReservationCancellation::findOrFail(
                $cancellationId
            );

            $reservation = Reservation::query()
                ->with('guest.user', 'billing')
                ->lockForUpdate()
                ->findOrFail($existingCancellation->reservation_id);

            $cancellation = ReservationCancellation::query()
                ->lockForUpdate()
                ->findOrFail($cancellationId);

            if (
                (int) $cancellation->reservation_id !== (int) $reservation->id ||
                $cancellation->status !== 'pending' ||
                $reservation->status !== 'cancellation_requested'
            ) {
                throw ValidationException::withMessages([
                    'cancellation' => 'This cancellation request has already been reviewed or is no longer valid.',
                ]);
            }

            if (
                $approve &&
                $reservation->billing &&
                (float) $reservation->billing->paid_amount > 0
            ) {
                throw ValidationException::withMessages([
                    'cancellation' => 'A paid reservation requires refund review before cancellation approval.',
                ]);
            }

            $oldStatus = $reservation->status;

            $newStatus = $approve
                ? 'cancelled'
                : $cancellation->previous_status;

            $cancellation->update([
                'reviewed_by' => $staff->id,
                'review_notes' => $reviewNotes,
                'status' => $approve ? 'approved' : 'rejected',
                'reviewed_at' => now(),
            ]);

            $reservation->update([
                'status' => $newStatus,
            ]);

            $this->auditLogService->record(
                $staff,
                $approve ? 'cancellation_approved' : 'cancellation_rejected',
                'reservations',
                $reservation,
                $approve
                    ? 'Staff approved reservation cancellation.'
                    : 'Staff rejected reservation cancellation.',
                ['status' => $oldStatus],
                ['status' => $newStatus]
            );

            $notificationMessage = $approve
                ? 'Your reservation cancellation was approved.'
                : 'Your cancellation request was rejected. Your reservation status has been restored.';

            if (!empty($reviewNotes)) {
                $notificationMessage .= "\n\nStaff remark: " . trim($reviewNotes);
            }

            $this->notificationService->notifyGuest(
                $reservation,
                $notificationMessage
            );

            return $cancellation->fresh();
        }, 3);
    }
}
