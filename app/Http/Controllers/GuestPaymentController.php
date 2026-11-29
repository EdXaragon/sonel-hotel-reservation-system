<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GuestPaymentController extends Controller
{
    public function __construct(
        private PaymentService $paymentService
    ) {}

    public function store(Request $request, int $billingId): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user->role === 'guest', 403);

        $billing = Billing::with('reservation.guest')
            ->findOrFail($billingId);

        abort_unless(
            $billing->reservation->guest->user_id === $user->id,
            403
        );

        $validated = $request->validate([
            'payment_method' => [
                'required',
                'in:cash,gcash,bank_transfer',
            ],
            'amount' => [
                'required',
                'numeric',
                'gt:0',
            ],
            'proof' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:5120',
            ],
        ]);

        $proofPath = $request->hasFile('proof')
            ? $request->file('proof')->store('payment-proofs', 'public')
            : null;

        try {
            $this->paymentService->submitPayment(
                $billingId,
                $user,
                $validated['payment_method'],
                (float) $validated['amount'],
                $proofPath
            );
        } catch (\Throwable $exception) {
            if ($proofPath) {
                Storage::disk('public')->delete($proofPath);
            }

            throw $exception;
        }

        return redirect()
            ->route('guest.dashboard')
            ->with('success', 'Payment submitted successfully. Please wait for staff verification.');
    }
}
