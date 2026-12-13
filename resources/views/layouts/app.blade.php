
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') | CampusFind</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('logo.svg') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">

    <div
        x-data="{ sidebarOpen: false, profileOpen: false }"
        class="min-h-screen bg-slate-50">

        @include('layouts.navigation')

        <div class="min-h-screen lg:pl-64">

            {{-- Top Header --}}
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-slate-200 bg-white/95 px-5 backdrop-blur sm:px-8">

                <div class="flex items-center gap-3">

                    <button
                        type="button"
                        @click="sidebarOpen = !sidebarOpen"
                        class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden"
                        aria-label="Toggle navigation">

                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    <span class="text-sm font-semibold text-slate-500">
                        CampusFind
                    </span>
                </div>

                <div class="flex items-center gap-4">

                    @if(!auth()->user()->is_admin)
                    {{-- Notification Bell --}}
                    <a href="{{ route('notifications.index') }}"
                       class="relative rounded-full p-2 text-slate-500 transition hover:bg-emerald-50 hover:text-emerald-700"
                       aria-label="Notifications">

                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-4-5.7V5a2 2 0 10-4 0v.3A6 6 0 006 11v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 01-6 0"/>
                        </svg>

                        @php
                            $unreadNotifications = auth()->user()
                                ->notifications()
                                ->where('is_read', false)
                                ->count();
                        @endphp

                        @if($unreadNotifications > 0)
                            <span class="absolute right-1 top-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-bold text-white">
                                {{ $unreadNotifications > 99 ? '99+' : $unreadNotifications }}
                            </span>
                        @endif
                    </a>

                    @endif

                    {{-- User Dropdown --}}
                    <div class="relative">
                        <button
                            type="button"
                            @click="profileOpen = !profileOpen"
                            @click.outside="profileOpen = false"
                            class="flex items-center gap-2 rounded-xl px-2 py-1.5 transition hover:bg-slate-100">

                            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-gray-600 font-bold text-gray-300">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>

                            <span class="hidden text-sm font-semibold text-slate-700 sm:block">
                                {{ auth()->user()->name }}
                            </span>

                            <svg class="h-4 w-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div
                            x-cloak
                            x-show="profileOpen"
                            x-transition
                            class="absolute right-0 mt-3 w-48 rounded-xl border border-slate-200 bg-white py-2 shadow-xl">

                            <a href="{{ route('profile.edit') }}"
                               class="block px-4 py-2 text-sm text-slate-700 hover:bg-emerald-50">
                                My Profile
                            </a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-red-50">
                                    Log Out
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </header>


            {{-- Global Back Button --}}
            @if (!request()->routeIs(
                'dashboard',
                'lost-items.create',
                'found-items.create',
                'lost-items.index',
                'found-items.index'
            ))

                @php
                    // Default destination
                    $backUrl = route('dashboard');

                    // Lost Items pages return to Lost Items list
                    if (request()->routeIs('lost-items.*')) {
                        $backUrl = route('lost-items.index');
                    }

                    // Found Items pages return to Found Items list
                    elseif (request()->routeIs('found-items.*')) {
                        $backUrl = route('found-items.index');
                    }

                    // Other pages
                    elseif (
                        request()->routeIs('my-claims.*') ||
                        request()->routeIs('notifications.*')
                    ) {
                        $backUrl = route('dashboard');
                    }
                @endphp

                <div class="bg-slate-50 px-6 pt-5 sm:px-8">
                    <a href="{{ $backUrl }}"
                    class="inline-flex items-center gap-2 rounded-xl border border-teal-800 bg-teal-800 px-5 py-3 text-sm font-semibold text-white shadow-md transition duration-200 hover:border-teal-950 hover:bg-teal-950 hover:shadow-lg active:scale-95">

                        <svg class="h-4 w-4"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M15 19l-7-7 7-7"/>
                        </svg>

                        Back
                    </a>
                </div>

            @endif

            {{-- Page Heading --}}
            @isset($header)
                <div class="border-b border-slate-200 bg-white px-6 py-5 sm:px-8">
                    {{ $header }}
                </div>
            @endisset

            {{-- Main Content --}}
            <main>
                {{ $slot }}
            </main>

        </div>
    </div>

@auth
<script>
(function () {
    function rememberCampusFindAccount() {
        const currentAccount = {
            id: {{ auth()->id() }},
            name: @json(auth()->user()->name),
            email: @json(auth()->user()->email),
            role: @json(auth()->user()->is_admin ? 'Administrator' : 'Student Account')
        };

        const storageKey = 'campusfind_remembered_accounts';

        try {
            let accounts = JSON.parse(
                localStorage.getItem(storageKey) || '[]'
            );

            accounts = accounts.filter(
                account => String(account.id) !== String(currentAccount.id)
            );

            accounts.unshift(currentAccount);

            localStorage.setItem(
                storageKey,
                JSON.stringify(accounts.slice(0, 10))
            );

            console.log('CampusFind account remembered successfully.');
        } catch (error) {
            console.error('Unable to remember account:', error);
        }
    }

    rememberCampusFindAccount();
})();
</script>
@endauth


{{-- Admin New Claim Alert --}}
@if(auth()->check() && auth()->user()->is_admin && session()->has('admin_new_claims'))
    <div
        x-data="{ open: true }"
        x-show="open"
        x-cloak
        x-transition.opacity
        class="fixed inset-0 z-[200] flex items-center justify-center bg-black/60 p-4"
    >
        <div
            @click.outside="open = false"
            class="w-full max-w-lg rounded-2xl bg-white p-7 shadow-2xl"
        >
            {{-- Icon --}}
            <div class="mx-auto mb-5 flex h-18 w-18 items-center justify-center rounded-full bg-emerald-100"
                 style="width:72px;height:72px;">
                <svg class="h-9 w-9 text-emerald-700"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M12 9v3m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.96a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z"/>
                </svg>
            </div>

            {{-- Heading --}}
            <div class="text-center">
                <h2 class="text-2xl font-bold text-gray-900">
                    New Claim Requests!
                </h2>

                <p class="mt-2 text-gray-500">
                    You have
                    <strong class="text-emerald-700">
                        {{ count(session('admin_new_claims')) }}
                    </strong>
                    new pending claim(s) waiting for your review.
                </p>
            </div>

            {{-- New Claims --}}
            <div class="mt-6 max-h-64 space-y-3 overflow-y-auto">
                @foreach(session('admin_new_claims') as $claim)
                    <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                        <p class="font-semibold text-gray-900">
                            {{ $claim['item_name'] }}
                        </p>

                        <p class="mt-1 text-sm text-gray-600">
                            Student: {{ $claim['student_name'] }}
                        </p>

                        <p class="mt-1 text-xs text-gray-400">
                            {{ $claim['submitted_at'] }}
                        </p>
                    </div>
                @endforeach
            </div>

            {{-- Actions --}}
            <div class="mt-6 flex gap-3">
                <button
                    type="button"
                    @click="open = false"
                    class="flex-1 rounded-xl bg-gray-100 px-4 py-3 font-semibold text-gray-700 transition hover:bg-gray-200"
                >
                    Later
                </button>

                <a
                    href="{{ route('admin.claims.index') }}"
                    class="flex-1 rounded-xl bg-emerald-700 px-4 py-3 text-center font-semibold text-white transition hover:bg-emerald-800"
                >
                    View Claim
                </a>
            </div>
        </div>
    </div>
@endif

{{-- Student Login Updates: Claim Status + New Found Items --}}
@if(auth()->check() && !auth()->user()->is_admin && session()->has('student_login_updates'))

    @php
        $studentUpdates = session('student_login_updates');
        $updatedClaims = $studentUpdates['claims'] ?? [];
        $newFoundItems = $studentUpdates['found_items'] ?? [];
    @endphp

    @if(count($updatedClaims) > 0 || count($newFoundItems) > 0)

        <div
            x-data="{ open: true }"
            x-show="open"
            x-cloak
            x-transition.opacity
            class="fixed inset-0 z-[200] flex items-center justify-center bg-black/60 p-4"
        >
            <div
                @click.outside="open = false"
                class="w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-2xl bg-white p-6 shadow-2xl sm:p-8"
            >

                <div class="text-center">
                    <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100">
                        <span class="text-3xl">🔔</span>
                    </div>

                    <h2 class="text-2xl font-bold text-gray-900">
                        CampusFind Updates!
                    </h2>

                    <p class="mt-2 text-sm text-gray-500">
                        Here are the latest updates since your last login.
                    </p>
                </div>

                {{-- Claim Status Updates --}}
                @if(count($updatedClaims) > 0)
                    <div class="mt-6">
                        <h3 class="mb-3 text-lg font-bold text-gray-900">
                            Your Claim Status Updates
                        </h3>

                        <div class="space-y-3">
                            @foreach($updatedClaims as $claim)
                                <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">

                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <p class="font-semibold text-gray-900">
                                            {{ $claim['item_name'] }}
                                        </p>

                                        @if($claim['status'] === 'approved')
                                            <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-700">
                                                Approved
                                            </span>
                                        @else
                                            <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-700">
                                                Rejected
                                            </span>
                                        @endif
                                    </div>

                                    @if(!empty($claim['admin_remark']))
                                        <p class="mt-2 text-sm text-gray-600">
                                            <strong>Admin Remark:</strong>
                                            {{ $claim['admin_remark'] }}
                                        </p>
                                    @else
                                        <p class="mt-2 text-sm text-gray-500">
                                            No additional admin remark.
                                        </p>
                                    @endif

                                    <p class="mt-2 text-xs text-gray-400">
                                        Reviewed: {{ $claim['reviewed_at'] }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- New Found Items --}}
                @if(count($newFoundItems) > 0)
                    <div class="mt-6">
                        <h3 class="mb-3 text-lg font-bold text-gray-900">
                            Found Item Has Been Updated!
                        </h3>

                        <div class="space-y-3">
                            @foreach($newFoundItems as $item)
                                <div class="rounded-xl border border-gray-200 bg-emerald-50/50 p-4">

                                    <p class="font-semibold text-gray-900">
                                        {{ $item['item_name'] }}
                                    </p>

                                    <p class="mt-1 text-sm text-gray-600">
                                        <strong>Location:</strong>
                                        {{ $item['location'] }}
                                    </p>

                                    <p class="mt-1 text-sm text-gray-600">
                                        <strong>Reported by:</strong>
                                        {{ $item['reporter'] }}
                                    </p>

                                    <p class="mt-2 text-xs text-gray-400">
                                        Added: {{ $item['added_at'] }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Buttons --}}
                <div class="mt-7 flex flex-col gap-3 sm:flex-row">

                    <button
                        type="button"
                        @click="open = false"
                        class="flex-1 rounded-xl bg-gray-100 px-4 py-3 font-semibold text-gray-700 hover:bg-gray-200"
                    >
                        Later
                    </button>

                    @if(count($updatedClaims) > 0)
                        <a
                            href="{{ route('my-claims.index') }}"
                            class="flex-1 rounded-xl bg-emerald-700 px-4 py-3 text-center font-semibold text-white hover:bg-emerald-800"
                        >
                            View My Claims
                        </a>
                    @endif

                    @if(count($newFoundItems) > 0)
                        <a
                            href="{{ route('found-items.index') }}"
                            class="flex-1 rounded-xl bg-teal-700 px-4 py-3 text-center font-semibold text-white hover:bg-teal-800"
                        >
                            View Found Items
                        </a>
                    @endif

                </div>

            </div>
        </div>

    @endif
@endif

</body>
</html>