<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find a Room | Sonel Hotel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-100 text-gray-800">

<header class="bg-blue-950 px-6 py-5 text-white">
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-4">
        <h1 class="text-2xl font-bold">SONEL HOTEL</h1>

        @auth
            @if (auth()->user()->role === 'guest')
                <a href="{{ route('dashboard') }}"
                   class="rounded-lg border border-white/30 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white hover:text-blue-950">
                    ← Back to Dashboard
                </a>
            @else
                <a href="{{ route('dashboard') }}"
                   class="rounded-lg border border-white/30 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white hover:text-blue-950">
                    ← Back to Dashboard
                </a>
            @endif
        @else
            <a href="/"
               class="text-sm font-semibold text-white hover:text-blue-200">
                Home
            </a>
        @endauth
    </div>
</header>

<main class="mx-auto max-w-6xl px-6 py-12">

    <div class="mb-8 text-center">
        <h2 class="text-3xl font-bold">Find Your Perfect Room</h2>
        <p class="mt-2 text-gray-600">
            Select your dates and room preferences.
        </p>
    </div>

    <div class="rounded-xl bg-white p-6 shadow-sm">

        @if ($errors->any())
            <div class="mb-5 rounded-lg bg-red-100 p-4 text-red-700">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('reservations.search') }}"
              method="GET"
              class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-5">

            <div>
                <label class="mb-2 block font-semibold">Check-in</label>
                <input type="date"
                       name="check_in"
                       value="{{ request('check_in') }}"
                       min="{{ now()->toDateString() }}"
                       required
                       class="w-full rounded-lg border-gray-300">
            </div>

            <div>
                <label class="mb-2 block font-semibold">Check-out</label>
                <input type="date"
                       name="check_out"
                       value="{{ request('check_out') }}"
                       min="{{ now()->toDateString() }}"
                       required
                       class="w-full rounded-lg border-gray-300">
            </div>

            <div>
                <label class="mb-2 block font-semibold">Number of Guests</label>
                <input type="number"
                       name="guest_count"
                       min="1"
                       max="20"
                       value="{{ request('guest_count', 1) }}"
                       required
                       class="w-full rounded-lg border-gray-300">
            </div>

            <div>
                <label class="mb-2 block font-semibold">Room Option</label>
                <select name="has_aircon"
                        required
                        class="w-full rounded-lg border-gray-300">
                    <option value="1" @selected(request('has_aircon', '1') === '1')>
                        With Aircon
                    </option>
                    <option value="0" @selected(request('has_aircon') === '0')>
                        Without Aircon
                    </option>
                </select>
            </div>

            <div class="flex items-end">
                <button type="submit"
                        class="w-full rounded-lg bg-blue-900 px-5 py-3 font-semibold text-white hover:bg-blue-800">
                    Search Rooms
                </button>
            </div>

        </form>
    </div>

    @if ($searched)
        <section class="mt-10">

            <div class="mb-5">
                <h3 class="text-2xl font-bold">Room Results</h3>
                <p class="mt-1 text-gray-600">
                    Showing rooms that can accommodate
                    {{ request('guest_count') }} guest(s).
                </p>
            </div>

            @if ($rooms->isEmpty())
                <div class="rounded-xl bg-white p-8 text-center shadow-sm">
                    <h4 class="text-xl font-semibold">No Matching Rooms</h4>
                    <p class="mt-2 text-gray-600">
                        No rooms match your selected guest capacity
                        and room option. Try changing your search.
                    </p>
                </div>
            @else
                <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">

                    @foreach ($rooms as $room)

                        @php
                            $selectedAircon = request('has_aircon', '1') === '1';

                            $price = $room->roomType->prices
                                ->firstWhere('has_aircon', $selectedAircon);

                            $isOccupied = (int) $room->has_conflicting_reservation > 0;

                            $isRoomAvailable = $room->status === 'available'
                                && !$isOccupied;
                        @endphp

                        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

                            <div class="mb-4 flex items-center justify-between">

                                @if ($isRoomAvailable)
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-sm font-semibold text-green-700">
                                        Available
                                    </span>
                                @else
                                    <span class="rounded-full bg-red-100 px-3 py-1 text-sm font-semibold text-red-700">
                                        Occupied
                                    </span>
                                @endif

                                <span class="text-sm font-semibold text-gray-500">
                                    Room {{ $room->room_number }}
                                </span>
                            </div>

                            <h4 class="text-xl font-bold">
                                {{ $room->roomType->name }} Room
                            </h4>

                            <p class="mt-2 text-gray-600">
                                Capacity: {{ $room->capacity }} guests
                            </p>

                            <p class="mt-2 text-gray-600">
                                {{ $selectedAircon ? 'With Aircon' : 'Without Aircon' }}
                            </p>

                            @if ($price)
                                <p class="mt-5 text-2xl font-bold text-blue-900">
                                    ₱{{ number_format((float) $price->nightly_rate, 2) }}
                                    <span class="text-sm font-normal text-gray-500">
                                        / night
                                    </span>
                                </p>
                            @else
                                <p class="mt-5 text-sm text-red-600">
                                    Price is not configured.
                                </p>
                            @endif

                            @auth
                                @if (auth()->user()->role === 'guest')

                                    @if ($isRoomAvailable && $price)
                                        <form action="{{ route('reservations.store') }}"
                                              method="POST"
                                              class="mt-6">
                                            @csrf

                                            <input type="hidden" name="room_id"
                                                   value="{{ $room->id }}">

                                            <input type="hidden" name="check_in"
                                                   value="{{ request('check_in') }}">

                                            <input type="hidden" name="check_out"
                                                   value="{{ request('check_out') }}">

                                            <input type="hidden" name="guest_count"
                                                   value="{{ request('guest_count') }}">

                                            <input type="hidden" name="has_aircon"
                                                   value="{{ $selectedAircon ? 1 : 0 }}">

                                            <button type="submit"
                                                    class="w-full rounded-lg bg-blue-900 px-5 py-3 font-semibold text-white hover:bg-blue-800">
                                                Book This Room
                                            </button>
                                        </form>
                                    @else
                                        <button type="button"
                                                disabled
                                                class="mt-6 w-full cursor-not-allowed rounded-lg bg-gray-300 px-5 py-3 font-semibold text-gray-600">
                                            Room Not Available
                                        </button>
                                    @endif

                                @elseif (auth()->user()->role !== 'guest')
                                    <p class="mt-5 text-sm text-gray-500">
                                        Online booking is available for guest accounts only.
                                    </p>
                                @endif
                            @else
                                @if ($isRoomAvailable && $price)
                                    <a href="{{ route('login') }}"
                                       class="mt-6 block rounded-lg bg-blue-900 px-5 py-3 text-center font-semibold text-white hover:bg-blue-800">
                                        Login to Book
                                    </a>
                                @else
                                    <button type="button"
                                            disabled
                                            class="mt-6 w-full cursor-not-allowed rounded-lg bg-gray-300 px-5 py-3 font-semibold text-gray-600">
                                        Room Not Available
                                    </button>
                                @endif
                            @endauth

                        </div>

                    @endforeach

                </div>
            @endif
        </section>
    @endif

</main>

<footer class="mt-16 bg-blue-950 px-6 py-6 text-center text-white">
    <p>© {{ date('Y') }} Sonel Hotel. All Rights Reserved.</p>
    <p class="mt-1 text-sm text-blue-200">
        Matalam, North Cotabato
    </p>
</footer>

</body>
</html>
