<x-app-layout>
    <div class="min-h-screen bg-slate-950 py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- HEADER --}}
            <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.25em] text-amber-400">
                        Sonel Hotel
                    </p>

                    <h1 class="mt-2 text-3xl font-bold text-white">
                        Admin Dashboard
                    </h1>

                    <p class="mt-2 text-sm text-slate-400">
                        Welcome back, {{ auth()->user()->name }}!
                        Manage your hotel operations from here.
                    </p>
                </div>

                <div class="rounded-xl border border-amber-500/30 bg-slate-900 px-5 py-3">
                    <p class="text-xs uppercase tracking-wider text-slate-400">
                        Account Role
                    </p>
                    <p class="mt-1 font-bold text-amber-400">
                        Administrator
                    </p>
                </div>
            </div>

            {{-- HOTEL OVERVIEW --}}
            <div class="mb-8 grid grid-cols-1 gap-5 md:grid-cols-3">

                <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-400">
                                Hotel Name
                            </p>
                            <h2 class="mt-3 text-2xl font-bold text-white">
                                Sonel Hotel
                            </h2>
                        </div>

                        <div class="rounded-xl bg-amber-500/10 p-3">
                            <svg class="h-7 w-7 text-amber-400" fill="none"
                                 stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="1.8"
                                      d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01M14 9v.01M14 12v.01M14 15v.01M14 18v.01"/>
                            </svg>
                        </div>
                    </div>
                    <p class="mt-4 text-xs text-slate-500">
                        Hotel Management System
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-400">
                                Location
                            </p>
                            <h2 class="mt-3 text-xl font-bold text-white">
                                Matalam
                            </h2>
                            <p class="mt-1 text-sm text-slate-400">
                                North Cotabato
                            </p>
                        </div>

                        <div class="rounded-xl bg-amber-500/10 p-3">
                            <svg class="h-7 w-7 text-amber-400" fill="none"
                                 stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="1.8"
                                      d="M12 21s7-5.5 7-12a7 7 0 1 0-14 0c0 6.5 7 12 7 12Z"/>
                                <circle cx="12" cy="9" r="2.5"
                                        stroke-width="1.8"/>
                            </svg>
                        </div>
                    </div>
                    <p class="mt-4 text-xs text-slate-500">
                        Hotel Address
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-400">
                                System Access
                            </p>
                            <h2 class="mt-3 text-2xl font-bold text-emerald-400">
                                Active
                            </h2>
                        </div>

                        <div class="rounded-xl bg-emerald-500/10 p-3">
                            <svg class="h-7 w-7 text-emerald-400" fill="none"
                                 stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="1.8"
                                      d="M9 12l2 2 4-4m5 2a8 8 0 1 1-16 0 8 8 0 0 1 16 0Z"/>
                            </svg>
                        </div>
                    </div>
                    <p class="mt-4 text-xs text-slate-500">
                        Administrator account
                    </p>
                </div>

            </div>

            {{-- MANAGEMENT HEADER --}}
            <div class="mb-5">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-amber-400">
                    Administration
                </p>
                <h2 class="mt-2 text-2xl font-bold text-white">
                    System Management
                </h2>
                <p class="mt-1 text-sm text-slate-400">
                    Select a section to manage your hotel operations.
                </p>
            </div>

            {{-- MANAGEMENT CARDS --}}
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                {{-- STAFF MANAGEMENT --}}
                <a href="{{ route('admin.staff.index') }}"
                   class="group rounded-2xl border border-slate-800 bg-slate-900 p-6 transition duration-200 hover:-translate-y-1 hover:border-amber-500/60 hover:bg-slate-900/80">
                    <div class="flex items-start justify-between">
                        <div class="rounded-xl bg-amber-500/10 p-3">
                            <svg class="h-7 w-7 text-amber-400" fill="none"
                                 stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="1.8"
                                      d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m16 0v-2a4 4 0 0 0-3-3.87M14 3.13a4 4 0 0 1 0 7.75M10 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z"/>
                            </svg>
                        </div>
                        <span class="text-xl text-slate-500 transition group-hover:translate-x-1 group-hover:text-amber-400">
                            →
                        </span>
                    </div>

                    <h3 class="mt-5 text-lg font-bold text-white">
                        Staff Management
                    </h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-400">
                        Create, view, update, and manage hotel staff accounts.
                    </p>
                    <p class="mt-5 text-sm font-semibold text-amber-400">
                        Manage Staff →
                    </p>
                </a>

                {{-- ROOM MANAGEMENT --}}
                <a href="{{ route('admin.rooms.index') }}"
                   class="group rounded-2xl border border-slate-800 bg-slate-900 p-6 transition duration-200 hover:-translate-y-1 hover:border-amber-500/60 hover:bg-slate-900/80">
                    <div class="flex items-start justify-between">
                        <div class="rounded-xl bg-amber-500/10 p-3">
                            <svg class="h-7 w-7 text-amber-400" fill="none"
                                 stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="1.8"
                                      d="M3 21V8l9-5 9 5v13M3 11h18M8 21v-5h8v5M7 8h.01M12 8h.01M17 8h.01"/>
                            </svg>
                        </div>
                        <span class="text-xl text-slate-500 transition group-hover:translate-x-1 group-hover:text-amber-400">
                            →
                        </span>
                    </div>

                    <h3 class="mt-5 text-lg font-bold text-white">
                        Room Management
                    </h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-400">
                        Manage hotel rooms, room types, pricing, and availability.
                    </p>
                    <p class="mt-5 text-sm font-semibold text-amber-400">
                        Manage Rooms →
                    </p>
                </a>

                {{-- RESERVATION MANAGEMENT --}}
                <a href="{{ route('admin.reservations.index') }}"
                   class="group rounded-2xl border border-slate-800 bg-slate-900 p-6 transition duration-200 hover:-translate-y-1 hover:border-amber-500/60 hover:bg-slate-900/80">
                    <div class="flex items-start justify-between">
                        <div class="rounded-xl bg-amber-500/10 p-3">
                            <svg class="h-7 w-7 text-amber-400" fill="none"
                                 stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="1.8"
                                      d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14H3V6a2 2 0 0 1 2-2Z"/>
                            </svg>
                        </div>
                        <span class="text-xl text-slate-500 transition group-hover:translate-x-1 group-hover:text-amber-400">
                            →
                        </span>
                    </div>

                    <h3 class="mt-5 text-lg font-bold text-white">
                        Reservation Management
                    </h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-400">
                        Monitor guest reservations and booking activities.
                    </p>
                    <p class="mt-5 text-sm font-semibold text-amber-400">
                        View Reservations →
                    </p>
                </a>

                {{-- AUDIT LOGS --}}
                <a href="{{ route('admin.audit-logs.index') }}"
                   class="group rounded-2xl border border-slate-800 bg-slate-900 p-6 transition duration-200 hover:-translate-y-1 hover:border-amber-500/60 hover:bg-slate-900/80">
                    <div class="flex items-start justify-between">
                        <div class="rounded-xl bg-amber-500/10 p-3">
                            <svg class="h-7 w-7 text-amber-400" fill="none"
                                 stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="1.8"
                                      d="M9 5h6m-6 4h6m-6 4h6m-9 7h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2Z"/>
                            </svg>
                        </div>
                        <span class="text-xl text-slate-500 transition group-hover:translate-x-1 group-hover:text-amber-400">
                            →
                        </span>
                    </div>

                    <h3 class="mt-5 text-lg font-bold text-white">
                        Reports and Audit Logs
                    </h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-400">
                        Review hotel transactions and important system activities.
                    </p>
                    <p class="mt-5 text-sm font-semibold text-amber-400">
                        View Audit Logs →
                    </p>
                </a>

            </div>

            {{-- FOOTER --}}
            <div class="mt-8 border-t border-slate-800 pt-5 text-center">
                <p class="text-xs text-slate-500">
                    Sonel Hotel Reservation System
                    <span class="mx-1 text-amber-500">•</span>
                    Administrator Panel
                </p>
            </div>

        </div>
    </div>
</x-app-layout>
