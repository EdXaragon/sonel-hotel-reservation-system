<div class="relative flex justify-end"
     x-data="{ open: false }"
     @keydown.escape.window="open = false">

    {{-- NOTIFICATION BELL --}}
    <button type="button"
            @click="open = !open"
            :aria-expanded="open.toString()"
            aria-label="Toggle notifications"
            class="relative flex h-12 w-12 items-center justify-center rounded-xl border border-slate-200 bg-white text-blue-950 shadow-sm transition hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-900">

        <svg xmlns="http://www.w3.org/2000/svg"
             class="h-6 w-6"
             fill="none"
             viewBox="0 0 24 24"
             stroke="currentColor"
             stroke-width="1.8">
            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-4-5.7V5a2 2 0 10-4 0v.3A6 6 0 006 11v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 11-6 0m6 0H9"/>
        </svg>

        @php
            $unreadCount = $notifications->whereNull('read_at')->count();
        @endphp

        @if ($unreadCount > 0)
            <span class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full border-2 border-white bg-red-600 px-1 text-[10px] font-bold text-white">
                {{ $unreadCount > 99 ? '99+' : $unreadCount }}
            </span>
        @endif
    </button>

    {{-- DROPDOWN --}}
    <div x-cloak
         x-show="open"
         x-transition.origin.top.right
         @click.outside="open = false"
         class="absolute right-0 top-14 z-50 w-[min(360px,calc(100vw-2rem))] overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">

        {{-- DROPDOWN HEADER --}}
        <div class="flex items-center justify-between border-b border-slate-100 bg-blue-950 px-5 py-4">
            <div>
                <h3 class="font-bold text-white">
                    Notifications
                </h3>
                <p class="mt-1 text-xs text-blue-200">
                    Your booking and payment updates
                </p>
            </div>

            @if ($unreadCount > 0)
                <span class="rounded-full bg-amber-400 px-3 py-1 text-xs font-bold text-blue-950">
                    {{ $unreadCount }} New
                </span>
            @endif
        </div>

        {{-- NOTIFICATION LIST --}}
        <div class="max-h-96 overflow-y-auto">

            @forelse ($notifications as $notification)
                <div class="border-b border-slate-100 px-5 py-4 transition hover:bg-slate-50
                    {{ $notification->read_at ? 'bg-white' : 'bg-blue-50/70' }}">

                    <div class="flex items-start gap-3">

                        <div class="mt-1 flex h-9 w-9 shrink-0 items-center justify-center rounded-full
                            {{ $notification->read_at ? 'bg-slate-100 text-slate-500' : 'bg-blue-100 text-blue-900' }}">

                            @if (!empty($notification->data['booking_reference']))
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-5 w-5"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="1.8">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z"/>
                                </svg>
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-5 w-5"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="1.8">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            @endif
                        </div>

                        <div class="min-w-0 flex-1">

                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold uppercase tracking-wide
                                    {{ $notification->read_at ? 'text-slate-500' : 'text-blue-900' }}">
                                    {{ $notification->read_at ? 'Notification' : 'New Notification' }}
                                </span>

                                @if (!$notification->read_at)
                                    <span class="h-2 w-2 shrink-0 rounded-full bg-blue-600"></span>
                                @endif
                            </div>

                            @if (!empty($notification->data['booking_reference']))
                                <p class="mt-2 break-all text-xs font-bold text-blue-950">
                                    {{ $notification->data['booking_reference'] }}
                                </p>
                            @endif

                            <p class="mt-1 whitespace-pre-line text-sm leading-6 text-slate-700">
                                {{ $notification->data['message'] ?? 'You have a new notification.' }}
                            </p>

                            <p class="mt-2 text-[11px] text-slate-400">
                                {{ $notification->created_at->format('M d, Y h:i A') }}
                            </p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="px-5 py-10 text-center">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-6 w-6 text-slate-400"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.7">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 11-6 0"/>
                        </svg>
                    </div>

                    <h4 class="mt-3 font-bold text-blue-950">
                        No Notifications Yet
                    </h4>

                    <p class="mt-1 text-xs text-slate-500">
                        Your reservation and payment updates will appear here.
                    </p>
                </div>
            @endforelse

        </div>

        {{-- DROPDOWN FOOTER --}}
        <div class="border-t border-slate-100 bg-slate-50 px-5 py-3">
            <p class="text-center text-xs text-slate-500">
                Sonel Hotel · Guest Notifications
            </p>
        </div>
    </div>
</div>
