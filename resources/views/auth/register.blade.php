
<x-guest-layout>
    @section('title', 'Register')
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo.svg') }}">


    <div class="bg-white rounded-3xl shadow-xl border border-green-100 p-8 sm:p-10">

        <!-- Header -->
        <div class="text-center mb-7">

            <div class="w-16 h-16 bg-green-100 text-green-700 rounded-2xl flex items-center justify-center mx-auto mb-5">

                <svg class="w-9 h-9" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m16-10a4 4 0 100-8m4 18v-2a4 4 0 00-3-3.87M9 11a4 4 0 100-8 4 4 0 000 8z"/>
                </svg>

            </div>

            <h1 class="text-3xl font-extrabold text-green-900">
                Create Account
            </h1>

            <p class="text-gray-500 mt-2">
                Join the CampusFind community
            </p>

        </div>


        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="mb-5 bg-red-50 border border-red-200 text-red-700 rounded-xl p-4">

                <p class="font-semibold text-sm mb-2">
                    Please check the following:
                </p>

                <ul class="list-disc list-inside text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif


        <!-- Register Form -->
        <form method="POST" action="{{ route('register') }}">

            @csrf

            <!-- Full Name -->
            <div class="mb-4">

                <label for="name"
                       class="block text-sm font-semibold text-gray-700 mb-2">
                    Full Name
                </label>

                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Enter your full name"
                    autocomplete="name"
                    required
                    autofocus
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-gray-800 placeholder-gray-400 focus:border-green-600 focus:ring-2 focus:ring-green-100 outline-none transition">

            </div>


            <!-- Email -->
            <div class="mb-4">

                <label for="email"
                       class="block text-sm font-semibold text-gray-700 mb-2">
                    Student Email
                </label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Enter your student email"
                    autocomplete="email"
                    required
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-gray-800 placeholder-gray-400 focus:border-green-600 focus:ring-2 focus:ring-green-100 outline-none transition">

            </div>


            <!-- Password -->
            <div class="mb-4">

                <label for="password"
                       class="block text-sm font-semibold text-gray-700 mb-2">
                    Password
                </label>

                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="Create a password"
                    autocomplete="new-password"
                    required
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-gray-800 placeholder-gray-400 focus:border-green-600 focus:ring-2 focus:ring-green-100 outline-none transition">

            </div>


            <!-- Confirm Password -->
            <div class="mb-6">

                <label for="password_confirmation"
                       class="block text-sm font-semibold text-gray-700 mb-2">
                    Confirm Password
                </label>

                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    placeholder="Confirm your password"
                    autocomplete="new-password"
                    required
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-gray-800 placeholder-gray-400 focus:border-green-600 focus:ring-2 focus:ring-green-100 outline-none transition">

            </div>


            <!-- Register Button -->
            <button
                type="submit"
                class="w-full bg-green-700 text-white font-bold py-3.5 rounded-xl shadow-md hover:bg-green-800 hover:-translate-y-0.5 transition duration-200">

                Create My Account

            </button>

        </form>


        <!-- Login Link -->
        <div class="text-center mt-7 pt-6 border-t border-gray-100">

            <p class="text-sm text-gray-500">
                Already have an account?

                <a href="{{ route('login') }}"
                   class="font-bold text-green-700 hover:text-green-900 transition">
                    Login Here
                </a>
            </p>

        </div>

    </div>

</x-guest-layout>
