<!DOCTYPE html>
<html lang="en">
@section('title', 'Found Item Details')
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-green-50 min-h-screen p-6">
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow p-6">
        @include('components.back-button')
        <h1 class="text-2xl font-bold mb-6">Found Item Details</h1>
        @if ($foundItem->image)
            <img src="{{ asset('storage/' . $foundItem->image) }}" alt="{{ $foundItem->item_name }}" class="w-full max-h-96 object-contain rounded-lg mb-6 bg-gray-50">
        @endif
        <div class="space-y-4">
            <div><p class="text-gray-500 text-sm">Item Name</p><p class="font-semibold">{{ $foundItem->item_name }}</p></div>
            <div><p class="text-gray-500 text-sm">Category</p><p class="font-semibold">{{ $foundItem->category }}</p></div>
            <div><p class="text-gray-500 text-sm">Description</p><p>{{ $foundItem->description ?: 'No description provided.' }}</p></div>
            <div><p class="text-gray-500 text-sm">Found Location</p><p class="font-semibold">{{ $foundItem->location }}</p></div>
            <div><p class="text-gray-500 text-sm">Storage Location</p><p class="font-semibold">{{ $foundItem->storage_location ?: 'Not specified' }}</p></div>
            <div><p class="text-gray-500 text-sm">Found Date</p><p class="font-semibold">{{ $foundItem->found_date }}</p></div>
        </div>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('found-items.index') }}" class="bg-green-600 text-white px-5 py-2 rounded hover:bg-green-700">Back to Found Items</a>
            <a href="{{ route('campus-map') }}" class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">Back to Campus Map</a>
        </div>
    </div>
</div>
</body>
</html>
