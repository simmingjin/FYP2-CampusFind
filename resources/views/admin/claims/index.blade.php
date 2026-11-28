
<x-app-layout>
    @section('title', 'Admin Claim Management')

    <div class="max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8">

        {{-- Page Header --}}
        <div class="mb-8">
            <p class="text-sm font-semibold uppercase tracking-wider text-green-700">
                CampusFind Administration
            </p>
            <h1 class="mt-1 text-3xl font-bold text-gray-900">
                Admin Claim Management
            </h1>
            <p class="mt-2 max-w-2xl text-sm text-gray-500">
                Review ownership requests, verify the item and its storage location,
                then approve or reject each claim.
            </p>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-green-800">
                <p class="font-semibold">Action completed</p>
                <p class="mt-1 text-sm">{{ session('success') }}</p>
            </div>
        @endif

        {{-- Validation Errors --}}
        @if($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">
                <p class="font-semibold">Please check the following:</p>
                <ul class="mt-2 list-disc space-y-1 pl-5 text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Claims Table --}}
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-100 px-5 py-4 sm:px-6">
                <h2 class="font-semibold text-gray-900">
                    Submitted Claim Requests
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Check the claimant's details and ownership explanation before reviewing.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[1050px] text-left">

                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-4 text-xs font-bold uppercase text-gray-500">Item</th>
                            <th class="px-4 py-4 text-xs font-bold uppercase text-gray-500">Claimant</th>
                            <th class="px-4 py-4 text-xs font-bold uppercase text-gray-500">Ownership Details</th>
                            <th class="px-4 py-4 text-xs font-bold uppercase text-gray-500">Proof</th>
                            <th class="px-4 py-4 text-xs font-bold uppercase text-gray-500">Status</th>
                            <th class="px-4 py-4 text-xs font-bold uppercase text-gray-500">Review Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($claims as $claim)

                            <tr class="align-top hover:bg-gray-50/70">

                                {{-- Item Information --}}
                                <td class="px-4 py-5">
                                    <p class="font-semibold text-gray-900">
                                        {{ $claim->foundItem?->item_name ?? 'Item unavailable' }}
                                    </p>

                                    <p class="mt-2 text-sm text-gray-500">
                                        <span class="font-medium">Item Location:</span><br>
                                        {{ $claim->foundItem?->location ?? 'N/A' }}
                                    </p>

                                    <p class="mt-2 text-sm font-medium text-green-700">
                                        <span class="text-gray-600">Storage Location:</span><br>
                                        {{ $claim->foundItem?->storage_location ?? 'N/A' }}
                                    </p>
                                </td>

                                {{-- Claimant --}}
                                <td class="px-4 py-5">
                                    <p class="font-semibold text-gray-900">
                                        {{ $claim->user?->name ?? 'User unavailable' }}
                                    </p>
                                    <p class="mt-1 break-all text-sm text-gray-500">
                                        {{ $claim->user?->email }}
                                    </p>
                                </td>

                                {{-- Claim Reason --}}
                                <td class="px-4 py-5">
                                    <div class="max-w-xs whitespace-pre-line text-sm leading-6 text-gray-700">
                                        {{ $claim->claim_reason }}
                                    </div>
                                </td>

                                {{-- Proof --}}
                                <td class="px-4 py-5">
                                    @if($claim->proof_image)
                                        <a
                                            href="{{ route('admin.claims.proof', $claim) }}"
                                            target="_blank"
                                            rel="noopener"
                                            class="inline-flex items-center gap-2 rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-sm font-semibold text-blue-700 hover:bg-blue-100"
                                        >
                                            View Proof ↗
                                        </a>
                                    @else
                                        <span class="inline-flex rounded-lg bg-gray-100 px-3 py-2 text-xs text-gray-500">
                                            No proof uploaded
                                        </span>
                                    @endif
                                </td>

                                {{-- Status --}}
                                <td class="px-4 py-5">

                                    @if($claim->status === 'pending')
                                        <span class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">
                                            Pending
                                        </span>
                                    @elseif($claim->status === 'approved')
                                        <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">
                                            Approved
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">
                                            Rejected
                                        </span>
                                    @endif

                                    @if($claim->admin_remark)
                                        <div class="mt-3 max-w-xs rounded-lg bg-gray-50 p-3">
                                            <p class="text-xs font-semibold uppercase text-gray-500">
                                                Admin Remark
                                            </p>
                                            <p class="mt-1 whitespace-pre-line text-sm text-gray-700">
                                                {{ $claim->admin_remark }}
                                            </p>
                                        </div>
                                    @endif

                                </td>

                                {{-- Review Actions --}}
                                <td class="min-w-[310px] px-4 py-5">

                                    @if($claim->status === 'pending')

                                        <div class="space-y-4">

                                            {{-- Approval Form --}}
                                            <form
                                                action="{{ route('admin.claims.approve', $claim) }}"
                                                method="POST"
                                                x-data="{ approveOpen: false }"
                                                class="rounded-xl border border-green-200 bg-green-50/50 p-3"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <div class="mb-3">
                                                    <h3 class="font-semibold text-green-800">
                                                        Approve Claim
                                                    </h3>
                                                    <p class="mt-1 text-xs text-gray-600">
                                                        Add an optional message for the claimant.
                                                        Approval requires the verification checklist below.
                                                    </p>
                                                </div>

                                                <label class="mb-1 block text-xs font-semibold text-gray-700">
                                                    Approval Remark (Optional)
                                                </label>

                                                <textarea
                                                    name="admin_remark"
                                                    rows="2"
                                                    maxlength="2000"
                                                    placeholder="e.g. Ownership verified. The item is ready for collection."
                                                    class="mb-3 w-full rounded-lg border border-gray-300 bg-white p-3 text-sm focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-100"
                                                ></textarea>

                                                <button
                                                    type="button"
                                                    @click="approveOpen = true"
                                                    class="w-full rounded-lg bg-green-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-green-800"
                                                >
                                                    Review & Approve
                                                </button>

                                                {{-- Approval Verification Modal --}}
                                                <div
                                                    x-cloak
                                                    x-show="approveOpen"
                                                    x-transition.opacity
                                                    @keydown.escape.window="approveOpen = false"
                                                    class="fixed inset-0 z-[150] flex items-center justify-center bg-black/60 p-4"
                                                >
                                                    <div
                                                        @click.outside="approveOpen = false"
                                                        class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl"
                                                    >
                                                        <div class="mb-5 text-center">
                                                            <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-amber-100">
                                                                <span class="text-3xl">⚠</span>
                                                            </div>

                                                            <h2 class="text-xl font-bold text-gray-900">
                                                                Verify Item Before Approval
                                                            </h2>
                                                            <p class="mt-2 text-sm text-gray-500">
                                                                Please physically check the item before approving this claim.
                                                            </p>
                                                        </div>

                                                        <div class="mb-4 rounded-xl border bg-gray-50 p-4">
                                                            <p class="mb-2 font-semibold text-gray-800">
                                                                Item Information
                                                            </p>
                                                            <p class="text-sm text-gray-600">
                                                                Item:
                                                                {{ $claim->foundItem?->item_name ?? 'Item unavailable' }}
                                                            </p>
                                                            <p class="mt-1 text-sm text-gray-600">
                                                                Storage Location:
                                                                <span class="font-semibold text-green-700">
                                                                    {{ $claim->foundItem?->storage_location ?? 'Not specified' }}
                                                                </span>
                                                            </p>
                                                        </div>

                                                        <div class="mb-5 space-y-3">
                                                            <p class="font-semibold text-gray-800">
                                                                Admin Verification Checklist
                                                            </p>

                                                            <label class="flex items-start gap-3 text-sm text-gray-700">
                                                                <input
                                                                    type="checkbox"
                                                                    name="storage_checked"
                                                                    value="yes"
                                                                    required
                                                                    class="mt-1 rounded text-green-700"
                                                                >
                                                                <span>I have checked the assigned storage location.</span>
                                                            </label>

                                                            <label class="flex items-start gap-3 text-sm text-gray-700">
                                                                <input
                                                                    type="checkbox"
                                                                    name="item_present"
                                                                    value="yes"
                                                                    required
                                                                    class="mt-1 rounded text-green-700"
                                                                >
                                                                <span>I confirm that the physical item is present at that location.</span>
                                                            </label>

                                                            <label class="flex items-start gap-3 text-sm text-gray-700">
                                                                <input
                                                                    type="checkbox"
                                                                    name="details_match"
                                                                    value="yes"
                                                                    required
                                                                    class="mt-1 rounded text-green-700"
                                                                >
                                                                <span>I have checked that the physical item details match the claim.</span>
                                                            </label>
                                                        </div>

                                                        <div class="mb-5 rounded-xl border border-amber-200 bg-amber-50 p-3">
                                                            <p class="text-sm text-amber-800">
                                                                If the item cannot be found at the assigned storage location,
                                                                do not approve this claim. Reject it with an appropriate reason.
                                                            </p>
                                                        </div>

                                                        <div class="flex flex-col gap-3 sm:flex-row">
                                                            <button
                                                                type="button"
                                                                @click="approveOpen = false"
                                                                class="flex-1 rounded-xl bg-gray-100 px-4 py-3 font-semibold text-gray-700 hover:bg-gray-200"
                                                            >
                                                                Cancel
                                                            </button>

                                                            <button
                                                                type="submit"
                                                                class="flex-1 rounded-xl bg-green-700 px-4 py-3 font-semibold text-white hover:bg-green-800"
                                                            >
                                                                Confirm Approval
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>

                                            {{-- Rejection Form --}}
                                            <form
                                                action="{{ route('admin.claims.reject', $claim) }}"
                                                method="POST"
                                                x-data="{ rejectOpen: false }"
                                                class="rounded-xl border border-red-200 bg-red-50/50 p-3"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <div class="mb-3">
                                                    <h3 class="font-semibold text-red-700">
                                                        Reject Claim
                                                    </h3>
                                                    <p class="mt-1 text-xs text-gray-600">
                                                        A rejection reason is required and will be included
                                                        in the claimant's notification.
                                                    </p>
                                                </div>

                                                <label class="mb-1 block text-xs font-semibold text-gray-700">
                                                    Rejection Reason <span class="text-red-600">*</span>
                                                </label>

                                                <textarea
                                                    name="admin_remark"
                                                    rows="2"
                                                    required
                                                    maxlength="2000"
                                                    placeholder="Explain why this claim cannot be approved."
                                                    class="mb-3 w-full rounded-lg border border-gray-300 bg-white p-3 text-sm focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-100"
                                                ></textarea>

                                                <button
                                                    type="button"
                                                    @click="rejectOpen = true"
                                                    class="w-full rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700"
                                                >
                                                    Review & Reject
                                                </button>

                                                {{-- Rejection Confirmation Modal --}}
                                                <div
                                                    x-cloak
                                                    x-show="rejectOpen"
                                                    x-transition.opacity
                                                    @keydown.escape.window="rejectOpen = false"
                                                    class="fixed inset-0 z-[150] flex items-center justify-center bg-black/60 p-4"
                                                >
                                                    <div
                                                        @click.outside="rejectOpen = false"
                                                        class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl"
                                                    >
                                                        <div class="mb-5 text-center">
                                                            <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-red-100">
                                                                <span class="text-3xl text-red-600">⚠</span>
                                                            </div>

                                                            <h2 class="text-xl font-bold text-gray-900">
                                                                Reject This Claim?
                                                            </h2>
                                                            <p class="mt-2 text-sm text-gray-500">
                                                                Please confirm that you want to reject this ownership request.
                                                            </p>
                                                        </div>

                                                        <div class="mb-5 rounded-xl border border-red-100 bg-red-50 p-3">
                                                            <p class="text-sm text-red-700">
                                                                The claimant will receive a notification containing your rejection reason.
                                                            </p>
                                                        </div>

                                                        <div class="flex gap-3">
                                                            <button
                                                                type="button"
                                                                @click="rejectOpen = false"
                                                                class="flex-1 rounded-xl bg-gray-100 px-4 py-3 font-semibold text-gray-700 hover:bg-gray-200"
                                                            >
                                                                Cancel
                                                            </button>

                                                            <button
                                                                type="submit"
                                                                class="flex-1 rounded-xl bg-red-600 px-4 py-3 font-semibold text-white hover:bg-red-700"
                                                            >
                                                                Confirm Reject
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>

                                        </div>

                                    @else

                                        {{-- Reviewed Claim --}}
                                        <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">

                                            @if($claim->status === 'approved')
                                                <div class="flex items-center gap-2 font-semibold text-green-700">
                                                    <span>✓</span>
                                                    Claim Approved
                                                </div>
                                            @else
                                                <div class="flex items-center gap-2 font-semibold text-red-700">
                                                    <span>✕</span>
                                                    Claim Rejected
                                                </div>
                                            @endif

                                            @if($claim->reviewer)
                                                <p class="mt-2 text-sm text-gray-600">
                                                    Reviewed by {{ $claim->reviewer->name }}
                                                </p>
                                            @endif

                                            @if($claim->reviewed_at)
                                                <p class="mt-1 text-xs text-gray-500">
                                                    {{ $claim->reviewed_at->format('d M Y, h:i A') }}
                                                </p>
                                            @endif

                                        </div>

                                    @endif

                                    {{-- Delete Claim Button and Modal --}}
                                    @if($claim->status === 'rejected')

                                        <div
                                            class="mt-4 border-t border-gray-200 pt-3"
                                            x-data="{ deleteClaimOpen: false }"
                                        >

                                            <button
                                                type="button"
                                                @click="deleteClaimOpen = true"
                                                class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-red-200 bg-red-50 px-4 py-2.5 text-sm font-semibold text-red-700 hover:bg-red-100"
                                            >
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M6 7h12M10 11v6m4-6v6M9 7V4h6v3m-9 0l1 14h10l1-14"/>
                                                </svg>
                                                Delete Claim
                                            </button>

                                            {{-- Custom Delete Modal --}}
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

                                                    <div class="mx-auto mb-5 flex items-center justify-center rounded-full bg-red-100"
                                                         style="width:72px;height:72px;">
                                                        <svg class="h-9 w-9 text-red-600"
                                                             fill="none" stroke="currentColor"
                                                             viewBox="0 0 24 24">
                                                            <path stroke-linecap="round"
                                                                  stroke-linejoin="round"
                                                                  stroke-width="2"
                                                                  d="M6 7h12M10 11v6m4-6v6M9 7V4h6v3m-9 0l1 14h10l1-14"/>
                                                        </svg>
                                                    </div>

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

                                                    <div class="mt-6 flex flex-col gap-3 sm:flex-row">

                                                        <button
                                                            type="button"
                                                            @click="deleteClaimOpen = false"
                                                            class="flex-1 rounded-xl bg-gray-100 px-4 py-4 font-semibold text-gray-700 hover:bg-gray-200"
                                                        >
                                                            Keep Claim
                                                        </button>

                                                        <form
                                                            method="POST"
                                                            action="{{ route('admin.claims.destroy', $claim) }}"
                                                            class="flex-1"
                                                        >
                                                            @csrf
                                                            @method('DELETE')

                                                            <button
                                                                type="submit"
                                                                class="w-full rounded-xl bg-red-600 px-4 py-4 font-semibold text-white hover:bg-red-700"
                                                            >
                                                                Yes, Delete
                                                            </button>
                                                        </form>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    @endif

                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="text-3xl">📋</div>
                                    <p class="mt-3 font-semibold text-gray-800">
                                        No claim requests found
                                    </p>
                                    <p class="mt-1 text-sm text-gray-500">
                                        Submitted ownership claims will appear here.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        <div class="mt-6">
            {{ $claims->links() }}
        </div>

    </div>
</x-app-layout>
