
<x-app-layout>
    <div class="min-h-screen bg-sky-100 py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- HEADER --}}
            <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.25em] text-amber-600">
                        Sonel Hotel
                    </p>

                    <h1 class="mt-2 text-3xl font-bold text-slate-900">
                        Room Management
                    </h1>

                    <p class="mt-2 text-sm text-slate-600">
                        Manage hotel rooms, room types, capacity, and room information.
                    </p>
                </div>

                <a href="{{ route('admin.dashboard') }}"
                   class="rounded-lg border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                    ← Back to Admin Dashboard
                </a>
            </div>

            {{-- SUCCESS MESSAGE --}}
            @if(session('success'))
                <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-green-700 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            {{-- ERROR MESSAGES --}}
            @if($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700 shadow-sm">
                    <p class="mb-2 font-bold">Please check the following:</p>
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- ADD ROOM FORM --}}
            <div class="mb-8 overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 shadow-lg">

                <div class="border-b border-slate-800 px-6 py-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-amber-400">
                        Room Administration
                    </p>
                    <h2 class="mt-1 text-xl font-bold text-white">
                        Add New Room
                    </h2>
                    <p class="mt-1 text-sm text-slate-400">
                        Enter the room details below.
                    </p>
                </div>

                <div class="p-6">
                    <form method="POST" action="{{ route('admin.rooms.store') }}">
                        @csrf

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-200">
                                    Room Number
                                </label>
                                <input type="text"
                                    name="room_number"
                                    value="{{ old('room_number') }}"
                                    class="w-full rounded-lg border border-slate-600 bg-slate-800 text-white placeholder-slate-500 focus:border-amber-400 focus:ring-amber-400"
                                    placeholder="Enter room number"
                                    required>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-200">
                                    Room Type
                                </label>
                                <select name="room_type_id"
                                    class="w-full rounded-lg border border-slate-600 bg-slate-800 text-white focus:border-amber-400 focus:ring-amber-400"
                                    required>
                                    <option value="">Select room type</option>

                                    @foreach($roomTypes as $type)
                                        <option value="{{ $type->id }}"
                                            @selected(old('room_type_id') == $type->id)>
                                            {{ $type->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-200">
                                    Capacity
                                </label>
                                <input type="number"
                                    name="capacity"
                                    min="1"
                                    value="{{ old('capacity', 2) }}"
                                    class="w-full rounded-lg border border-slate-600 bg-slate-800 text-white focus:border-amber-400 focus:ring-amber-400"
                                    required>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-200">
                                    Description
                                </label>
                                <input type="text"
                                    name="description"
                                    value="{{ old('description') }}"
                                    class="w-full rounded-lg border border-slate-600 bg-slate-800 text-white placeholder-slate-500 focus:border-amber-400 focus:ring-amber-400"
                                    placeholder="Optional room description">
                            </div>

                        </div>

                        <button type="submit"
                            class="mt-6 rounded-lg bg-amber-500 px-6 py-3 font-bold text-slate-950 transition hover:bg-amber-400">
                            + Add Room
                        </button>
                    </form>
                </div>
            </div>

            {{-- ROOM TABLE --}}
            <div class="overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 shadow-lg">

                <div class="border-b border-slate-800 px-6 py-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-amber-400">
                        Room Directory
                    </p>
                    <h2 class="mt-1 text-xl font-bold text-white">
                        Hotel Rooms
                    </h2>
                    <p class="mt-1 text-sm text-slate-400">
                        View and update the information of registered hotel rooms.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">

                        <thead class="bg-slate-800 text-xs uppercase tracking-wider text-slate-300">
                            <tr>
                                <th class="p-4">Room Number</th>
                                <th class="p-4">Room Type</th>
                                <th class="p-4">Capacity</th>
                                <th class="p-4">Status</th>
                                <th class="p-4">Description</th>
                                <th class="p-4">Update Room</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-800 text-slate-200">

                            @forelse($rooms as $room)

                                <tr class="transition hover:bg-slate-800/60">

                                    <td class="p-4 font-bold text-white">
                                        {{ $room->room_number }}
                                    </td>

                                    <td class="p-4">
                                        {{ $room->roomType->name }}
                                    </td>

                                    <td class="p-4">
                                        {{ $room->capacity }} Guests
                                    </td>

                                    <td class="p-4">
                                        @php
                                            $status = strtolower($room->status);
                                        @endphp

                                        <span class="inline-block rounded-full px-3 py-1 text-xs font-bold
                                            {{ $status === 'available' ? 'bg-green-500/10 text-green-400' : '' }}
                                            {{ $status === 'occupied' ? 'bg-blue-500/10 text-blue-400' : '' }}
                                            {{ $status === 'maintenance' ? 'bg-amber-500/10 text-amber-400' : '' }}
                                            {{ !in_array($status, ['available', 'occupied', 'maintenance']) ? 'bg-slate-700 text-slate-300' : '' }}">
                                            {{ ucfirst(str_replace('_', ' ', $room->status)) }}
                                        </span>
                                    </td>

                                    <td class="p-4 text-slate-400">
                                        {{ $room->description ?? 'N/A' }}
                                    </td>

                                    <td class="p-4">
                                        <details class="min-w-48">
                                            <summary class="cursor-pointer font-semibold text-amber-400 hover:text-amber-300">
                                                Edit Room
                                            </summary>

                                            <form method="POST"
                                                action="{{ route('admin.rooms.update', $room->id) }}"
                                                class="mt-4 space-y-3 rounded-xl border border-slate-700 bg-slate-800 p-4">

                                                @csrf
                                                @method('PUT')

                                                <div>
                                                    <label class="mb-1 block text-xs font-semibold text-slate-300">
                                                        Room Number
                                                    </label>
                                                    <input type="text"
                                                        name="room_number"
                                                        value="{{ $room->room_number }}"
                                                        class="w-full rounded-lg border border-slate-600 bg-slate-900 text-sm text-white focus:border-amber-400 focus:ring-amber-400"
                                                        required>
                                                </div>

                                                <div>
                                                    <label class="mb-1 block text-xs font-semibold text-slate-300">
                                                        Room Type
                                                    </label>
                                                    <select name="room_type_id"
                                                        class="w-full rounded-lg border border-slate-600 bg-slate-900 text-sm text-white focus:border-amber-400 focus:ring-amber-400"
                                                        required>

                                                        @foreach($roomTypes as $type)
                                                            <option value="{{ $type->id }}"
                                                                @selected($room->room_type_id == $type->id)>
                                                                {{ $type->name }}
                                                            </option>
                                                        @endforeach

                                                    </select>
                                                </div>

                                                <div>
                                                    <label class="mb-1 block text-xs font-semibold text-slate-300">
                                                        Capacity
                                                    </label>
                                                    <input type="number"
                                                        name="capacity"
                                                        value="{{ $room->capacity }}"
                                                        min="1"
                                                        class="w-full rounded-lg border border-slate-600 bg-slate-900 text-sm text-white focus:border-amber-400 focus:ring-amber-400"
                                                        required>
                                                </div>

                                                <div>
                                                    <label class="mb-1 block text-xs font-semibold text-slate-300">
                                                        Description
                                                    </label>
                                                    <input type="text"
                                                        name="description"
                                                        value="{{ $room->description }}"
                                                        class="w-full rounded-lg border border-slate-600 bg-slate-900 text-sm text-white focus:border-amber-400 focus:ring-amber-400">
                                                </div>

                                                <button type="submit"
                                                    class="w-full rounded-lg bg-amber-500 px-3 py-2 text-sm font-bold text-slate-950 transition hover:bg-amber-400">
                                                    Save Changes
                                                </button>

                                            </form>
                                        </details>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="p-8 text-center text-slate-400">
                                        No rooms found.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-800 px-6 py-5">
                    {{ $rooms->links() }}
                </div>

            </div>

            {{-- FOOTER --}}
            <div class="mt-8 text-center">
                <p class="text-xs text-slate-500">
                    Sonel Hotel Reservation System • Room Administration
                </p>
            </div>

        </div>
    </div>
</x-app-layout>
