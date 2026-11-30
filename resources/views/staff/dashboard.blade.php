<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Welcome Banner --}}
            <div class="relative mb-8 overflow-hidden rounded-2xl bg-blue-950 px-6 py-8 shadow-lg sm:px-8">
                <div class="absolute -right-10 -top-16 h-56 w-56 rounded-full bg-white/5"></div>
                <div class="absolute -bottom-20 right-40 h-48 w-48 rounded-full bg-amber-400/10"></div>

                <div class="relative z-10">
                    <p class="text-sm font-bold uppercase tracking-[0.25em] text-amber-400">
                        Sonel Hotel
                    </p>

                    <h1 class="mt-2 text-2xl font-bold text-white sm:text-3xl">
                        Staff Dashboard
                    </h1>

                    <p class="mt-2 text-sm text-slate-300">
                        Welcome, {{ auth()->user()->name }}!
                        Here's your hotel operations overview.
                    </p>
                </div>
            </div>

            {{-- Reservation Overview --}}
            <div class="mb-8">
                <div class="mb-4">
                    <h2 class="text-xl font-bold text-blue-950">
                        Reservation Overview
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Current reservation statistics
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">

                    {{-- Total Reservations --}}
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <p class="text-sm font-medium text-slate-500">
                            Total Reservations
                        </p>

                        <h3 class="mt-3 text-3xl font-bold text-blue-950">
                            {{ $totalReservations }}
                        </h3>

                        <p class="mt-2 text-xs text-slate-400">
                            All recorded reservations
                        </p>
                    </div>

                    {{-- Pending Reservations --}}
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <p class="text-sm font-medium text-slate-500">
                            Pending Reservations
                        </p>

                        <h3 class="mt-3 text-3xl font-bold text-amber-500">
                            {{ $pendingReservations }}
                        </h3>

                        <p class="mt-2 text-xs text-slate-400">
                            Waiting for staff review
                        </p>
                    </div>

                    {{-- Checked In --}}
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <p class="text-sm font-medium text-slate-500">
                            Currently Checked-in
                        </p>

                        <h3 class="mt-3 text-3xl font-bold text-emerald-600">
                            {{ $checkedInReservations }}
                        </h3>

                        <p class="mt-2 text-xs text-slate-400">
                            Guests currently staying
                        </p>
                    </div>

                    {{-- Checked Out --}}
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <p class="text-sm font-medium text-slate-500">
                            Checked-out
                        </p>

                        <h3 class="mt-3 text-3xl font-bold text-slate-700">
                            {{ $checkedOutReservations }}
                        </h3>

                        <p class="mt-2 text-xs text-slate-400">
                            Completed stays
                        </p>
                    </div>

                    {{-- Pending Payments --}}
                    <div class="rounded-2xl border border-amber-200 bg-white p-6 shadow-sm">
                        <p class="text-sm font-medium text-slate-500">
                            Pending Payments
                        </p>

                        <h3 class="mt-3 text-3xl font-bold text-amber-600">
                            {{ $pendingPayments }}
                        </h3>

                        <p class="mt-2 text-xs text-slate-400">
                            Awaiting payment verification
                        </p>
                    </div>

                </div>
            </div>

            {{-- Hotel Information --}}
            <div class="mb-8 grid grid-cols-1 gap-5 md:grid-cols-3">

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-sm text-slate-500">
                        Account Role
                    </p>

                    <h2 class="mt-2 text-xl font-bold text-blue-950">
                        Staff
                    </h2>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-sm text-slate-500">
                        Hotel
                    </p>

                    <h2 class="mt-2 text-xl font-bold text-blue-950">
                        Sonel Hotel
                    </h2>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-sm text-slate-500">
                        Location
                    </p>

                    <h2 class="mt-2 text-xl font-bold text-blue-950">
                        Matalam, North Cotabato
                    </h2>
                </div>

            </div>

            {{-- Staff Operations --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

                <div class="mb-6">
                    <h2 class="text-xl font-bold text-blue-950">
                        Staff Operations
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Manage hotel reservations, payments, and room cleaning.
                    </p>
                </div>

                <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">

                    {{-- Reservation Management --}}
                    <a
                        href="{{ route('staff.reservations.index') }}"
                        class="group block rounded-2xl border border-slate-200 p-6 transition hover:border-amber-400 hover:bg-amber-50/50"
                    >
                        <h3 class="text-lg font-bold text-blue-950 transition group-hover:text-amber-600">
                            Reservation Management
                        </h3>

                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            View guest bookings, approve or reject reservations,
                            process check-ins and check-outs, and review cancellation requests.
                        </p>

                        <span class="mt-5 inline-block font-semibold text-amber-600">
                            Manage Reservations &rarr;
                        </span>
                    </a>

                    {{-- Payment Management --}}
                    <a
                        href="{{ route('staff.payments.index') }}"
                        class="group block rounded-2xl border border-slate-200 p-6 transition hover:border-amber-400 hover:bg-amber-50/50"
                    >
                        <h3 class="text-lg font-bold text-blue-950 transition group-hover:text-amber-600">
                            Payment Management
                        </h3>

                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            Review guest payment submissions, check uploaded
                            payment proofs, and verify or reject payments.
                        </p>

                        <span class="mt-5 inline-block font-semibold text-amber-600">
                            Manage Payments &rarr;
                        </span>
                    </a>

                    {{-- Room Cleaning --}}
                    <a
                        href="{{ route('staff.room-cleaning.index') }}"
                        class="group block rounded-2xl border border-slate-200 p-6 transition hover:border-amber-400 hover:bg-amber-50/50"
                    >
                        <div class="flex items-center justify-between gap-3">
                            <h3 class="text-lg font-bold text-blue-950 transition group-hover:text-amber-600">
                                Room Cleaning
                            </h3>

                            <span class="rounded-full bg-amber-100 px-3 py-1 text-sm font-bold text-amber-800">
                                {{ $roomsNeedingCleaning }}
                            </span>
                        </div>

                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            View rooms that need cleaning and mark them available
                            after cleaning and inspection.
                        </p>

                        <span class="mt-5 inline-block font-semibold text-amber-600">
                            Manage Room Cleaning &rarr;
                        </span>
                    </a>

                </div>
            </div>

            {{-- Footer --}}
            <div class="mt-8 text-center text-xs text-slate-400">
                Sonel Hotel Reservation System
            </div>

        </div>
    </div>
</x-app-layout>
