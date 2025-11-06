<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ sidebarOpen: false }">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MyApp')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="scroll-smooth antialiased text-gray-800 bg-gray-50">
    <div x-data="{ navOpen: false, showSignup: false }" class="min-h-screen flex flex-col">

        @include('layouts.header')

        <main class="flex-1 pt-20">
            @yield('content')
        </main>

        @include('layouts.footer')

        @stack('scripts')

    </div>
</body>

</html>