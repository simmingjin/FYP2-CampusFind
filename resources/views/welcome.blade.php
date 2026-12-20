<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CampusFind | Lost & Found Campus System</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('logo.svg') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen overflow-x-hidden bg-green-50 text-gray-800 antialiased">

    <!-- Navbar -->
    <nav class="sticky top-0 z-50 bg-green-800 shadow-lg">
        <div class="mx-auto flex w-full max-w-7xl flex-col items-center justify-between gap-4 px-4 py-3 sm:flex-row sm:px-6 sm:py-4">

            <!-- Logo -->
            <a href="{{ url('/') }}" class="flex items-center gap-3 text-white">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-green-500">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M12 21s7-5.5 7-12a7 7 0 10-14 0c0 6.5 7 12 7 12z"/>
                        <circle cx="12" cy="9" r="2.5" stroke-width="2"/>
                    </svg>
                </div>

                <span class="text-xl font-bold tracking-wide sm:text-2xl">
                    CampusFind
                </span>
            </a>

            <!-- Login / Register -->
            <div class="flex w-full items-center justify-center gap-3 sm:w-auto">
                <a href="{{ route('login') }}"
                   class="rounded-xl border border-green-400 px-5 py-2.5 text-sm text-white transition hover:bg-green-700 sm:text-base">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="rounded-xl bg-green-500 px-5 py-2.5 text-sm font-semibold text-white shadow-md transition hover:bg-green-400 sm:text-base">
                    Register
                </a>
            </div>

        </div>
    </nav>


    <!-- User Manual Notice -->
<div class="bg-green-50 border-b border-green-100">
    <div class="max-w-7xl mx-auto px-6 py-3
                flex flex-wrap items-center justify-center gap-2 text-center">

        <span class="text-green-800 text-sm">
            <strong>New to CampusFind?</strong>
            Check out our User Manual for step-by-step instructions.
        </span>

        <a href="{{ asset('manuals/CampusFind_User_Manual.pdf') }}"
           target="_blank"
           rel="noopener noreferrer"
           class="text-green-700 font-semibold text-sm hover:underline">
            View User Manual →
        </a>

    </div>
</div>


    <!-- Hero Section -->
    <section class="relative overflow-hidden">

        <div class="mx-auto w-full max-w-7xl px-4 pb-12 pt-12 sm:px-6 sm:pb-16 sm:pt-20 lg:pb-20 lg:pt-20 xl:pb-24 xl:pt-24">

            <!-- Main Grid -->
            <div class="grid min-w-0 grid-cols-1 items-center gap-10 lg:grid-cols-2 lg:gap-12">

                <!-- Hero Text -->
                <div class="min-w-0">

                    <span class="mb-6 inline-flex max-w-full items-center gap-2 rounded-full bg-green-100 px-3 py-2 text-xs font-semibold text-green-800 sm:px-4 sm:text-sm">
                        <span class="h-2 w-2 shrink-0 rounded-full bg-green-500"></span>
                        Campus Lost & Found Platform
                    </span>

                    <h1 class="break-words text-4xl font-extrabold leading-tight text-green-900 sm:text-5xl lg:text-[3.25rem] xl:text-6xl">

                        Find What You've Lost.

                        <span class="text-green-600">
                            Return What You've Found.
                        </span>

                    </h1>

                    <p class="mt-6 max-w-xl text-base leading-relaxed text-gray-600 sm:text-lg">
                        A smarter and easier way to report, search and claim
                        lost and found items within your campus community.
                    </p>

                    <!-- Action Buttons -->
                    <div class="mt-8 flex flex-col gap-3 sm:mt-9 sm:flex-row sm:flex-wrap lg:flex-nowrap">

                        <a href="{{ route('login') }}"
                           class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-green-700 px-5 py-3.5 font-semibold text-white shadow-lg transition hover:-translate-y-1 hover:bg-green-800 sm:w-auto lg:min-w-[185px] xl:min-w-[210px]">

                            Get Started

                            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M13 7l5 5m0 0l-5 5m5-5H4"/>
                            </svg>

                        </a>

                        <a href="{{ route('register') }}"
                           class="inline-flex w-full items-center justify-center rounded-xl border border-green-200 bg-white px-5 py-3.5 font-semibold text-green-800 transition hover:bg-green-100 sm:w-auto lg:min-w-[185px] xl:min-w-[210px]">

                            Create Account

                        </a>

                    </div>

                    <!-- Features List -->
                    <div class="mt-8 flex flex-col gap-3 text-sm text-gray-500 sm:flex-row sm:flex-wrap sm:gap-x-6">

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
                <div class="relative min-w-0 w-full">

                    <!-- Background Decorations -->
                    <div class="absolute -right-8 -top-8 h-40 w-40 rounded-full bg-green-200 opacity-70 blur-3xl"></div>

                    <div class="absolute -bottom-8 -left-8 h-40 w-40 rounded-full bg-emerald-200 opacity-70 blur-3xl"></div>

                    <!-- Preview Card -->
                    <div class="relative w-full rounded-3xl border border-green-100 bg-white p-4 shadow-xl sm:p-7 lg:p-6 xl:p-8">

                        <!-- Card Header -->
                        <div class="mb-6 flex items-center justify-between gap-3 sm:mb-8">

                            <div class="min-w-0">
                                <p class="text-sm text-gray-500">
                                    Welcome to
                                </p>

                                <h2 class="text-xl font-bold text-green-900 sm:text-2xl">
                                    CampusFind
                                </h2>
                            </div>

                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-green-100 text-green-700">

                                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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

                            <!-- Lost Backpack -->
                            <div class="flex min-w-0 items-center gap-3 rounded-2xl border border-green-100 bg-green-50 p-3 sm:gap-4 sm:p-4">

                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-green-100 text-2xl sm:h-14 sm:w-14">
                                    🎒
                                </div>

                                <div class="min-w-0 flex-1">
                                    <h3 class="break-words font-bold text-gray-800">
                                        Lost Backpack
                                    </h3>

                                    <p class="break-words text-xs text-gray-500 sm:text-sm">
                                        Reported near Library
                                    </p>
                                </div>

                                <span class="shrink-0 rounded-full bg-red-100 px-2 py-1 text-xs font-semibold text-red-600 sm:px-3 sm:py-1.5">
                                    Lost
                                </span>

                            </div>

                            <!-- Found Phone -->
                            <div class="flex min-w-0 items-center gap-3 rounded-2xl border border-green-100 bg-green-50 p-3 sm:gap-4 sm:p-4">

                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-green-100 text-2xl sm:h-14 sm:w-14">
                                    📱
                                </div>

                                <div class="min-w-0 flex-1">
                                    <h3 class="break-words font-bold text-gray-800">
                                        Found Phone
                                    </h3>

                                    <p class="break-words text-xs text-gray-500 sm:text-sm">
                                        Found near Main Building
                                    </p>
                                </div>

                                <span class="shrink-0 rounded-full bg-green-100 px-2 py-1 text-xs font-semibold text-green-700 sm:px-3 sm:py-1.5">
                                    Found
                                </span>

                            </div>

                            <!-- Smart Discovery -->
                            <div class="mt-5 rounded-2xl bg-green-800 p-4 text-white sm:p-5">

                                <div class="flex items-center gap-3">

                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-green-600 text-xl">
                                        ✨
                                    </div>

                                    <div class="min-w-0">
                                        <h3 class="font-bold">
                                            Smarter Item Discovery
                                        </h3>

                                        <p class="mt-1 text-sm text-green-100">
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
    <section class="mx-auto w-full max-w-7xl px-4 pb-14 sm:px-6 sm:pb-20">

        <div class="mb-10 text-center">

            <span class="text-sm font-semibold uppercase tracking-wider text-green-700">
                CampusFind Overview
            </span>

            <h2 class="mt-2 text-2xl font-bold text-green-900 sm:text-3xl">
                Our Campus Community
            </h2>

            <p class="mt-3 text-sm text-gray-500 sm:text-base">
                A quick overview of reported lost and found items.
            </p>

        </div>

        <!-- Statistics Cards -->
        <div class="mx-auto grid max-w-4xl grid-cols-1 items-stretch gap-5 sm:grid-cols-2 sm:gap-6">

            <!-- Lost Items -->
            <div class="flex h-full flex-col justify-between rounded-2xl border border-green-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg sm:p-8">

                <div class="flex items-center justify-between gap-3">

                    <div class="min-w-0">
                        <p class="font-medium text-gray-500">
                            Total Lost Items
                        </p>

                        <h3 class="mt-3 text-4xl font-extrabold text-green-800 sm:text-5xl">
                            {{ $lostCount }}
                        </h3>
                    </div>

                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-red-50 text-2xl sm:h-16 sm:w-16 sm:text-3xl">
                        🔍
                    </div>

                </div>

                <p class="mt-5 text-sm text-gray-500">
                    Items reported missing on campus.
                </p>

            </div>

            <!-- Found Items -->
            <div class="flex h-full flex-col justify-between rounded-2xl border border-green-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg sm:p-8">

                <div class="flex items-center justify-between gap-3">

                    <div class="min-w-0">
                        <p class="font-medium text-gray-500">
                            Total Found Items
                        </p>

                        <h3 class="mt-3 text-4xl font-extrabold text-green-800 sm:text-5xl">
                            {{ $foundCount }}
                        </h3>
                    </div>

                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-green-100 text-2xl sm:h-16 sm:w-16 sm:text-3xl">
                        🎁
                    </div>

                </div>

                <p class="mt-5 text-sm text-gray-500">
                    Items reported found by campus members.
                </p>

            </div>

        </div>

    </section>


    <!-- Features Section -->
    <section class="bg-white py-14 sm:py-20">

        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6">

            <div class="mb-10 text-center sm:mb-14">

                <span class="text-sm font-semibold uppercase tracking-wider text-green-700">
                    What We Offer
                </span>

                <h2 class="mt-2 text-2xl font-bold text-green-900 sm:text-3xl">
                    Designed to Make Finding Easier
                </h2>

                <p class="mx-auto mt-4 max-w-2xl text-sm text-gray-500 sm:text-base">
                    CampusFind provides useful tools to help students
                    manage lost and found items more efficiently.
                </p>

            </div>

            <!-- Feature Cards -->
            <div class="grid grid-cols-1 items-stretch gap-5 md:grid-cols-3 md:gap-7">

                <!-- Feature 1 -->
                <div class="flex h-full flex-col rounded-2xl border border-green-100 bg-green-50 p-6 transition hover:-translate-y-1 hover:shadow-lg sm:p-8">

                    <div class="mb-6 flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-green-700 text-white">

                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7" stroke-width="2"/>
                            <path stroke-linecap="round" stroke-width="2" d="M20 20l-4-4"/>
                        </svg>

                    </div>

                    <h3 class="mb-3 text-xl font-bold text-green-900">
                        Smart Image Matching
                    </h3>

                    <p class="flex-1 leading-relaxed text-gray-600">
                        AI-powered image matching helps identify similar
                        lost and found items more efficiently.
                    </p>

                </div>

                <!-- Feature 2 -->
                <div class="flex h-full flex-col rounded-2xl border border-green-100 bg-green-50 p-6 transition hover:-translate-y-1 hover:shadow-lg sm:p-8">

                    <div class="mb-6 flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-green-700 text-white">

                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M9 12l2 2 4-4m5-1a8 8 0 11-16 0 8 8 0 0116 0z"/>
                        </svg>

                    </div>

                    <h3 class="mb-3 text-xl font-bold text-green-900">
                        Secure Claim Verification
                    </h3>

                    <p class="flex-1 leading-relaxed text-gray-600">
                        An administrative verification process helps
                        ensure that items are returned to their rightful owners.
                    </p>

                </div>

                <!-- Feature 3 -->
                <div class="flex h-full flex-col rounded-2xl border border-green-100 bg-green-50 p-6 transition hover:-translate-y-1 hover:shadow-lg sm:p-8">

                    <div class="mb-6 flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-green-700 text-white">

                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M12 21s7-5.5 7-12a7 7 0 10-14 0c0 6.5 7 12 7 12z"/>
                            <circle cx="12" cy="9" r="2.5"/>
                        </svg>

                    </div>

                    <h3 class="mb-3 text-xl font-bold text-green-900">
                        Campus Location Tracking
                    </h3>

                    <p class="flex-1 leading-relaxed text-gray-600">
                        View reported lost and found item locations
                        through the campus map.
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- Call To Action -->
    <section class="bg-green-800 py-12 sm:py-16">

        <div class="mx-auto w-full max-w-5xl px-4 text-center sm:px-6">

            <h2 class="text-2xl font-bold text-white sm:text-4xl">
                Ready to Find Your Lost Item?
            </h2>

            <p class="mt-4 text-base text-green-100 sm:text-lg">
                Join CampusFind and make lost and found easier for everyone.
            </p>

            <a href="{{ route('register') }}"
               class="mt-8 inline-block w-full rounded-xl bg-green-500 px-8 py-3.5 font-bold text-white shadow-lg transition hover:bg-green-400 sm:w-auto">

                Join CampusFind

            </a>

        </div>

    </section>


    <!-- User Manual Section -->
<section class="py-12 px-6 bg-green-50">
             <div class="max-w-4xl mx-auto text-center">

        <div class="mb-4">
            <span class="text-4xl">📖</span>
        </div>

        <h2 class="text-2xl font-bold text-green-900 mb-3">
            Need Help Using CampusFind?
        </h2>

        <p class="text-gray-600 mb-6">
            Follow our user manual to learn how to report lost and found
            items, submit claims and verify item collection.
        </p>

        <a href="{{ asset('manuals/CampusFind_User_Manual.pdf') }}"
           target="_blank"
           rel="noopener noreferrer"
           class="inline-flex items-center gap-2 px-7 py-3
                  bg-green-700 text-white font-semibold rounded-lg
                  hover:bg-green-800 transition">

            <span>View User Manual</span>
            <span>↗</span>

        </a>

    </div>
</section>


    <!-- Footer -->
    <footer class="bg-gray-950 py-8 text-gray-300">

        <div class="mx-auto flex w-full max-w-7xl flex-col items-center justify-between gap-4 px-4 text-center sm:flex-row sm:px-6 sm:text-left">

            <div>
                <h3 class="text-xl font-bold text-white">
                    CampusFind
                </h3>

                <p class="mt-1 text-sm text-gray-400">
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
