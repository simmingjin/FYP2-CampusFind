<!DOCTYPE html>
<html>
    @section('title', 'Edit Lost Item')
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo.svg') }}">
<head>
    <title>@yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-green-50 p-10">
    @include('components.back-button')

    <h1 class="text-3xl font-bold mb-6">
        Edit Lost Item
    </h1>

    <form action="{{ route('lost-items.update', $lostItem->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-4">
            <label>Item Name</label>

            <input type="text"
                   name="item_name"
                   value="{{ $lostItem->item_name }}"
                   class="border p-2 w-full">
        </div>

        <div class="mb-4">
            <label>Category</label>

            <input type="text"
                   name="category"
                   value="{{ $lostItem->category }}"
                   class="border p-2 w-full">
        </div>

        <div class="mb-4">
            <label>Description</label>

            <textarea name="description"
                      class="border p-2 w-full">{{ $lostItem->description }}</textarea>
        </div>

       
<div class="mb-4">
    <label class="block font-semibold mb-2">
        Location
    </label>

    <select name="location"
            class="border p-2 w-full rounded"
            required>

        <option value="">-- Select Campus Location --</option>

        <option value="Library" {{ $lostItem->location == 'Library' ? 'selected' : '' }}>Library</option>
        <option value="Main Building" {{ $lostItem->location == 'Main Building' ? 'selected' : '' }}>Main Building</option>
        <option value="IEB Building" {{ $lostItem->location == 'IEB Building' ? 'selected' : '' }}>IEB Building</option>
        <option value="Computer Lab" {{ $lostItem->location == 'Computer Lab' ? 'selected' : '' }}>Computer Lab</option>
        <option value="Lecturer Hostel" {{ $lostItem->location == 'Lecturer Hostel' ? 'selected' : '' }}>Lecturer Hostel</option>
        <option value="Canteen" {{ $lostItem->location == 'Canteen' ? 'selected' : '' }}>Canteen</option>
        <option value="Car Park B" {{ $lostItem->location == 'Car Park B' ? 'selected' : '' }}>Car Park B</option>
        <option value="Car Park C" {{ $lostItem->location == 'Car Park C' ? 'selected' : '' }}>Car Park C</option>
        <option value="TCM Building" {{ $lostItem->location == 'TCM Building' ? 'selected' : '' }}>TCM Building</option>
        <option value="Multi-Purpose Hall" {{ $lostItem->location == 'Multi-Purpose Hall' ? 'selected' : '' }}>Multi-Purpose Hall</option>
        <option value="Student Hostel" {{ $lostItem->location == 'Student Hostel' ? 'selected' : '' }}>Student Hostel</option>
        <option value="Field" {{ $lostItem->location == 'Field' ? 'selected' : '' }}>Field</option>
        <option value="Garden" {{ $lostItem->location == 'Garden' ? 'selected' : '' }}>Garden</option>
        <option value="Sport Facilities" {{ $lostItem->location == 'Sport Facilities' ? 'selected' : '' }}>Sport Facilities</option>

    </select>
</div>

        <div class="mb-4">

        <label class="block font-semibold mb-2">
            Lost Item Date
        </label>
          <input
            type="date"
            name="lost_date"
            value="{{ old('lost_date', isset($lostItem) ? $lostItem->lost_date : '') }}"
            max="{{ date('Y-m-d') }}"
            required>
    </div>

        <div class="mb-4">

        <label class="block font-semibold mb-2">
            Lost Item Image
        </label>

        <input type="file"
               name="image"
               accept="image/*"
               capture="environment"
               class="border p-2 w-full"
               required>

    </div>


        <button type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded">

            Update Item

        </button>

    </form>

</body>
</html>