<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Training Institute')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-gray-50 text-gray-900">
    <nav class="bg-gray-900 text-white">
        <div class="mx-auto max-w-6xl px-4 py-3 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <a href="{{ url('/') }}" class="text-lg font-bold tracking-tight">
                    Training Institute
                </a>

                <div class="flex flex-col gap-2 md:flex-row md:items-center md:gap-4">
                    @auth
                        <a href="{{ route('courses.index') }}"
                           class="rounded px-3 py-2 text-sm hover:bg-gray-700 {{ request()->routeIs('courses.*') ? 'bg-gray-700 font-semibold' : '' }}">
                            Courses
                        </a>
                        <a href="{{ route('students.index') }}"
                           class="rounded px-3 py-2 text-sm hover:bg-gray-700 {{ request()->routeIs('students.*') ? 'bg-gray-700 font-semibold' : '' }}">
                            Students
                        </a>

                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit"
                                    class="rounded px-3 py-2 text-sm hover:bg-gray-700 cursor-pointer">
                                Log Out
                            </button>
                        </form>
                    @endauth

                    @guest
                        <a href="{{ route('register') }}"
                           class="rounded px-3 py-2 text-sm hover:bg-gray-700 {{ request()->routeIs('register') ? 'bg-gray-700 font-semibold' : '' }}">
                            Register
                        </a>
                        <a href="{{ route('login') }}"
                           class="rounded px-3 py-2 text-sm hover:bg-gray-700 {{ request()->routeIs('login') ? 'bg-gray-700 font-semibold' : '' }}">
                            Login
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-1 w-full">
        <div class="mx-auto max-w-6xl px-4 py-6 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 rounded-md border border-green-300 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="border-t border-gray-200 bg-white">
        <div class="mx-auto max-w-6xl px-4 py-4 text-center text-sm text-gray-500 sm:px-6 lg:px-8">
            &copy; {{ date('Y') }} Training Institute. All rights reserved.
        </div>
    </footer>

    @stack('scripts')
</body>
</html>