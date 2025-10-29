<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'TEJAS') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

    <script>
        // Tailwind configuration to prefix classes, reducing conflict probability.
        // We'll use 'tw-' as a prefix for Tailwind classes.
        tailwind.config = {
            prefix: 'tw-', 
        }
    </script>
    <script src="https://cdn.tailwindcss.com"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    {{-- Dark Mode Setup --}}
    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark')
        } else {
            document.documentElement.classList.remove('dark')
        }
    </script>

    <style>
        /* Smooth transitions for a modern feel */
        .transition-colors-shadow {
            transition: color 0.3s ease, background-color 0.3s ease, box-shadow 0.3s ease;
        }
        
        /* Apply smooth scrolling */
        html {
            scroll-behavior: smooth;
        }

        /* Note: Since we are using a prefix 'tw-' for Tailwind, 
           you must use classes like 'tw-flex', 'tw-p-4', 'tw-bg-gray-100' etc., 
           in your code for Tailwind utilities. */
    </style>
</head>

<body class="font-sans antialiased h-full tw-bg-gray-100 dark:tw-bg-gray-900 tw-text-gray-900 dark:tw-text-gray-100">
    <div class="tw-min-h-screen tw-flex tw-flex-col"> 

        {{-- Navigation --}}
        @include('layouts.navigation')

        @isset($header)
            {{-- Using Tailwind classes with 'tw-' prefix --}}
            <header class="tw-bg-white dark:tw-bg-gray-800 tw-shadow-md transition-colors-shadow tw-border-b tw-border-gray-200 dark:tw-border-gray-700">
                <div class="tw-max-w-7xl tw-mx-auto tw-py-6 tw-px-4 sm:tw-px-6 lg:tw-px-8">
                    <h1 class="tw-text-3xl tw-font-extrabold tw-text-gray-900 dark:tw-text-white tw-leading-tight">
                        {{ $header }}
                    </h1>
                </div>
            </header>
        @endisset

        {{-- tw-flex-grow ensures this main content takes all available vertical space --}}
        <main class="tw-flex-grow tw-max-w-7xl tw-mx-auto tw-w-full tw-px-4 sm:tw-px-6 lg:tw-px-8 tw-py-8"> 
            
            {{-- Flash Messages/Notifications Slot (Using a mix of Tailwind and potential Bootstrap classes) --}}
            @if (session('status'))
                {{-- Example of using only Tailwind prefixed classes --}}
                <div class="tw-bg-green-100 dark:tw-bg-green-900/50 tw-border-l-4 tw-border-green-500 tw-text-green-700 dark:tw-text-green-300 tw-p-4 tw-mb-4 tw-rounded-lg tw-shadow-md" role="alert">
                    <p class="tw-font-bold">Success!</p>
                    <p>{{ session('status') }}</p>
                </div>
            @endif

            {{ $slot ?? '' }}

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Extra scripts for specific pages --}}
    @yield('scripts')
</body>
</html>