
@section('title', 'Edit Found Item')

<x-app-layout>
    <main class="min-h-screen bg-slate-50 px-4 py-7 sm:px-6 lg:px-8">

        <div class="mx-auto max-w-4xl">

            {{-- Page Header --}}
            <div class="mb-7">
                <span class="text-sm font-bold uppercase tracking-wider text-emerald-700">
                    CampusFind Management
                </span>

                <h1 class="mt-2 text-3xl font-extrabold text-slate-900">
                    Edit Found Item
                </h1>

                <p class="mt-2 text-sm text-slate-500">
                    Update the information of your reported found item.
                </p>
            </div>

            {{-- Validation Errors --}}
            @if($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <p class="mb-2 font-bold">Please check the following errors:</p>

                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- Edit Form --}}
            <div class="overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-sm">

                <div class="border-b border-slate-100 px-5 py-5 sm:px-8">
                    <h2 class="text-lg font-bold text-slate-900">
                        Found Item Information
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Please make sure all information is correct.
                    </p>
                </div>

               <form
                    action="{{ route('found-items.update', $foundItem->id) }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="space-y-6 p-5 sm:p-8">

                    @csrf
                    @method('PUT')

                    {{-- Item Name --}}
                    <div>
                        <label for="item_name" class="mb-2 block text-sm font-semibold text-slate-700">
                            Item Name
                        </label>

                        <input
                            id="item_name"
                            type="text"
                            name="item_name"
                            value="{{ old('item_name', $foundItem->item_name) }}"
                            required
                            class="block h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm text-slate-800 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-50">
                    </div>

                    {{-- Category --}}
                    <div>
                        <label for="category" class="mb-2 block text-sm font-semibold text-slate-700">
                            Category
                        </label>

                        <input
                            id="category"
                            type="text"
                            name="category"
                            value="{{ old('category', $foundItem->category) }}"
                            required
                            class="block h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm text-slate-800 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-50">
                    </div>

                    {{-- Description --}}
                    <div>
                        <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">
                            Description
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            class="block w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-50">{{ old('description', $foundItem->description) }}</textarea>
                    </div>

                    {{-- Campus Location --}}
                    <div>
                        <label for="location" class="mb-2 block text-sm font-semibold text-slate-700">
                            Campus Location
                        </label>

                        <select
                            id="location"
                            name="location"
                            required
                            class="block h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm text-slate-700 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-50">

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
                                    @selected(old('location', $foundItem->location) == $location)>
                                    {{ $location }}
                                </option>

                            @endforeach
                        </select>
                    </div>

                    {{-- Storage Location --}}
                    <div>
                        <label for="storage_location" class="mb-2 block text-sm font-semibold text-slate-700">
                            Storage Location
                        </label>

                        <select
                            id="storage_location"
                            name="storage_location"
                            required
                            class="block h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm text-slate-700 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-50">

                            <option value="">-- Select Storage Location --</option>

                            @foreach([
                                'Security Office',
                                'Library Counter',
                                'AGO'
                            ] as $storage)

                                <option value="{{ $storage }}"
                                    @selected(old('storage_location', $foundItem->storage_location) == $storage)>
                                    @if($storage === 'AGO')
                                        AGO (Asset Management and General Affairs Office)
                                    @else
                                        {{ $storage }}
                                    @endif
                                </option>

                            @endforeach
                        </select>
                    </div>

                    {{-- Found Date --}}
                    <div>
                        <label for="found_date" class="mb-2 block text-sm font-semibold text-slate-700">
                            Found Date
                        </label>

                        <input
                            id="found_date"
                            type="date"
                            name="found_date"
                            value="{{ old('found_date', $foundItem->found_date) }}"
                            max="{{ date('Y-m-d') }}"
                            required
                            class="block h-12 w-full max-w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm text-slate-700 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-50 sm:max-w-xs">
                    </div>

                     {{-- Found Item Image --}}
                    <div>
                        <label for="image" class="mb-2 block text-sm font-semibold text-slate-700">
                            Found Item Image
                        </label>

                        {{-- Current Image --}}
                        @if($foundItem->image)
                            <div class="mb-3">
                                <p class="mb-2 text-xs font-medium text-slate-500">
                                    Current Image
                                </p>

                                <img
                                    src="{{ asset('storage/' . $foundItem->image) }}"
                                    alt="{{ $foundItem->item_name }}"
                                    class="h-40 w-40 rounded-xl border border-slate-200 bg-slate-50 object-contain p-2">
                            </div>
                        @endif

                        <input
                            id="image"
                            type="file"
                            name="image"
                            accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                            capture="environment"
                            class="block w-full rounded-xl border border-slate-200 bg-slate-50 p-3 text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-emerald-100 file:px-4 file:py-2 file:font-semibold file:text-emerald-700 hover:file:bg-emerald-200">

                        <p class="mt-2 text-xs text-slate-500">
                            Select a new image only if you want to replace the current image.
                        </p>
                    </div>

                   {{-- Buttons --}}
                <div class="flex flex-col gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:items-center">

                    <button
                        type="submit"
                        class="inline-flex min-h-12 w-full min-w-[170px] items-center justify-center whitespace-nowrap rounded-xl bg-emerald-700 px-6 py-3 text-sm font-bold text-white shadow-sm transition duration-200 hover:bg-emerald-800 hover:shadow-md active:scale-[0.98] sm:w-auto">
                        Update Found Item
                    </button>

                    <a
                        href="{{ route('found-items.index') }}"
                        class="inline-flex min-h-12 w-full min-w-[110px] items-center justify-center whitespace-nowrap rounded-xl border border-slate-200 bg-white px-6 py-3 text-sm font-semibold text-slate-600 transition duration-200 hover:border-slate-300 hover:bg-slate-50 sm:w-auto">
                        Cancel
                    </a>

                </div>

                </form>
            </div>

        </div>
    </main>
</x-app-layout>
