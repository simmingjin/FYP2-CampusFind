<!DOCTYPE html>
<html>
    @section('title', 'Edit Found Item')
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo.svg') }}">
<head>
    <title>@yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-green-50 p-10">
    
    @include('components.back-button')

    <h1 class="text-3xl font-bold mb-6">
        Edit Found Item
    </h1>

    <form action="{{ route('found-items.update', $foundItem->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-4">
            <label>Item Name</label>

            <input type="text"
                   name="item_name"
                   value="{{ $foundItem->item_name }}"
                   class="border p-2 w-full">
        </div>

        <div class="mb-4">
            <label>Category</label>

            <input type="text"
                   name="category"
                   value="{{ $foundItem->category }}"
                   class="border p-2 w-full">
        </div>

        <div class="mb-4">
            <label>Description</label>

            <textarea name="description"
                      class="border p-2 w-full">{{ $foundItem->description }}</textarea>
        </div>

       
<div class="mb-4">
    <label class="block font-semibold mb-2">
        Location
    </label>

    <select name="location"
            class="border p-2 w-full rounded"
            required>

        <option value="">-- Select Campus Location --</option>

        <option value="Library" {{ $foundItem->location == 'Library' ? 'selected' : '' }}>Library</option>
        <option value="Main Building" {{ $foundItem->location == 'Main Building' ? 'selected' : '' }}>Main Building</option>
        <option value="IEB Building" {{ $foundItem->location == 'IEB Building' ? 'selected' : '' }}>IEB Building</option>
        <option value="Computer Lab" {{ $foundItem->location == 'Computer Lab' ? 'selected' : '' }}>Computer Lab</option>
        <option value="Lecturer Hostel" {{ $foundItem->location == 'Lecturer Hostel' ? 'selected' : '' }}>Lecturer Hostel</option>
        <option value="Canteen" {{ $foundItem->location == 'Canteen' ? 'selected' : '' }}>Canteen</option>
        <option value="Car Park B" {{ $foundItem->location == 'Car Park B' ? 'selected' : '' }}>Car Park B</option>
        <option value="Car Park C" {{ $foundItem->location == 'Car Park C' ? 'selected' : '' }}>Car Park C</option>
        <option value="TCM Building" {{ $foundItem->location == 'TCM Building' ? 'selected' : '' }}>TCM Building</option>
        <option value="Multi-Purpose Hall" {{ $foundItem->location == 'Multi-Purpose Hall' ? 'selected' : '' }}>Multi-Purpose Hall</option>
        <option value="Student Hostel" {{ $foundItem->location == 'Student Hostel' ? 'selected' : '' }}>Student Hostel</option>
        <option value="Field" {{ $foundItem->location == 'Field' ? 'selected' : '' }}>Field</option>
        <option value="Garden" {{ $foundItem->location == 'Garden' ? 'selected' : '' }}>Garden</option>
        <option value="Sport Facilities" {{ $foundItem->location == 'Sport Facilities' ? 'selected' : '' }}>Sport Facilities</option>

    </select>
</div>


<div class="mb-4">

    <label class="block font-semibold mb-2">
        Storage Location
    </label>

    <select name="storage_location"
            class="border p-2 w-full rounded"
            required>

        <option value="">-- Select Storage Location --</option>

        <option value="Security Office"
            {{ $foundItem->storage_location == 'Security Office' ? 'selected' : '' }}>
            Security Office
        </option>

        <option value="Library Counter"
            {{ $foundItem->storage_location == 'Library Counter' ? 'selected' : '' }}>
            Library Counter
        </option>

        <option value="AGO"
            {{ $foundItem->storage_location == 'AGO' ? 'selected' : '' }}>
            AGO (Asset Management and General Affairs Office)
        </option>

    </select>

</div>

        <div class="mb-4">
            <label>Found Date</label>

           <input
            type="date"
            name="found_date"
            value="{{ old('found_date', isset($foundItem) ? $foundItem->found_date : '') }}"
            max="{{ date('Y-m-d') }}"
            required
>
        </div>

        <button type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded">

            Update Item

        </button>

    </form>

</body>
</html>