<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation | Sonel Hotel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-100 text-gray-800">

<header class="bg-blue-950 px-6 py-5 text-white">
    <div class="mx-auto flex max-w-4xl items-center justify-between">
        <h1 class="text-2xl font-bold">SONEL HOTEL</h1>
        <a href="{{ route('guest.dashboard') }}" class="text-sm hover:text-blue-200">
            Dashboard
        </a>
    </div>
</header>

<main class="mx-auto max-w-3xl px-6 py-12">

    <div class="rounded-xl bg-white p-8 shadow-sm">

        <div class="mb-6 text-center">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-green-100 text-3xl text-green-700">
                ✓
            </div>

            <h2 class="mt-4 text-3xl font-bold">
                Booking Submitted!
            </h2>

            <p class="mt-2 text-gray-600">
                Your reservation has been submitted and is waiting for staff approval.
            </p>
        </div>

        <div class="rounded-lg bg-blue-50 p-5 text-center">
            <p class="text-sm font-semibold text-gray-600">
                Booking Reference
            </p>

            <p class="mt-2 text-2xl font-bold text-blue-950">
                {{ $reservation->booking_reference }}
            </p>
        </div>

        <div class="mt-8 space-y-4">

            <div class="flex justify-between gap-4 border-b pb-3">
                <span class="text-gray-500">Guest Name</span>
                <span class="text-right font-semibold">
                    {{ $reservation->guest->full_name }}
                </span>
            </div>

            <div class="flex justify-between gap-4 border-b pb-3">
                <span class="text-gray-500">Room</span>
                <span class="text-right font-semibold">
                    {{ $reservation->room->room_number }}
                    - {{ $reservation->room->roomType->name }}
                </span>
            </div>

            <div class="flex justify-between gap-4 border-b pb-3">
                <span class="text-gray-500">Check-in</span>
                <span class="text-right font-semibold">
                    {{ $reservation->check_in->format('F d, Y') }}
                </span>
            </div>

            <div class="flex justify-between gap-4 border-b pb-3">
                <span class="text-gray-500">Check-out</span>
                <span class="text-right font-semibold">
                    {{ $reservation->check_out->format('F d, Y') }}
                </span>
            </div>

            <div class="flex justify-between gap-4 border-b pb-3">
                <span class="text-gray-500">Number of Guests</span>
                <span class="text-right font-semibold">
                    {{ $reservation->guest_count }}
                </span>
            </div>

            <div class="flex justify-between gap-4 border-b pb-3">
                <span class="text-gray-500">Room Option</span>
                <span class="text-right font-semibold">
                    {{ $reservation->has_aircon ? 'With Aircon' : 'Without Aircon' }}
                </span>
            </div>

            <div class="flex justify-between gap-4 border-b pb-3">
                <span class="text-gray-500">Nightly Rate</span>
                <span class="text-right font-semibold">
                    ₱{{ number_format((float) $reservation->nightly_rate, 2) }}
                </span>
            </div>

            <div class="flex justify-between gap-4 border-b pb-3">
                <span class="text-gray-500">Total Amount</span>
                <span class="text-right text-xl font-bold text-blue-950">
                    ₱{{ number_format((float) $reservation->total_amount, 2) }}
                </span>
            </div>

            <div class="flex justify-between gap-4">
                <span class="text-gray-500">Status</span>
                <span class="rounded-full bg-yellow-100 px-3 py-1 text-sm font-semibold text-yellow-800">
                    {{ ucfirst($reservation->status) }}
                </span>
            </div>

        </div>

        <div class="mt-8 rounded-lg bg-yellow-50 p-4 text-sm text-yellow-800">
            Please keep your booking reference. Your reservation is not yet confirmed.
            Wait for staff approval before proceeding with payment.
        </div>

        <a href="{{ route('guest.dashboard') }}"
           class="mt-6 block rounded-lg bg-blue-900 px-5 py-3 text-center font-semibold text-white hover:bg-blue-800">
            Return to Dashboard
        </a>

    </div>

</main>

<footer class="mt-10 bg-blue-950 px-6 py-6 text-center text-white">
    <p>© {{ date('Y') }} Sonel Hotel. All Rights Reserved.</p>
    <p class="mt-1 text-sm text-blue-200">Matalam, North Cotabato</p>
</footer>

</body>
</html>
