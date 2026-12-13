
@section('title', 'Report Found Item')

<x-app-layout>
    <style>
        [x-cloak] { display: none !important; }

        .cf-input {
            width: 100%;
            border: 1px solid #d1d5db;
            border-radius: 12px;
            padding: 13px 15px;
            background: #fff;
            color: #1f2937;
            outline: none;
            transition: .2s;
        }

        .cf-input:focus {
            border-color: #059669;
            box-shadow: 0 0 0 3px rgba(16,185,129,.12);
        }

        .cf-label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 700;
            color: #374151;
        }

        .cf-field { margin-bottom: 22px; }

        /* Compact and easier-to-use date input */
        .cf-date {
            display: block;
            width: 100%;
            max-width: 240px;
            height: 42px;
            padding: 6px 10px;
            font-size: 14px;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            background: #fff;
            color: #1f2937;
            cursor: pointer;
            box-sizing: border-box;
        }

        .cf-date:focus {
            border-color: #059669;
            outline: none;
            box-shadow: 0 0 0 3px rgba(16,185,129,.12);
        }
        /* Responsive form buttons */
        .cf-form-footer {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .cf-form-footer a,
        .cf-form-footer button {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            min-height: 48px;
            padding: 12px 20px;
            border-radius: 12px;
            text-align: center;
            font-size: 14px;
            font-weight: 700;
            white-space: nowrap;
            box-sizing: border-box;
        }

        @media (min-width: 640px) {
            .cf-form-footer {
            flex-direction: row;
            justify-content: flex-start;
            }

            .cf-form-footer a,
            .cf-form-footer button {
                width: auto;
                min-width: 120px;
            }
        }

        .cf-upload {
            display: block;
            border: 2px dashed #a7cdbb;
            border-radius: 16px;
            background: #f0fdf4;
            padding: 25px 16px;
            text-align: center;
            cursor: pointer;
            transition: .2s;
        }

        .cf-upload:hover {
            background: #dcfce7;
            border-color: #059669;
        }

        @media(min-width:768px) {
            .cf-camera { display:none !important; }
        }
    </style>

    <main class="min-h-screen bg-slate-50 px-4 py-7 sm:px-8 sm:py-10">
        <div class="mx-auto max-w-4xl">

            {{-- Page Heading --}}
            <div class="mb-7">
                <span class="text-xs font-bold uppercase tracking-widest text-emerald-700">
                    CampusFind / Lost & Found
                </span>

                <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-emerald-950 sm:text-4xl">
                    Report Found Item
                </h1>

                <p class="mt-2 text-sm text-gray-500 sm:text-base">
                    Found an item on campus? Help its owner recover it by submitting a report.
                </p>
            </div>

            {{-- Validation Errors --}}
            @if($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">
                    <p class="mb-2 font-bold">Please check the following:</p>
                    @foreach($errors->all() as $error)
                        <p class="text-sm">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- Form Card --}}
            <form
                action="{{ route('found-items.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm"
            >
                @csrf

                <div class="border-b border-gray-100 bg-emerald-50/70 px-5 py-5 sm:px-8">
                    <h2 class="text-lg font-bold text-emerald-950">
                        Item Information
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Provide details about the item you found.
                    </p>
                </div>

                <div class="p-5 sm:p-8">

                    {{-- Item Name --}}
                    <div class="cf-field">
                        <label class="cf-label" for="item_name">Item Name <span class="text-red-500">*</span></label>
                        <input
                            id="item_name"
                            type="text"
                            name="item_name"
                            value="{{ old('item_name') }}"
                            placeholder="e.g. Blue Water Bottle"
                            class="cf-input"
                            required
                        >
                    </div>

                    {{-- Category --}}
                    <div class="cf-field">
                        <label class="cf-label" for="category">Category <span class="text-red-500">*</span></label>
                        <select id="category" name="category" class="cf-input" required>
                            <option value="">Select a category</option>
                            @foreach([
                                'Electronics', 'Books', 'Stationery', 'Clothing',
                                'Wallet', 'Keys', 'Student Card', 'Others'
                            ] as $category)
                                <option value="{{ $category }}"
                                    {{ old('category') === $category ? 'selected' : '' }}>
                                    {{ $category }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Description --}}
                    <div class="cf-field">
                        <label class="cf-label" for="description">Description <span class="text-red-500">*</span></label>
                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            placeholder="Describe the item's colour, brand, appearance or other identifying details..."
                            class="cf-input resize-y"
                            required
                        >{{ old('description') }}</textarea>
                    </div>

                    {{-- Found Location --}}
                    <div class="cf-field">
                        <label class="cf-label" for="location">Found Location <span class="text-red-500">*</span></label>
                        <select id="location" name="location" class="cf-input" required>
                            <option value="">Select campus location</option>
                            @foreach([
                                'Library', 'Main Building', 'IEB Building',
                                'Computer Lab', 'Lecturer Hostel', 'Canteen',
                                'Car Park B', 'Car Park C', 'TCM Building',
                                'Multi-Purpose Hall', 'Student Hostel', 'Field',
                                'Garden', 'Sport Facilities'
                            ] as $location)
                                <option value="{{ $location }}"
                                    {{ old('location') === $location ? 'selected' : '' }}>
                                    {{ $location }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Storage Location --}}
                    <div class="cf-field">
                        <label class="cf-label" for="storage_location">
                            Storage Location <span class="text-red-500">*</span>
                        </label>

                        <div class="mb-3 rounded-xl border border-amber-200 bg-amber-50 p-4">
                            <div class="flex gap-3">
                                <svg class="mt-0.5 h-5 w-5 shrink-0 text-amber-600" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v4m0 4h.01M10.3 3.9L1.8 18.6A2 2 0 003.5 21h17a2 2 0 001.7-2.4L13.7 3.9a2 2 0 00-3.4 0z"/>
                                </svg>

                                <p class="text-sm text-amber-800">
                                    Please select where the physical item is stored.
                                    If unsure, check with the security office or AGO
                                    (Asset Management and General Affairs Office).
                                </p>
                            </div>
                        </div>

                        <select id="storage_location" name="storage_location" class="cf-input" required>
                            <option value="">Select storage location</option>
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
                    <div class="cf-field">
                        <label class="cf-label" for="found_date">Found Item Date <span class="text-red-500">*</span></label>
                        <input
                            id="found_date"
                            type="date"
                            name="found_date"
                            value="{{ old('found_date') }}"
                            max="{{ date('Y-m-d') }}"
                            class="cf-date"
                            required
                        >
                    </div>

                    {{-- Image Upload --}}
                    <div class="cf-field mb-0">
                        <label class="cf-label" for="found_item_image">
                            Found Item Image <span class="text-red-500">*</span>
                        </label>

                        <p class="mb-3 text-sm text-gray-500">
                            Upload a clear photo of the item you found.
                        </p>

                        <label for="found_item_image" class="cf-upload">
                            <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">
                                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M12 16V4m0 0L7 9m5-5 5 5M5 14v5h14v-5"/>
                                </svg>
                            </div>

                            <p class="font-bold text-emerald-900">Upload Item Image</p>
                            <p class="mt-1 text-xs text-gray-500">
                                Tap to select an image from your device
                            </p>
                        </label>

                        <input
                            type="file"
                            id="found_item_image"
                            name="image"
                            accept="image/*"
                            class="sr-only"
                            required
                        >

                        <div id="found_preview_container" class="mt-4 hidden">
                            <p class="mb-2 text-sm font-semibold text-gray-700">Image Preview</p>
                            <img id="found_preview" src="" alt="Found item preview"
                                class="max-h-64 w-full rounded-xl border border-gray-200 object-contain">
                            <p id="found_image_filename" class="mt-2 break-all text-xs text-gray-500"></p>
                        </div>

                        <button
                            type="button"
                            onclick="openFoundItemCamera()"
                            class="cf-camera mt-3 w-full rounded-xl bg-emerald-100 px-5 py-3 font-semibold text-emerald-900 transition hover:bg-emerald-200"
                        >
                            Take Photo
                        </button>
                    </div>

                </div>

                {{-- Footer --}}
                <div class="cf-form-footer border-t border-gray-100 bg-gray-50 px-5 py-5 sm:px-8">
                   <a href="{{ route('found-items.index') }}"
                class="border border-gray-300 bg-white text-gray-700 transition hover:bg-gray-100">
                    Cancel
                </a>

                <button type="submit"
                        class="bg-emerald-700 text-white shadow-sm transition hover:bg-emerald-800">
                    Submit Found Item Report
                </button>
                </div>
            </form>

            <p class="mt-5 text-center text-xs text-gray-400">
                Fields marked with <span class="text-red-500">*</span> are required.
            </p>

        </div>
    </main>

    {{-- Camera and Preview --}}
    <script>
        function openFoundItemCamera() {
            const input = document.getElementById('found_item_image');
            input.setAttribute('capture', 'environment');
            input.click();
        }

        document.addEventListener('DOMContentLoaded', function () {
            const input = document.getElementById('found_item_image');
            const preview = document.getElementById('found_preview');
            const container = document.getElementById('found_preview_container');
            const filename = document.getElementById('found_image_filename');

            input.addEventListener('change', function () {
                input.removeAttribute('capture');

                if (input.files && input.files[0]) {
                    const file = input.files[0];

                    filename.textContent = 'Selected: ' + file.name;
                    preview.src = URL.createObjectURL(file);
                    container.classList.remove('hidden');
                }
            });
        });
    </script>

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
                class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl sm:p-8"
            >
                <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-full bg-amber-100">
                    <svg class="h-9 w-9 text-amber-600" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v4m0 4h.01M10.3 3.9L1.8 18.6A2 2 0 003.5 21h17a2 2 0 001.7-2.4L13.7 3.9a2 2 0 00-3.4 0z"/>
                    </svg>
                </div>

                <div class="text-center">
                    <h2 class="text-xl font-bold text-gray-900 sm:text-2xl">
                        Remember to Store the Item!
                    </h2>
                    <p class="mt-3 text-sm text-gray-600">
                        Your found item has been successfully reported.
                        Please remember to place the physical item at your selected storage location.
                    </p>
                </div>

                <div class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                    <p class="text-sm font-semibold text-emerald-700">
                        Your Selected Storage Location
                    </p>

                    <p class="mt-2 font-bold text-emerald-900">
                        {{ session('found_item_saved.storage_location') }}
                    </p>
                </div>

                <a href="{{ route('found-items.index') }}"
                    class="mt-6 block w-full rounded-xl bg-emerald-700 px-5 py-3 text-center font-bold text-white transition hover:bg-emerald-800">
                    OK
                </a>
            </div>
        </div>
    @endif

</x-app-layout>
