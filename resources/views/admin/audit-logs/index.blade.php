<x-app-layout>
    <div class="min-h-screen bg-slate-950 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- HEADER --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.25em] text-amber-400">
                        Sonel Hotel
                    </p>
                    <h1 class="text-3xl font-bold text-white mt-1">
                        Audit Logs
                    </h1>
                    <p class="text-sm text-slate-300 mt-2">
                        Review and monitor recorded system activities.
                    </p>
                </div>

                <a href="{{ route('admin.dashboard') }}"
                   class="inline-flex items-center justify-center px-5 py-2.5 bg-amber-500 text-slate-950 font-semibold rounded-lg hover:bg-amber-400 transition">
                    Back to Dashboard
                </a>
            </div>

            {{-- SEARCH AND FILTERS --}}
            <div class="bg-slate-900 border border-slate-700 shadow-xl rounded-xl p-5 mb-6">
                <h2 class="text-lg font-semibold text-white mb-4">
                    Search and Filters
                </h2>

                <form method="GET"
                      action="{{ route('admin.audit-logs.index') }}"
                      class="grid grid-cols-1 md:grid-cols-4 gap-4">

                    <div>
                        <label class="block text-sm font-medium text-slate-200 mb-2">
                            Search
                        </label>
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="User, action, description..."
                            class="w-full rounded-lg bg-slate-800 border-slate-600 text-white placeholder-slate-400 focus:border-amber-400 focus:ring-amber-400"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-200 mb-2">
                            Module
                        </label>
                        <select name="module"
                                class="w-full rounded-lg bg-slate-800 border-slate-600 text-white focus:border-amber-400 focus:ring-amber-400">
                            <option value="">All Modules</option>
                            @foreach ($modules as $module)
                                <option value="{{ $module }}"
                                    @selected(request('module') === $module)>
                                    {{ ucfirst($module) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-200 mb-2">
                            Action
                        </label>
                        <select name="action"
                                class="w-full rounded-lg bg-slate-800 border-slate-600 text-white focus:border-amber-400 focus:ring-amber-400">
                            <option value="">All Actions</option>
                            @foreach ($actions as $action)
                                <option value="{{ $action }}"
                                    @selected(request('action') === $action)>
                                    {{ ucfirst(str_replace('_', ' ', $action)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-end gap-2">
                        <button type="submit"
                                class="px-5 py-2.5 bg-amber-500 text-slate-950 font-semibold rounded-lg hover:bg-amber-400 transition">
                            Apply
                        </button>

                        <a href="{{ route('admin.audit-logs.index') }}"
                           class="px-5 py-2.5 bg-slate-700 text-white font-semibold rounded-lg hover:bg-slate-600 transition">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            {{-- ACTIVITY HISTORY --}}
            <div class="bg-slate-900 border border-slate-700 shadow-xl rounded-xl overflow-hidden">

                <div class="p-5 border-b border-slate-700">
                    <h2 class="text-xl font-bold text-white">
                        Activity History
                    </h2>
                    <p class="text-sm text-slate-300 mt-1">
                        {{ $auditLogs->total() }} recorded activities found.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-700">

                        <thead class="bg-slate-800">
                            <tr>
                                <th class="px-5 py-4 text-left text-xs font-bold text-amber-400 uppercase">Date & Time</th>
                                <th class="px-5 py-4 text-left text-xs font-bold text-amber-400 uppercase">User</th>
                                <th class="px-5 py-4 text-left text-xs font-bold text-amber-400 uppercase">Action</th>
                                <th class="px-5 py-4 text-left text-xs font-bold text-amber-400 uppercase">Module</th>
                                <th class="px-5 py-4 text-left text-xs font-bold text-amber-400 uppercase">Description</th>
                                <th class="px-5 py-4 text-left text-xs font-bold text-amber-400 uppercase">Record</th>
                                <th class="px-5 py-4 text-left text-xs font-bold text-amber-400 uppercase">IP Address</th>
                            </tr>
                        </thead>

                        <tbody class="bg-slate-900 divide-y divide-slate-700">

                            @forelse ($auditLogs as $log)
                                <tr class="hover:bg-slate-800 transition">

                                    <td class="px-5 py-4 text-sm text-slate-300 whitespace-nowrap">
                                        {{ $log->created_at?->format('M d, Y h:i A') ?? 'N/A' }}
                                    </td>

                                    <td class="px-5 py-4 text-sm text-white font-medium">
                                        {{ $log->user?->name ?? 'System' }}
                                    </td>

                                    {{-- ACTION COLOR --}}
                                    <td class="px-5 py-4 text-sm">
                                        @php
                                            $action = strtolower(trim($log->action ?? ''));

                                            if (in_array($action, [
                                                'created',
                                                'approved',
                                                'verified',
                                                'completed'
                                            ])) {
                                                $actionColor = 'bg-green-200 text-green-900';

                                            } elseif (
                                                in_array($action, [
                                                    'deleted',
                                                    'rejected',
                                                    'cancelled',
                                                    'canceled'
                                                ]) ||
                                                str_contains($action, 'cancel') ||
                                                str_contains($action, 'reject') ||
                                                str_contains($action, 'delete')
                                            ) {
                                                $actionColor = 'bg-red-200 text-red-900';

                                            } else {
                                                $actionColor = 'bg-yellow-200 text-yellow-900';
                                            }
                                        @endphp

                                        <span class="inline-flex px-3 py-1 rounded-full font-semibold {{ $actionColor }}">
                                            {{ ucfirst(str_replace('_', ' ', $log->action)) }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4 text-sm text-slate-200">
                                        {{ ucfirst($log->module) }}
                                    </td>

                                    <td class="px-5 py-4 text-sm text-slate-300 min-w-56">
                                        {{ $log->description ?? 'No description provided.' }}
                                    </td>

                                    <td class="px-5 py-4 text-sm text-slate-300">
                                        @if ($log->record_type)
                                            {{ class_basename($log->record_type) }}
                                            #{{ $log->record_id ?? 'N/A' }}
                                        @else
                                            N/A
                                        @endif
                                    </td>

                                    <td class="px-5 py-4 text-sm text-slate-300 whitespace-nowrap">
                                        {{ $log->ip_address ?? 'N/A' }}
                                    </td>
                                </tr>

                                @if ($log->old_values || $log->new_values)
                                    <tr class="bg-slate-800/70">
                                        <td colspan="7" class="px-5 py-4">
                                            <details>
                                                <summary class="cursor-pointer text-sm font-semibold text-amber-400 hover:text-amber-300">
                                                    View Change Details
                                                </summary>

                                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                                    <div>
                                                        <h4 class="text-sm font-semibold text-slate-200 mb-2">
                                                            Previous Values
                                                        </h4>
                                                        <pre class="bg-slate-950 border border-slate-700 text-slate-300 rounded-lg p-4 text-xs overflow-x-auto">{{ json_encode($log->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                                                    </div>

                                                    <div>
                                                        <h4 class="text-sm font-semibold text-slate-200 mb-2">
                                                            New Values
                                                        </h4>
                                                        <pre class="bg-slate-950 border border-slate-700 text-slate-300 rounded-lg p-4 text-xs overflow-x-auto">{{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                                                    </div>
                                                </div>
                                            </details>
                                        </td>
                                    </tr>
                                @endif

                            @empty
                                <tr>
                                    <td colspan="7" class="px-5 py-12 text-center">
                                        <p class="text-slate-200 font-semibold">
                                            No audit logs found.
                                        </p>
                                        <p class="text-sm text-slate-400 mt-1">
                                            Recorded system activities will appear here.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION --}}
                <div class="p-5 border-t border-slate-700">
                    {{ $auditLogs->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
