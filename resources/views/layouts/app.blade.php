<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ sidebarOpen: false }">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MyApp')</title>
    <meta name="description" content="@yield('meta_description', 'Learn real-world tech skills for free at BestUpSkill.')">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'BestUpSkill - Learn Tech Skills')">
    <meta property="og:description" content="@yield('meta_description', 'Learn real-world tech skills for free at BestUpSkill.')">
    <meta property="og:image" content="@yield('og_image', asset('img/logo.png'))">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('title', 'BestUpSkill - Learn Tech Skills')">
    <meta property="twitter:description" content="@yield('meta_description', 'Learn real-world tech skills for free at BestUpSkill.')">
    <meta property="twitter:image" content="@yield('og_image', asset('img/logo.png'))">

    <meta name="robots" content="index, follow">
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3870900347915448"
        crossorigin="anonymous"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="scroll-smooth antialiased text-gray-800 bg-gray-50">
    <div x-data="{ navOpen: false, showSignup: false }" class="min-h-screen flex flex-col">

        @include('layouts.header')

        <main class="flex-1 pt-16">
            @yield('content')
        </main>

        @include('layouts.footer')

        @stack('scripts')

    </div>
</body>

</html>