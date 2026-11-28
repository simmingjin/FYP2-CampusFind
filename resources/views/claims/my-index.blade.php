
<x-app-layout>
    @section('title', 'My Claims')

    <div class="max-w-6xl mx-auto py-10 px-4">

        {{-- Page Header --}}
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-green-700">
                My Claims
            </h1>

            <p class="mt-2 text-sm text-gray-500">
                Track your submitted claims and collection status.
            </p>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="mb-4 rounded-lg bg-green-100 p-3 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        {{-- Validation Errors --}}
        @if($errors->any())
            <div class="mb-4 rounded-lg bg-red-100 p-3 text-red-700">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- Claims List --}}
        @forelse($claims as $claim)

            <div
                class="claim-card mb-4 rounded-xl bg-white p-5 shadow"
                x-data="{ deleteClaimOpen: false, qrModalOpen: false }"
            >

                {{-- Item Name --}}
                <h2 class="text-xl font-bold text-gray-900">
                    {{ $claim->foundItem?->item_name ?? 'Item unavailable' }}
                </h2>

                {{-- Claim Date --}}
                <p class="mt-2 text-sm text-gray-600">
                    <span class="font-semibold">Claim Date:</span>
                    {{ $claim->created_at->format('d M Y, h:i A') }}
                </p>

                {{-- Claim Reason --}}
                <p class="mt-2 text-sm text-gray-700">
                    <span class="font-semibold">Reason:</span>
                    {{ $claim->claim_reason }}
                </p>

                {{-- Status --}}
                <p class="mt-3">
                    <span class="font-semibold text-gray-700">Status:</span>

                    @if($claim->status === 'pending')
                        <span class="ml-1 inline-block rounded-full bg-yellow-100 px-3 py-1 text-sm font-semibold text-yellow-800">
                            Pending
                        </span>

                    @elseif($claim->status === 'approved')
                        <span class="ml-1 inline-block rounded-full bg-green-100 px-3 py-1 text-sm font-semibold text-green-800">
                            Approved
                        </span>

                    @else
                        <span class="ml-1 inline-block rounded-full bg-red-100 px-3 py-1 text-sm font-semibold text-red-800">
                            Rejected
                        </span>
                    @endif
                </p>

                {{-- Admin Remark --}}
                @if($claim->admin_remark)
                    <div class="mt-3 rounded-lg bg-gray-50 p-3">
                        <p class="text-sm font-semibold text-gray-700">
                            Admin Remark:
                        </p>

                        <p class="mt-1 whitespace-pre-line text-sm text-gray-600">
                            {{ $claim->admin_remark }}
                        </p>
                    </div>
                @endif

                {{-- Item Location --}}
                @if($claim->foundItem)
                    <p class="mt-3 text-sm text-gray-600">
                        <span class="font-semibold">Item Location:</span>
                        {{ $claim->foundItem->location }}
                    </p>
                @endif

                {{-- QR Code for Approved Claims --}}
                @if($claim->status === 'approved' && $claim->qrCode && $claim->qrCode->collection_status !== 'collected')

                    <div
                        id="claim-qr-{{ $claim->id }}"
                        class="qr-print-section mt-5 border-t border-gray-200 pt-5"
                    >

                        <h3 class="mb-3 text-lg font-bold text-green-700">
                            Your Collection QR Code
                        </h3>

                        <p class="mb-4 text-sm text-gray-600 qr-print-instruction">
                            Please show this QR Code to the administrator
                            when collecting your item.
                        </p>

                        {{-- Clickable QR Code with zoom indicator --}}
                        <button
                            type="button"
                            @click="qrModalOpen = true"
                            class="group relative inline-block rounded-xl border border-gray-200 bg-white p-4 shadow-sm transition hover:border-green-400 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-green-500"
                            aria-label="Enlarge collection QR Code"
                        >
                            <img
                                src="{{ route('my-qr-code.show', $claim->qrCode->id) }}"
                                alt="Your Collection QR Code"
                                class="mx-auto h-64 w-64"
                            >
                            <span class="absolute bottom-5 right-5 flex h-10 w-10 items-center justify-center rounded-full bg-green-700 text-white shadow-lg transition group-hover:scale-110" aria-hidden="true">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <circle cx="10.5" cy="10.5" r="6.5" stroke-width="2" />
                                    <path d="m16 16 5 5M10.5 7.5v6M7.5 10.5h6" stroke-width="2" stroke-linecap="round" />
                                </svg>
                            </span>
                        </button>

                        <p class="mt-2 text-xs text-gray-500 qr-print-instruction">
                            Click the QR Code or magnifying-glass icon to enlarge it.
                        </p>

                        {{-- QR Code Actions --}}
                        <div class="mt-4 flex flex-wrap gap-3 qr-print-actions">
                            <button
                                type="button"
                                onclick="printClaimQr('claim-qr-{{ $claim->id }}')"
                                class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700"
                            >
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M7 8V3h10v5M7 17H5a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2M7 14h10v7H7z" />
                                </svg>
                                Download PDF
                            </button>
                        </div>

                        {{-- Enlarged QR Code Modal --}}
                        <div
                            x-cloak
                            x-show="qrModalOpen"
                            x-transition.opacity
                            @keydown.escape.window="qrModalOpen = false"
                            @click.self="qrModalOpen = false"
                            class="fixed inset-0 z-[250] flex items-center justify-center bg-black/70 p-4"
                        >
                            <div class="relative w-full max-w-lg rounded-2xl bg-white p-6 text-center shadow-2xl">
                                <button
                                    type="button"
                                    @click="qrModalOpen = false"
                                    class="absolute right-4 top-4 rounded-full p-2 text-gray-500 hover:bg-gray-100 hover:text-gray-800"
                                    aria-label="Close enlarged QR Code"
                                >
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" />
                                    </svg>
                                </button>

                                <h3 class="mb-2 pr-8 text-xl font-bold text-green-700">Your Collection QR Code</h3>
                                <p class="mb-5 text-sm text-gray-500">Show this enlarged QR Code to the administrator.</p>

                                <div class="mx-auto inline-block rounded-xl border border-gray-200 bg-white p-3">
                                    <img
                                        src="{{ route('my-qr-code.show', $claim->qrCode->id) }}"
                                        alt="Enlarged Collection QR Code"
                                        class="mx-auto h-auto w-full max-w-[360px]"
                                    >
                                </div>

                                <p class="mt-4 text-sm font-semibold text-gray-700">
                                    {{ $claim->foundItem?->item_name ?? 'Item unavailable' }}
                                </p>
                                <button
                                    type="button"
                                    @click="qrModalOpen = false"
                                    class="mt-5 rounded-lg bg-green-700 px-6 py-2.5 text-sm font-semibold text-white hover:bg-green-800"
                                >
                                    Close
                                </button>
                            </div>
                        </div>

                        {{-- Details included in the printable PDF --}}
                        <div class="qr-print-details mt-5 hidden border-t border-gray-200 pt-4 text-sm text-gray-700">
                            <h4 class="mb-3 text-base font-bold text-green-800">CampusFind Collection Details</h4>
                            <p class="mb-2"><strong>Student Name:</strong> {{ auth()->user()->name }}</p>
                            <p class="mb-2"><strong>Student Email:</strong> {{ auth()->user()->email }}</p>
                            <p class="mb-2"><strong>Item Name:</strong> {{ $claim->foundItem?->item_name ?? 'Item unavailable' }}</p>
                            <p class="mb-2"><strong>Item Location:</strong> {{ $claim->foundItem?->location ?? 'N/A' }}</p>
                            <p class="mb-2"><strong>Claim Status:</strong> {{ ucfirst($claim->status) }}</p>
                            <p class="mb-2"><strong>Collection Status:</strong> {{ ucfirst($claim->qrCode->collection_status) }}</p>
                            @if($claim->qrCode->collected_at)
                                <p><strong>Collected At:</strong> {{ $claim->qrCode->collected_at->format('d M Y, h:i A') }}</p>
                            @endif
                        </div>
                    </div>

                @endif

                {{-- Collection Status remains visible even when the QR Code is hidden --}}
                @if($claim->status === 'approved' && $claim->qrCode)
                    <div class="mt-4">
                        @if($claim->qrCode->collection_status === 'pending')
                            <span class="inline-block rounded-full bg-yellow-100 px-3 py-1 text-sm font-semibold text-yellow-800">
                                Pending Collection
                            </span>
                        @elseif($claim->qrCode->collection_status === 'collected')
                            <span class="inline-block rounded-full bg-green-100 px-3 py-1 text-sm font-semibold text-green-800">
                                Item Collected
                            </span>

                            @if($claim->qrCode->collected_at)
                                <p class="mt-2 text-sm text-gray-500">
                                    <span class="font-semibold">Collected At:</span>
                                    {{ $claim->qrCode->collected_at->format('d M Y, h:i A') }}
                                </p>
                            @endif
                        @endif
                    </div>
                @endif

                {{-- Delete Claim Button --}}
                @if($claim->status !== 'approved')

                    <div class="mt-5 flex justify-end border-t border-gray-100 pt-4">

                        <button
                            type="button"
                            @click="deleteClaimOpen = true"
                            class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-700"
                        >
                            <svg
                                class="h-4 w-4"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M6 7h12M10 11v6m4-6v6M9 7V4h6v3m-9 0l1 14h10l1-14"
                                />
                            </svg>

                            Delete
                        </button>

                    </div>

                    {{-- Delete Confirmation Modal --}}
                    <div
                        x-cloak
                        x-show="deleteClaimOpen"
                        x-transition.opacity
                        @keydown.escape.window="deleteClaimOpen = false"
                        class="fixed inset-0 z-[200] flex items-center justify-center bg-black/60 p-4"
                    >

                        <div
                            @click.outside="deleteClaimOpen = false"
                            x-transition.scale
                            class="w-full max-w-lg rounded-2xl bg-white p-7 shadow-2xl"
                        >

                            {{-- Delete Icon --}}
                            <div
                                class="mx-auto mb-5 flex items-center justify-center rounded-full bg-red-100"
                                style="width:72px;height:72px;"
                            >
                                <svg
                                    class="h-9 w-9 text-red-600"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M6 7h12M10 11v6m4-6v6M9 7V4h6v3m-9 0l1 14h10l1-14"
                                    />
                                </svg>
                            </div>

                            {{-- Modal Heading --}}
                            <div class="text-center">

                                <h2 class="text-2xl font-bold text-gray-900">
                                    Delete Claim?
                                </h2>

                                <p class="mt-3 text-gray-500">
                                    Are you sure you want to delete this claim?
                                </p>

                                <p class="mt-3 font-semibold text-red-600">
                                    This action cannot be undone.
                                </p>

                            </div>

                            {{-- Modal Buttons --}}
                            <div class="mt-6 flex flex-col gap-3 sm:flex-row">

                                {{-- Keep Claim --}}
                                <button
                                    type="button"
                                    @click="deleteClaimOpen = false"
                                    class="flex-1 rounded-xl bg-gray-100 px-4 py-4 font-semibold text-gray-700 transition hover:bg-gray-200"
                                >
                                    Keep Claim
                                </button>

                                {{-- Confirm Delete --}}
                                <form
                                    method="POST"
                                    action="{{ route('my-claims.destroy', $claim) }}"
                                    class="flex-1"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="w-full rounded-xl bg-red-600 px-4 py-4 font-semibold text-white transition hover:bg-red-700"
                                    >
                                        Yes, Delete
                                    </button>
                                </form>

                            </div>

                        </div>
                    </div>

                @endif

            </div>

        @empty

            {{-- Empty State --}}
            <div class="rounded-xl bg-white p-6 text-center shadow">

                <div class="mb-3 text-4xl">📋</div>

                <p class="text-lg font-semibold text-gray-800">
                    No Claims Yet
                </p>

                <p class="mt-2 text-sm text-gray-500">
                    You have not submitted any claims yet.
                </p>

            </div>

        @endforelse

        {{-- Pagination --}}
        <div class="mt-6">
            {{ $claims->links() }}
        </div>

    </div>

    {{-- Print only the selected QR Code and its collection details. --}}
    <style>
        [x-cloak] { display: none !important; }

        @media print {
            @page { size: A4; margin: 18mm; }
            body * { visibility: hidden !important; }
            body.printing-claim-qr .claim-card:not(.print-target) { display: none !important; }
            body.printing-claim-qr .print-target,
            body.printing-claim-qr .print-target * { visibility: visible !important; }
            body.printing-claim-qr .print-target {
                display: block !important;
                position: absolute !important;
                left: 0 !important;
                top: 0 !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                border: 0 !important;
                box-shadow: none !important;
            }
            body.printing-claim-qr .qr-print-section { display: block !important; border: 0 !important; padding: 0 !important; margin: 0 !important; }
            body.printing-claim-qr .qr-print-section img { width: 260px !important; height: 260px !important; object-fit: contain !important; }
            body.printing-claim-qr .qr-print-actions,
            body.printing-claim-qr .qr-print-instruction { display: none !important; }
            body.printing-claim-qr .qr-print-details { display: block !important; }
        }
    </style>

    <script>
        function printClaimQr(sectionId) {
            const section = document.getElementById(sectionId);
            if (!section) return;

            const card = section.closest('.claim-card');
            if (!card) return;

            document.querySelectorAll('.claim-card').forEach((element) => {
                element.classList.remove('print-target');
            });

            card.classList.add('print-target');
            document.body.classList.add('printing-claim-qr');

            const cleanup = () => {
                document.body.classList.remove('printing-claim-qr');
                card.classList.remove('print-target');
                window.removeEventListener('afterprint', cleanup);
            };

            window.addEventListener('afterprint', cleanup);
            window.print();
        }
    </script>
</x-app-layout>
