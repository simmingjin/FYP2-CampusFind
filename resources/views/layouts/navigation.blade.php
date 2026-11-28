
@php
    $currentUser = auth()->user();

    $sidebarUnread = $currentUser->notifications()
        ->where('is_read', false)
        ->count();
@endphp

{{-- Mobile Overlay --}}
<div
    x-cloak
    x-show="sidebarOpen"
    @click="sidebarOpen = false"
    class="fixed inset-0 z-40 bg-slate-950/50 lg:hidden">
</div>

{{-- Sidebar --}}
<aside
    x-data="{
    accountMenuOpen: false,
    rememberedAccounts: [],
    selectedAccount: null,
    passwordModalOpen: false,
    switchPassword: '',

    // Add Account Modal
    addAccountOpen: false,
    addAccountEmail: '',
    addAccountPassword: '',
    addAccountError: '',
    addingAccount: false,

    // Initialize remembered accounts
    async init() {
        try {
            this.rememberedAccounts = JSON.parse(
                localStorage.getItem('campusfind_remembered_accounts') || '[]'
            );

            if (!Array.isArray(this.rememberedAccounts)) {
                this.rememberedAccounts = [];
            }

            if (this.rememberedAccounts.length > 0) {
                const params = new URLSearchParams();

                this.rememberedAccounts.forEach(account => {
                    params.append('ids[]', account.id);
                });

                const response = await fetch(
                    '{{ route("account.switch.validate") }}?' + params.toString(),
                    {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json'
                        },
                        credentials: 'same-origin'
                    }
                );

                if (!response.ok) {
                    throw new Error('Unable to validate remembered accounts.');
                }

                const result = await response.json();
                const validIds = result.valid_ids.map(String);

                this.rememberedAccounts = this.rememberedAccounts.filter(
                    account => validIds.includes(String(account.id))
                );

                localStorage.setItem(
                    'campusfind_remembered_accounts',
                    JSON.stringify(this.rememberedAccounts)
                );
            }

        } catch (error) {
            console.error('Account validation failed:', error);
        }

        // Reopen password modal if account switching fails.
        if (@json($errors->accountSwitch->has('password'))) {
            this.selectedAccount = this.rememberedAccounts.find(
                account => String(account.id) === String(@json(old('target_user_id')))
            ) || null;

            this.passwordModalOpen = true;
        }
    },

    // Add another account
    async addAccount() {
        this.addAccountError = '';
        this.addingAccount = true;

        try {
            const response = await fetch(
                '{{ route("account.add") }}',
                {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({
                        email: this.addAccountEmail,
                        password: this.addAccountPassword
                    })
                }
            );

            const result = await response.json();

            if (!response.ok) {
                this.addAccountError =
                    result.message || 'Unable to add account.';
                return;
            }

            const account = result.account;

            // Remove duplicate account.
            this.rememberedAccounts = this.rememberedAccounts.filter(
                item => String(item.id) !== String(account.id)
            );

            // Add account to the beginning.
            this.rememberedAccounts.unshift(account);

            // Keep a maximum of 10 accounts.
            this.rememberedAccounts = this.rememberedAccounts.slice(0, 10);

            localStorage.setItem(
                'campusfind_remembered_accounts',
                JSON.stringify(this.rememberedAccounts)
            );

            // Reset form and close modal.
            this.addAccountEmail = '';
            this.addAccountPassword = '';
            this.addAccountError = '';
            this.addAccountOpen = false;
            this.accountMenuOpen = true;

        } catch (error) {
            console.error('Add account error:', error);
            this.addAccountError = 'Something went wrong. Please try again.';

        } finally {
            this.addingAccount = false;
        }
    }
    }"

    class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col bg-gradient-to-b from-emerald-950 via-emerald-950 to-green-950 text-white shadow-2xl transition-transform duration-300 lg:translate-x-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    >

    {{-- Logo --}}
    <div class="flex h-28 items-center justify-between px-6">

        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">

            <div class="flex h-12 w-12 items-center justify-center rounded-2xl border border-gray-500/30 bg-gray-600/10">

                <svg class="h-9 w-9 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 48 48">
                    <path stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                        d="M24 4C14 4 7 12 7 22c0 11 17 23 17 23s17-12 17-23C41 12 34 4 24 4z"/>
                    <circle cx="24" cy="22" r="9" stroke-width="2.5"/>
                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        d="M18 21l6-4 6 4-6 4-6-4zm2 2v4l4 2 4-2v-4"/>
                </svg>

            </div>

            <div>
                <span class="text-xl font-extrabold tracking-tight">
                    Campus<span class="text-emerald-400">Find</span>
                </span>
                <p class="text-[10px] tracking-[0.2em] text-emerald-200/70">
                    CAMPUS LOST & FOUND
                </p>
            </div>

        </a>

        <button
            type="button"
            @click="sidebarOpen = false"
            class="rounded-lg p-2 text-emerald-200 hover:bg-white/10 lg:hidden"
            aria-label="Close navigation">
            ✕
        </button>
    </div>

    {{-- Navigation --}}
    <div class="flex-1 space-y-2 overflow-y-auto px-4 py-5">

        <p class="mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.2em] text-emerald-300/60">
            Main Menu
        </p>

        <a href="{{ route('dashboard') }}"
           @click="sidebarOpen = false"
           class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition
           {{ request()->routeIs('dashboard') ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-950/30' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">

            <span class="text-lg">⌂</span>
            Dashboard
        </a>

        <a href="{{ route('lost-items.index') }}"
           @click="sidebarOpen = false"
           class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition
           {{ request()->routeIs('lost-items.*') ? 'bg-emerald-600 text-white shadow-lg' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">

            <span class="text-lg">▢</span>
            Lost Items
        </a>

        <a href="{{ route('found-items.index') }}"
           @click="sidebarOpen = false"
           class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition
           {{ request()->routeIs('found-items.*') ? 'bg-emerald-600 text-white shadow-lg' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">

            <span class="text-lg">◇</span>
            Found Items
        </a>

        @if(!$currentUser->is_admin)
<a href="{{ route('my-claims.index') }}"
           @click="sidebarOpen = false"
           class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition
           {{ request()->routeIs('my-claims.*') ? 'bg-emerald-600 text-white shadow-lg' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">

            <span class="text-lg">▤</span>
            My Claims
        </a>
@endif

        <a href="{{ route('campus-map') }}"
           @click="sidebarOpen = false"
           class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition
           {{ request()->routeIs('campus-map') ? 'bg-emerald-600 text-white shadow-lg' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">

            <span class="text-lg">⌖</span>
            Campus Map
        </a>

        @if(!$currentUser->is_admin)
<a href="{{ route('notifications.index') }}"
           @click="sidebarOpen = false"
           class="flex items-center justify-between rounded-xl px-4 py-3 text-sm font-semibold transition
           {{ request()->routeIs('notifications.*') ? 'bg-emerald-600 text-white shadow-lg' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">

            <span class="flex items-center gap-3">
                <span class="text-lg">♧</span>
                Notifications
            </span>

            @if($sidebarUnread > 0)
                <span class="rounded-full bg-emerald-400 px-2 py-0.5 text-xs font-bold text-emerald-950">
                    {{ $sidebarUnread > 99 ? '99+' : $sidebarUnread }}
                </span>
            @endif
        </a>
@endif

        @if($currentUser->is_admin)

            <div class="my-5 border-t border-white/15"></div>

            <p class="mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.2em] text-emerald-300/60">
                Administration
            </p>

            <a href="{{ route('admin.claims.index') }}"
               @click="sidebarOpen = false"
               class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition
               {{ request()->routeIs('admin.claims.*') ? 'bg-emerald-600 text-white shadow-lg' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                <span class="text-lg">▣</span>
                Claim Management
            </a>

            <a href="{{ route('admin.qr-scanner.index') }}"
               @click="sidebarOpen = false"
               class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition
               {{ request()->routeIs('admin.qr-scanner.*') ? 'bg-emerald-600 text-white shadow-lg' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                <span class="text-lg">▦</span>
                QR Code Scanner
            </a>

        @endif

    </div>

    
    {{-- Sidebar Footer: Account Switcher --}}
   <div class="relative border-t border-white/15 p-5">

        {{-- Current Account Button --}}
        <button
            type="button"
            @click="accountMenuOpen = !accountMenuOpen"
            class="flex w-full items-center gap-3 rounded-xl p-2 text-left transition hover:bg-white/10"
        >
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-emerald-400 font-bold text-emerald-950">
                {{ strtoupper(substr($currentUser->name, 0, 1)) }}
            </div>

            <div class="min-w-0 flex-1">
                <p class="truncate text-sm font-semibold text-white">
                    {{ $currentUser->name }}
                </p>

                <p class="text-xs text-emerald-200/70">
                    {{ $currentUser->is_admin ? 'Administrator' : 'Student Account' }}
                </p>
            </div>

            <svg
                class="h-4 w-4 shrink-0 text-emerald-200 transition-transform"
                :class="accountMenuOpen ? 'rotate-180' : ''"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
            >
                <path stroke-linecap="round" stroke-linejoin="round"
                    stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </button>

        {{-- Dark Account Dropdown --}}
        <div
            x-cloak
            x-show="accountMenuOpen"
            x-transition
            @click.outside="accountMenuOpen = false"
            class="absolute bottom-full left-4 right-4 mb-3 overflow-hidden rounded-2xl border border-gray-700 bg-gray-950 shadow-2xl"
        >

            {{-- Dropdown Header --}}
            <div class="border-b border-gray-800 px-4 py-3">
                <p class="text-xs font-bold uppercase tracking-wider text-gray-300">
                    Account Switcher
                </p>

                <p class="mt-1 text-xs text-gray-400">
                    Accounts used on this device
                </p>
            </div>

            {{-- Remembered Accounts --}}
            <div class="max-h-64 overflow-y-auto p-2">

                <template x-for="account in rememberedAccounts" :key="account.id">

                    <div
                        class="flex items-center gap-3 rounded-xl px-3 py-3 transition"
                        :class="String(account.id) === '{{ $currentUser->id }}'
                            ? 'bg-gray-800'
                            : 'hover:bg-gray-800'"
                    >

                        {{-- Account Avatar --}}
                        <div
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-emerald-400 font-bold text-emerald-950"
                            x-text="account.name.charAt(0).toUpperCase()"
                        ></div>

                        {{-- Account Information --}}
                        <div class="min-w-0 flex-1">
                            <p
                                class="truncate text-sm font-semibold text-white"
                                x-text="account.name"
                            ></p>

                            <p
                                class="truncate text-xs text-gray-400"
                                x-text="account.email"
                            ></p>
                        </div>

                        {{-- Active Account --}}
                        <template x-if="String(account.id) === '{{ $currentUser->id }}'">
                            <span class="text-xs font-semibold text-emerald-400">
                                Active
                            </span>
                        </template>

                        {{-- Select Another Account --}}
                        <template x-if="String(account.id) !== '{{ $currentUser->id }}'">
                            <button type="button"
                                @click="
                                selectedAccount = account;
                                switchPassword = '';
                                accountMenuOpen = false;
                                passwordModalOpen = true;"
                                class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs 
                                font-semibold text-white transition hover:bg-emerald-500">
                                Select
                          </button>
                        </template>

                    </div>

                </template>

                {{-- Empty State --}}
                <div
                    x-show="rememberedAccounts.length === 0"
                    class="px-3 py-4 text-center text-xs text-gray-400"
                >
                    No remembered accounts found.
                </div>

            </div>


            {{-- Add Account Button --}}
            <div class="border-t border-gray-800 p-2">
                <button
                    type="button"
                    @click="
                        addAccountEmail = '';
                        addAccountPassword = '';
                        addAccountError = '';
                        accountMenuOpen = false;
                        addAccountOpen = true;
                    "
                    class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5
                        text-sm font-semibold text-emerald-400
                        transition hover:bg-emerald-500/10 hover:text-emerald-300"
                >
                    <span class="flex h-6 w-6 items-center justify-center
                                rounded-full bg-emerald-500/20">
                        +
                    </span>

                    Add Account
                </button>
            </div>


            {{-- Logout --}}
            <div class="border-t border-gray-800 p-2">

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button
                        type="submit"
                        class="w-full rounded-lg px-3 py-2 text-left text-sm font-medium text-red-400 transition hover:bg-red-500/10 hover:text-red-300"
                    >
                        <span class="mr-2">↪</span>
                        Log Out
                    </button>

                </form>

            </div>

        </div>


{{-- Add Account Modal --}}
<div
    x-cloak
    x-show="addAccountOpen"
    x-transition
    class="fixed inset-0 z-[110] flex items-center justify-center
           bg-black/70 p-4"
    @keydown.escape.window="addAccountOpen = false"
>
    <div
        @click.outside="addAccountOpen = false"
        class="w-full max-w-md rounded-2xl border border-gray-700
               bg-gray-950 p-6 shadow-2xl"
    >
        <div class="mb-5">
            <h2 class="text-xl font-bold text-white">
                Add Account
            </h2>

            <p class="mt-2 text-sm text-gray-400">
                Enter the login details of another CampusFind account.
            </p>
        </div>

        <form @submit.prevent="addAccount()">

            {{-- Email --}}
            <div class="mb-4">
                <label class="mb-2 block text-sm font-medium text-gray-300">
                    Email Address
                </label>

                <input
                    type="email"
                    x-model="addAccountEmail"
                    required
                    autocomplete="off"
                    placeholder="Enter account email"
                    class="w-full rounded-xl border border-gray-700
                           bg-gray-900 px-4 py-3 text-sm text-white
                           placeholder-gray-500 focus:border-emerald-500
                           focus:outline-none"
                >
            </div>

            {{-- Password --}}
            <div class="mb-4">
                <label class="mb-2 block text-sm font-medium text-gray-300">
                    Password
                </label>

                <input
                    type="password"
                    x-model="addAccountPassword"
                    required
                    autocomplete="new-password"
                    placeholder="Enter account password"
                    class="w-full rounded-xl border border-gray-700
                           bg-gray-900 px-4 py-3 text-sm text-white
                           placeholder-gray-500 focus:border-emerald-500
                           focus:outline-none"
                >
            </div>

            {{-- Error Message --}}
            <div
                x-show="addAccountError"
                x-text="addAccountError"
                class="mb-4 rounded-lg border border-red-500/30
                       bg-red-500/10 p-3 text-sm text-red-400"
            ></div>

            {{-- Buttons --}}
            <div class="mt-6 flex justify-end gap-3">

                <button
                    type="button"
                    @click="addAccountOpen = false"
                    class="rounded-xl border border-gray-700
                           px-4 py-2 text-sm font-semibold text-gray-300
                           hover:bg-gray-800"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    :disabled="addingAccount"
                    class="rounded-xl bg-emerald-600 px-4 py-2
                           text-sm font-semibold text-white
                           hover:bg-emerald-500 disabled:opacity-50"
                >
                    <span x-show="!addingAccount">
                        Add Account
                    </span>

                    <span x-show="addingAccount">
                        Adding...
                    </span>
                </button>

            </div>
        </form>
    </div>
</div>



{{-- Account Switching Password Modal --}}
<div
    x-cloak
    x-show="passwordModalOpen"
    x-transition
    class="fixed inset-0 z-[100] flex items-center justify-center bg-black/70 p-4"
    @keydown.escape.window="passwordModalOpen = false"
>
    <div
        @click.outside="passwordModalOpen = false"
        class="w-full max-w-md rounded-2xl border border-gray-700 bg-gray-950 p-6 shadow-2xl"
    >
        <div class="mb-5">
            <h2 class="text-xl font-bold text-white">
                Switch Account
            </h2>
            <p class="mt-2 text-sm text-gray-400">
                Enter the password for the selected account.
            </p>
        </div>

        <div class="mb-5 flex items-center gap-3 rounded-xl bg-gray-800 p-3">
            <div
                class="flex h-10 w-10 items-center justify-center rounded-full bg-emerald-400 font-bold text-emerald-950"
                x-text="selectedAccount ? selectedAccount.name.charAt(0).toUpperCase() : '?'"
            ></div>

            <div class="min-w-0">
                <p class="truncate text-sm font-semibold text-white"
                    x-text="selectedAccount ? selectedAccount.name : ''">
                </p>
                <p class="truncate text-xs text-gray-400"
                    x-text="selectedAccount ? selectedAccount.email : ''">
                </p>
            </div>
        </div>

        @if ($errors->accountSwitch->has('password'))
            <div class="mb-4 rounded-lg border border-red-500/30 bg-red-500/10 p-3 text-sm text-red-400">
                {{ $errors->accountSwitch->first('password') }}
            </div>
        @endif

        <form method="POST" action="{{ route('account.switch') }}">
            @csrf

            <input
                type="hidden"
                name="target_user_id"
                :value="selectedAccount ? selectedAccount.id : ''"
            >

            <label class="mb-2 block text-sm font-medium text-gray-300">
                Password
            </label>

            <input
                type="password"
                name="password"
                x-model="switchPassword"
                required
                autofocus
                autocomplete="current-password"
                placeholder="Enter account password"
                class="w-full rounded-xl border border-gray-700 bg-gray-900 px-4 py-3 text-sm text-white placeholder-gray-500 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500"
            >

            <div class="mt-6 flex justify-end gap-3">
                <button
                    type="button"
                    @click="passwordModalOpen = false"
                    class="rounded-xl border border-gray-700 px-4 py-2 text-sm font-semibold text-gray-300 hover:bg-gray-800"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-500"
                >
                    Confirm Switch
                </button>
            </div>
        </form>
    </div>
</div>
</div>
</aside>
