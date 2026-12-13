@section('title', 'Campus Map')
<x-app-layout>
    <main class="min-h-screen bg-slate-50 px-4 py-7 sm:px-6 lg:px-8">

        <div class="mx-auto max-w-6xl">

            {{-- Page Header --}}
            <div class="mb-7">
                <div class="flex items-center gap-3">

                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-6 w-6"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="2">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l5.553 2.776A1 1 0 0022 18.882V7.618a1 1 0 00-1.447-.894L15 4m0 13V4m0 0L9 7"/>
                        </svg>
                    </div>

                    <div>
                        <h1 class="text-2xl font-bold text-slate-800 sm:text-3xl">
                            Campus Map
                        </h1>

                        <p class="mt-1 text-sm text-slate-500">
                            Explore Lost and Found item locations around campus.
                        </p>
                    </div>

                </div>
            </div>

            {{-- Location Filter Card --}}
            <section class="mb-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">

                <div class="mb-4">
                    <h2 class="text-lg font-bold text-slate-800">
                        Campus Location Map
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Select a campus location to filter the map markers.
                    </p>
                </div>

                <label for="locationFilter"
                       class="mb-2 block text-sm font-semibold text-slate-700">
                    Filter by Campus Location
                </label>

                <select
                    id="locationFilter"
                    onchange="filterMapMarkers()"
                    class="h-12 w-full rounded-xl border border-slate-300 bg-white px-4 text-sm text-slate-700 shadow-sm outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 sm:max-w-md"
                >
                    <option value="All Locations">All Locations</option>
                    <option value="TCM Building">TCM Building</option>
                    <option value="Lecturer Hostel">Lecturer Hostel</option>
                    <option value="Car Park B">Car Park B</option>
                    <option value="Library">Library</option>
                    <option value="Computer Lab">Computer Lab</option>
                    <option value="Car Park C">Car Park C</option>
                    <option value="Multi-Purpose Hall">Multi-Purpose Hall</option>
                    <option value="Main Building">Main Building</option>
                    <option value="Field">Field</option>
                    <option value="Sport Facilities">Sport Facilities</option>
                    <option value="IEB Building">IEB Building</option>
                    <option value="Canteen">Canteen</option>
                    <option value="Student Hostel">Student Hostel</option>
                    <option value="Garden">Garden</option>
                </select>

            </section>

            {{-- Map Legend and Statistics --}}
            <section class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-3">

                {{-- Lost Items Count --}}
                <div class="flex items-center gap-3 rounded-2xl border border-red-100 bg-white p-4 shadow-sm">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-red-50">
                        <span class="h-4 w-4 rounded-full border-2 border-white bg-red-600 shadow"></span>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Lost Items
                        </p>

                        <p id="lostCount" class="mt-1 text-2xl font-bold text-red-600">
                            {{ $lostItems->count() }}
                        </p>
                    </div>
                </div>

                {{-- Found Items Count --}}
                <div class="flex items-center gap-3 rounded-2xl border border-emerald-100 bg-white p-4 shadow-sm">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50">
                        <span class="h-4 w-4 rounded-full border-2 border-white bg-emerald-600 shadow"></span>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Found Items
                        </p>

                        <p id="foundCount" class="mt-1 text-2xl font-bold text-emerald-600">
                            {{ $foundItems->count() }}
                        </p>
                    </div>
                </div>

                {{-- Legend --}}
                <div class="flex flex-col justify-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">

                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                        Map Legend
                    </p>


                <div class="flex items-center gap-2">
                    <span class="inline-block h-4 w-4 shrink-0 rounded-full border-2 border-white bg-red-600 shadow-sm"></span>
                    <span class="text-sm font-medium text-slate-700">
                        Lost Item
                    </span>
                </div>

                <div class="flex items-center gap-2">
                    <span class="inline-block h-4 w-4 shrink-0 rounded-full border-2 border-white bg-emerald-600 shadow-sm"></span>
                    <span class="text-sm font-medium text-slate-700">
                        Found Item
                    </span>
                </div>


                </div>

            </section>

            {{-- Campus Map Card --}}
            <section class="relative overflow-visible rounded-2xl border border-slate-200 bg-white shadow-sm">

                <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
                    <h2 class="text-lg font-bold text-slate-800">
                        Campus Location Overview
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Click a red or green marker to view item information.
                    </p>
                </div>

                {{-- Map Image Container --}}
                <div class="p-3 sm:p-5">

                    <div class="relative w-full overflow-visible rounded-xl border border-slate-200 bg-slate-50">

                        <img
                            src="{{ asset('images/campus-map.png') }}"
                            alt="Campus Map"
                            class="block h-auto w-full rounded-xl"
                        >

                        {{-- Lost Item Markers --}}
                        @foreach ($lostItems as $item)

                            @if ($item['x'] !== null && $item['y'] !== null)

                                <div
                                    class="absolute z-10 map-marker"
                                    data-location="{{ $item['location'] }}"
                                    data-type="lost"
                                    style="
                                        left: {{ $item['x'] }}%;
                                        top: {{ $item['y'] }}%;
                                        transform: translate(-50%, -50%);
                                    "
                                >

                                    <button
                                        type="button"
                                        onclick="toggleMarker('lost-{{ $item['id'] }}')"
                                        class="flex h-7 w-7 items-center justify-center rounded-full border-2 border-white bg-red-600 shadow-lg transition hover:scale-125 focus:outline-none focus:ring-2 focus:ring-red-400 focus:ring-offset-2 sm:h-8 sm:w-8"
                                        title="Lost: {{ $item['item_name'] }}"
                                        aria-label="Show lost item {{ $item['item_name'] }}"
                                    ></button>

                                   <div id="lost-{{ $item['id'] }}"
                                        class="hidden absolute bottom-full left-1/2 z-40 mb-3 w-56 max-w-[calc(100vw-2rem)] -translate-x-1/2 rounded-xl border border-slate-200 bg-white p-4 shadow-2xl">

                                        <p class="mb-3 text-sm font-bold text-red-600">
                                            Lost Item
                                        </p>

                                        <div class="space-y-2 text-sm text-slate-700">

                                            <p class="break-words">
                                                <strong>Item:</strong>
                                                {{ $item['item_name'] }}
                                            </p>

                                            <p class="break-words">
                                                <strong>Category:</strong>
                                                {{ $item['category'] }}
                                            </p>

                                            <p class="break-words">
                                                <strong>Location:</strong>
                                                {{ $item['location'] }}
                                            </p>

                                            <p>
                                                <strong>Date:</strong>
                                                {{ $item['date'] }}
                                            </p>

                                        </div>

                                        <a
                                            href="{{ route('lost-items.show', $item['id']) }}"
                                            class="mt-4 flex min-h-10 items-center justify-center rounded-lg bg-red-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-red-700"
                                        >
                                            View Details
                                        </a>

                                    </div>

                                </div>

                            @endif

                        @endforeach

                        {{-- Found Item Markers --}}
                        @foreach ($foundItems as $item)

                            @if ($item['x'] !== null && $item['y'] !== null)

                                <div
                                    class="absolute z-10 map-marker"
                                    data-location="{{ $item['location'] }}"
                                    data-type="found"
                                    style="
                                        left: {{ $item['x'] }}%;
                                        top: {{ $item['y'] }}%;
                                        transform: translate(-50%, -50%);
                                    "
                                >

                                    <button
                                        type="button"
                                        onclick="toggleMarker('found-{{ $item['id'] }}')"
                                        class="flex h-7 w-7 items-center justify-center rounded-full border-2 border-white bg-emerald-600 shadow-lg transition hover:scale-125 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:ring-offset-2 sm:h-8 sm:w-8"
                                        title="Found: {{ $item['item_name'] }}"
                                        aria-label="Show found item {{ $item['item_name'] }}"
                                    ></button>

                                    <div id="found-{{ $item['id'] }}"
                                        class="hidden absolute bottom-full left-1/2 z-40 mb-3 w-56 max-w-[calc(100vw-2rem)] -translate-x-1/2 rounded-xl border border-slate-200 bg-white p-4 shadow-2xl" >

                                        <p class="mb-3 text-sm font-bold text-emerald-700">
                                            Found Item
                                        </p>

                                        <div class="space-y-2 text-sm text-slate-700">

                                            <p class="break-words">
                                                <strong>Item:</strong>
                                                {{ $item['item_name'] }}
                                            </p>

                                            <p class="break-words">
                                                <strong>Category:</strong>
                                                {{ $item['category'] }}
                                            </p>

                                            <p class="break-words">
                                                <strong>Location:</strong>
                                                {{ $item['location'] }}
                                            </p>

                                            <p>
                                                <strong>Date:</strong>
                                                {{ $item['date'] }}
                                            </p>

                                        </div>

                                        <a
                                            href="{{ route('found-items.show', $item['id']) }}"
                                            class="mt-4 flex min-h-10 items-center justify-center rounded-lg bg-emerald-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700"
                                        >
                                            View Details
                                        </a>

                                    </div>

                                </div>

                            @endif

                        @endforeach

                    </div>

                    <p class="mt-4 text-xs leading-5 text-slate-500">
                        <strong>Note:</strong> This is a static campus map. Item markers represent the selected reported locations and do not track real-time GPS positions.
                    </p>

                </div>

            </section>

            {{-- Navigation Buttons --}}
            <div class="mt-6 flex flex-col gap-3 sm:flex-row">

                <a
                    href="{{ route('lost-items.index') }}"
                    class="inline-flex min-h-11 w-full items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 sm:w-auto"
                >
                    View Lost Items
                </a>

                <a
                    href="{{ route('found-items.index') }}"
                    class="inline-flex min-h-11 w-full items-center justify-center rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700 sm:w-auto"
                >
                    View Found Items
                </a>

            </div>

        </div>

    </main>

    {{-- Campus Map JavaScript --}}
    <script>
        function toggleMarker(id) {

            document.querySelectorAll(
                '[id^="lost-"], [id^="found-"]'
            ).forEach(function (popup) {

                if (popup.id !== id) {
                    popup.classList.add('hidden');
                }

            });

            const selectedPopup = document.getElementById(id);

            if (selectedPopup) {
                selectedPopup.classList.toggle('hidden');
            }
        }


        /**
         * Automatically separate overlapping Lost and Found markers.
         * Markers at the same campus location are arranged in a circle.
         */
        function arrangeMapMarkers() {

            const markers = document.querySelectorAll('.map-marker');
            const locationGroups = {};

            markers.forEach(function(marker) {

                const location = marker.dataset.location;

                if (!locationGroups[location]) {
                    locationGroups[location] = [];
                }

                locationGroups[location].push(marker);
            });

            Object.values(locationGroups).forEach(function(group) {

                const total = group.length;

                group.forEach(function(marker, index) {

                    if (total === 1) {
                        marker.style.translate = '0px 0px';
                        return;
                    }

                    const angle = (2 * Math.PI * index / total)
                        - Math.PI / 2;

                    const radius = total <= 4 ? 24 : 30;

                    const offsetX = Math.cos(angle) * radius;
                    const offsetY = Math.sin(angle) * radius;

                    marker.style.translate =
                        `${offsetX}px ${offsetY}px`;
                });

            });
        }


        /**
         * Filter markers by campus location.
         */
        function filterMapMarkers() {

            const selectedLocation =
                document.getElementById('locationFilter').value;

            let lostCount = 0;
            let foundCount = 0;

            document.querySelectorAll('.map-marker').forEach(function(marker) {

                const markerLocation = marker.dataset.location;

                const shouldShow =
                    selectedLocation === 'All Locations' ||
                    markerLocation === selectedLocation;

                marker.style.display = shouldShow ? '' : 'none';

                if (!shouldShow) {
                    const popup = marker.querySelector(
                        '[id^="lost-"], [id^="found-"]'
                    );

                    if (popup) {
                        popup.classList.add('hidden');
                    }
                }

                if (shouldShow) {

                    if (marker.dataset.type === 'lost') {
                        lostCount++;
                    }

                    if (marker.dataset.type === 'found') {
                        foundCount++;
                    }
                }

            });

            document.getElementById('lostCount').textContent = lostCount;
            document.getElementById('foundCount').textContent = foundCount;
        }


        document.addEventListener('DOMContentLoaded', function() {
            arrangeMapMarkers();
        });
    </script>

</x-app-layout>
