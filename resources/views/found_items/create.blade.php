
<!DOCTYPE html>
<html lang="en">
<head>
    @section('title', 'Report Found Item')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo.svg') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="min-h-screen bg-green-50 p-10">

    @include('components.back-button')

    <h1 class="mb-6 text-3xl font-bold">
        Report Found Item
    </h1>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">
            <p class="mb-2 font-semibold">Please check the following:</p>

            @foreach($errors->all() as $error)
                <p class="text-sm">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Found Item Form --}}
    <form action="{{ route('found-items.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        {{-- Item Name --}}
        <input
            type="text"
            name="item_name"
            value="{{ old('item_name') }}"
            placeholder="Item Name"
            class="mb-3 w-full border p-2"
            required
        >

        {{-- Category --}}
        <div class="mb-4">
            <label class="mb-2 block font-semibold">
                Category
            </label>

            <select name="category"
                    class="w-full rounded border p-2"
                    required>

                <option value="">-- Select Category --</option>

                @foreach([
                    'Electronics',
                    'Books',
                    'Stationery',
                    'Clothing',
                    'Wallet',
                    'Keys',
                    'Student Card',
                    'Others'
                ] as $category)

                    <option value="{{ $category }}"
                        {{ old('category') === $category ? 'selected' : '' }}>
                        {{ $category }}
                    </option>

                @endforeach
            </select>
        </div>

        {{-- Description --}}
        <textarea
            name="description"
            placeholder="Description"
            class="mb-3 w-full border p-2"
            required>{{ old('description') }}</textarea>

        {{-- Campus Location --}}
        <div class="mb-4">
            <label class="mb-2 block font-semibold">
                Location
            </label>

            <select name="location"
                    class="w-full rounded border p-2"
                    required>

                <option value="">-- Select Campus Location --</option>

                @foreach([
                    'Library',
                    'Main Building',
                    'IEB Building',
                    'Computer Lab',
                    'Lecturer Hostel',
                    'Canteen',
                    'Car Park B',
                    'Car Park C',
                    'TCM Building',
                    'Multi-Purpose Hall',
                    'Student Hostel',
                    'Field',
                    'Garden',
                    'Sport Facilities'
                ] as $location)

                    <option value="{{ $location }}"
                        {{ old('location') === $location ? 'selected' : '' }}>
                        {{ $location }}
                    </option>

                @endforeach
            </select>
        </div>

        {{-- Storage Location --}}
        <div class="mb-4">
            <label class="mb-2 block font-semibold">
                Storage Location
            </label>

            <p class="mt-2 text-sm text-gray-500">
                Please select the storage location where the found item is kept.
                If you are unsure, please check with the security office or the AGO
                (Asset Management and General Affairs Office).
            </p>

            <select name="storage_location"
                    class="w-full rounded border p-2"
                    required>

                <option value="">-- Select Storage Location --</option>

                <option value="IEB Security Office"
                    {{ old('storage_location') === 'IEB Security Office' ? 'selected' : '' }}>
                    IEB Security Office
                </option>

                <option value="AGO"
                    {{ old('storage_location') === 'AGO' ? 'selected' : '' }}>
                    AGO (Asset Management and General Affairs Office)
                </option>
            </select>
        </div>

        {{-- Found Date --}}
        <div class="mb-4">
            <label class="mb-2 block font-semibold">
                Found Item Date
            </label>

            <input
                type="date"
                name="found_date"
                value="{{ old('found_date') }}"
                max="{{ date('Y-m-d') }}"
                required
            >
        </div>

        {{-- Image --}}
        <div class="mb-4">
            <label class="mb-2 block font-semibold">
                Found Item Image
            </label>

            <input
                type="file"
                name="image"
                accept="image/*"
                capture="environment"
                class="w-full border p-2"
                required
            >
        </div>

        {{-- Submit --}}
        <button
            type="submit"
            class="rounded bg-green-600 px-4 py-2 text-white hover:bg-green-700">

            Save Found Item

        </button>

    </form>


    {{-- Successful Submission Popup --}}
    @if(session()->has('found_item_saved'))

        <div
            x-data="{ open: true }"
            x-cloak
            x-show="open"
            x-transition.opacity
            @keydown.escape.window="open = false"
            class="fixed inset-0 z-[250] flex items-center justify-center bg-black/60 p-4"
        >

            <div
                @click.outside="open = false"
                x-transition.scale
                class="w-full max-w-lg rounded-2xl bg-white p-7 shadow-2xl"
            >

                {{-- Warning Icon --}}
                <div class="mx-auto mb-5 flex h-18 w-18 items-center justify-center rounded-full bg-amber-100"
                     style="width:72px;height:72px;">

                    <svg
                        class="h-9 w-9 text-amber-600"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 9v4m0 4h.01M10.3 3.9L1.8 18.6A2 2 0 003.5 21h17a2 2 0 001.7-2.4L13.7 3.9a2 2 0 00-3.4 0z"
                        />

                    </svg>
                </div>

                {{-- Heading --}}
                <div class="text-center">

                    <h2 class="text-2xl font-bold text-gray-900">
                        Remember to Store the Item!
                    </h2>

                    <p class="mt-3 text-gray-600">
                        Your found item has been successfully reported.
                        Please remember to place the physical item at your selected storage location.
                    </p>

                </div>

                {{-- Selected Storage Location --}}
                <div class="mt-5 rounded-xl border border-green-200 bg-green-50 p-4">

                    <p class="text-sm font-semibold text-green-700">
                        Your Selected Storage Location
                    </p>

                    <div class="mt-2 flex items-center gap-2">

                        <svg
                            class="h-5 w-5 text-green-700"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 21s8-4.5 8-11a8 8 0 10-16 0c0 6.5 8 11 8 11z"
                            />

                            <circle cx="12" cy="10" r="2.5"/>

                        </svg>

                        <p class="font-bold text-green-800">
                            {{ session('found_item_saved.storage_location') }}
                        </p>

                    </div>

                </div>

                <a  href="{{ route('found-items.index') }}"
                class="mt-6 block w-full rounded-xl bg-green-700 px-5 py-3 
                text-center font-semibold text-white transition hover:bg-green-800">

                OK

                </a>
                
            </div>

        </div>

    @endif

</body>
</html>
