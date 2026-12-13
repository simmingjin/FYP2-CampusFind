<x-app-layout>
    <main class="min-h-screen bg-slate-50 px-4 py-7 sm:px-6 lg:px-8">

        <div class="mx-auto max-w-4xl">

            {{-- Page Header --}}
            <div class="mb-7">
                <div class="flex items-center gap-3">

                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-6 w-6"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="2">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9h6m-6 4h6"/>
                        </svg>
                    </div>

                    <div>
                        <h1 class="text-2xl font-bold text-slate-800 sm:text-3xl">
                            Found Item Details
                        </h1>

                        <p class="mt-1 text-sm text-slate-500">
                            View the information of this reported found item.
                        </p>
                    </div>

                </div>
            </div>

            {{-- Found Item Details Card --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                {{-- Card Header --}}
                <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
                    <h2 class="text-lg font-bold text-slate-800">
                        Item Information
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Details about the reported found item.
                    </p>
                </div>

                <div class="space-y-6 p-5 sm:p-6">


                    {{-- Item Image --}}
                    @if($foundItem->image)
                        <div class="flex h-64 w-full items-center justify-center overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-3">

                            <img
                                src="{{ asset('storage/' . $foundItem->image) }}"
                                alt="{{ $foundItem->item_name }}"
                                style="max-width: 100%; max-height: 100%; width: auto; height: auto; object-fit: contain;"
                            >

                        </div>
                    @endif


                    {{-- Item Name --}}
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Item Name
                        </p>

                        <p class="mt-2 break-words text-lg font-bold text-slate-800">
                            {{ $foundItem->item_name }}
                        </p>
                    </div>

                    {{-- Category and Location --}}
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Category
                            </p>

                            <p class="mt-2 break-words text-sm font-semibold text-slate-700">
                                {{ $foundItem->category }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Found Location
                            </p>

                            <p class="mt-2 break-words text-sm font-semibold text-slate-700">
                                {{ $foundItem->location }}
                            </p>
                        </div>

                    </div>


                    {{-- Description --}}
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Description
                        </p>

                        <div class="mt-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5">
                            <p class="whitespace-pre-line break-words text-sm leading-5 text-slate-700">
                                {{ $foundItem->description ?: 'No description provided.' }}
                            </p>
                        </div>
                    </div>


                    {{-- Storage Location --}}
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Storage Location
                        </p>

                        <p class="mt-2 break-words text-sm font-semibold text-slate-700">
                            {{ $foundItem->storage_location ?: 'Not specified' }}
                        </p>
                    </div>

                    {{-- Found Date --}}
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Found Date
                        </p>

                        <p class="mt-2 text-sm font-semibold text-slate-700">
                            {{ $foundItem->found_date }}
                        </p>
                    </div>

                </div>

                {{-- Card Footer --}}
                <div class="border-t border-slate-100 bg-slate-50/70 px-5 py-5 sm:px-6">

                    <a
                        href="{{ route('campus-map') }}"
                        class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 sm:w-auto"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-5 w-5"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="2">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>

                        View Campus Map
                    </a>

                </div>

            </section>

        </div>

    </main>
</x-app-layout>