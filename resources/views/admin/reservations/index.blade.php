<x-app-layout>
    <div class="min-h-screen bg-slate-950 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- HEADER --}}
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.25em] text-amber-400">
                        Sonel Hotel
                    </p>
                    <h1 class="text-3xl font-bold text-white mt-1">
                        Reservation Monitoring
                    </h1>
                    <p class="text-sm text-slate-400 mt-2">
                        View and monitor all Sonel Hotel reservations.
                    </p>
                </div>

                <a href="{{ route('admin.dashboard') }}"
                   class="bg-amber-500 text-slate-950 px-5 py-2.5 rounded-lg hover:bg-amber-400 text-center font-bold transition">
                    Back to Dashboard
                </a>
            </div>

            {{-- FILTERS --}}
            <div class="bg-slate-900 border border-slate-800 rounded-xl shadow-lg p-6 mb-6">
                <div class="mb-5">
                    <h2 class="text-lg font-bold text-white">
                        Search and Filters
                    </h2>
                    <p class="text-sm text-slate-400 mt-1">
                        Find reservations using booking details and status.
                    </p>
                </div>

                <form method="GET" action="{{ route('admin.reservations.index') }}"
                      class="grid grid-cols-1 md:grid-cols-4 gap-4">

                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-slate-300 mb-2">
                            Search Reservation
                        </label>
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Booking reference or guest name"
                            class="w-full rounded-lg border-slate-700 bg-slate-800 text-white placeholder-slate-500 focus:border-amber-400 focus:ring-amber-400"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-300 mb-2">
                            Reservation Status
                        </label>
                        <select name="status"
                                class="w-full rounded-lg border-slate-700 bg-slate-800 text-white focus:border-amber-400 focus:ring-amber-400">
                            <option value="">All Statuses</option>
                            @foreach (['pending', 'approved', 'rejected', 'checked_in', 'checked_out', 'cancelled'] as $status)
                                <option value="{{ $status }}"
                                    @selected(request('status') === $status)>
                                    {{ ucwords(str_replace('_', ' ', $status)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-300 mb-2">
                            Booking Source
                        </label>
                        <select name="source"
                                class="w-full rounded-lg border-slate-700 bg-slate-800 text-white focus:border-amber-400 focus:ring-amber-400">
                            <option value="">All Sources</option>
                            @foreach (['online', 'walk_in'] as $source)
                                <option value="{{ $source }}"
                                    @selected(request('source') === $source)>
                                    {{ ucwords(str_replace('_', ' ', $source)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-4 flex flex-wrap gap-3">
                        <button type="submit"
                                class="bg-amber-500 text-slate-950 px-6 py-2.5 rounded-lg hover:bg-amber-400 font-bold transition">
                            Search / Filter
                        </button>

                        <a href="{{ route('admin.reservations.index') }}"
                           class="bg-slate-700 text-white px-6 py-2.5 rounded-lg hover:bg-slate-600 font-semibold transition">
                            Clear Filters
                        </a>
                    </div>
                </form>
            </div>

            {{-- RESERVATIONS TABLE --}}
            <div class="bg-slate-900 border border-slate-800 rounded-xl shadow-lg overflow-hidden">

                <div class="p-6 border-b border-slate-800">
                    <h2 class="text-xl font-bold text-white">
                        All Reservations
                    </h2>
                    <p class="text-sm text-slate-400 mt-1">
                        {{ $reservations->total() }} reservation(s) found
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-800">

                        <thead class="bg-slate-800">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-amber-400 uppercase whitespace-nowrap">Booking Reference</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-amber-400 uppercase">Guest</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-amber-400 uppercase">Room</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-amber-400 uppercase">Stay</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-amber-400 uppercase">Source</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-amber-400 uppercase">Amount</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-amber-400 uppercase">Status</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-amber-400 uppercase">Action</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-800">

                            @forelse ($reservations as $reservation)
                                <tr class="hover:bg-slate-800/70 transition">

                                    <td class="px-6 py-4 text-sm font-bold text-amber-400 whitespace-nowrap">
                                        {{ $reservation->booking_reference }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-slate-300">
                                        <div class="font-semibold text-white">
                                            {{ $reservation->guest?->full_name ?? 'Guest information unavailable' }}
                                        </div>
                                        <div class="text-slate-400 mt-1">
                                            {{ $reservation->guest?->contact_number ?? 'No contact number' }}
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 text-sm text-slate-300">
                                        <div class="font-semibold text-white">
                                            Room {{ $reservation->room?->room_number ?? 'N/A' }}
                                        </div>
                                        <div class="text-slate-400 mt-1">
                                            {{ $reservation->room?->roomType?->name ?? 'N/A' }}
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 text-sm text-slate-300 whitespace-nowrap">
                                        {{ $reservation->check_in?->format('M d, Y') }}
                                        <div class="text-slate-400 mt-1">
                                            to {{ $reservation->check_out?->format('M d, Y') }}
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 text-sm text-slate-300">
                                        {{ ucwords(str_replace('_', ' ', $reservation->booking_source ?? 'N/A')) }}
                                    </td>

                                    <td class="px-6 py-4 text-sm font-bold text-white whitespace-nowrap">
                                        ₱{{ number_format((float) $reservation->total_amount, 2) }}
                                    </td>

                                    {{-- STATUS BADGE --}}
                                    <td class="px-6 py-4 text-sm">
                                        @php
                                            $statusColors = [
                                                'pending' => 'bg-amber-200 text-amber-950',
                                                'approved' => 'bg-blue-200 text-blue-950',
                                                'rejected' => 'bg-red-200 text-red-950',
                                                'checked_in' => 'bg-green-200 text-green-950',
                                                'checked_out' => 'bg-slate-300 text-slate-900',
                                                'cancelled' => 'bg-red-200 text-red-950',
                                            ];

                                            $status = $reservation->status;
                                        @endphp

                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold {{ $statusColors[$status] ?? 'bg-slate-200 text-slate-900' }}">
                                            {{ ucwords(str_replace('_', ' ', $status)) }}
                                        </span>
                                    </td>

                                    {{-- VIEW DETAILS --}}
                                    <td class="px-6 py-4 text-center">
                                        <a href="{{ route('admin.reservations.show', $reservation->id) }}"
                                           class="inline-block bg-amber-500 text-slate-950 px-4 py-2 rounded-lg text-sm font-bold hover:bg-amber-400 transition whitespace-nowrap">
                                            View Details
                                        </a>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-12 text-center">
                                        <p class="text-slate-300 font-semibold">
                                            No reservations found.
                                        </p>
                                        <p class="text-sm text-slate-500 mt-1">
                                            Try changing your search or filters.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION --}}
                <div class="p-6 border-t border-slate-800">
                    {{ $reservations->links() }}
                </div>

            </div>

            {{-- ADMIN NOTICE --}}
            <div class="mt-5 bg-slate-900 border border-slate-800 rounded-lg p-4">
                <p class="text-sm text-slate-300">
                    <span class="font-bold text-amber-400">Admin Notice:</span>
                    Admin access is view-only. Reservation approvals, rejections,
                    cancellations, and daily processing are handled by Staff.
                </p>
            </div>

        </div>
    </div>
</x-app-layout>
