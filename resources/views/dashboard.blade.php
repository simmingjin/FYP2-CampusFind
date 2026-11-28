
<x-app-layout> @section('title', 'Dashboard')
    <title>@yield('title') </title>
    <div class="min-h-screen bg-slate-50">

        {{-- Welcome Hero --}}
        <section class="relative overflow-hidden bg-gradient-to-r from-emerald-50 via-white to-green-100">
            <div class="max-w-7xl mx-auto px-6 py-12 lg:py-16">
                <p class="text-sm font-bold tracking-widest text-emerald-600 uppercase">
                    Dashboard
                </p>

                <div class="mt-3 max-w-2xl">
                    <h1 class="text-3xl md:text-5xl font-extrabold text-slate-900">
                        Welcome to
                        <span class="text-emerald-700">CampusFind</span>
                        <span>👋</span>
                    </h1>

                    <p class="mt-4 text-lg text-slate-600">
                        Report, search and reclaim your lost items around campus.
                    </p>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <span class="rounded-full bg-white px-4 py-2 text-sm font-medium text-emerald-700 shadow-sm">
                            Find Lost Items
                        </span>
                        <span class="rounded-full bg-white px-4 py-2 text-sm font-medium text-emerald-700 shadow-sm">
                            AI Image Matching
                        </span>
                        <span class="rounded-full bg-white px-4 py-2 text-sm font-medium text-emerald-700 shadow-sm">
                            Claim Verification
                        </span>
                    </div>
                </div>
            </div>

            <div class="absolute -right-12 -top-16 h-64 w-64 rounded-full bg-emerald-200/40 blur-3xl"></div>
            <div class="absolute right-1/4 bottom-0 h-32 w-32 rounded-full bg-green-100/70 blur-2xl"></div>
        </section>

        <div class="max-w-7xl mx-auto px-6 py-10">

            {{-- Statistics --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div class="relative overflow-hidden rounded-2xl border border-emerald-100 bg-gradient-to-br from-white to-emerald-100 p-7 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-emerald-800">
                                Lost Items
                            </p>
                            <h2 class="mt-3 text-5xl font-extrabold text-slate-900">
                                {{ $lostCount }}
                            </h2>
                            <p class="mt-2 text-sm text-slate-500">
                                Items reported as lost
                            </p>
                        </div>

                        <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-200/70 text-emerald-700">
                            <svg class="h-9 w-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M5 8h14l1 12H4L5 8z M9 8V6a3 3 0 016 0v2"/>
                            </svg>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-wrap gap-3">
                        @if(!auth()->user()->is_admin)
<a href="{{ route('lost-items.create') }}"
                           class="rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700">
                            + Report Lost Item
                        </a>
@endif

                        <a href="{{ route('lost-items.index') }}"
                           class="rounded-xl border border-emerald-200 bg-white px-5 py-3 text-sm font-semibold text-emerald-800 transition hover:bg-emerald-50">
                            View Lost Items →
                        </a>
                    </div>
                </div>

                <div class="relative overflow-hidden rounded-2xl border border-blue-100 bg-gradient-to-br from-white to-blue-100 p-7 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-blue-800">
                                Found Items
                            </p>
                            <h2 class="mt-3 text-5xl font-extrabold text-slate-900">
                                {{ $foundCount }}
                            </h2>
                            <p class="mt-2 text-sm text-slate-500">
                                Items reported as found
                            </p>
                        </div>

                        <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-200/70 text-blue-700">
                            <svg class="h-9 w-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M4 7l8-4 8 4v10l-8 4-8-4V7z M4 7l8 4 8-4 M12 11v10 M8 5l8 4"/>
                            </svg>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-wrap gap-3">
                        @if(!auth()->user()->is_admin)
<a href="{{ route('found-items.create') }}"
                           class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                            + Report Found Item
                        </a>
@endif

                        <a href="{{ route('found-items.index') }}"
                           class="rounded-xl border border-blue-200 bg-white px-5 py-3 text-sm font-semibold text-blue-800 transition hover:bg-blue-50">
                            View Found Items →
                        </a>
                    </div>
                </div>

            </div>

            {{-- Quick Actions --}}
            <section class="mt-12">
                <h2 class="text-2xl font-bold text-slate-900">
                    Quick Actions
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Access CampusFind features quickly.
                </p>

                <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

                    @if(!auth()->user()->is_admin)
<a href="{{ route('lost-items.create') }}"
                       class="group flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:border-emerald-300 hover:shadow-md">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 5v14m-7-7h14"/>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="font-bold text-slate-900">Report Lost Item</h3>
                            <p class="mt-1 text-xs text-slate-500">Tell us what you lost.</p>
                        </div>
                        <span class="text-xl text-emerald-600 transition group-hover:translate-x-1">›</span>
                    </a>
@endif

                    @if(!auth()->user()->is_admin)
<a href="{{ route('found-items.create') }}"
                       class="group flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:border-emerald-300 hover:shadow-md">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-blue-700">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M4 7l8-4 8 4v10l-8 4-8-4V7z"/>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="font-bold text-slate-900">Report Found Item</h3>
                            <p class="mt-1 text-xs text-slate-500">Help return an item.</p>
                        </div>
                        <span class="text-xl text-emerald-600 transition group-hover:translate-x-1">›</span>
                    </a>
@endif

                    <a href="{{ route('campus-map') }}"
                       class="group flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:border-emerald-300 hover:shadow-md">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-purple-100 text-purple-700">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M3 6l6-3 6 3 6-3v15l-6 3-6-3-6 3V6z M9 3v15 M15 6v15"/>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="font-bold text-slate-900">Explore Campus Map</h3>
                            <p class="mt-1 text-xs text-slate-500">Find key locations.</p>
                        </div>
                        <span class="text-xl text-emerald-600 transition group-hover:translate-x-1">›</span>
                    </a>

                    @if(!auth()->user()->is_admin)
<a href="{{ route('my-claims.index') }}"
                       class="group flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:border-emerald-300 hover:shadow-md">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M8 3h8l4 4v14H4V3h4z M8 3v5h8V3 M8 14h8 M8 18h5"/>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="font-bold text-slate-900">View My Claims</h3>
                            <p class="mt-1 text-xs text-slate-500">Track your item claims.</p>
                        </div>
                        <span class="text-xl text-emerald-600 transition group-hover:translate-x-1">›</span>
                    </a>
@endif

                </div>
            </section>

            {{-- Recent Lost Items --}}
            <section class="mt-12">

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-900">
                            Recent Lost Items
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Latest 5 reported lost items
                        </p>
                    </div>

                    <a href="{{ route('lost-items.index') }}"
                       class="font-semibold text-emerald-700 transition hover:text-emerald-900">
                        View All Lost Items →
                    </a>
                </div>

                <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-5">

                    @forelse($lostItems as $item)

                        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                            <div class="h-44 overflow-hidden bg-slate-100">
                                @if($item->image)
                                    <img
                                        src="{{ Storage::url($item->image) }}"
                                        alt="{{ $item->item_name }}"
                                        class="h-full w-full object-cover transition duration-300 hover:scale-105">
                                @else
                                    <div class="flex h-full items-center justify-center text-slate-400">
                                        <svg class="h-14 w-14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M4 5h16v14H4z M4 15l5-5 4 4 3-3 4 4"/>
                                        </svg>
                                    </div>
                                @endif
                            </div>

                            <div class="p-4">
                                <h3 class="truncate text-lg font-bold text-slate-900">
                                    {{ $item->item_name }}
                                </h3>

                                <div class="mt-3 space-y-2 text-sm text-slate-600">

                                    <p class="flex items-start gap-2">
                                        <span class="font-semibold text-emerald-600">◆</span>
                                        <span>
                                            Category: {{ $item->category }}
                                        </span>
                                    </p>

                                    <p class="flex items-start gap-2">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M12 21s7-5.5 7-12a7 7 0 10-14 0c0 6.5 7 12 7 12z"/>
                                            <circle cx="12" cy="9" r="2"/>
                                        </svg>
                                        <span class="line-clamp-2">
                                            {{ $item->location }}
                                        </span>
                                    </p>

                                    <p class="flex items-center gap-2">
                                        <svg class="h-4 w-4 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M7 3v3m10-3v3M4 9h16M5 5h14v16H5z"/>
                                        </svg>
                                        <span>
                                            {{ $item->lost_date }}
                                        </span>
                                    </p>

                                </div>

                            </div>
                        </div>

                    @empty

                        <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
                            <p class="font-semibold text-slate-700">
                                No Lost Item Report Yet
                            </p>
                            <p class="mt-2 text-sm text-slate-500">
                                Start by reporting a lost item.
                            </p>
                            @if(!auth()->user()->is_admin)
<a href="{{ route('lost-items.create') }}"
                               class="mt-4 inline-block rounded-xl bg-emerald-600 px-5 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                                Report Lost Item
                            </a>
@endif
                        </div>

                    @endforelse

                </div>
            </section>

        </div>
    </div>
</x-app-layout>
