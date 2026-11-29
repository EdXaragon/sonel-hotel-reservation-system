<?php

namespace App\Services;

use App\Models\Billing;
use App\Models\Reservation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BillingService
{
    public function createForReservation(
        int $reservationId
    ): Billing {
        return DB::transaction(function () use ($reservationId) {

            $reservation = Reservation::query()
                ->lockForUpdate()
                ->findOrFail($reservationId);

            if ($reservation->status !== 'approved') {
                throw ValidationException::withMessages([
                    'reservation' => 'Only approved reservations can be billed.',
                ]);
            }

            $existingBilling = Billing::where(
                'reservation_id',
                $reservation->id
            )->first();

            if ($existingBilling) {
                return $existingBilling;
            }

            do {
                $reference = 'BILL-' . now()->format('Y') . '-'
                    . strtoupper(Str::random(8));
            } while (
                Billing::where('billing_reference', $reference)->exists()
            );

            return Billing::create([
                'reservation_id' => $reservation->id,
                'billing_reference' => $reference,
                'total_amount' => $reservation->total_amount,
                'paid_amount' => 0,
                'status' => 'unpaid',
                'due_date' => null,
            ]);

        }, 3);
    }
}
