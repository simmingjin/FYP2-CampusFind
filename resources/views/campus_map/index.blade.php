
<!DOCTYPE html>
<html lang="en">
    @section('title', 'Campus Map')
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo.svg') }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') </title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-green-50 min-h-screen p-6">

<div class="max-w-6xl mx-auto">

    @include('components.back-button')

    <h1 class="text-3xl font-bold mb-3">
        CampusFind - Campus Map
    </h1>

    <p class="text-gray-600 mb-6">
        View Lost and Found item locations around campus.
    </p>

    <div class="bg-white rounded-lg shadow p-5">

        
<h2 class="text-xl font-bold mb-3">
    Campus Location Map
</h2>

<!-- Location Filter -->
<div class="mb-5">

    <label for="locationFilter"
           class="block text-sm font-semibold text-gray-700 mb-2">
        Filter by Campus Location
    </label>

    <select
        id="locationFilter"
        onchange="filterMapMarkers()"
        class="w-full md:w-72 border border-gray-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-green-500"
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

</div>


        <!-- Map Legend -->
        <div class="flex flex-wrap gap-5 mb-4">

            <div class="flex items-center gap-2">
                <span class="w-4 h-4 rounded-full bg-red-600"></span>
                <span class="text-sm font-semibold">Lost Item</span>
            </div>

            <div class="flex items-center gap-2">
                <span class="w-4 h-4 rounded-full bg-green-600"></span>
                <span class="text-sm font-semibold">Found Item</span>
            </div>

        </div>

        <!-- Campus Map -->
        <div class="relative w-full">

            <img
                src="{{ asset('images/campus-map.png') }}"
                alt="Campus Map"
                class="w-full rounded-lg"
            >

            <!-- Item Counts -->
            <div class="absolute top-3 left-3 bg-white p-3 rounded shadow z-20">

                <p class="font-bold text-red-600">
                   Lost Items: <span id="lostCount">{{ $lostItems->count() }}</span>
                </p>

                <p class="font-bold text-green-600">
                   Found Items: <span id="foundCount">{{ $foundItems->count() }}</span>
                </p>

            </div>

            <!-- Lost Item Markers -->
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
                            class="w-6 h-6 bg-red-600 border-2 border-white rounded-full shadow-lg hover:scale-125 transition"
                            title="Lost: {{ $item['item_name'] }}"
                            aria-label="Show lost item {{ $item['item_name'] }}"
                        ></button>

                        <div
                            id="lost-{{ $item['id'] }}"
                            class="hidden absolute left-1/2 bottom-8 -translate-x-1/2 bg-white rounded-lg shadow-xl border p-3 w-52 z-30"
                        >

                            <p class="font-bold text-red-600 mb-2">
                                Lost Item
                            </p>

                            <p class="text-sm">
                                <strong>Item:</strong>
                                {{ $item['item_name'] }}
                            </p>

                            <p class="text-sm">
                                <strong>Category:</strong>
                                {{ $item['category'] }}
                            </p>

                            <p class="text-sm">
                                <strong>Location:</strong>
                                {{ $item['location'] }}
                            </p>

                            <p class="text-sm">
                                <strong>Date:</strong>
                                {{ $item['date'] }}
                            </p>

                            <a href="{{ route('lost-items.show', $item['id']) }}"
                             class="block text-center bg-blue-600 text-white text-sm 
                             font-semibold px-3 py-2 rounded mt-3 hover:bg-blue-700"
                             >
                         View Details
                       </a>

                        </div>

                    </div>

                @endif

            @endforeach

            <!-- Found Item Markers -->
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
                            class="w-6 h-6 bg-green-600 border-2 border-white rounded-full shadow-lg hover:scale-125 transition"
                            title="Found: {{ $item['item_name'] }}"
                            aria-label="Show found item {{ $item['item_name'] }}"
                        ></button>

                        <div
                            id="found-{{ $item['id'] }}"
                            class="hidden absolute left-1/2 bottom-8 -translate-x-1/2 bg-white rounded-lg shadow-xl border p-3 w-52 z-30"
                        >

                            <p class="font-bold text-green-600 mb-2">
                                Found Item
                            </p>

                            <p class="text-sm">
                                <strong>Item:</strong>
                                {{ $item['item_name'] }}
                            </p>

                            <p class="text-sm">
                                <strong>Category:</strong>
                                {{ $item['category'] }}
                            </p>

                            <p class="text-sm">
                                <strong>Location:</strong>
                                {{ $item['location'] }}
                            </p>

                            <p class="text-sm">
                                <strong>Date:</strong>
                                {{ $item['date'] }}
                            </p>

                            <a href="{{ route('found-items.show', $item['id']) }}"
                            class="block text-center bg-green-600 text-white text-sm 
                            font-semibold px-3 py-2 rounded mt-3 hover:bg-green-700"
                            >
                             View Details
                             </a>

                        </div>

                    </div>

                @endif

            @endforeach

        </div>

        <p class="text-sm text-gray-500 mt-3">
            Click a red or green marker to view item information.
        </p>

    </div>

    <!-- Navigation Buttons -->
    <div class="mt-6 flex gap-3">

        <a href="{{ route('lost-items.index') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Lost Items
        </a>

        <a href="{{ route('found-items.index') }}"
           class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            Found Items
        </a>

    </div>

</div>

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

            // Arrange markers around their original location.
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

// Run after all markers have been rendered.
document.addEventListener('DOMContentLoaded', function() {
    arrangeMapMarkers();
});



function filterMapMarkers() {

    const selectedLocation =
        document.getElementById('locationFilter').value;

    let lostCount = 0;
    let foundCount = 0;

    document.querySelectorAll('.map-marker').forEach(function (marker) {

        const markerLocation = marker.dataset.location;

        const shouldShow =
            selectedLocation === 'All Locations' ||
            markerLocation === selectedLocation;

        marker.style.display = shouldShow ? '' : 'none';

        // Close popup when marker is hidden
        if (!shouldShow) {
            const popup = marker.querySelector('[id^="lost-"], [id^="found-"]');

            if (popup) {
                popup.classList.add('hidden');
            }
        }

        if (shouldShow) {

            if (marker.querySelector('.bg-red-600')) {
                lostCount++;
            }

            if (marker.querySelector('.bg-green-600')) {
                foundCount++;
            }

        }

    });

    document.getElementById('lostCount').textContent = lostCount;
    document.getElementById('foundCount').textContent = foundCount;
}
</script>


</body>
</html>
