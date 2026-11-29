<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.25em] text-amber-400">
                    Sonel Hotel
                </p>
                <h2 class="mt-1 text-xl font-bold text-white">
                    Room Cleaning
                </h2>
            </div>

            <a href="{{ route('staff.dashboard') }}"
               class="rounded-xl bg-blue-950 px-5 py-3 text-sm font-bold text-white shadow-md transition hover:bg-blue-900">
                Back to Dashboard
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
            <section class="space-y-6">

                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-amber-600">
                            Room Operations
                        </p>

                        <h2 class="mt-1 text-2xl font-extrabold text-blue-950">
                            Room Cleaning Management
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            Manage rooms that require cleaning after guest checkout.
                        </p>
                    </div>

                    <div class="rounded-xl bg-blue-950 px-5 py-3 text-sm font-bold text-white shadow">
                        {{ $rooms->total() }} Room(s) Needs Cleaning
                    </div>
                </div>

                {{-- SUMMARY CARD --}}
                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <p class="text-xs font-bold uppercase tracking-widest text-amber-600">
                            Cleaning Overview
                        </p>

                        <p class="mt-3 text-3xl font-extrabold text-blue-950">
                            {{ $rooms->total() }}
                        </p>

                        <p class="mt-1 text-sm text-slate-500">
                            Rooms currently waiting for cleaning
                        </p>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <p class="text-xs font-bold uppercase tracking-widest text-amber-600">
                            Staff Reminder
                        </p>

                        <p class="mt-3 text-lg font-extrabold text-blue-950">
                            Clean and Inspect
                        </p>

                        <p class="mt-1 text-sm text-slate-500">
                            Mark a room as available only after cleaning and inspection are completed.
                        </p>
                    </div>
                </div>

                {{-- CLEANING TABLE --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                    <div class="border-b border-slate-100 px-6 py-5">
                        <p class="text-xs font-bold uppercase tracking-widest text-amber-600">
                            Housekeeping Tasks
                        </p>

                        <h3 class="mt-1 text-xl font-extrabold text-blue-950">
                            Rooms Needing Cleaning
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Review each room and update its availability after cleaning.
                        </p>
                    </div>

                    @if ($rooms->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200">

                                <thead class="bg-blue-950">
                                    <tr>
                                        @foreach ([
                                            'Room Number',
                                            'Room Type',
                                            'Capacity',
                                            'Description',
                                            'Status',
                                            'Action'
                                        ] as $heading)
                                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-white">
                                                {{ $heading }}
                                            </th>
                                        @endforeach
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-slate-100 bg-white">
                                    @foreach ($rooms as $room)
                                        <tr class="transition hover:bg-slate-50">

                                            <td class="whitespace-nowrap px-6 py-5">
                                                <p class="font-bold text-blue-950">
                                                    Room {{ $room->room_number }}
                                                </p>
                                            </td>

                                            <td class="whitespace-nowrap px-6 py-5 text-sm font-medium text-slate-700">
                                                {{ $room->roomType->name ?? 'N/A' }}
                                            </td>

                                            <td class="whitespace-nowrap px-6 py-5 text-sm text-slate-600">
                                                {{ $room->capacity }} Guest(s)
                                            </td>

                                            <td class="min-w-48 px-6 py-5 text-sm text-slate-500">
                                                {{ $room->description ?: 'No description available' }}
                                            </td>

                                            <td class="whitespace-nowrap px-6 py-5">
                                                <span class="inline-flex rounded-full bg-amber-100 px-3 py-1.5 text-xs font-bold text-amber-800">
                                                    Needs Cleaning
                                                </span>
                                            </td>

                                            <td class="min-w-48 px-6 py-5">
                                                <form method="POST"
                                                      action="{{ route('staff.room-cleaning.available', $room->id) }}"
                                                      onsubmit="return confirm('Have you finished cleaning and inspecting Room {{ $room->room_number }}?');">

                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="w-full rounded-xl bg-blue-950 px-4 py-3 text-xs font-bold text-white transition hover:bg-blue-900">
                                                        Mark as Available
                                                    </button>
                                                </form>
                                            </td>

                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>
                        </div>

                        {{-- PAGINATION --}}
                        <div class="border-t border-slate-100 p-5">
                            {{ $rooms->links() }}
                        </div>

                    @else
                        <div class="px-6 py-12 text-center">
                            <p class="font-bold text-blue-950">
                                All Rooms Are Clean!
                            </p>

                            <p class="mt-1 text-sm text-slate-500">
                                There are currently no rooms waiting for cleaning.
                            </p>
                        </div>
                    @endif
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
