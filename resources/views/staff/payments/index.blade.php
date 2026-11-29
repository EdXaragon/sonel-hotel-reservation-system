<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-semibold text-gray-800">
                Sonel Hotel - Payment Management
            </h2>

            <a href="{{ route('staff.dashboard') }}"
               class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100">
                Back to Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="rounded-lg bg-green-100 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-lg bg-red-100 p-4 text-red-800">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- PAGE HEADER -->
            <div class="rounded-xl bg-white p-6 shadow-sm">
                <h1 class="text-2xl font-bold text-gray-900">
                    Payment Management
                </h1>

                <p class="mt-2 text-gray-600">
                    Manage online guest payments and record walk-in payments.
                </p>
            </div>

            <!-- WALK-IN PAYMENT FORM -->
            <div class="overflow-hidden rounded-xl bg-white shadow-sm">
                <div class="border-b border-gray-200 px-6 py-5">
                    <h3 class="text-lg font-bold text-gray-900">
                        Record Walk-in Payment
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Record cash or other payments received from walk-in guests.
                        These payments will be automatically marked as verified.
                    </p>
                </div>

                <div class="p-6">
                    @if ($walkInReservations->isEmpty())
                        <div class="rounded-lg bg-gray-50 p-6 text-center">
                            <h4 class="font-semibold text-gray-800">
                                No Unpaid Walk-in Reservations
                            </h4>

                            <p class="mt-2 text-sm text-gray-500">
                                Walk-in reservations with an outstanding balance
                                will appear here.
                            </p>
                        </div>
                    @else
                        <form action="{{ route('staff.payments.walk-in.store') }}"
                              method="POST"
                              class="space-y-5">
                            @csrf

                            <div>
                                <label for="billing_id"
                                       class="block text-sm font-semibold text-gray-700">
                                    Select Walk-in Reservation
                                </label>

                                <select name="billing_id"
                                        id="billing_id"
                                        required
                                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">Choose a reservation</option>

                                    @foreach ($walkInReservations as $reservation)
                                        @php
                                            $remaining = (float) $reservation->billing->total_amount
                                                - (float) $reservation->billing->paid_amount;
                                        @endphp

                                        <option value="{{ $reservation->billing->id }}"
                                            {{ old('billing_id') == $reservation->billing->id ? 'selected' : '' }}>
                                            {{ $reservation->booking_reference }}
                                            — {{ $reservation->guest->full_name }}
                                            — Room {{ $reservation->room->room_number }}
                                            — Balance: ₱{{ number_format($remaining, 2) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="grid gap-5 sm:grid-cols-2">
                                <div>
                                    <label for="payment_method"
                                           class="block text-sm font-semibold text-gray-700">
                                        Payment Method
                                    </label>

                                    <select name="payment_method"
                                            id="payment_method"
                                            required
                                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="cash" {{ old('payment_method') === 'cash' ? 'selected' : '' }}>
                                            Cash
                                        </option>

                                        <option value="gcash" {{ old('payment_method') === 'gcash' ? 'selected' : '' }}>
                                            GCash
                                        </option>

                                        <option value="bank_transfer" {{ old('payment_method') === 'bank_transfer' ? 'selected' : '' }}>
                                            Bank Transfer
                                        </option>
                                    </select>
                                </div>

                                <div>
                                    <label for="amount"
                                           class="block text-sm font-semibold text-gray-700">
                                        Amount Received (₱)
                                    </label>

                                    <input type="number"
                                           name="amount"
                                           id="amount"
                                           value="{{ old('amount') }}"
                                           min="0.01"
                                           step="0.01"
                                           required
                                           placeholder="Enter amount received"
                                           class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                </div>
                            </div>

                            <div class="rounded-lg bg-blue-50 p-4 text-sm text-blue-800">
                                <strong>Reminder:</strong>
                                Walk-in payments are recorded and automatically
                                verified by the staff member. Partial payments
                                are also accepted.
                            </div>

                            <div class="flex justify-end">
                                <button type="submit"
                                        onclick="return confirm('Are you sure you want to record this walk-in payment?')"
                                        class="rounded-lg bg-blue-950 px-6 py-3 text-sm font-semibold text-white hover:bg-blue-900">
                                    Record Payment
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>

            <!-- PAYMENT TRANSACTIONS -->
            <div class="overflow-hidden rounded-xl bg-white shadow-sm">
                <div class="border-b border-gray-200 px-6 py-5">
                    <h3 class="text-lg font-bold text-gray-900">
                        Payment Transactions
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Review online guest submissions and view recorded walk-in payments.
                    </p>
                </div>

                <div class="p-6">
                    @if ($payments->isEmpty())
                        <div class="rounded-lg bg-gray-50 p-8 text-center">
                            <h4 class="text-lg font-semibold text-gray-800">
                                No Payments Found
                            </h4>

                            <p class="mt-2 text-gray-500">
                                Payment transactions will appear here.
                            </p>
                        </div>
                    @else
                        <div class="space-y-5">
                            @foreach ($payments as $payment)
                                @php
                                    $reservation = $payment->billing->reservation;
                                    $guest = $reservation->guest;

                                    $totalAmount = (float) $payment->billing->total_amount;
                                    $paidAmount = (float) $payment->billing->paid_amount;
                                    $remainingBalance = max(0, $totalAmount - $paidAmount);

                                    $statusColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'verified' => 'bg-green-100 text-green-800',
                                        'rejected' => 'bg-red-100 text-red-800',
                                    ];
                                @endphp

                                <div class="rounded-xl border border-gray-200 p-5">
                                    <div class="flex flex-wrap items-start justify-between gap-3">
                                        <div>
                                            <p class="text-sm text-gray-500">
                                                Payment ID #{{ $payment->id }}
                                            </p>

                                            <h4 class="mt-1 text-lg font-bold text-blue-950">
                                                {{ $payment->billing->billing_reference }}
                                            </h4>
                                        </div>

                                        <span class="rounded-full px-3 py-1 text-sm font-semibold {{ $statusColors[$payment->status] ?? 'bg-gray-100 text-gray-700' }}">
                                            {{ ucfirst($payment->status) }}
                                        </span>
                                    </div>

                                    <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                                        <div>
                                            <p class="text-sm text-gray-500">Guest Name</p>
                                            <p class="mt-1 font-semibold text-gray-800">
                                                {{ $guest->full_name }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-sm text-gray-500">Guest Email</p>
                                            <p class="mt-1 font-semibold text-gray-800">
                                                {{ $guest->email ?? 'Not provided' }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-sm text-gray-500">Booking Reference</p>
                                            <p class="mt-1 font-semibold text-gray-800">
                                                {{ $reservation->booking_reference }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-sm text-gray-500">Room</p>
                                            <p class="mt-1 font-semibold text-gray-800">
                                                {{ $reservation->room->room_number }}
                                                - {{ $reservation->room->roomType->name }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-sm text-gray-500">Payment Method</p>
                                            <p class="mt-1 font-semibold text-gray-800">
                                                {{ strtoupper(str_replace('_', ' ', $payment->payment_method)) }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-sm text-gray-500">Amount Received</p>
                                            <p class="mt-1 text-lg font-bold text-blue-950">
                                                ₱{{ number_format((float) $payment->amount, 2) }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-sm text-gray-500">Date Submitted</p>
                                            <p class="mt-1 font-semibold text-gray-800">
                                                {{ $payment->created_at->format('M d, Y h:i A') }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-sm text-gray-500">Billing Total</p>
                                            <p class="mt-1 font-semibold text-gray-800">
                                                ₱{{ number_format($totalAmount, 2) }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-sm text-gray-500">Total Paid</p>
                                            <p class="mt-1 font-semibold text-green-700">
                                                ₱{{ number_format($paidAmount, 2) }}
                                            </p>
                                        </div>

                                        <div class="rounded-lg bg-orange-50 p-3">
                                            <p class="text-sm font-semibold text-orange-800">
                                                Remaining Balance
                                            </p>

                                            <p class="mt-1 text-xl font-bold text-orange-900">
                                                ₱{{ number_format($remainingBalance, 2) }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-sm text-gray-500">Billing Status</p>
                                            <p class="mt-1 font-semibold text-gray-800">
                                                {{ ucfirst(str_replace('_', ' ', $payment->billing->status)) }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-sm text-gray-500">Booking Source</p>
                                            <p class="mt-1 font-semibold text-gray-800">
                                                {{ ucfirst(str_replace('_', ' ', $reservation->booking_source)) }}
                                            </p>
                                        </div>
                                    </div>

                                    @if ($payment->proof_path)
                                        <div class="mt-5 rounded-lg bg-gray-50 p-4">
                                            <p class="text-sm font-semibold text-gray-700">
                                                Uploaded Payment Proof
                                            </p>

                                            <a href="{{ asset('storage/' . $payment->proof_path) }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="mt-2 inline-block text-sm font-semibold text-blue-700 underline">
                                                View Payment Proof
                                            </a>
                                        </div>
                                    @else
                                        <p class="mt-5 text-sm text-gray-500">
                                            No payment proof uploaded.
                                        </p>
                                    @endif

                                    @if ($payment->rejection_reason)
                                        <div class="mt-4 rounded-lg bg-red-50 p-4 text-sm text-red-800">
                                            Rejection Reason:
                                            {{ $payment->rejection_reason }}
                                        </div>
                                    @endif

                                    @if ($payment->status === 'pending')
                                        <div class="mt-5 flex flex-wrap gap-3 border-t border-gray-200 pt-5">
                                            <form action="{{ route('staff.payments.verify', $payment->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Are you sure you want to verify this payment?')">
                                                @csrf

                                                <button type="submit"
                                                        class="rounded-lg bg-green-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-green-800">
                                                    Verify Payment
                                                </button>
                                            </form>

                                            <form action="{{ route('staff.payments.reject', $payment->id) }}"
                                                  method="POST"
                                                  class="flex flex-wrap items-center gap-2">
                                                @csrf

                                                <input type="text"
                                                       name="rejection_reason"
                                                       required
                                                       maxlength="1000"
                                                       placeholder="Enter rejection reason"
                                                       class="min-w-0 rounded-lg border-gray-300 text-sm shadow-sm">

                                                <button type="submit"
                                                        onclick="return confirm('Are you sure you want to reject this payment?')"
                                                        class="rounded-lg bg-red-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-red-800">
                                                    Reject Payment
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <div class="mt-5 border-t border-gray-200 pt-4 text-sm text-gray-500">
                                            @if ($payment->status === 'verified')
                                                Verified by:
                                                {{ $payment->verifiedBy?->name ?? 'Staff' }}

                                                @if ($payment->verified_at)
                                                    on {{ $payment->verified_at->format('M d, Y h:i A') }}
                                                @endif
                                            @else
                                                Reviewed by:
                                                {{ $payment->verifiedBy?->name ?? 'Staff' }}
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6">
                            {{ $payments->links() }}
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
