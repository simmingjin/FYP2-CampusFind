@section('title', 'Found Items')

<x-app-layout>
    <main class="mx-auto min-h-screen w-full max-w-7xl bg-slate-50 px-4 py-8 text-gray-800 sm:px-6 lg:px-8">

<!-- Page Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5 mb-8">

            <div>
                <span class="text-sm font-bold uppercase tracking-wider text-green-700">
                    CampusFind Management
                </span>

                <h1 class="text-3xl sm:text-4xl font-extrabold text-green-950 mt-2">
                    Found Items
                </h1>

                <p class="text-gray-500 mt-2">
                    Browse and manage items found around your campus.
                </p>
            </div>

            @if(!auth()->user()->is_admin)
<a href="{{ route('found-items.create') }}"
               class="inline-flex items-center justify-center gap-2 bg-green-700 text-white px-6 py-3 rounded-xl font-semibold shadow-md hover:bg-green-800 transition">

                <span class="text-xl">+</span>
                Report Found Item
            </a>
@endif

        </div>


        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-200 text-green-800 rounded-xl p-4 mb-6">
                {{ session('success') }}
            </div>
        @endif

        <!-- Validation Errors -->
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-6">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif


       
{{-- Modern Search & Filter --}}
<div class="mb-8 w-full overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-sm">

    <div class="border-b border-gray-100 px-5 py-5 sm:px-7">
        <div class="flex items-center gap-3">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                <svg class="h-6 w-6" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2"
                          d="M21 21l-5.2-5.2m2.2-5.3a7.5 7.5 0 11-15 0 7.5 7.5 0 0115 0z"/>
                </svg>
            </div>
            <div>
                <h2 class="text-lg font-bold text-gray-900">
                    Find Found Items
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Search for items found around your campus.
                </p>
            </div>
        </div>
    </div>

    <form method="GET"
          action="{{ route('found-items.index') }}"
          class="space-y-5 p-5 sm:p-7">

        <div>
            <label for="found-search"
                   class="mb-2 block text-sm font-semibold text-gray-700">
                Search by Item Name
            </label>

            <input
                    id="found-search"
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="e.g. Water Bottle, Wallet, Keys..."
                    class="block h-14 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 text-sm text-gray-800 outline-none transition placeholder:text-gray-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-50">
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

            <div>
                <label for="found-category"
                       class="mb-2 block text-sm font-semibold text-gray-700">
                    Category
                </label>

                <select id="found-category"
                        name="category"
                        class="block h-14 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 text-sm text-gray-700 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-50">

                    <option value="">All Categories</option>

                    @foreach([
                        'Electronics', 'Books', 'Stationery', 'Clothing',
                        'Wallet', 'Keys', 'Student Card', 'Others'
                    ] as $category)

                        <option value="{{ $category }}"
                            @selected(request('category') === $category)>
                            {{ $category }}
                        </option>

                    @endforeach
                </select>
            </div>

            <div>
                <label for="found-location"
                       class="mb-2 block text-sm font-semibold text-gray-700">
                    Campus Location
                </label>

                <select id="found-location"
                        name="location"
                        class="block h-14 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 text-sm text-gray-700 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-50">

                    <option value="">All Locations</option>

                    @foreach([
                        'Library', 'Main Building', 'IEB Building',
                        'Computer Lab', 'Lecturer Hostel', 'Canteen',
                        'Car Park B', 'Car Park C', 'TCM Building',
                        'Multi-Purpose Hall', 'Student Hostel', 'Field',
                        'Garden', 'Sport Facilities'
                    ] as $location)

                        <option value="{{ $location }}"
                            @selected(request('location') === $location)>
                            {{ $location }}
                        </option>

                    @endforeach
                </select>
            </div>

        </div>

        <div class="flex flex-col gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:items-center sm:gap-3">

            <button type="submit"
                    class="inline-flex min-h-12 w-full min-w-[160px] items-center justify-center gap-2 whitespace-nowrap rounded-xl bg-emerald-700 px-6 py-3 text-sm font-bold text-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:bg-emerald-800 hover:shadow-md focus:outline-none focus:ring-4 focus:ring-emerald-100 sm:w-auto">

                <svg class="h-5 w-5" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2"
                          d="M21 21l-5.2-5.2m2.2-5.3a7.5 7.5 0 11-15 0 7.5 7.5 0 0115 0z"/>
                </svg>

                Search Items
            </button>

            <a href="{{ route('found-items.index') }}"
               class="inline-flex min-h-12 w-full min-w-[140px] items-center justify-center gap-2 whitespace-nowrap rounded-xl border border-gray-200 bg-white px-6 py-3 text-sm font-semibold text-gray-700 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-800 focus:outline-none focus:ring-4 focus:ring-emerald-100 sm:w-auto">

                Reset Filters
            </a>

        </div>

    </form>
</div>



        <!-- Item Listing Header -->
        <div class="flex items-center justify-between mb-5">

            <div>
                <h2 class="text-xl font-bold text-gray-900">
                    Reported Found Items
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Items reported by campus members.
                </p>
            </div>

            <span class="bg-green-100 text-green-800 px-4 py-2 rounded-full text-sm font-semibold">
                {{ $items->count() }} Items
            </span>

        </div>


        <!-- Found Items Cards -->
        @forelse($items as $item)

            <div class="bg-white rounded-2xl border border-green-100 shadow-sm hover:shadow-lg transition overflow-hidden mb-5">

                <div class="grid grid-cols-1 md:grid-cols-[220px_1fr]">

                    <!-- Item Image -->
                    <div class="bg-green-50 h-52 md:h-full min-h-52 flex items-center justify-center p-4">

                        @if($item->image)

                            <img
                                src="{{ asset('storage/' . $item->image) }}"
                                alt="{{ $item->item_name }}"
                                class="w-full h-full max-h-64 object-contain rounded-xl">

                        @else

                            <div class="text-center text-gray-400">
                                <div class="text-5xl mb-2">📦</div>
                                <p class="text-sm">No Image Available</p>
                            </div>

                        @endif

                    </div>


                    <!-- Item Information -->
                    <div class="p-5 sm:p-6">

                        <div class="flex flex-wrap items-start justify-between gap-3">

                            <div>
                                <span class="inline-block bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold mb-3">
                                    FOUND ITEM
                                </span>

                                <h3 class="text-xl font-bold text-gray-900">
                                    {{ $item->item_name }}
                                </h3>
                            </div>

                            <span class="text-sm bg-gray-100 text-gray-600 px-3 py-1.5 rounded-lg">
                                {{ $item->category }}
                            </span>

                        </div>


                        <!-- Details -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-5">

                            <div>
                                <p class="text-xs text-gray-400 uppercase font-semibold">
                                    
                                    Location
                                </p>

                                <p class="text-sm font-medium text-gray-700 mt-1">
                                    📍 {{ $item->location }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-400 uppercase font-semibold">
                                    Found Date
                                </p>

                                <p class="text-sm font-medium text-gray-700 mt-1">
                                    📅 {{ $item->found_date }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-400 uppercase font-semibold">
                                    Storage Location
                                </p>

                                <p class="text-sm font-medium text-gray-700 mt-1">
                                    🏢 {{ $item->storage_location ?: 'Not specified' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-400 uppercase font-semibold">
                                    Item Status
                                </p>

                                @php
                                    $itemStatus = $item->status ?? 'available';
                                @endphp

                                <span class="inline-block mt-1 text-xs font-bold px-3 py-1.5 rounded-full
                                    {{ $itemStatus === 'available'
                                        ? 'bg-green-100 text-green-700'
                                        : 'bg-gray-100 text-gray-600' }}">

                                    {{ ucfirst(str_replace('_', ' ', $itemStatus)) }}

                                </span>

                            </div>

                        </div>


                        <!-- Actions -->
                        <div class="flex flex-wrap gap-2 mt-6 pt-5 border-t border-gray-100">

                            <a href="{{ route('found-items.show', $item->id) }}"
                               class="bg-green-700 text-white px-4 py-2.5 rounded-lg text-sm font-semibold hover:bg-green-800 transition">
                                View Details
                            </a>

                           @if((int) $item->user_id === (int) auth()->id())
                            <a href="{{ route('found-items.edit', $item->id) }}"
                               class="bg-blue-600 text-white px-4 py-2.5 rounded-lg text-sm font-semibold hover:bg-blue-700 transition">
                                Edit
                            </a>
                    @endif

                           
                            @if(!auth()->user()->is_admin)
                            @if((int) $item->user_id === (int) auth()->id())
                                <form
                                action="{{ route('found-items.destroy', $item->id) }}"
                                method="POST"
                                x-data="{ deleteOpen: false }">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="button"
                                    @click="deleteOpen = true"
                                    class="bg-red-600 text-white px-4 py-2.5 rounded-lg text-sm font-semibold hover:bg-red-700 transition">

                                    Cancel Report

                                </button>

                                <!-- Delete Confirmation Modal -->
                                <div
                                    x-cloak
                                    x-show="deleteOpen"
                                    x-transition.opacity
                                    class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4"
                                    @keydown.escape.window="deleteOpen = false">

                                    <div
                                        @click.outside="deleteOpen = false"
                                        class="bg-white w-full max-w-md rounded-2xl shadow-2xl p-6">

                                        <div class="text-center mb-5">

                                            <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-red-100">
                                                <svg class="w-8 h-8 text-red-600"
                                                    fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4h6v3m-10 0h14"/>
                                                </svg>
                                            </div>

                                            <h2 class="text-xl font-bold text-gray-900">
                                                Cancel Item Report?
                                            </h2>

                                            <p class="text-gray-500 text-sm mt-2">
                                                Are you sure you want to cancel this report?
                                            </p>

                                            <p class="text-red-600 text-sm mt-2 font-medium">
                                                This action cannot be undone.
                                            </p>

                                        </div>

                                        <div class="flex gap-3">

                                            <button
                                                type="button"
                                                @click="deleteOpen = false"
                                                class="flex-1 bg-gray-100 text-gray-700 px-4 py-3 rounded-xl font-semibold hover:bg-gray-200">

                                                Keep Report

                                            </button>

                                            <button
                                                type="submit"
                                                class="flex-1 bg-red-600 text-white px-4 py-3 rounded-xl font-semibold hover:bg-red-700">

                                                Yes, Cancel

                                            </button>

                                        </div>

                                    </div>

                                </div>

                            </form>
                            @endif
                        @endif

                    </div> {{-- Close Actions --}}


                        <!-- Claim This Item -->
                        @auth

                            @if(
                                !auth()->user()->is_admin
                                && auth()->id() !== $item->user_id
                                && ($item->status ?? 'available') === 'available'
                            )

                                <div class="mt-6 pt-5 border-t border-gray-100">

                                    <div class="mb-4">
                                        <h4 class="font-bold text-gray-900">
                                            Claim This Item
                                        </h4>

                                        <p class="text-sm text-gray-500 mt-1">
                                            Provide ownership details to submit your claim.
                                        </p>
                                    </div>

                                    <form
                                        action="{{ route('claims.store', $item) }}"
                                        method="POST"
                                        enctype="multipart/form-data">

                                        @csrf

                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            Why do you believe this item belongs to you?
                                        </label>
                                        <textarea
                                            name="claim_reason"
                                            required
                                            maxlength="2000"
                                            rows="3"
                                            class="w-full rounded-lg border border-gray-300 p-3 mb-3"
                                            placeholder="Explain why this item belongs to you and provide identifying details.">
                                        </textarea>


                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            Upload Ownership Proof (JPG, JPEG, PNG, WEBP)
                                        </label>

                                       <input
                                        type="file"
                                        name="proof_image"
                                        accept=".jpg,.jpeg,.png,.webp"
                                        required
                                        class="block w-full rounded-lg border border-gray-300 p-3">

                                    <p class="mt-2 text-sm text-gray-500">
                                        Ownership proof is required. Accepted formats: JPG, JPEG, PNG and WEBP. Maximum size: 2 MB.
                                    </p>
                                       
                                        <div class="mt-2 flex flex-wrap gap-3">
                                        <button
                                            type="submit"
                                            
                                            
                                            class="bg-green-700 text-white px-5 py-2.5 rounded-xl font-semibold hover:bg-green-800 transition">

                                            Submit Claim

                                        </button>
                                    </div>
                                    </form>

                                </div>

                            @endif

                        @endauth

                    </div>

                </div>

            </div>

        @empty

            <div class="bg-white border border-green-100 rounded-2xl p-12 text-center shadow-sm">

                <div class="text-5xl mb-4">🎁</div>

                <h3 class="text-xl font-bold text-gray-800">
                    No Found Items Available
                </h3>

                <p class="text-gray-500 mt-2">
                    Try changing your search filters or report a found item.
                </p>

                @if(!auth()->user()->is_admin)
<a href="{{ route('found-items.create') }}"
                   class="inline-block mt-5 bg-green-700 text-white px-5 py-3 rounded-xl font-semibold hover:bg-green-800 transition">
                    Report Found Item
                </a>
@endif

            </div>

        @endforelse
    </main>
</x-app-layout>
