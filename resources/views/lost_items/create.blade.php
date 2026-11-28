<!DOCTYPE html>
<html>
    @section('title', 'Report Lost Item')
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo.svg') }}">
<head>
    <title>@yield('title') </title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-green-50 p-10">

@include('components.back-button')

<h1 class="text-3xl font-bold mb-6">
    Report Lost Item
</h1>

 <form action="{{ route('lost-items.store') }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <input type="text"
           name="item_name"
           placeholder="Item Name"
           class="border p-2 w-full mb-3"
           required>

    <div class="mb-4">

        <label class="block font-semibold mb-2">
            Category
        </label>

        <select name="category"
                class="border p-2 w-full rounded"
                required>

            <option value="">-- Select Category --</option>
            <option value="Electronics">Electronics</option>
            <option value="Books">Books</option>
            <option value="Stationery">Stationery</option>
            <option value="Clothing">Clothing</option>
            <option value="Wallet">Wallet</option>
            <option value="Keys">Keys</option>
            <option value="Student Card">Student Card</option>
            <option value="Others">Others</option>

        </select>

    </div>

    <textarea name="description"
              placeholder="Description"
              class="border p-2 w-full mb-3"
              required></textarea>

   
<div class="mb-4">

    <label class="block font-semibold mb-2">
        Location
    </label>

    <select name="location"
            class="border p-2 w-full rounded"
            required>

        <option value="">-- Select Campus Location --</option>

        <option value="Library">Library</option>
        <option value="Main Building">Main Building</option>
        <option value="IEB Building">IEB Building</option>
        <option value="Computer Lab">Computer Lab</option>
        <option value="Lecturer Hostel">Lecturer Hostel</option>
        <option value="Canteen">Canteen</option>
        <option value="Car Park B">Car Park B</option>
        <option value="Car Park C">Car Park C</option>
        <option value="TCM Building">TCM Building</option>
        <option value="Multi-Purpose Hall">Multi-Purpose Hall</option>
        <option value="Student Hostel">Student Hostel</option>
        <option value="Field">Field</option>
        <option value="Garden">Garden</option>
        <option value="Sport Facilities">Sport Facilities</option>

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
            class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">

        Save Lost Item

    </button>

</form>

</body>
</html>