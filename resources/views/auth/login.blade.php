
<x-guest-layout>
    @section('title', 'Login')
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo.svg') }}">
    

    <div class="bg-white rounded-3xl shadow-xl border border-green-100 p-8 sm:p-10">
        

        <!-- Header -->
        <div class="text-center mb-8">

            <div class="w-16 h-16 bg-green-100 text-green-700 rounded-2xl flex items-center justify-center mx-auto mb-5">

                <svg class="w-9 h-9" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M12 21s7-5.5 7-12a7 7 0 10-14 0c0 6.5 7 12 7 12z"/>
                    <circle cx="12" cy="9" r="2.5"/>
                </svg>

            </div>

            <h1 class="text-3xl font-extrabold text-green-900">
                Welcome Back
            </h1>

            <p class="text-gray-500 mt-2">
                Login to your CampusFind account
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


        <!-- Login Form -->
        <form method="POST" action="{{ route('login') }}">

            @csrf

            <!-- Email -->
            <div class="mb-5">

                <label for="email"
                       class="block text-sm font-semibold text-gray-700 mb-2">
                    Email Address
                </label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Enter your email address"
                    autocomplete="username"
                    required
                    autofocus
                    class="w-full rounded-xl border border-gray-300 px-4 py-3.5 text-gray-800 placeholder-gray-400 focus:border-green-600 focus:ring-2 focus:ring-green-100 outline-none transition">

            </div>


            <!-- Password -->
            <div class="mb-5">

                <label for="password"
                       class="block text-sm font-semibold text-gray-700 mb-2">
                    Password
                </label>

                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                    class="w-full rounded-xl border border-gray-300 px-4 py-3.5 text-gray-800 placeholder-gray-400 focus:border-green-600 focus:ring-2 focus:ring-green-100 outline-none transition">

            </div>


            <!-- Remember Me and Forgot Password -->
            <div class="flex flex-wrap items-center justify-between gap-3 mb-7">

                <label for="remember_me" class="flex items-center gap-2 text-sm text-gray-600">

                    <input
                        id="remember_me"
                        type="checkbox"
                        name="remember"
                        class="rounded border-gray-300 text-green-600 focus:ring-green-500">

                    Remember me

                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                       class="text-sm font-semibold text-green-700 hover:text-green-900 transition">
                        Forgot Password?
                    </a>
                @endif

            </div>


            <!-- Login Button -->
            <button
                type="submit"
                class="w-full bg-green-700 text-white font-bold py-3.5 rounded-xl shadow-md hover:bg-green-800 hover:-translate-y-0.5 transition duration-200">

                Login to CampusFind

            </button>

        </form>


        <!-- Register Link -->
        <div class="text-center mt-7 pt-6 border-t border-gray-100">

            <p class="text-sm text-gray-500">
                Don't have an account?

                <a href="{{ route('register') }}"
                   class="font-bold text-green-700 hover:text-green-900 transition">
                    Create Account
                </a>
            </p>

        </div>

    </div>

</x-guest-layout>
