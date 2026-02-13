<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Support Tickets') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>

<body class="min-h-screen bg-white text-gray-900">

    <!-- Header -->
    <header class="sticky top-0 z-40 border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gray-200 text-gray-800 shadow-sm">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <span class="text-lg font-semibold tracking-tight">
                    Support Tickets
                </span>
            </div>

            @if (Route::has('login'))
                <nav class="flex items-center gap-3">
                    @auth
                        <a href="{{ url('/dashboard') }}">
                            <x-secondary-button>
                                Dashboard
                            </x-secondary-button>
                        </a>
                    @else
                        <a href="{{ route('login') }}">
                            <x-secondary-button>
                                Log in
                            </x-secondary-button>
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}">
                                <x-primary-button>
                                    Register
                                </x-primary-button>
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif
        </div>
    </header>

    <!-- Main -->
    <main class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid items-center gap-12 lg:grid-cols-2">

            <!-- Left Section -->
            <section>
                <h1 class="text-5xl font-bold tracking-tight mt-6 mb-6">
                    Get help quickly with a support ticket.
                </h1>

                <p class="mt-6 max-w-xl text-base text-gray-600">
                    Create a ticket in seconds and track its status as our team works on it.
                    If you already have an account, you can jump straight in.
                </p>

                <div class="mt-8 flex flex-col gap-4 sm:flex-row sm:items-center">
                    @auth
                        <a href="{{ route('tickets.create') }}">
                            <x-primary-button>
                                Create Ticket
                            </x-primary-button>
                        </a>

                        <a href="{{ route('tickets.index') }}">
                            <x-secondary-button>
                                View My Tickets
                            </x-secondary-button>
                        </a>
                    @else
                        <x-primary-button
                            x-data
                            x-on:click="$dispatch('open-modal', 'register-required')">
                            Create Ticket
                        </x-primary-button>

                        <div class="text-sm text-gray-600">
                            Or
                            <a class="font-semibold text-blue-600 hover:underline" href="{{ route('login') }}">
                                log in
                            </a>
                            if you already have an account.
                        </div>
                    @endauth
                </div>

                <!-- Features -->
                <div class="mt-10 grid gap-4 sm:grid-cols-3">
                    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                        <p class="font-semibold">Fast Response</p>
                        <p class="mt-1 text-sm text-gray-600">
                            Quick replies from our support team.
                        </p>
                    </div>

                    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                        <p class="font-semibold">Secure</p>
                        <p class="mt-1 text-sm text-gray-600">
                            Your data stays private and protected.
                        </p>
                    </div>

                    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                        <p class="font-semibold">Track Progress</p>
                        <p class="mt-1 text-sm text-gray-600">
                            Monitor your ticket status anytime.
                        </p>
                    </div>
                </div>
            </section>


        </div>
    </main>

    <!-- Jetstream Modal -->
    <x-modal name="register-required" :show="false" maxWidth="md">
        <div class="p-6">
            <h3 class="text-lg font-semibold text-gray-900">
                Sign in required
            </h3>
            <p class="mt-2 text-sm text-gray-600">
                To create a support ticket, you’ll need to register or log in first.
            </p>

            <div class="mt-6 flex flex-col gap-3">
                @if (Route::has('register'))
                    <a href="{{ route('register') }}">
                        <x-primary-button class="w-full justify-center">
                            Register
                        </x-primary-button>
                    </a>
                @endif

                @if (Route::has('login'))
                    <a href="{{ route('login') }}">
                        <x-secondary-button class="w-full justify-center">
                            Log in
                        </x-secondary-button>
                    </a>
                @endif

                <button
                    type="button"
                    x-on:click="$dispatch('close-modal', 'register-required')"
                    class="text-sm text-gray-500 hover:text-gray-900">
                    Cancel
                </button>
            </div>
        </div>
    </x-modal>

    <!-- Footer -->
    <footer class="border-t border-gray-200 py-6 text-center text-sm text-gray-500">
        © {{ date('Y') }} {{ config('app.name', 'Support Tickets') }}. All rights reserved.
    </footer>

</body>
</html>
