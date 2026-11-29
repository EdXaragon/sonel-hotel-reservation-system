<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Billing;
use App\Models\Payment;
use App\Models\Reservation;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(
        private PaymentService $paymentService
    ) {}

    public function index(): View
    {
        $payments = Payment::with([
            'billing.reservation.guest',
            'billing.reservation.room.roomType',
            'verifiedBy',
        ])
            ->latest()
            ->paginate(15);

        $walkInReservations = Reservation::query()
            ->with([
                'guest',
                'room.roomType',
                'billing',
            ])
            ->where('booking_source', 'walk_in')
            ->whereHas('billing', function ($query) {
                $query->whereIn('status', ['unpaid', 'partially_paid']);
            })
            ->orderByDesc('created_at')
            ->get();

        return view('staff.payments.index', compact(
            'payments',
            'walkInReservations'
        ));
    }

    public function recordWalkInPayment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'billing_id' => [
                'required',
                'integer',
                'exists:billings,id',
            ],
            'payment_method' => [
                'required',
                'in:cash,gcash,bank_transfer',
            ],
            'amount' => [
                'required',
                'numeric',
                'gt:0',
                'decimal:0,2',
            ],
        ]);

        $this->paymentService->recordWalkInPayment(
            (int) $validated['billing_id'],
            $request->user(),
            $validated['payment_method'],
            (float) $validated['amount']
        );

        return redirect()
            ->route('staff.payments.index')
            ->with('success', 'Walk-in payment successfully recorded and verified.');
    }

    public function verify(int $id): RedirectResponse
    {
        $payment = Payment::findOrFail($id);

        $this->paymentService->verifyPayment(
            $payment->id,
            auth()->user()
        );

        return redirect()
            ->route('staff.payments.index')
            ->with('success', 'Payment successfully verified.');
    }

    public function reject(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => [
                'required',
                'string',
                'max:1000',
            ],
        ]);

        $payment = Payment::findOrFail($id);

        $this->paymentService->rejectPayment(
            $payment->id,
            auth()->user(),
            $validated['rejection_reason']
        );

        return redirect()
            ->route('staff.payments.index')
            ->with('success', 'Payment has been rejected.');
    }
}
