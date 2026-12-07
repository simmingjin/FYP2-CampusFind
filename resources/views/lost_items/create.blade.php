
<!DOCTYPE html>
<html lang="en">

<head>
    @section('title', 'Report Lost Item')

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

    <style>
    /* Show Take Photo on mobile only */
    .mobile-camera-button {
        display: block;
    }

    @media screen and (min-width: 768px) {
        .mobile-camera-button {
            display: none !important;
        }
    }
</style>

</head>

<body class="min-h-screen bg-green-50 px-4 py-6 sm:px-6 sm:py-10">

   <div class="mx-auto w-full max-w-5xl">

    <div class="mx-auto w-full max-w-3xl">

        {{-- Back Button --}}
        @include('components.back-button')

        {{-- Page Content --}}
        <div class="mt-8 w-full lg:mt-4">

            {{-- Page Title --}}
            <h1 class="mb-6 text-2xl font-bold sm:text-3xl lg:mb-4">
                Report Lost Item
            </h1>

            {{-- Validation Errors --}}
            @if($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">
                    <p class="mb-2 font-semibold">
                        Please check the following:
                    </p>

                    @foreach($errors->all() as $error)
                        <p class="text-sm">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- Lost Item Form --}}
            <form
                action="{{ route('lost-items.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="rounded-2xl bg-transparent p-4 shadow-none sm:p-6 lg:p-5"
            >

                @csrf

                {{-- Item Name --}}
                <div class="mb-4 lg:mb-3">
                    <label class="mb-2 block font-semibold">
                        Item Name
                    </label>

                    <input
                        type="text"
                        name="item_name"
                        value="{{ old('item_name') }}"
                        placeholder="Item Name"
                        class="w-full rounded-lg border p-3 lg:py-2.5"
                        required
                    >
                </div>

                {{-- Category --}}
                <div class="mb-4 lg:mb-3">
                    <label class="mb-2 block font-semibold">
                        Category
                    </label>

                    <select
                        name="category"
                        class="w-full rounded-lg border p-3 lg:py-2.5"
                        required
                    >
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
                <div class="mb-4 lg:mb-3">
                    <label class="mb-2 block font-semibold">
                        Description
                    </label>

                    <textarea
                        name="description"
                        placeholder="Description"
                        rows="4"
                        class="w-full rounded-lg border p-3 lg:py-2.5"
                        required
                    >{{ old('description') }}</textarea>
                </div>

                {{-- Campus Location --}}
                <div class="mb-4 lg:mb-3">
                    <label class="mb-2 block font-semibold">
                        Location
                    </label>

                    <select
                        name="location"
                        class="w-full rounded-lg border p-3 lg:py-2.5"
                        required
                    >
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

                {{-- Lost Date --}}
                <div class="mb-4 lg:mb-3">
                    <label class="mb-2 block font-semibold">
                        Lost Item Date
                    </label>

                    <input
                        type="date"
                        name="lost_date"
                        value="{{ old('lost_date') }}"
                        max="{{ date('Y-m-d') }}"
                        required
                    >
                </div>


                {{-- Image Upload --}}
                <div class="mb-6 lg:mb-4">
                    <label class="mb-2 block font-semibold">
                        Lost Item Image
                    </label>

                    <p class="mb-3 text-sm text-gray-500">
                        Choose an image from your gallery or take a new photo.
                    </p>

                    {{-- Image File Input --}}
                    <input
                        type="file"
                        id="lost_item_image"
                        name="image"
                        accept="image/*"
                        class="w-full rounded-lg border p-3 text-sm"
                        required
                    >

                   <button
                        type="button"
                        onclick="openLostItemCamera()"
                        class="mobile-camera-button mt-3 w-full rounded-xl bg-green-200 px-5 py-3 font-semibold text-green-900 transition hover:bg-green-300"
                    >
                        📷 Take Photo
                    </button>

                    <p id="lost_image_filename"
                    class="mt-2 text-sm text-gray-500">
                    </p>
                </div>

                <script>
                    function openLostItemCamera() {
                        const input = document.getElementById('lost_item_image');

                        // Temporarily request the rear camera on supported mobile devices
                        input.setAttribute('capture', 'environment');

                        input.click();
                    }

                    document.addEventListener('DOMContentLoaded', function () {
                        const input = document.getElementById('lost_item_image');
                        const filename = document.getElementById('lost_image_filename');

                        input.addEventListener('change', function () {
                            // Remove capture so normal file selection remains available
                            input.removeAttribute('capture');

                            if (input.files.length > 0) {
                                filename.textContent =
                                    'Selected: ' + input.files[0].name;
                            }
                        });
                    });
                </script>

                {{-- Submit --}}
                <button
                    type="submit"
                    class="w-full rounded-xl bg-green-600 px-5 py-3 font-semibold text-white transition hover:bg-green-700"
                >
                    Save Lost Item
                </button>

            </form>

        </div>

    </div>

</div>

    {{-- Successful Submission Popup --}}
    @if(session()->has('lost_item_saved'))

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
                class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl sm:p-7"
            >

                {{-- Success Icon --}}
                <div class="mx-auto mb-5 flex h-[72px] w-[72px] items-center justify-center rounded-full bg-green-100">

                    <svg
                        class="h-10 w-10 text-green-600"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M5 13l4 4L19 7"
                        />
                    </svg>

                </div>

                {{-- Heading --}}
                <div class="text-center">

                    <h2 class="text-xl font-bold text-gray-900 sm:text-2xl">
                        Lost Item Reported Successfully!
                    </h2>

                    <p class="mt-3 text-gray-600">
                        Your lost item has been successfully reported.
                        We will help you find a potential matching item.
                    </p>

                </div>

                {{-- Report Information --}}
                <div class="mt-5 rounded-xl border border-green-200 bg-green-50 p-4">

                    <p class="text-sm font-semibold text-green-700">
                        Your Lost Item
                    </p>

                    <p class="mt-2 font-bold text-green-800">
                        {{ session('lost_item_saved.item_name') }}
                    </p>

                    <p class="mt-1 text-sm text-green-700">
                        Location: {{ session('lost_item_saved.location') }}
                    </p>

                </div>

                {{-- OK --}}
                <a
                    href="{{ route('lost-items.index') }}"
                    class="mt-6 block w-full rounded-xl bg-green-700 px-5 py-3 text-center font-semibold text-white transition hover:bg-green-800"
                >
                    OK
                </a>

            </div>

        </div>

    @endif

</body>
</html>
