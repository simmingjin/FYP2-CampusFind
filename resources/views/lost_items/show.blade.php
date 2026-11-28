
<!DOCTYPE html>
<html lang="en">
    @section('title', 'Lost Item Details')
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo.svg') }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') </title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-green-50 min-h-screen p-6">

<div class="max-w-4xl mx-auto">

    <div class="bg-white rounded-lg shadow p-6">

        <h1 class="text-2xl font-bold mb-6">
            Lost Item Details
        </h1>

        @if ($lostItem->image)
            <img
                src="{{ asset('storage/' . $lostItem->image) }}"
                alt="{{ $lostItem->item_name }}"
                class="w-full max-h-96 object-contain rounded-lg mb-6 bg-gray-50"
            >
        @endif

        <div class="space-y-4">

            <div>
                <p class="text-gray-500 text-sm">Item Name</p>
                <p class="font-semibold">{{ $lostItem->item_name }}</p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">Category</p>
                <p class="font-semibold">{{ $lostItem->category }}</p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">Description</p>
                <p>{{ $lostItem->description ?: 'No description provided.' }}</p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">Location</p>
                <p class="font-semibold">{{ $lostItem->location }}</p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">Lost Date</p>
                <p class="font-semibold">{{ $lostItem->lost_date }}</p>
            </div>

        </div>

        <div class="mt-8 flex flex-wrap gap-3">

    <a
        href="{{ route('lost-items.index') }}"
        class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700"
    >
        Back to Lost Items
    </a>

    <a
        href="{{ route('campus-map') }}"
        class="bg-green-600 text-white px-5 py-2 rounded hover:bg-green-700"
    >
        Back to Campus Map
    </a>

</div>

    </div>

</div>

</body>
</html>
