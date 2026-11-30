<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.25em] text-amber-400">
                    Sonel Hotel
                </p>
                <h2 class="mt-1 text-xl font-bold text-white">
                    Reservation Management
                </h2>
            </div>

            <a href="{{ route('staff.reservations.walk-in.create') }}"
               class="rounded-xl bg-blue-950 px-5 py-3 text-sm font-bold text-white shadow-md transition hover:bg-blue-900">
                + Walk-in Reservation
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">

            {{-- ALERTS --}}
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

            {{-- PAGE HEADING --}}
            <section class="space-y-5">

                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-amber-600">
                            Reservation Overview
                        </p>

                        <h2 class="mt-1 text-2xl font-extrabold text-blue-950">
                            Reservation Management
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            Manage and monitor all guest bookings and cancellation requests.
                        </p>
                    </div>

                    {{-- BACK TO DASHBOARD --}}
                    <a href="{{ route('staff.dashboard') }}"
                       class="inline-flex items-center rounded-xl bg-blue-950 px-5 py-3 text-sm font-bold text-white shadow transition hover:bg-blue-900">
                        <span class="mr-2">←</span>
                        Back to Staff Dashboard
                    </a>
                </div>

                {{-- CANCELLATION REQUESTS --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-100 bg-slate-50 px-6 py-5">
                        <p class="text-xs font-bold uppercase tracking-widest text-amber-600">
                            Guest Requests
                        </p>
                        <h3 class="mt-1 text-xl font-extrabold text-blue-950">
                            Pending Cancellation Requests
                        </h3>
                    </div>

                    <div class="space-y-4 p-6">
                        @forelse ($cancellationRequests as $cancellation)
                            <div class="rounded-xl border border-slate-200 p-5">
                                <div class="grid gap-5 lg:grid-cols-2">
                                    <div>
                                        <p class="font-bold text-blue-950">
                                            {{ $cancellation->reservation->guest->full_name ?? 'Unknown Guest' }}
                                        </p>

                                        <p class="mt-1 text-sm text-slate-500">
                                            Booking: {{ $cancellation->reservation->booking_reference }}
                                        </p>

                                        <p class="mt-1 text-sm text-slate-500">
                                            Room:
                                            {{ $cancellation->reservation->room->room_number ?? 'N/A' }}
                                        </p>

                                        <div class="mt-4 rounded-xl bg-blue-50 p-4">
                                            <p class="text-xs font-bold uppercase tracking-wider text-blue-800">
                                                Guest Cancellation Reason
                                            </p>

                                            <p class="mt-2 text-sm text-blue-950">
                                                {{ $cancellation->reason }}
                                            </p>
                                        </div>

                                        <p class="mt-3 text-xs text-slate-500">
                                            Requested by:
                                            {{ $cancellation->requestedBy->name ?? 'Unknown' }}
                                        </p>
                                    </div>

                                    <div>
                                        <form method="POST"
                                              action="{{ route('staff.cancellations.review', $cancellation->id) }}"
                                              class="space-y-3">
                                            @csrf

                                            <label class="block text-sm font-semibold text-slate-700">
                                                Staff Review Remark
                                            </label>

                                            <select name="review_notes"
                                                    class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-900 focus:ring-blue-900">
                                                <option value="">No additional remark</option>
                                                <option value="Your cancellation request has been reviewed successfully.">Your cancellation request has been reviewed successfully.</option>
                                                <option value="Thank you for informing us in advance.">Thank you for informing us in advance.</option>
                                                <option value="Your reservation cancellation has been processed.">Your reservation cancellation has been processed.</option>
                                                <option value="Your reservation remains active. We look forward to serving you.">Your reservation remains active. We look forward to serving you.</option>
                                                <option value="Please contact us if you need further assistance.">Please contact us if you need further assistance.</option>
                                            </select>

                                            <p class="text-xs text-slate-500">
                                                Select a polite remark for the guest notification.
                                            </p>

                                            <div class="flex flex-wrap gap-2 pt-2">
                                                <button type="submit"
                                                        name="decision"
                                                        value="approve"
                                                        onclick="return confirm('Approve this cancellation request?')"
                                                        class="rounded-xl bg-green-600 px-4 py-3 text-sm font-bold text-white transition hover:bg-green-700">
                                                    Approve Cancellation
                                                </button>

                                                <button type="submit"
                                                        name="decision"
                                                        value="reject"
                                                        onclick="return confirm('Reject this cancellation request?')"
                                                        class="rounded-xl bg-red-700 px-4 py-3 text-sm font-bold text-white transition hover:bg-red-800">
                                                    Reject Cancellation
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="rounded-xl bg-slate-50 px-5 py-8 text-center">
                                <p class="font-semibold text-blue-950">
                                    No Pending Cancellation Requests
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    There are currently no cancellation requests to review.
                                </p>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- SEARCH AND FILTER --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="mb-5">
                        <p class="text-xs font-bold uppercase tracking-widest text-amber-600">
                            Find a Booking
                        </p>
                        <h3 class="mt-1 text-xl font-extrabold text-blue-950">
                            Search and Filter Reservations
                        </h3>
                    </div>

                    <form method="GET"
                          action="{{ route('staff.reservations.index') }}"
                          class="grid gap-4 md:grid-cols-3">

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Search
                            </label>
                            <input type="text"
                                   name="search"
                                   value="{{ request('search') }}"
                                   placeholder="Booking, guest, or room..."
                                   class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-900 focus:ring-blue-900">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Reservation Status
                            </label>
                            <select name="status"
                                    class="w-full rounded-xl border-slate-300 shadow-sm focus:border-blue-900 focus:ring-blue-900">
                                <option value="">All Statuses</option>
                                @foreach ([
                                    'pending',
                                    'approved',
                                    'confirmed',
                                    'checked_in',
                                    'checked_out',
                                    'cancellation_requested',
                                    'cancelled',
                                    'rejected'
                                ] as $status)
                                    <option value="{{ $status }}"
                                        @selected(request('status') === $status)>
                                        {{ ucwords(str_replace('_', ' ', $status)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex items-end gap-2">
                            <button type="submit"
                                    class="rounded-xl bg-blue-950 px-5 py-3 text-sm font-bold text-white transition hover:bg-blue-900">
                                Search
                            </button>

                            <a href="{{ route('staff.reservations.index') }}"
                               class="rounded-xl bg-slate-100 px-5 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-200">
                                Reset
                            </a>
                        </div>
                    </form>
                </div>

                {{-- RESERVATION TABLE --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-100 px-6 py-5">
                        <p class="text-xs font-bold uppercase tracking-widest text-amber-600">
                            Booking Records
                        </p>
                        <h3 class="mt-1 text-xl font-extrabold text-blue-950">
                            All Reservations
                        </h3>
                        <p class="mt-1 text-sm text-slate-500">
                            Review booking details and manage guest stays.
                        </p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-blue-950">
                                <tr>
                                    @foreach (['Booking', 'Guest', 'Room', 'Stay', 'Amount', 'Status', 'Actions'] as $heading)
                                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-white">
                                            {{ $heading }}
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100 bg-white">
                                @forelse ($reservations as $reservation)
                                    <tr class="transition hover:bg-slate-50">
                                        <td class="whitespace-nowrap px-6 py-5">
                                            <p class="font-bold text-blue-950">
                                                {{ $reservation->booking_reference }}
                                            </p>
                                            <p class="mt-1 text-xs text-slate-500">
                                                {{ ucfirst($reservation->booking_source) }}
                                            </p>
                                        </td>

                                        <td class="px-6 py-5">
                                            <p class="font-semibold text-blue-950">
                                                {{ $reservation->guest->full_name ?? 'N/A' }}
                                            </p>
                                            <p class="mt-1 text-xs text-slate-500">
                                                {{ $reservation->guest->email ?? '' }}
                                            </p>
                                        </td>

                                        <td class="whitespace-nowrap px-6 py-5">
                                            <p class="font-semibold text-blue-950">
                                                Room {{ $reservation->room->room_number ?? 'N/A' }}
                                            </p>
                                            <p class="mt-1 text-xs text-slate-500">
                                                {{ $reservation->room->roomType->name ?? 'N/A' }}
                                            </p>
                                            <p class="mt-1 text-xs text-slate-500">
                                                {{ $reservation->has_aircon ? 'With Aircon' : 'Without Aircon' }}
                                            </p>
                                        </td>

                                        <td class="whitespace-nowrap px-6 py-5 text-sm text-slate-600">
                                            <p>{{ \Carbon\Carbon::parse($reservation->check_in)->format('M d, Y') }}</p>
                                            <p>to {{ \Carbon\Carbon::parse($reservation->check_out)->format('M d, Y') }}</p>
                                            <p class="mt-1 text-xs text-slate-400">
                                                {{ $reservation->guest_count }} Guest(s)
                                            </p>
                                        </td>

                                        <td class="whitespace-nowrap px-6 py-5">
                                            <p class="font-bold text-blue-950">
                                                ₱{{ number_format($reservation->total_amount, 2) }}
                                            </p>
                                            <p class="mt-1 text-xs text-slate-500">
                                                Paid: ₱{{ number_format($reservation->billing->paid_amount ?? 0, 2) }}
                                            </p>
                                        </td>

                                        <td class="whitespace-nowrap px-6 py-5">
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

                                                $status = $reservation->status;
                                            @endphp

                                            <span class="inline-flex rounded-full px-3 py-1.5 text-xs font-bold {{ $statusColors[$status] ?? 'bg-slate-100 text-slate-700' }}">
                                                {{ ucwords(str_replace('_', ' ', $status)) }}
                                            </span>
                                        </td>

                                        <td class="min-w-52 px-6 py-5">
                                            <div class="flex flex-col gap-2">
                                                @if ($reservation->status === 'pending')
                                                    <form method="POST"
                                                          action="{{ route('staff.reservations.approve', $reservation->id) }}">
                                                        @csrf
                                                        <button type="submit"
                                                                class="w-full rounded-xl bg-green-600 px-3 py-2.5 text-xs font-bold text-white transition hover:bg-green-700">
                                                            Approve
                                                        </button>
                                                    </form>

                                                    <form method="POST"
                                                          action="{{ route('staff.reservations.reject', $reservation->id) }}"
                                                          class="space-y-2">
                                                        @csrf
                                                        <textarea name="reason"
                                                                  required
                                                                  minlength="3"
                                                                  maxlength="1000"
                                                                  rows="2"
                                                                  placeholder="Reason for rejection..."
                                                                  class="w-full rounded-xl border-slate-300 text-xs shadow-sm focus:border-blue-900 focus:ring-blue-900"></textarea>

                                                        <button type="submit"
                                                                class="w-full rounded-xl bg-red-700 px-3 py-2.5 text-xs font-bold text-white transition hover:bg-red-800">
                                                            Reject
                                                        </button>
                                                    </form>

                                                @elseif ($reservation->status === 'confirmed')
                                                    @if (now('Asia/Manila')->toDateString() >= $reservation->check_out->toDateString())
                                                        <form method="POST"
                                                              action="{{ route('staff.reservations.check-out', $reservation->id) }}">
                                                            @csrf
                                                            <button type="submit"
                                                                    class="w-full rounded-xl bg-amber-400 px-3 py-2.5 text-xs font-bold text-blue-950 transition hover:bg-amber-300">
                                                                Check Out
                                                            </button>
                                                        </form>
                                                    @else
                                                        <form method="POST"
                                                              action="{{ route('staff.reservations.check-in', $reservation->id) }}">
                                                            @csrf
                                                            <button type="submit"
                                                                    class="w-full rounded-xl bg-blue-950 px-3 py-2.5 text-xs font-bold text-white transition hover:bg-blue-900">
                                                                Check In
                                                            </button>
                                                        </form>
                                                    @endif

                                                @elseif ($reservation->status === 'checked_in')
                                                    <form method="POST"
                                                          action="{{ route('staff.reservations.check-out', $reservation->id) }}">
                                                        @csrf
                                                        <button type="submit"
                                                                class="w-full rounded-xl bg-amber-400 px-3 py-2.5 text-xs font-bold text-blue-950 transition hover:bg-amber-300">
                                                            Check Out
                                                        </button>
                                                    </form>

                                                @else
                                                    <span class="text-xs text-slate-400">
                                                        No available actions
                                                    </span>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-12 text-center">
                                            <p class="font-bold text-blue-950">
                                                No Reservations Found
                                            </p>
                                            <p class="mt-1 text-sm text-slate-500">
                                                Try changing your search or filter.
                                            </p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="border-t border-slate-100 p-5">
                        {{ $reservations->links() }}
                    </div>
                </div>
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
