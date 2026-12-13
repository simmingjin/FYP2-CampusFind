@section('title', 'AI Image Matching')
<x-app-layout>
    <main class="min-h-screen bg-slate-50 px-4 py-7 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-5xl">

            {{-- Page Header --}}
            <div class="mb-7">
                <div class="flex flex-col gap-2">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-6 w-6"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="2">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M4 7V5a1 1 0 011-1h2m10 0h2a1 1 0 011 1v2m0 10v2a1 1 0 01-1 1h-2M7 20H5a1 1 0 01-1-1v-2M8 12h.01M12 12h.01M16 12h.01M8 16h8M8 8h8" />
                            </svg>
                        </div>

                        <div>
                            <h1 class="text-2xl font-bold text-slate-800 sm:text-3xl">
                                AI Image Matching
                            </h1>
                            <p class="mt-1 text-sm text-slate-500">
                                Find potential matches for your lost item.
                            </p>
                        </div>
                    </div>

                    <p class="mt-2 text-sm leading-6 text-slate-600">
                        Potential matches are ranked according to their visual similarity.
                    </p>
                </div>
            </div>


            <div class="flex flex-col items-start gap-5 p-5 sm:p-6 md:flex-row">

                {{-- Lost Item Image --}}
                @if($lostItem->image)
                    <div
                        class="shrink-0 overflow-hidden rounded-xl border border-slate-200 bg-slate-50"
                        style="width: 220px; height: 160px; max-width: 100%;"
                    >
                        <img
                            src="{{ asset('storage/' . $lostItem->image) }}"
                            alt="{{ $lostItem->item_name }}"
                            style="width: 100%; height: 100%; object-fit: contain;"
                        >
                    </div>
                @endif

                {{-- Lost Item Details --}}
                <div class="min-w-0 flex-1 space-y-4">

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Item Name
                        </p>
                        <p class="mt-1 break-words text-lg font-bold text-slate-800">
                            {{ $lostItem->item_name }}
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Category
                            </p>
                            <p class="mt-1 break-words text-sm font-medium text-slate-700">
                                {{ $lostItem->category }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Lost Location
                            </p>
                            <p class="mt-1 break-words text-sm font-medium text-slate-700">
                                {{ $lostItem->location }}
                            </p>
                        </div>
                    </div>

                </div>

            </div>


            </section>

            {{-- Error Message --}}
            @if($error)
                <div class="mb-6 flex gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-red-800">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="mt-0.5 h-5 w-5 shrink-0"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M12 9v3m0 4h.01M10.29 3.86l-8.1 14.02A2 2 0 003.92 21h16.16a2 2 0 001.73-3.12l-8.1-14.02a2 2 0 00-3.46 0z" />
                    </svg>

                    <div class="text-sm font-medium">
                        {{ $error }}
                    </div>
                </div>
            @endif

            {{-- Matching Results --}}
            @if($matches->isNotEmpty())

                <div class="mb-5">
                    <h2 class="text-xl font-bold text-slate-800">
                        Possible Found Items
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Review the items identified by the AI matching system.
                    </p>
                </div>

                {{-- Filter Card --}}
                <section class="mb-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                    <label for="matchFilter"
                           class="mb-2 block text-sm font-semibold text-slate-700">
                        Filter AI Matches
                    </label>

                    <select
                        id="matchFilter"
                        class="h-12 w-full rounded-xl border border-slate-300 bg-white px-4 text-sm text-slate-700 shadow-sm outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 sm:max-w-md"
                    >
                        <option value="all">All Matches</option>
                        <option value="same_category">Same Category</option>
                        <option value="high">High Similarity (80%–100%)</option>
                        <option value="medium">Medium Similarity (50%–79.99%)</option>
                        <option value="low">Low Similarity (Below 50%)</option>
                    </select>

                    <p id="matchCount" class="mt-3 text-sm text-slate-500">
                        Showing all matches
                    </p>
                </section>

                {{-- Filter Empty Message --}}
                <div
                    id="filterEmptyMessage"
                    class="mb-5 hidden rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800"
                >
                    No items match this filter. Please try another option.
                </div>

                {{-- Match Cards --}}
                <div class="space-y-5">
                    @foreach($matches as $match)

                        @php
                            $item = $match['item'];
                            $score = $match['similarity_percent'];

                            // Keep score between 0 and 100
                            $progress = max(0, min(100, (float) $score));

                            // Dynamic score colors
                            if ($score >= 80) {
                                $scoreColor = '#06B6D4';
                                $trackColor = '#CFFAFE';
                                $textColor = '#0E7490';
                            } elseif ($score >= 50) {
                                $scoreColor = '#F59E0B';
                                $trackColor = '#FEF3C7';
                                $textColor = '#B45309';
                            } else {
                                $scoreColor = '#EF4444';
                                $trackColor = '#FEE2E2';
                                $textColor = '#B91C1C';
                            }
                        @endphp


                        <article
                            class="ai-match-card overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:shadow-md"
                            data-same-category="{{ ($match['same_category'] ?? false) ? 'yes' : 'no' }}"
                            data-similarity="{{ $score }}"
                        >
                            <div class="grid grid-cols-1 gap-5 p-5 sm:p-6 md:grid-cols-[220px_minmax(0,1fr)]">

                                {{-- Found Item Image --}}
                                @if($item->image)
                                    <div class="flex h-52 w-full min-w-0 items-center justify-center overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
                                        <img
                                            src="{{ asset('storage/' . $item->image) }}"
                                            alt="{{ $item->item_name }}"
                                            class="h-full w-full object-contain"
                                        >
                                    </div>
                                @endif

                                {{-- Found Item Details --}}
                                 <div class="min-w-0">

                                    {{-- Item Name and Badges --}}
                                    <div class="mb-4">
                                        <h3 class="break-words text-lg font-bold text-slate-800 sm:text-xl">
                                            {{ $item->item_name }}
                                        </h3>

                                        <div class="mt-3 flex flex-wrap gap-2">

                                            {{-- Category Badge --}}
                                            @if($match['same_category'] ?? false)
                                                <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                                                    Same Category
                                                </span>
                                            @else
                                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                                    Different Category
                                                </span>
                                            @endif

                                            {{-- Similarity Badge --}}
                                            @if($score >= 80)
                                                <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                                                    High Similarity
                                                </span>
                                            @elseif($score >= 50)
                                                <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
                                                    Medium Similarity
                                                </span>
                                            @else
                                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                                    Low Similarity
                                                </span>
                                            @endif

                                        </div>
                                    </div>

                                    {{-- Item Information --}}
                                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                        <div>
                                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                                Category
                                            </p>
                                            <p class="mt-1 text-sm font-medium text-slate-700">
                                                {{ $item->category }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                                Location
                                            </p>
                                            <p class="mt-1 text-sm font-medium text-slate-700">
                                                {{ $item->location }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                                Storage Location
                                            </p>
                                            <p class="mt-1 text-sm font-medium text-slate-700">
                                                {{ $item->storage_location ?? 'Not specified' }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                                Found Date
                                            </p>
                                            <p class="mt-1 text-sm font-medium text-slate-700">
                                                {{ $item->found_date ?? 'Not specified' }}
                                            </p>
                                        </div>
                                    </div>




                                    {{-- Similarity Score --}}
                                    <div class="mt-5 border-t border-slate-100 pt-4">

                                        <div class="mb-3 flex items-center justify-between gap-3">

                                            <p class="text-sm font-semibold text-slate-700">
                                                Visual Similarity
                                            </p>

                                            <p
                                                class="text-lg font-bold"
                                                style="color: {{ $textColor }};"
                                            >
                                                {{ number_format($score, 2) }}%
                                            </p>

                                        </div>

                                        {{-- Progress Bar Background --}}
                                        <div
                                            class="w-full overflow-hidden rounded-full"
                                            style="height: 12px; background-color: {{ $trackColor }};"
                                        >

                                            {{-- Progress Bar Value --}}
                                            <div
                                                style="
                                                    width: {{ $progress }}%;
                                                    min-width: {{ $progress > 0 ? '2px' : '0' }};
                                                    height: 12px;
                                                    background-color: {{ $scoreColor }};
                                                    border-radius: 9999px;
                                                    transition: width 0.5s ease;
                                                "
                                            ></div>

                                        </div>

                                        <p class="mt-3 text-xs leading-5 text-slate-500">
                                            This score measures visual similarity only. It does not prove ownership.
                                        </p>

                                    </div>


                                    {{-- Action --}}
                                    <div class="mt-5">
                                        <a
                                            href="{{ route('found-items.index') }}"
                                            class="inline-flex min-h-11 w-full items-center justify-center rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 sm:w-auto"
                                        >
                                            View Found Items
                                        </a>
                                    </div>

                                </div>
                            </div>
                        </article>

                    @endforeach
                </div>

            @elseif(!$error)

                {{-- No Matches --}}
                <section class="rounded-2xl border border-amber-200 bg-white p-6 shadow-sm sm:p-8">
                    <div class="mx-auto max-w-xl text-center">

                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-amber-100 text-amber-700">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-7 w-7"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="2">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M12 9v3m0 4h.01M10.29 3.86l-8.1 14.02A2 2 0 003.92 21h16.16a2 2 0 001.73-3.12l-8.1-14.02a2 2 0 00-3.46 0z" />
                            </svg>
                        </div>

                        <h3 class="mt-4 text-lg font-bold text-slate-800">
                            No High-Similarity Matches Found
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-slate-600">
                            No found items reached the minimum visual similarity threshold of 50%.
                        </p>

                        <p class="mt-2 text-sm leading-6 text-slate-500">
                            You can still browse all found items manually because visually different images may belong to the same item.
                        </p>

                        <a
                            href="{{ route('found-items.index') }}"
                            class="mt-5 inline-flex min-h-11 w-full items-center justify-center rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700 sm:w-auto"
                        >
                            Browse All Found Items
                        </a>

                    </div>
                </section>

            @endif

            {{-- Back to Lost Items --}}
            <div class="mt-7">
                <a
                    href="{{ route('lost-items.index') }}"
                    class="inline-flex min-h-11 w-full items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 sm:w-auto"
                >
                    Back to Lost Items
                </a>
            </div>

        </div>
    </main>

    {{-- AI Match Filter Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const filter = document.getElementById('matchFilter');
            const cards = document.querySelectorAll('.ai-match-card');
            const count = document.getElementById('matchCount');
            const emptyMessage = document.getElementById('filterEmptyMessage');

            if (!filter || !count || !emptyMessage) {
                return;
            }

            function applyFilter() {
                const selected = filter.value;
                let visibleCount = 0;

                cards.forEach(function (card) {
                    const score = Number(card.dataset.similarity);
                    const sameCategory =
                        card.dataset.sameCategory === 'yes';

                    let show = false;

                    switch (selected) {
                        case 'same_category':
                            show = sameCategory;
                            break;

                        case 'high':
                            show = score >= 80;
                            break;

                        case 'medium':
                            show = score >= 50 && score < 80;
                            break;

                        case 'low':
                            show = score < 50;
                            break;

                        default:
                            show = true;
                    }

                    card.classList.toggle('hidden', !show);

                    if (show) {
                        visibleCount++;
                    }
                });

                count.textContent =
                    'Showing ' + visibleCount + ' of ' +
                    cards.length + ' matches';

                emptyMessage.classList.toggle(
                    'hidden',
                    visibleCount !== 0
                );
            }

            filter.addEventListener('change', applyFilter);

            applyFilter();
        });
    </script>
</x-app-layout>