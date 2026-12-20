
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Student Management System')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex flex-col bg-slate-50 font-sans text-slate-800 antialiased">

    {{-- Header --}}
    <header class="bg-white border-b border-slate-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                <div>
                    <h1 class="text-2xl md:text-3xl font-bold tracking-tight text-slate-900">
                        Student Management System
                    </h1>

                    <p class="mt-1 text-sm text-slate-500">
                        Manage students and courses in one place
                    </p>
                </div>

                <div class="hidden sm:block">
                    <span class="inline-flex items-center gap-2 rounded-full bg-blue-50 px-4 py-2 text-xs font-semibold text-blue-700">
                        <span class="w-2 h-2 rounded-full bg-green-500"></span>
                        Management Portal
                    </span>
                </div>

            </div>

        </div>
    </header>

    {{-- Navigation --}}
    @include('partials.navbar')

    {{-- Main Content --}}
    <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        @include('partials.messages')

        @yield('content')

    </main>

    {{-- Footer --}}
    <footer class="mt-auto border-t border-slate-200 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 text-center">

            <p class="text-sm text-slate-500">
                &copy; {{ date('Y') }} Student Management System.
                All rights reserved.
            </p>

            <p class="mt-1 text-xs text-slate-400">
                Built with Laravel and Tailwind CSS
            </p>

        </div>
    </footer>

</body>
</html>
