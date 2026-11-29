<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.25em] text-amber-400">
                    Sonel Hotel
                </p>
                <h2 class="mt-1 text-xl font-bold text-white">
                    Guest Dashboard
                </h2>
            </div>

            <a href="{{ route('reservations.search') }}"
               class="rounded-xl bg-blue-950 px-5 py-3 text-sm font-bold text-white shadow-md transition hover:bg-blue-900">
                + Book a Room
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">

            {{-- ALERT MESSAGES --}}
            @if (session('success'))
                <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                    <p class="font-bold">Please check the following:</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- WELCOME BANNER --}}
            <div class="relative overflow-hidden rounded-3xl bg-blue-950 px-7 py-10 shadow-xl sm:px-10">
                <div class="absolute -right-16 -top-20 h-64 w-64 rounded-full bg-amber-400 opacity-10"></div>
                <div class="absolute -bottom-24 right-32 h-56 w-56 rounded-full bg-white opacity-5"></div>

                <div class="relative z-10 flex flex-col justify-between gap-7 md:flex-row md:items-center">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.3em] text-amber-400">
                            Welcome to Sonel Hotel
                        </p>

                        <h1 class="mt-3 text-3xl font-extrabold text-white sm:text-4xl">
                            Hello, {{ auth()->user()->name }}!
                        </h1>

                        <p class="mt-3 max-w-xl text-sm leading-6 text-blue-100 sm:text-base">
                            Your stay starts here. Manage your reservations,
                            monitor payments, and keep track of your booking information.
                        </p>

                        <a href="{{ route('reservations.search') }}"
                           class="mt-6 inline-flex items-center rounded-xl bg-amber-400 px-6 py-3 text-sm font-bold text-blue-950 shadow transition hover:bg-amber-300">
                            Explore Available Rooms
                            <span class="ml-2">→</span>
                        </a>
                    </div>

                    <div class="hidden text-right md:block">
                        <p class="text-sm font-medium text-blue-200">Your comfort</p>
                        <p class="mt-1 text-3xl font-bold text-amber-400">Our Priority</p>
                    </div>
                </div>
            </div>

            {{-- GUEST NOTIFICATIONS --}}
            @include('guest.notifications')

            {{-- RESERVATIONS --}}
            <section class="space-y-5">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-amber-600">
                            Booking Overview
                        </p>
                        <h2 class="mt-1 text-2xl font-extrabold text-blue-950">
                            My Reservations
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Manage and monitor your current and previous stays.
                        </p>
                    </div>

                    <a href="{{ route('reservations.search') }}"
                       class="text-sm font-bold text-blue-900 transition hover:text-amber-600">
                        Make a New Booking →
                    </a>
                </div>

                @if ($reservations->isEmpty())
                    <div class="rounded-2xl border border-slate-200 bg-white px-6 py-14 text-center shadow-sm">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-blue-50 text-3xl">
                            🏨
                        </div>

                        <h3 class="mt-5 text-xl font-bold text-blue-950">
                            No Reservations Yet
                        </h3>

                        <p class="mx-auto mt-2 max-w-md text-sm text-slate-500">
                            You haven't made a reservation yet.
                            Explore our available rooms and plan your next stay.
                        </p>

                        <a href="{{ route('reservations.search') }}"
                           class="mt-6 inline-flex rounded-xl bg-blue-950 px-6 py-3 text-sm font-bold text-white transition hover:bg-blue-900">
                            Find Available Rooms
                        </a>
                    </div>
                @else
                    <div class="space-y-7">
                        @foreach ($reservations as $reservation)
                            @php
                                $statusColors = [
                                    'pending' => 'bg-amber-100 text-amber-800',
                                    'approved' => 'bg-blue-100 text-blue-800',
                                    'confirmed' => 'bg-green-100 text-green-800',
                                    'checked_in' => 'bg-indigo-100 text-indigo-800',
                                    'checked_out' => 'bg-slate-200 text-slate-700',
                                    'cancellation_requested' => 'bg-orange-100 text-orange-800',
                                    'cancelled' => 'bg-red-100 text-red-800',
                                    'rejected' => 'bg-red-100 text-red-800',
                                ];

                                $statusClass = $statusColors[$reservation->status]
                                    ?? 'bg-slate-100 text-slate-700';

                                $latestCancellation = $reservation->cancellations
                                    ->sortByDesc('created_at')
                                    ->first();

                                $canRequestCancellation = in_array(
                                    $reservation->status,
                                    ['pending', 'approved', 'confirmed'],
                                    true
                                );

                                $hasPayment = $reservation->billing
                                    && (float) $reservation->billing->paid_amount > 0;

                                $billing = $reservation->billing;

                                $remainingBalance = $billing
                                    ? max(
                                        0,
                                        (float) $billing->total_amount -
                                        (float) $billing->paid_amount
                                    )
                                    : 0;
                            @endphp

                            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:shadow-lg">

                                {{-- RESERVATION HEADER --}}
                                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 bg-slate-50 px-6 py-5">
                                    <div>
                                        <p class="text-xs font-bold uppercase tracking-widest text-slate-500">
                                            Booking Reference
                                        </p>
                                        <h3 class="mt-1 text-xl font-extrabold tracking-wide text-blue-950">
                                            {{ $reservation->booking_reference }}
                                        </h3>
                                    </div>

                                    <span class="inline-flex rounded-full px-4 py-2 text-xs font-bold {{ $statusClass }}">
                                        {{ ucwords(str_replace('_', ' ', $reservation->status)) }}
                                    </span>
                                </div>

                                <div class="space-y-6 p-6">

                                    {{-- STAY INFORMATION --}}
                                    <div>
                                        <p class="mb-4 text-xs font-bold uppercase tracking-widest text-amber-600">
                                            Reservation Information
                                        </p>

                                        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                                            <div class="rounded-xl bg-slate-50 p-4">
                                                <p class="text-xs font-semibold text-slate-500">Room</p>
                                                <p class="mt-2 font-bold text-blue-950">
                                                    {{ $reservation->room->room_number }}
                                                    - {{ $reservation->room->roomType->name }}
                                                </p>
                                            </div>

                                            <div class="rounded-xl bg-slate-50 p-4">
                                                <p class="text-xs font-semibold text-slate-500">Check-in</p>
                                                <p class="mt-2 font-bold text-blue-950">
                                                    {{ $reservation->check_in->format('M d, Y') }}
                                                </p>
                                                <p class="mt-1 text-xs text-slate-500">2:00 PM</p>
                                            </div>

                                            <div class="rounded-xl bg-slate-50 p-4">
                                                <p class="text-xs font-semibold text-slate-500">Check-out</p>
                                                <p class="mt-2 font-bold text-blue-950">
                                                    {{ $reservation->check_out->format('M d, Y') }}
                                                </p>
                                                <p class="mt-1 text-xs text-slate-500">12:00 PM</p>
                                            </div>

                                            <div class="rounded-xl bg-slate-50 p-4">
                                                <p class="text-xs font-semibold text-slate-500">Number of Guests</p>
                                                <p class="mt-2 font-bold text-blue-950">
                                                    {{ $reservation->guest_count }} Guest(s)
                                                </p>
                                            </div>

                                            <div class="rounded-xl bg-slate-50 p-4">
                                                <p class="text-xs font-semibold text-slate-500">Room Option</p>
                                                <p class="mt-2 font-bold text-blue-950">
                                                    {{ $reservation->has_aircon ? 'With Aircon' : 'Without Aircon' }}
                                                </p>
                                            </div>

                                            <div class="rounded-xl bg-slate-50 p-4">
                                                <p class="text-xs font-semibold text-slate-500">Booking Date</p>
                                                <p class="mt-2 font-bold text-blue-950">
                                                    {{ $reservation->created_at->format('M d, Y') }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- TOTAL AND BOOKING BUTTON --}}
                                    <div class="flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 pt-5">
                                        <div>
                                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                                                Total Reservation Amount
                                            </p>
                                            <p class="mt-1 text-2xl font-extrabold text-blue-950">
                                                ₱{{ number_format((float) $reservation->total_amount, 2) }}
                                            </p>
                                        </div>

                                        <a href="{{ route('reservations.confirmation', $reservation->id) }}"
                                           class="rounded-xl border border-blue-950 px-5 py-3 text-sm font-bold text-blue-950 transition hover:bg-blue-950 hover:text-white">
                                            View Booking Details
                                        </a>
                                    </div>

                                    {{-- PAYMENT DETAILS --}}
                                    @if ($billing)
                                        <div class="overflow-hidden rounded-2xl border border-blue-100">
                                            <div class="bg-blue-950 px-5 py-4">
                                                <h4 class="font-bold text-white">
                                                    Payment Details
                                                </h4>
                                                <p class="mt-1 text-xs text-blue-200">
                                                    Track your payments and remaining balance.
                                                </p>
                                            </div>

                                            <div class="space-y-5 p-5">
                                                <div class="grid gap-4 sm:grid-cols-3">
                                                    <div>
                                                        <p class="text-xs font-semibold text-slate-500">Billing Reference</p>
                                                        <p class="mt-2 break-all text-sm font-bold text-blue-950">
                                                            {{ $billing->billing_reference }}
                                                        </p>
                                                    </div>

                                                    <div>
                                                        <p class="text-xs font-semibold text-slate-500">Amount Paid</p>
                                                        <p class="mt-2 text-lg font-extrabold text-green-700">
                                                            ₱{{ number_format((float) $billing->paid_amount, 2) }}
                                                        </p>
                                                    </div>

                                                    <div>
                                                        <p class="text-xs font-semibold text-slate-500">Remaining Balance</p>
                                                        <p class="mt-2 text-lg font-extrabold text-blue-950">
                                                            ₱{{ number_format($remainingBalance, 2) }}
                                                        </p>
                                                    </div>
                                                </div>

                                                <div class="border-t border-slate-100 pt-4">
                                                    <p class="mb-2 text-xs font-semibold text-slate-500">
                                                        Billing Status
                                                    </p>

                                                    <span class="inline-flex rounded-full px-3 py-1.5 text-xs font-bold
                                                        {{ $billing->status === 'paid'
                                                            ? 'bg-green-100 text-green-800'
                                                            : ($billing->status === 'partially_paid'
                                                                ? 'bg-amber-100 text-amber-800'
                                                                : 'bg-slate-100 text-slate-700') }}">
                                                        {{ ucfirst(str_replace('_', ' ', $billing->status)) }}
                                                    </span>
                                                </div>

                                                {{-- PAYMENT HISTORY --}}
                                                <div class="border-t border-slate-100 pt-5">
                                                    <h5 class="font-bold text-blue-950">
                                                        Payment History
                                                    </h5>

                                                    @forelse ($billing->payments->sortByDesc('created_at') as $payment)
                                                        <div class="mt-3 rounded-xl border border-slate-200 p-4">
                                                            <div class="flex flex-wrap items-center justify-between gap-3">
                                                                <p class="text-lg font-extrabold text-blue-950">
                                                                    ₱{{ number_format((float) $payment->amount, 2) }}
                                                                </p>

                                                                <span class="rounded-full px-3 py-1 text-xs font-bold
                                                                    {{ $payment->status === 'verified'
                                                                        ? 'bg-green-100 text-green-800'
                                                                        : ($payment->status === 'rejected'
                                                                            ? 'bg-red-100 text-red-800'
                                                                            : 'bg-amber-100 text-amber-800') }}">
                                                                    {{ ucfirst($payment->status) }}
                                                                </span>
                                                            </div>

                                                            <p class="mt-2 text-sm text-slate-600">
                                                                Method:
                                                                {{ strtoupper(str_replace('_', ' ', $payment->payment_method)) }}
                                                            </p>

                                                            <p class="mt-1 text-xs text-slate-500">
                                                                Submitted:
                                                                {{ $payment->created_at->format('M d, Y h:i A') }}
                                                            </p>

                                                            @if ($payment->rejection_reason)
                                                                <p class="mt-3 rounded-lg bg-red-50 p-3 text-sm text-red-700">
                                                                    Staff remark: {{ $payment->rejection_reason }}
                                                                </p>
                                                            @endif
                                                        </div>
                                                    @empty
                                                        <p class="mt-3 text-sm text-slate-500">
                                                            No payments submitted yet.
                                                        </p>
                                                    @endforelse
                                                </div>

                                                {{-- PAYMENT FORM --}}
                                                @if ($remainingBalance > 0)
                                                    <div class="border-t border-slate-100 pt-5">
                                                        <h5 class="font-bold text-blue-950">
                                                            Submit a Payment
                                                        </h5>

                                                        <p class="mt-1 text-sm text-slate-500">
                                                            Enter the amount you want to pay. Staff must verify your payment before it is recorded as paid.
                                                        </p>

                                                        <form action="{{ route('guest.payments.store', $billing->id) }}"
                                                              method="POST"
                                                              enctype="multipart/form-data"
                                                              class="mt-5 space-y-4">
                                                            @csrf

                                                            <div>
                                                                <label class="mb-2 block text-sm font-semibold text-slate-700">
                                                                    Payment Method
                                                                </label>

                                                                <select name="payment_method"
                                                                        required
                                                                        class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-900 focus:ring-blue-900">
                                                                    <option value="">Select payment method</option>
                                                                    <option value="cash">Cash</option>
                                                                    <option value="gcash">GCash</option>
                                                                    <option value="bank_transfer">Bank Transfer</option>
                                                                </select>
                                                            </div>

                                                            <div>
                                                                <label class="mb-2 block text-sm font-semibold text-slate-700">
                                                                    Amount to Pay (₱)
                                                                </label>

                                                                <input type="number"
                                                                       name="amount"
                                                                       min="0.01"
                                                                       max="{{ number_format($remainingBalance, 2, '.', '') }}"
                                                                       step="0.01"
                                                                       required
                                                                       class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-900 focus:ring-blue-900"
                                                                       placeholder="Enter payment amount">

                                                                <p class="mt-2 text-xs text-slate-500">
                                                                    Maximum amount: ₱{{ number_format($remainingBalance, 2) }}
                                                                </p>
                                                            </div>

                                                            <div>
                                                                <label class="mb-2 block text-sm font-semibold text-slate-700">
                                                                    Payment Proof (Optional)
                                                                </label>

                                                                <input type="file"
                                                                       name="proof"
                                                                       accept=".jpg,.jpeg,.png,.pdf"
                                                                       class="w-full rounded-xl border border-slate-300 bg-white p-2 text-sm">

                                                                <p class="mt-2 text-xs text-slate-500">
                                                                    Accepted formats: JPG, JPEG, PNG, PDF. Maximum size: 5 MB.
                                                                </p>
                                                            </div>

                                                            <button type="submit"
                                                                    onclick="return confirm('Are you sure you want to submit this payment?')"
                                                                    class="rounded-xl bg-blue-950 px-6 py-3 text-sm font-bold text-white transition hover:bg-blue-900">
                                                                Submit Payment
                                                            </button>
                                                        </form>
                                                    </div>
                                                @else
                                                    <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm font-semibold text-green-800">
                                                        ✓ This reservation is fully paid. Thank you!
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @else
                                        @if (in_array($reservation->status, ['approved', 'confirmed', 'checked_in', 'checked_out'], true))
                                            <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                                                Billing information is not available yet. Please contact hotel staff.
                                            </div>
                                        @endif
                                    @endif

                                    {{-- CANCELLATION INFORMATION --}}
                                    @if ($latestCancellation)
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                                            <h5 class="font-bold text-blue-950">
                                                Latest Cancellation Request
                                            </h5>

                                            <p class="mt-3 text-sm text-slate-600">
                                                Reason: {{ $latestCancellation->reason }}
                                            </p>

                                            <p class="mt-2 text-sm text-slate-600">
                                                Request Status:
                                                <span class="font-bold text-blue-950">
                                                    {{ ucfirst($latestCancellation->status) }}
                                                </span>
                                            </p>

                                            @if ($latestCancellation->review_notes)
                                                <p class="mt-2 text-sm text-slate-600">
                                                    Staff notes: {{ $latestCancellation->review_notes }}
                                                </p>
                                            @endif
                                        </div>
                                    @endif

                                    {{-- CANCELLATION REQUEST --}}
                                    @if ($reservation->status === 'cancellation_requested')
                                        <div class="rounded-xl border border-orange-200 bg-orange-50 p-4 text-sm font-medium text-orange-800">
                                            Your cancellation request is waiting for staff review.
                                        </div>

                                    @elseif ($canRequestCancellation && $hasPayment)
                                        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                                            This reservation has a payment recorded.
                                            Please contact hotel staff for cancellation and refund review.
                                        </div>

                                    @elseif ($canRequestCancellation)
                                        <div class="border-t border-slate-100 pt-5">
                                            <h5 class="font-bold text-blue-950">
                                                Request Cancellation
                                            </h5>

                                            <p class="mt-1 text-sm text-slate-500">
                                                Select the reason that best describes your request.
                                                Staff will review your submission.
                                            </p>

                                            <form action="{{ route('guest.reservations.cancel', $reservation->id) }}"
                                                  method="POST"
                                                  class="mt-4 space-y-4">
                                                @csrf

                                                <div>
                                                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                                                        Cancellation Reason
                                                    </label>

                                                    <select name="reason"
                                                            required
                                                            class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-900 focus:ring-blue-900">
                                                        <option value="">Select a reason</option>
                                                        <option value="My travel plans have changed.">My travel plans have changed.</option>
                                                        <option value="I need to adjust my travel dates.">I need to adjust my travel dates.</option>
                                                        <option value="I selected incorrect booking details.">I selected incorrect booking details.</option>
                                                        <option value="I have made another reservation.">I have made another reservation.</option>
                                                        <option value="I would like to make changes to my stay.">I would like to make changes to my stay.</option>
                                                        <option value="Other personal arrangements.">Other personal arrangements.</option>
                                                    </select>
                                                </div>

                                                <button type="submit"
                                                        onclick="return confirm('Are you sure you want to request cancellation of this reservation?')"
                                                        class="rounded-xl bg-red-700 px-5 py-3 text-sm font-bold text-white transition hover:bg-red-800">
                                                    Request Cancellation
                                                </button>
                                            </form>
                                        </div>
                                    @endif

                                </div>
                            </article>
                        @endforeach
                    </div>

                    @if ($reservations instanceof \Illuminate\Pagination\LengthAwarePaginator)
                        <div class="mt-6">
                            {{ $reservations->links() }}
                        </div>
                    @endif
                @endif
            </section>

            {{-- FOOTER --}}
            <div class="border-t border-slate-200 py-6 text-center">
                <p class="text-xs font-medium tracking-wide text-slate-400">
                    SONEL HOTEL · YOUR COMFORT, OUR PRIORITY
                </p>
            </div>

        </div>
    </div>
</x-app-layout>
