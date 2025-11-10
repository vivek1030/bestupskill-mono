<header
    x-data="{ navOpen: false }"
    class="fixed top-0 left-0 z-50 w-full bg-white/70 backdrop-blur-md border-b border-white/20 shadow-sm transition-all duration-300 supports-[backdrop-filter]:bg-white/60 dark:bg-gray-900/70 dark:border-gray-700/50">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between py-3">
            @if (Route::currentRouteName() === 'courses.lesson')
            <button
                @click="sidebarOpen = !sidebarOpen"
                class="md:hidden p-2 rounded-md hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-indigo-600"
                aria-label="Toggle sidebar">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            @endif

            <!-- Logo -->
            <a href="/" class="flex items-center gap-3">
                <img
                    alt="Logo"
                    width="150"
                    height="40"
                    class="h-10 w-auto max-w-[160px]"
                    src="{{ asset('img/logo.png') }}">
            </a>

            <!-- Desktop Nav -->
            <nav class="hidden md:flex items-center gap-6">
                <a href="{{ route('courses') }}" class="text-gray-700 dark:text-gray-200 hover:text-teal-600 dark:hover:text-teal-400 transition">Explore</a>
                <a href="#features" class="text-gray-700 dark:text-gray-200 hover:text-teal-600 dark:hover:text-teal-400 transition">Why UpSkill</a>
                <a href="#" class="text-gray-700 dark:text-gray-200 hover:text-teal-600 dark:hover:text-teal-400 transition">Blog</a>
                @guest
                <a href="{{ route('login') }}"
                    class="ml-3 inline-flex items-center px-4 py-2 rounded-xl text-sm font-medium text-white bg-teal-600 hover:bg-teal-700 shadow-md transition">
                    Get started
                </a>
                @endguest
                @auth
                <div class="relative" x-data="{ open: false }">
                    <!-- Avatar Button -->
                    <button
                        @click="open = !open"
                        class="flex items-center justify-center w-10 h-10 rounded-full bg-teal-600 text-white font-semibold hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-500 transition">
                        {{ strtoupper(substr(Auth::user()->username, 0, 1)) }}
                    </button>

                    <!-- Dropdown -->
                    <div
                        x-show="open"
                        @click.away="open = false"
                        x-transition
                        class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-lg overflow-hidden z-50">
                        <div class="px-4 py-2 border-b border-gray-100 dark:border-gray-700">
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400">
                                {{ Auth::user()->email }}
                            </p>
                        </div>

                        <a href="/" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-teal-50 dark:hover:bg-gray-700 transition">
                            Dashboard
                        </a>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-teal-50 dark:hover:bg-gray-700 transition">
                            Profile
                        </a>
                        <a href="{{ route('logout') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-teal-50 dark:hover:bg-gray-700 transition">
                            Logout
                        </a>

                    </div>
                </div>
                @endauth

            </nav>

            <!-- Mobile Button -->
            <div class="md:hidden">
                <button
                    @click="navOpen = !navOpen"
                    class="inline-flex items-center p-2 text-gray-600 dark:text-gray-200 rounded-md hover:bg-gray-100 dark:hover:bg-gray-800 transition">
                    <svg x-show="!navOpen" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="navOpen" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Nav -->
    <div
        x-show="navOpen"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        x-cloak
        class="absolute top-full left-0 w-full bg-white/90 dark:bg-gray-900/90 backdrop-blur-md border-t border-white/20 dark:border-gray-700/50 shadow-md md:hidden">
        <div class="px-4 py-6 space-y-3">
            <a href="{{ route('courses') }}" @click="navOpen = false" class="block py-2 text-gray-700 dark:text-gray-200 rounded hover:bg-teal-50 dark:hover:bg-teal-800/40 transition">Explore</a>
            <a href="#features" @click="navOpen = false" class="block py-2 text-gray-700 dark:text-gray-200 rounded hover:bg-teal-50 dark:hover:bg-teal-800/40 transition">Why UpSkill</a>
            <a href="#" @click="navOpen = false" class="block py-2 text-gray-700 dark:text-gray-200 rounded hover:bg-teal-50 dark:hover:bg-teal-800/40 transition">Blog</a>
            @guest
            <a href="{{ route('login') }}"
                class="w-full mt-3 inline-flex items-center justify-center px-4 py-2 rounded-xl text-white bg-teal-600 hover:bg-teal-700 shadow-md transition">
                Get started
            </a>
            @endguest
            @auth
            <div class="border-t border-gray-200 dark:border-gray-700 pt-4 mt-4">
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">Signed in as <strong>{{ Auth::user()->username }}</strong></p>
                <a href="/" class="block py-2 text-gray-700 dark:text-gray-200 hover:bg-teal-50 dark:hover:bg-teal-800/40 transition">Dashboard</a>
                <a href="#" class="block py-2 text-gray-700 dark:text-gray-200 hover:bg-teal-50 dark:hover:bg-teal-800/40 transition">Profile</a>
                <a href="{{ route('logout') }}" class="block py-2 text-gray-700 dark:text-gray-200 hover:bg-teal-50 dark:hover:bg-teal-800/40 transition">Logout</a>
            </div>
            @endauth
        </div>
    </div>
</header>