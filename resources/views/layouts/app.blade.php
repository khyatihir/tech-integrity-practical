<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >

    <title>
        {{ config('app.name', 'Task Manager') }}
    </title>

    <link rel="icon" href="{{ asset('logo.png') }}" type="image/png">
    <link rel="shortcut icon" href="{{ asset('logo.png') }}" type="image/png">

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-gray-100">

    @include('layouts.navigation')

    <header class="bg-white shadow">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                @unless(request()->routeIs('dashboard'))
                    <button
                        type="button"
                        id="back-button"
                        onclick="history.back()"
                        class="hidden inline-flex items-center rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50"
                    >
                        ← Back
                    </button>
                @endunless

                <div class="min-w-0">
                    @isset($header)
                        {{ $header }}
                    @endisset

                    @hasSection('header')
                        @yield('header')
                    @endif
                </div>
            </div>
        </div>
    </header>

    <main class="container mx-auto py-10">
        @if(session('success'))
            <div class="bg-green-200 p-3 rounded mb-5">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-200 p-3 rounded mb-5">
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @isset($slot)
            {{ $slot }}
        @endisset

        @hasSection('content')
            @yield('content')
        @endif
    </main>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.history.length > 1) {
                var backButton = document.getElementById('back-button');
                if (backButton) {
                    backButton.classList.remove('hidden');
                }
            }
        });
    </script>
</body>
</html>