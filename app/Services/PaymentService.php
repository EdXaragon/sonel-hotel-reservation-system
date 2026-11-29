<?php

namespace App\Services;

use App\Models\Billing;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentService
{
    public function __construct(
        protected NotificationService $notificationService,
        protected AuditLogService $auditLogService
    ) {
    }

    public function submitPayment(
        int $billingId,
        User $user,
        string $method,
        float $amount,
        ?string $proofPath = null
    ): Payment {
        return DB::transaction(function () use (
            $billingId,
            $user,
            $method,
            $amount,
            $proofPath
        ) {
            $billing = Billing::query()
                ->lockForUpdate()
                ->findOrFail($billingId);

            if ($billing->reservation->guest->user_id !== $user->id) {
                throw ValidationException::withMessages([
                    'billing' => 'You cannot pay another guest\'s bill.',
                ]);
            }

            if ($billing->status === 'paid') {
                throw ValidationException::withMessages([
                    'amount' => 'This bill is already fully paid.',
                ]);
            }

            if (!in_array($method, ['cash', 'gcash', 'bank_transfer'], true)) {
                throw ValidationException::withMessages([
                    'payment_method' => 'Invalid payment method.',
                ]);
            }

            if (!is_finite($amount) || $amount <= 0) {
                throw ValidationException::withMessages([
                    'amount' => 'Payment amount must be greater than zero.',
                ]);
            }

            $remaining = (float) $billing->total_amount
                - (float) $billing->paid_amount;

            if ($amount > $remaining) {
                throw ValidationException::withMessages([
                    'amount' => 'Payment exceeds the remaining balance.',
                ]);
            }

            $payment = $billing->payments()->create([
                'payment_method' => $method,
                'amount' => $amount,
                'proof_path' => $proofPath,
                'status' => 'pending',
            ]);

            $this->auditLogService->record(
                $user,
                'submitted',
                'payments',
                $payment,
                'Guest submitted a payment of ₱'
                    . number_format($amount, 2),
                null,
                [
                    'status' => 'pending',
                    'amount' => $amount,
                    'payment_method' => $method,
                ]
            );

            return $payment;
        }, 3);
    }

    /**
     * Record a payment received directly from a walk-in guest.
     */
    public function recordWalkInPayment(
        int $billingId,
        User $staff,
        string $method,
        float $amount
    ): Payment {
        return DB::transaction(function () use (
            $billingId,
            $staff,
            $method,
            $amount
        ) {
            if (!in_array($staff->role, ['staff', 'admin'], true)) {
                throw ValidationException::withMessages([
                    'payment' => 'Only authorized staff can record payments.',
                ]);
            }

            $billing = Billing::query()
                ->lockForUpdate()
                ->findOrFail($billingId);

            $reservation = $billing->reservation;

            if ($reservation->booking_source !== 'walk_in') {
                throw ValidationException::withMessages([
                    'billing' => 'Manual payment recording is only available for walk-in reservations.',
                ]);
            }

            if ($billing->status === 'paid') {
                throw ValidationException::withMessages([
                    'amount' => 'This bill is already fully paid.',
                ]);
            }

            if (!in_array($method, ['cash', 'gcash', 'bank_transfer'], true)) {
                throw ValidationException::withMessages([
                    'payment_method' => 'Invalid payment method.',
                ]);
            }

            if (!is_finite($amount) || $amount <= 0) {
                throw ValidationException::withMessages([
                    'amount' => 'Payment amount must be greater than zero.',
                ]);
            }

            $remaining = round(
                (float) $billing->total_amount
                - (float) $billing->paid_amount,
                2
            );

            $amount = round($amount, 2);

            if ($amount > $remaining) {
                throw ValidationException::withMessages([
                    'amount' => 'Payment exceeds the remaining balance.',
                ]);
            }

            // Staff already received the payment, so it is verified immediately.
            $payment = $billing->payments()->create([
                'verified_by' => $staff->id,
                'payment_method' => $method,
                'amount' => $amount,
                'proof_path' => null,
                'status' => 'verified',
                'verified_at' => now(),
            ]);

            $newPaidAmount = round(
                (float) $billing->paid_amount + $amount,
                2
            );

            $billing->update([
                'paid_amount' => $newPaidAmount,
                'status' => $newPaidAmount >= (float) $billing->total_amount
                    ? 'paid'
                    : 'partially_paid',
            ]);

            if ($billing->status === 'paid') {
                $reservation->update([
                    'status' => 'confirmed',
                ]);
            }

            $this->auditLogService->record(
                $staff,
                'recorded',
                'payments',
                $payment,
                'Staff recorded a walk-in payment of ₱'
                    . number_format($amount, 2),
                null,
                [
                    'status' => 'verified',
                    'amount' => $amount,
                    'payment_method' => $method,
                ]
            );

            return $payment->fresh();
        }, 3);
    }

    public function verifyPayment(
        int $paymentId,
        User $staff
    ): Payment {
        return DB::transaction(function () use ($paymentId, $staff) {
            $payment = Payment::query()
                ->lockForUpdate()
                ->findOrFail($paymentId);

            $billing = Billing::query()
                ->lockForUpdate()
                ->findOrFail($payment->billing_id);

            if (!in_array($staff->role, ['staff', 'admin'], true)) {
                throw ValidationException::withMessages([
                    'payment' => 'Only authorized staff can verify payments.',
                ]);
            }

            if ($payment->status !== 'pending') {
                throw ValidationException::withMessages([
                    'payment' => 'This payment has already been reviewed.',
                ]);
            }

            if ($billing->status === 'paid') {
                throw ValidationException::withMessages([
                    'payment' => 'This bill is already fully paid.',
                ]);
            }

            $remaining = (float) $billing->total_amount
                - (float) $billing->paid_amount;

            if ((float) $payment->amount > $remaining) {
                throw ValidationException::withMessages([
                    'payment' => 'The payment exceeds the remaining balance.',
                ]);
            }

            $oldStatus = $payment->status;

            $payment->update([
                'status' => 'verified',
                'verified_by' => $staff->id,
                'verified_at' => now(),
            ]);

            $newPaidAmount = (float) $billing->paid_amount
                + (float) $payment->amount;

            $billing->update([
                'paid_amount' => $newPaidAmount,
                'status' => $newPaidAmount >= (float) $billing->total_amount
                    ? 'paid'
                    : 'partially_paid',
            ]);

            if ($billing->status === 'paid') {
                $billing->reservation()->update([
                    'status' => 'confirmed',
                ]);
            }

            $this->auditLogService->record(
                $staff,
                'verified',
                'payments',
                $payment,
                'Staff verified payment of ₱'
                    . number_format((float) $payment->amount, 2),
                ['status' => $oldStatus],
                ['status' => 'verified']
            );

            $reservation = $billing->reservation()
                ->with('guest.user')
                ->firstOrFail();

            $this->notificationService->notifyGuest(
                $reservation,
                'Payment Verified' . "\n\n"
                . 'Your payment of ₱'
                . number_format((float) $payment->amount, 2)
                . ' has been verified by hotel staff.'
            );

            if ($billing->status === 'paid') {
                $this->notificationService->notifyGuest(
                    $reservation,
                    'Fully Paid' . "\n\n"
                    . 'Your reservation has been fully paid. '
                    . 'Thank you for choosing Sonel Hotel!'
                );
            }

            return $payment->fresh();
        }, 3);
    }

    public function rejectPayment(
        int $paymentId,
        User $staff,
        string $reason
    ): Payment {
        return DB::transaction(function () use ($paymentId, $staff, $reason) {
            if (!in_array($staff->role, ['staff', 'admin'], true)) {
                throw ValidationException::withMessages([
                    'payment' => 'Only authorized staff can reject payments.',
                ]);
            }

            $payment = Payment::query()
                ->lockForUpdate()
                ->findOrFail($paymentId);

            if ($payment->status !== 'pending') {
                throw ValidationException::withMessages([
                    'payment' => 'This payment has already been reviewed.',
                ]);
            }

            $oldStatus = $payment->status;

            $payment->update([
                'status' => 'rejected',
                'verified_by' => $staff->id,
                'rejection_reason' => $reason,
                'verified_at' => now(),
            ]);

            $this->auditLogService->record(
                $staff,
                'rejected',
                'payments',
                $payment,
                'Staff rejected payment. Reason: ' . $reason,
                ['status' => $oldStatus],
                [
                    'status' => 'rejected',
                    'rejection_reason' => $reason,
                ]
            );

            $reservation = $payment->billing
                ->reservation()
                ->with('guest.user')
                ->firstOrFail();

            $this->notificationService->notifyGuest(
                $reservation,
                'Payment Rejected' . "\n\n"
                . 'Your submitted payment of ₱'
                . number_format((float) $payment->amount, 2)
                . ' was rejected.' . "\n\n"
                . 'Reason: ' . $reason
            );

            return $payment->fresh();
        }, 3);
    }
}
