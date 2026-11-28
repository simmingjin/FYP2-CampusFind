
<x-app-layout>
    @section('title', 'Notifications')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Notifications
        </h2>
    </x-slot>

    <div class="py-12">
        <div
            class="max-w-5xl mx-auto sm:px-6 lg:px-8"
            x-data="{ clearAllOpen: false }"
        >

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                {{-- Success Message --}}
                @if (session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Notification Summary --}}
                <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">
                            {{ auth()->user()->is_admin
                                ? 'Admin Claim Management Notifications'
                                : 'Your Notifications' }}
                        </h3>

                        <p class="text-sm text-gray-600 mt-1">
                            {{ $unreadCount }} unread notification(s)
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">

                        {{-- Mark All as Read --}}
                        @if ($unreadCount > 0)
                            <form method="POST" action="{{ route('notifications.read-all') }}">
                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800"
                                >
                                    Mark All as Read
                                </button>
                            </form>
                        @endif

                        {{-- Clear All History Button --}}
                        @if ($notifications->isNotEmpty())
                            <button
                                type="button"
                                @click="clearAllOpen = true"
                                class="inline-flex items-center gap-2 rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-100"
                            >
                                <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M6 7h12M10 11v6m4-6v6M9 7V4h6v3m-9 0l1 14h10l1-14"/>
                                </svg>
                                Clear All History
                            </button>
                        @endif

                    </div>
                </div>

                <hr class="mb-4">

                {{-- Notification List --}}
                @forelse ($notifications as $notification)

                    <div class="border rounded-lg p-4 mb-4
                        {{ $notification->is_read
                            ? 'bg-gray-50'
                            : 'bg-blue-50 border-blue-200' }}">

                        <div class="flex justify-between items-start gap-4">

                            <div class="flex-1">
                                <div class="flex items-center gap-2">
                                    <h4 class="font-semibold text-gray-800">
                                        {{ $notification->title }}
                                    </h4>

                                    @if (!$notification->is_read)
                                        <span class="text-xs bg-blue-600 text-white px-2 py-1 rounded">
                                            New
                                        </span>
                                    @else
                                        <span class="text-xs bg-gray-200 text-gray-600 px-2 py-1 rounded">
                                            Read
                                        </span>
                                    @endif
                                </div>

                                <p class="text-gray-600 mt-2">
                                    {{ $notification->message }}
                                </p>

                                <p class="text-xs text-gray-400 mt-2">
                                    {{ $notification->created_at->format('d M Y, h:i A') }}
                                </p>
                            </div>

                            @if (!$notification->is_read)
                                <form method="POST"
                                      action="{{ route('notifications.read', $notification->id) }}">
                                    @csrf
                                    @method('PATCH')

                                    <button
                                        type="submit"
                                        class="text-sm text-blue-600 hover:underline whitespace-nowrap"
                                    >
                                        Mark as Read
                                    </button>
                                </form>
                            @endif

                        </div>
                    </div>

                @empty
                    <div class="text-center py-10 text-gray-500">
                        <p class="text-lg">No notifications yet.</p>
                        <p class="text-sm mt-2">
                            You will see updates about your claims and items here.
                        </p>
                    </div>
                @endforelse

            </div>

            {{-- Clear All Confirmation Modal --}}
            <div
                x-cloak
                x-show="clearAllOpen"
                x-transition.opacity
                @keydown.escape.window="clearAllOpen = false"
                class="fixed inset-0 z-[200] flex items-center justify-center bg-black/60 p-4"
            >
                <div
                    @click.outside="clearAllOpen = false"
                    x-transition.scale
                    class="w-full max-w-lg rounded-2xl bg-white p-7 shadow-2xl"
                >

                    {{-- Delete Icon --}}
                    <div class="mx-auto mb-5 flex h-18 w-18 items-center justify-center rounded-full bg-red-100"
                         style="width:72px;height:72px;">
                        <svg class="h-9 w-9 text-red-600"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M6 7h12M10 11v6m4-6v6M9 7V4h6v3m-9 0l1 14h10l1-14"/>
                        </svg>
                    </div>

                    {{-- Modal Heading --}}
                    <div class="text-center">
                        <h2 class="text-2xl font-bold text-gray-900">
                            Clear All Notifications?
                        </h2>

                        <p class="mt-3 text-gray-500">
                            Are you sure you want to clear all notification history?
                        </p>

                        <p class="mt-3 font-semibold text-red-600">
                            This action cannot be undone.
                        </p>
                    </div>

                    {{-- Modal Actions --}}
                    <div class="mt-6 flex flex-col gap-3 sm:flex-row">

                        <button
                            type="button"
                            @click="clearAllOpen = false"
                            class="flex-1 rounded-xl bg-gray-100 px-4 py-4 font-semibold text-gray-700 transition hover:bg-gray-200"
                        >
                            Keep Notifications
                        </button>

                        <form
                            method="POST"
                            action="{{ route('notifications.clear-all') }}"
                            class="flex-1"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="w-full rounded-xl bg-red-600 px-4 py-4 font-semibold text-white transition hover:bg-red-700"
                            >
                                Yes, Clear All
                            </button>
                        </form>

                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
