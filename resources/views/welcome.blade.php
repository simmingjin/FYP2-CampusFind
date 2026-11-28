
<!DOCTYPE html>
<html lang="en">
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo.svg') }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CampusFind | Lost & Found Campus System</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-green-50 text-gray-800 antialiased">

    <!-- Navbar -->
    <nav class="sticky top-0 z-50 bg-green-800 shadow-lg">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

            <a href="{{ url('/') }}"
               class="flex items-center gap-3 text-white">

                <div class="w-10 h-10 rounded-xl bg-green-500 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M12 21s7-5.5 7-12a7 7 0 10-14 0c0 6.5 7 12 7 12z"/>
                        <circle cx="12" cy="9" r="2.5" stroke-width="2"/>
                    </svg>
                </div>

                <span class="text-2xl font-bold tracking-wide">
                    CampusFind
                </span>
            </a>

            <div class="flex items-center gap-3">
                
                <a href="{{ route('login') }}"
                   class="text-white px-5 py-2.5 rounded-xl border border-green-400 hover:bg-green-700 transition">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="bg-green-500 text-white px-5 py-2.5 rounded-xl font-semibold hover:bg-green-400 transition shadow-md">
                    Register
                </a>

            </div>
        </div>
    </nav>


    <!-- Hero Section -->
    <section class="relative overflow-hidden">

        <div class="max-w-7xl mx-auto px-6 pt-20 pb-16 lg:pt-28 lg:pb-24">

            <div class="grid lg:grid-cols-2 gap-14 items-center">

                <!-- Hero Text -->
                <div>

                    <span class="inline-flex items-center gap-2 bg-green-100 text-green-800 px-4 py-2 rounded-full text-sm font-semibold mb-6">
                        <span class="w-2 h-2 rounded-full bg-green-500"></span>
                        Campus Lost & Found Platform
                    </span>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-green-900 leading-tight">
                        Find What You've Lost.
                        <span class="text-green-600">
                            Return What You've Found.
                        </span>
                    </h1>

                    <p class="mt-6 text-lg text-gray-600 leading-relaxed max-w-xl">
                        A smarter and easier way to report, search and claim
                        lost and found items within your campus community.
                    </p>

                    <div class="mt-9 flex flex-wrap gap-4">

                        <a href="{{ route('login') }}"
                           class="inline-flex items-center gap-2 bg-green-700 text-white px-7 py-3.5 rounded-xl font-semibold shadow-lg hover:bg-green-800 hover:-translate-y-1 transition">

                            Get Started

                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M13 7l5 5m0 0l-5 5m5-5H4"/>
                            </svg>
                        </a>

                        <a href="{{ route('register') }}"
                           class="inline-flex items-center bg-white text-green-800 border border-green-200 px-7 py-3.5 rounded-xl font-semibold hover:bg-green-100 transition">
                            Create Account
                        </a>

                    </div>

                    <div class="mt-8 flex flex-wrap gap-x-6 gap-y-3 text-sm text-gray-500">

                        <span class="flex items-center gap-2">
                            <span class="text-green-600">✓</span>
                            Easy Item Reporting
                        </span>

                        <span class="flex items-center gap-2">
                            <span class="text-green-600">✓</span>
                            Smart Image Matching
                        </span>

                        <span class="flex items-center gap-2">
                            <span class="text-green-600">✓</span>
                            Secure Claim Verification
                        </span>

                    </div>

                </div>


                <!-- Hero Illustration -->
                <div class="relative">

                    <div class="absolute -top-8 -right-8 w-40 h-40 bg-green-200 rounded-full blur-3xl opacity-70"></div>

                    <div class="absolute -bottom-8 -left-8 w-40 h-40 bg-emerald-200 rounded-full blur-3xl opacity-70"></div>

                    <div class="relative bg-white border border-green-100 rounded-3xl shadow-xl p-7 sm:p-10">

                        <div class="flex justify-between items-center mb-8">

                            <div>
                                <p class="text-sm text-gray-500">Welcome to</p>
                                <h2 class="text-2xl font-bold text-green-900">
                                    CampusFind
                                </h2>
                            </div>

                            <div class="w-12 h-12 bg-green-100 rounded-2xl flex items-center justify-center text-green-700">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M12 21s7-5.5 7-12a7 7 0 10-14 0c0 6.5 7 12 7 12z"/>
                                    <circle cx="12" cy="9" r="2.5"/>
                                </svg>
                            </div>

                        </div>


                        <!-- Example Item Cards -->
                        <div class="space-y-4">

                            <div class="flex items-center gap-4 bg-green-50 border border-green-100 rounded-2xl p-4">

                                <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center text-2xl">
                                    🎒
                                </div>

                                <div class="flex-1">
                                    <h3 class="font-bold text-gray-800">
                                        Lost Backpack
                                    </h3>
                                    <p class="text-sm text-gray-500">
                                        Reported near Library
                                    </p>
                                </div>

                                <span class="text-xs font-semibold text-red-600 bg-red-100 px-3 py-1.5 rounded-full">
                                    Lost
                                </span>

                            </div>


                            <div class="flex items-center gap-4 bg-green-50 border border-green-100 rounded-2xl p-4">

                                <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center text-2xl">
                                    📱
                                </div>

                                <div class="flex-1">
                                    <h3 class="font-bold text-gray-800">
                                        Found Phone
                                    </h3>
                                    <p class="text-sm text-gray-500">
                                        Found near Main Building
                                    </p>
                                </div>

                                <span class="text-xs font-semibold text-green-700 bg-green-100 px-3 py-1.5 rounded-full">
                                    Found
                                </span>

                            </div>


                            <div class="bg-green-800 rounded-2xl p-5 text-white mt-5">

                                <div class="flex items-center gap-3">

                                    <div class="w-11 h-11 rounded-xl bg-green-600 flex items-center justify-center text-xl">
                                        ✨
                                    </div>

                                    <div>
                                        <h3 class="font-bold">
                                            Smarter Item Discovery
                                        </h3>

                                        <p class="text-sm text-green-100 mt-1">
                                            Making lost and found easier on campus.
                                        </p>
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- Statistics Section -->
    <section class="max-w-7xl mx-auto px-6 pb-20">

        <div class="text-center mb-10">

            <span class="text-green-700 font-semibold text-sm uppercase tracking-wider">
                CampusFind Overview
            </span>

            <h2 class="text-3xl font-bold text-green-900 mt-2">
                Our Campus Community
            </h2>

            <p class="text-gray-500 mt-3">
                A quick overview of reported lost and found items.
            </p>

        </div>


        <div class="grid sm:grid-cols-2 gap-6 max-w-4xl mx-auto">

            <!-- Lost Items -->
            <div class="bg-white rounded-2xl border border-green-100 shadow-sm p-8 hover:shadow-lg hover:-translate-y-1 transition">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-gray-500 font-medium">
                            Total Lost Items
                        </p>

                        <h3 class="text-5xl font-extrabold text-green-800 mt-3">
                            {{ $lostCount }}
                        </h3>
                    </div>

                    <div class="w-16 h-16 rounded-2xl bg-red-50 flex items-center justify-center text-3xl">
                        🔍
                    </div>

                </div>

                <p class="text-sm text-gray-500 mt-5">
                    Items reported missing on campus.
                </p>

            </div>


            <!-- Found Items -->
            <div class="bg-white rounded-2xl border border-green-100 shadow-sm p-8 hover:shadow-lg hover:-translate-y-1 transition">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-gray-500 font-medium">
                            Total Found Items
                        </p>

                        <h3 class="text-5xl font-extrabold text-green-800 mt-3">
                            {{ $foundCount }}
                        </h3>
                    </div>

                    <div class="w-16 h-16 rounded-2xl bg-green-100 flex items-center justify-center text-3xl">
                        🎁
                    </div>

                </div>

                <p class="text-sm text-gray-500 mt-5">
                    Items reported found by campus members.
                </p>

            </div>

        </div>

    </section>


    <!-- Features Section -->
    <section class="bg-white py-20">

        <div class="max-w-7xl mx-auto px-6">

            <div class="text-center mb-14">

                <span class="text-green-700 font-semibold text-sm uppercase tracking-wider">
                    What We Offer
                </span>

                <h2 class="text-3xl font-bold text-green-900 mt-2">
                    Designed to Make Finding Easier
                </h2>

                <p class="text-gray-500 mt-4 max-w-2xl mx-auto">
                    CampusFind provides useful tools to help students
                    manage lost and found items more efficiently.
                </p>

            </div>


            <div class="grid md:grid-cols-3 gap-7">

                <!-- Feature 1 -->
                <div class="rounded-2xl border border-green-100 bg-green-50 p-8 hover:shadow-lg hover:-translate-y-1 transition">

                    <div class="w-14 h-14 bg-green-700 text-white rounded-2xl flex items-center justify-center mb-6">

                        <svg class="w-7 h-7" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7" stroke-width="2"/>
                            <path stroke-linecap="round" stroke-width="2"
                                  d="M20 20l-4-4"/>
                        </svg>

                    </div>

                    <h3 class="text-xl font-bold text-green-900 mb-3">
                        Smart Image Matching
                    </h3>

                    <p class="text-gray-600 leading-relaxed">
                        AI-powered image matching helps identify similar
                        lost and found items more efficiently.
                    </p>

                </div>


                <!-- Feature 2 -->
                <div class="rounded-2xl border border-green-100 bg-green-50 p-8 hover:shadow-lg hover:-translate-y-1 transition">

                    <div class="w-14 h-14 bg-green-700 text-white rounded-2xl flex items-center justify-center mb-6">

                        <svg class="w-7 h-7" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M9 12l2 2 4-4m5-1a8 8 0 11-16 0 8 8 0 0116 0z"/>
                        </svg>

                    </div>

                    <h3 class="text-xl font-bold text-green-900 mb-3">
                        Secure Claim Verification
                    </h3>

                    <p class="text-gray-600 leading-relaxed">
                        An administrative verification process helps
                        ensure that items are returned to their rightful owners.
                    </p>

                </div>


                <!-- Feature 3 -->
                <div class="rounded-2xl border border-green-100 bg-green-50 p-8 hover:shadow-lg hover:-translate-y-1 transition">

                    <div class="w-14 h-14 bg-green-700 text-white rounded-2xl flex items-center justify-center mb-6">

                        <svg class="w-7 h-7" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M12 21s7-5.5 7-12a7 7 0 10-14 0c0 6.5 7 12 7 12z"/>
                            <circle cx="12" cy="9" r="2.5"/>
                        </svg>

                    </div>

                    <h3 class="text-xl font-bold text-green-900 mb-3">
                        Campus Location Tracking
                    </h3>

                    <p class="text-gray-600 leading-relaxed">
                        View reported lost and found item locations
                        through the campus map.
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- Call To Action -->
    <section class="bg-green-800 py-16">

        <div class="max-w-5xl mx-auto px-6 text-center">

            <h2 class="text-3xl sm:text-4xl font-bold text-white">
                Ready to Find Your Lost Item?
            </h2>

            <p class="text-green-100 mt-4 text-lg">
                Join CampusFind and make lost and found easier for everyone.
            </p>

            <a href="{{ route('register') }}"
               class="inline-block mt-8 bg-green-500 text-white px-8 py-3.5 rounded-xl font-bold hover:bg-green-400 transition shadow-lg">
                Join CampusFind
            </a>

        </div>

    </section>


    <!-- Footer -->
    <footer class="bg-gray-950 text-gray-300 py-8">

        <div class="max-w-7xl mx-auto px-6 flex flex-col sm:flex-row justify-between items-center gap-4">

            <div>
                <h3 class="text-xl font-bold text-white">
                    CampusFind
                </h3>

                <p class="text-sm text-gray-400 mt-1">
                    Keep Track of Lost & Found Items on Campus.
                </p>
            </div>

            <p class="text-sm text-gray-500">
                © {{ date('Y') }} CampusFind. All rights reserved.
            </p>

        </div>

    </footer>

</body>
</html>
