<x-app-layout>
    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-5xl mx-auto px-6 lg:px-8">

            {{-- HEADER --}}
            <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">
                        Reservation Details
                    </h1>
                    <p class="mt-2 text-gray-600">
                        View complete booking information.
                    </p>
                </div>

                <a href="{{ route('admin.reservations.index') }}"
                   class="bg-gray-700 text-white px-5 py-2 rounded-lg hover:bg-gray-800 text-center">
                    Back to Reservations
                </a>
            </div>

            {{-- BOOKING INFORMATION --}}
            <div class="bg-white rounded-xl shadow p-6 mb-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                    <h2 class="text-xl font-bold text-gray-800">
                        Booking Information
                    </h2>

                    @php
                        $statusColors = [
                            'pending' => 'bg-yellow-100 text-yellow-800',
                            'approved' => 'bg-blue-100 text-blue-800',
                            'rejected' => 'bg-red-100 text-red-800',
                            'checked_in' => 'bg-green-100 text-green-800',
                            'checked_out' => 'bg-gray-200 text-gray-800',
                            'cancelled' => 'bg-red-100 text-red-800',
                        ];
                    @endphp

                    <span class="inline-flex px-4 py-2 rounded-full text-sm font-semibold {{ $statusColors[$reservation->status] ?? 'bg-gray-100 text-gray-700' }}">
                        {{ ucwords(str_replace('_', ' ', $reservation->status)) }}
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <p class="text-sm text-gray-500">Booking Reference</p>
                        <p class="font-bold text-gray-800 mt-1">
                            {{ $reservation->booking_reference }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Booking Source</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ ucwords(str_replace('_', ' ', $reservation->booking_source ?? 'N/A')) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Date Created</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $reservation->created_at?->format('F d, Y h:i A') ?? 'N/A' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Created By</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $reservation->createdBy?->name ?? 'Guest Online Booking' }}
                        </p>
                    </div>

                </div>
            </div>

            {{-- GUEST INFORMATION --}}
            <div class="bg-white rounded-xl shadow p-6 mb-6">
                <h2 class="text-xl font-bold text-gray-800 mb-5">
                    Guest Information
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <p class="text-sm text-gray-500">Full Name</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $reservation->guest?->full_name ?? 'N/A' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Email Address</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $reservation->guest?->email ?? 'N/A' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Contact Number</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $reservation->guest?->contact_number ?? 'N/A' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Address</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $reservation->guest?->address ?? 'N/A' }}
                        </p>
                    </div>

                </div>
            </div>

            {{-- ROOM AND STAY INFORMATION --}}
            <div class="bg-white rounded-xl shadow p-6 mb-6">
                <h2 class="text-xl font-bold text-gray-800 mb-5">
                    Room and Stay Information
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <p class="text-sm text-gray-500">Room Number</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $reservation->room?->room_number ?? 'N/A' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Room Capacity</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $reservation->room?->capacity ?? 'N/A' }} guest(s)
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Check-in Date</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $reservation->check_in?->format('F d, Y') ?? 'N/A' }}
                            — 2:00 PM
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Check-out Date</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $reservation->check_out?->format('F d, Y') ?? 'N/A' }}
                            — 12:00 PM
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Number of Guests</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $reservation->guest_count }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Air Conditioning</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $reservation->has_aircon ? 'With Aircon' : 'Without Aircon' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Room Status</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ ucwords(str_replace('_', ' ', $reservation->room?->status ?? 'N/A')) }}
                        </p>
                    </div>

                </div>
            </div>

            {{-- PAYMENT SUMMARY --}}
            <div class="bg-white rounded-xl shadow p-6 mb-6">
                <h2 class="text-xl font-bold text-gray-800 mb-5">
                    Reservation Amount
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <p class="text-sm text-gray-500">Nightly Rate</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            ₱{{ number_format((float) $reservation->nightly_rate, 2) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Total Reservation Amount</p>
                        <p class="text-2xl font-bold text-blue-700 mt-1">
                            ₱{{ number_format((float) $reservation->total_amount, 2) }}
                        </p>
                    </div>

                </div>
            </div>

            {{-- ADMIN ACCESS NOTICE --}}
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-5">
                <p class="font-semibold text-blue-800">
                    Admin Monitoring Only
                </p>
                <p class="text-sm text-blue-700 mt-1">
                    This page is for viewing reservation information.
                    Reservation approval, rejection, cancellation review,
                    and guest stay processing are handled by Staff.
                </p>
            </div>

        </div>
    </div>
</x-app-layout>
