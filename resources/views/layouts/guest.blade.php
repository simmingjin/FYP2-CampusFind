
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Welcome') | CampusFind</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('logo.svg') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">

    <div class="min-h-screen bg-gradient-to-br from-green-50 via-emerald-50 to-green-100 flex flex-col">

        <!-- Navbar -->
        <nav class="bg-green-800 shadow-md">
            <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

                <a href="{{ url('/') }}" class="flex items-center gap-3">

                    <div class="w-10 h-10 bg-green-500 rounded-xl flex items-center justify-center text-white">

                        <svg class="w-6 h-6" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M12 21s7-5.5 7-12a7 7 0 10-14 0c0 6.5 7 12 7 12z"/>
                            <circle cx="12" cy="9" r="2.5"/>
                        </svg>

                    </div>

                    <span class="text-2xl font-bold text-white">
                        CampusFind
                    </span>

                </a>

                <a href="{{ url('/') }}"
                   class="text-green-100 hover:text-white transition text-sm font-medium">
                    ← Back to Home
                </a>

            </div>
        </nav>


        <!-- Authentication Content -->
        <main class="flex-1 flex items-center justify-center px-5 py-12">

            <div class="w-full max-w-md">

                {{ $slot }}

                <p class="text-center text-sm text-gray-500 mt-8">
                    © {{ date('Y') }} CampusFind. All rights reserved.
                </p>

            </div>

        </main>

    </div>

</body>
</html>
