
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
                        Staff Management
                    </h1>

                    <p class="mt-2 text-sm text-slate-400">
                        Manage staff accounts, update information, and control account access.
                    </p>
                </div>

                <a href="{{ route('admin.dashboard') }}"
                   class="rounded-lg border border-slate-700 bg-slate-900 px-5 py-3 text-sm font-semibold text-slate-300 transition hover:border-amber-500 hover:text-amber-400">
                    ← Back to Dashboard
                </a>
            </div>

            {{-- SUCCESS MESSAGE --}}
            @if(session('success'))
                <div class="mb-6 rounded-xl border border-green-500/30 bg-green-500/10 p-4 text-sm text-green-400">
                    {{ session('success') }}
                </div>
            @endif

            {{-- ERROR MESSAGES --}}
            @if($errors->any())
                <div class="mb-6 rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-400">
                    <p class="mb-2 font-bold">Please check the following:</p>

                    @foreach($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- CREATE STAFF ACCOUNT --}}
            <div class="mb-8 overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 shadow-lg">

                <div class="border-b border-slate-800 px-6 py-5">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-amber-400">
                        Account Registration
                    </p>

                    <h2 class="mt-2 text-xl font-bold text-white">
                        Create Staff Account
                    </h2>

                    <p class="mt-1 text-sm text-slate-400">
                        Register a new staff member for Sonel Hotel.
                    </p>
                </div>

                <div class="p-6">
                    <form method="POST" action="{{ route('admin.staff.store') }}">
                        @csrf

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-300">
                                    Full Name
                                </label>

                                <input
                                    name="name"
                                    value="{{ old('name') }}"
                                    placeholder="Enter full name"
                                    class="w-full rounded-lg border border-slate-700 bg-slate-800 text-white placeholder-slate-500 focus:border-amber-500 focus:ring-amber-500"
                                    required
                                >
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-300">
                                    Email Address
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="Enter email address"
                                    class="w-full rounded-lg border border-slate-700 bg-slate-800 text-white placeholder-slate-500 focus:border-amber-500 focus:ring-amber-500"
                                    required
                                >
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-300">
                                    Password
                                </label>

                                <input
                                    type="password"
                                    name="password"
                                    placeholder="Enter password"
                                    class="w-full rounded-lg border border-slate-700 bg-slate-800 text-white placeholder-slate-500 focus:border-amber-500 focus:ring-amber-500"
                                    required
                                >
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-300">
                                    Confirm Password
                                </label>

                                <input
                                    type="password"
                                    name="password_confirmation"
                                    placeholder="Confirm password"
                                    class="w-full rounded-lg border border-slate-700 bg-slate-800 text-white placeholder-slate-500 focus:border-amber-500 focus:ring-amber-500"
                                    required
                                >
                            </div>

                        </div>

                        <div class="mt-6">
                            <button
                                type="submit"
                                class="rounded-lg bg-amber-500 px-6 py-3 text-sm font-bold text-slate-950 transition hover:bg-amber-400"
                            >
                                + Create Staff Account
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- STAFF ACCOUNTS --}}
            <div class="overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 shadow-lg">

                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-800 px-6 py-5">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-amber-400">
                            Staff Directory
                        </p>

                        <h2 class="mt-2 text-xl font-bold text-white">
                            Staff Accounts
                        </h2>

                        <p class="mt-1 text-sm text-slate-400">
                            View and manage registered hotel staff.
                        </p>
                    </div>

                    <div class="rounded-lg border border-slate-700 bg-slate-800 px-4 py-2">
                        <span class="text-xs text-slate-400">
                            Total Staff
                        </span>
                        <span class="ml-2 font-bold text-amber-400">
                            {{ $staffMembers->total() }}
                        </span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[850px] text-left">

                        <thead class="bg-slate-800">
                            <tr class="text-xs uppercase tracking-wider text-slate-300">
                                <th class="px-6 py-4">Name</th>
                                <th class="px-6 py-4">Email</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Registered</th>
                                <th class="px-6 py-4">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-800">

                            @forelse($staffMembers as $staff)

                                <tr class="transition hover:bg-slate-800/50">

                                    <td class="px-6 py-5">
                                        <p class="font-semibold text-white">
                                            {{ $staff->name }}
                                        </p>
                                    </td>

                                    <td class="px-6 py-5 text-sm text-slate-400">
                                        {{ $staff->email }}
                                    </td>

                                    <td class="px-6 py-5">
                                        @if($staff->is_active)
                                            <span class="inline-flex items-center rounded-full border border-green-500/30 bg-green-500/10 px-3 py-1 text-xs font-semibold text-green-400">
                                                <span class="mr-2 h-2 w-2 rounded-full bg-green-400"></span>
                                                Active
                                            </span>
                                        @else
                                            <span class="inline-flex items-center rounded-full border border-red-500/30 bg-red-500/10 px-3 py-1 text-xs font-semibold text-red-400">
                                                <span class="mr-2 h-2 w-2 rounded-full bg-red-400"></span>
                                                Inactive
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-5 text-sm text-slate-400">
                                        {{ $staff->created_at->format('M d, Y') }}
                                    </td>

                                    <td class="px-6 py-5">
                                        <div class="flex flex-wrap items-center gap-2">

                                            {{-- EDIT BUTTON --}}
                                            <button
                                                type="button"
                                                onclick="document.getElementById('edit-{{ $staff->id }}').classList.toggle('hidden')"
                                                class="rounded-lg border border-amber-500/30 bg-amber-500/10 px-3 py-2 text-xs font-semibold text-amber-400 transition hover:bg-amber-500 hover:text-slate-950"
                                            >
                                                Edit
                                            </button>

                                            {{-- ACTIVATE / DEACTIVATE --}}
                                            <form
                                                method="POST"
                                                action="{{ route('admin.staff.status', $staff->id) }}"
                                                onsubmit="return confirm('Change this staff account status?')"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <button
                                                    type="submit"
                                                    class="{{ $staff->is_active
                                                        ? 'border border-red-500/30 bg-red-500/10 text-red-400 hover:bg-red-500 hover:text-white'
                                                        : 'border border-green-500/30 bg-green-500/10 text-green-400 hover:bg-green-500 hover:text-white'
                                                    }} rounded-lg px-3 py-2 text-xs font-semibold transition"
                                                >
                                                    {{ $staff->is_active ? 'Deactivate' : 'Activate' }}
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>

                                {{-- EDIT STAFF FORM --}}
                                <tr id="edit-{{ $staff->id }}" class="hidden bg-slate-800/70">
                                    <td colspan="5" class="px-6 py-6">

                                        <div class="mb-5">
                                            <p class="text-xs font-bold uppercase tracking-wider text-amber-400">
                                                Update Account
                                            </p>

                                            <h3 class="mt-1 font-bold text-white">
                                                Edit {{ $staff->name }}
                                            </h3>
                                        </div>

                                        <form
                                            method="POST"
                                            action="{{ route('admin.staff.update', $staff->id) }}"
                                        >
                                            @csrf
                                            @method('PUT')

                                            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                                                <div>
                                                    <label class="mb-2 block text-sm text-slate-300">
                                                        Name
                                                    </label>

                                                    <input
                                                        name="name"
                                                        value="{{ $staff->name }}"
                                                        class="w-full rounded-lg border border-slate-700 bg-slate-900 text-white focus:border-amber-500 focus:ring-amber-500"
                                                        required
                                                    >
                                                </div>

                                                <div>
                                                    <label class="mb-2 block text-sm text-slate-300">
                                                        Email
                                                    </label>

                                                    <input
                                                        type="email"
                                                        name="email"
                                                        value="{{ $staff->email }}"
                                                        class="w-full rounded-lg border border-slate-700 bg-slate-900 text-white focus:border-amber-500 focus:ring-amber-500"
                                                        required
                                                    >
                                                </div>

                                            </div>

                                            <div class="mt-5 flex flex-wrap gap-3">

                                                <button
                                                    type="submit"
                                                    class="rounded-lg bg-amber-500 px-5 py-2.5 text-sm font-bold text-slate-950 transition hover:bg-amber-400"
                                                >
                                                    Save Changes
                                                </button>

                                                <button
                                                    type="button"
                                                    onclick="document.getElementById('edit-{{ $staff->id }}').classList.add('hidden')"
                                                    class="rounded-lg border border-slate-600 px-5 py-2.5 text-sm font-semibold text-slate-300 transition hover:bg-slate-700"
                                                >
                                                    Cancel
                                                </button>

                                            </div>
                                        </form>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <p class="font-semibold text-slate-300">
                                            No staff accounts found.
                                        </p>

                                        <p class="mt-1 text-sm text-slate-500">
                                            Create a staff account using the form above.
                                        </p>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION --}}
                <div class="border-t border-slate-800 px-6 py-5">
                    {{ $staffMembers->links() }}
                </div>

            </div>

            {{-- FOOTER --}}
            <div class="mt-8 border-t border-slate-800 pt-5 text-center">
                <p class="text-xs text-slate-500">
                    Sonel Hotel Reservation System
                    <span class="mx-1 text-amber-500">•</span>
                    Staff Management
                </p>
            </div>

        </div>
    </div>
</x-app-layout>
