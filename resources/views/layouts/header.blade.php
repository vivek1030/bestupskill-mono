<header
    x-data="{ navOpen: false, scrolled: false }"
    @scroll.window="scrolled = (window.pageYOffset > 20)"
    :class="{ 'bg-white/90 backdrop-blur-xl shadow-sm dark:bg-gray-900/90': scrolled, 'bg-transparent': !scrolled }"
    class="fixed top-0 left-0 z-50 w-full transition-all duration-300 border-b border-transparent"
    :class="{ 'border-gray-200/60 dark:border-gray-700/60': scrolled }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            @if (Route::currentRouteName() === 'courses.lesson')
            <button
                @click="sidebarOpen = !sidebarOpen"
                class="md:hidden p-2.5 rounded-xl text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 focus:outline-none transition-colors"
                aria-label="Toggle sidebar">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            @endif

            <!-- Logo -->
            <a href="/" class="flex items-center gap-2 group">
                <img
                    alt="BestUpSkill Logo"
                    width="150"
                    height="40"
                    class="h-9 w-auto max-w-[160px] transition-transform duration-300 group-hover:scale-105"
                    src="{{ asset('img/logo.png') }}">
            </a>

            <!-- Desktop Nav -->
            <nav class="hidden md:flex items-center gap-1">
                <a href="{{ route('courses') }}"
                   class="relative px-4 py-2 text-sm font-medium transition-colors duration-200 group"
                   :class="scrolled ? 'text-gray-700 dark:text-gray-200 hover:text-teal-600 dark:hover:text-teal-400' : 'text-gray-800 dark:text-white hover:text-teal-600 dark:hover:text-teal-400'">
                    <span>Tutorials</span>
                    <span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-0 h-0.5 bg-teal-500 rounded-full transition-all duration-300 group-hover:w-1/2"></span>
                </a>

                <a href="{{ route('blog.index') }}"
                   class="relative px-4 py-2 text-sm font-medium transition-colors duration-200 group"
                   :class="scrolled ? 'text-gray-700 dark:text-gray-200 hover:text-teal-600 dark:hover:text-teal-400' : 'text-gray-800 dark:text-white hover:text-teal-600 dark:hover:text-teal-400'">
                    <span>Articles</span>
                    <span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-0 h-0.5 bg-teal-500 rounded-full transition-all duration-300 group-hover:w-1/2"></span>
                </a>

                <a href="{{ route('page.playground')}}"
                   class="relative px-4 py-2 text-sm font-medium transition-colors duration-200 inline-flex items-center gap-2 group"
                   :class="scrolled ? 'text-gray-700 dark:text-gray-200 hover:text-teal-600 dark:hover:text-teal-400' : 'text-gray-800 dark:text-white hover:text-teal-600 dark:hover:text-teal-400'">
                    <svg class="w-4 h-4 transition-transform duration-300 group-hover:rotate-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                    </svg>
                    <span>Online Editor</span>
                    <span class="absolute top-1.5 right-0.5 flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-teal-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-teal-500"></span>
                    </span>
                    <span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-0 h-0.5 bg-teal-500 rounded-full transition-all duration-300 group-hover:w-1/2"></span>
                </a>

                @guest
                <a href="{{ route('login') }}"
                    class="ml-4 inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-teal-600 hover:bg-teal-700 shadow-lg hover:shadow-teal-500/30 transform hover:-translate-y-0.5 transition-all duration-200">
                    <span>Get started</span>
                    <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
                @endguest

                @auth
                @if(auth()->user()->role->value == 2)
                <a href="{{ route('admin.dashboard') }}"
                   class="relative px-4 py-2 text-sm font-medium transition-colors duration-200 group"
                   :class="scrolled ? 'text-gray-700 dark:text-gray-200 hover:text-teal-600 dark:hover:text-teal-400' : 'text-gray-800 dark:text-white hover:text-teal-600 dark:hover:text-teal-400'">
                    <span>Admin Panel</span>
                </a>
                @endif

                <div class="relative ml-2" x-data="{ open: false }">
                    <!-- Avatar Button -->
                    <button
                        @click="open = !open"
                        class="relative flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-br from-teal-500 to-teal-700 text-white text-sm font-bold shadow-md hover:shadow-lg hover:shadow-teal-500/30 hover:scale-105 focus:outline-none transition-all duration-200">
                        {{ strtoupper(substr(Auth::user()->username, 0, 1)) }}
                    </button>

                    <!-- Dropdown -->
                    <div
                        x-show="open"
                        @click.away="open = false"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                        x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                        class="absolute right-0 mt-3 w-64 bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-2xl shadow-xl overflow-hidden z-50"
                        style="display: none;">

                        <div class="px-4 py-4 border-b border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-700/30">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-teal-600 flex items-center justify-center text-white font-bold shadow-sm">
                                    {{ strtoupper(substr(Auth::user()->username, 0, 1)) }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-gray-900 dark:text-gray-100 truncate">
                                        {{ Auth::user()->username }}
                                    </p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 truncate">
                                        {{ Auth::user()->email }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="p-2 space-y-1">
                            <a href="{{ route('user.dashboard') }}"
                                class="flex items-center gap-3 px-3 py-2 text-sm font-medium text-gray-700 dark:text-gray-200 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-teal-600 dark:hover:text-teal-400 transition-colors">
                                <svg class="w-5 h-5 text-gray-400 group-hover:text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                                <span>Dashboard</span>
                            </a>

                            <a href="{{ route('user.profile') }}"
                                class="flex items-center gap-3 px-3 py-2 text-sm font-medium text-gray-700 dark:text-gray-200 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-teal-600 dark:hover:text-teal-400 transition-colors">
                                <svg class="w-5 h-5 text-gray-400 group-hover:text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <span>Profile</span>
                            </a>
                        </div>

                        <div class="border-t border-gray-100 dark:border-gray-700 p-2">
                            <a href="{{ route('logout') }}"
                                class="flex items-center gap-3 px-3 py-2 text-sm font-medium text-red-600 dark:text-red-400 rounded-xl hover:bg-red-50 dark:hover:bg-red-900/10 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                <span>Logout</span>
                            </a>
                        </div>
                    </div>
                </div>
                @endauth
            </nav>

            <!-- Mobile Button -->
            <div class="md:hidden">
                <button
                    @click="navOpen = !navOpen"
                    class="p-2 rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-teal-500"
                    :class="scrolled ? 'text-gray-600 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800' : 'text-gray-800 dark:text-white hover:bg-white/10'">
                    <span class="sr-only">Open menu</span>
                    <svg x-show="!navOpen" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="navOpen" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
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
        class="md:hidden absolute top-16 left-0 w-full bg-white dark:bg-gray-900 border-b border-gray-100 dark:border-gray-800 shadow-xl"
        style="display: none;">
        <div class="px-4 py-6 space-y-1">
            <a href="{{ route('courses') }}"
                @click="navOpen = false"
                class="flex items-center gap-3 px-4 py-3 font-medium text-gray-700 dark:text-gray-200 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-800 hover:text-teal-600 dark:hover:text-teal-400 transition-colors">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                Tutorials
            </a>

            <a href="{{ route('blog.index') }}"
                @click="navOpen = false"
                class="flex items-center gap-3 px-4 py-3 font-medium text-gray-700 dark:text-gray-200 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-800 hover:text-teal-600 dark:hover:text-teal-400 transition-colors">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                </svg>
                Articles
            </a>

            <a href="{{ route('page.playground')}}"
                @click="navOpen = false"
                class="flex items-center gap-3 px-4 py-3 font-medium text-gray-700 dark:text-gray-200 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-800 hover:text-teal-600 dark:hover:text-teal-400 transition-colors">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                </svg>
                Online Editor
            </a>

            @guest
            <div class="pt-4 mt-2 px-4">
                <a href="{{ route('login') }}"
                    class="flex w-full items-center justify-center gap-2 px-4 py-3 font-semibold text-white bg-teal-600 rounded-xl hover:bg-teal-700 shadow-md transition-all">
                    <span>Get started</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
            </div>
            @endguest

            @auth
            @if(auth()->user()->role->value == 2)
            <a href="{{ route('admin.dashboard') }}"
                @click="navOpen = false"
                class="flex items-center gap-3 px-4 py-3 font-medium text-gray-700 dark:text-gray-200 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-800 hover:text-teal-600 dark:hover:text-teal-400 transition-colors">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                </svg>
                Admin Panel
            </a>
            @endif

            <div class="border-t border-gray-100 dark:border-gray-800 pt-4 mt-2">
                <div class="px-4 mb-3 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-teal-600 flex items-center justify-center text-white font-bold">
                        {{ strtoupper(substr(Auth::user()->username, 0, 1)) }}
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900 dark:text-white">{{ Auth::user()->username }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ Auth::user()->email }}</p>
                    </div>
                </div>

                <a href="{{ route('user.dashboard') }}"
                    class="flex items-center gap-3 px-4 py-3 font-medium text-gray-700 dark:text-gray-200 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-800 hover:text-teal-600 dark:hover:text-teal-400 transition-colors">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('user.profile') }}"
                    class="flex items-center gap-3 px-4 py-3 font-medium text-gray-700 dark:text-gray-200 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-800 hover:text-teal-600 dark:hover:text-teal-400 transition-colors">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    Profile
                </a>

                <a href="{{ route('logout') }}"
                    class="flex items-center gap-3 px-4 py-3 font-medium text-red-600 dark:text-red-400 rounded-xl hover:bg-red-50 dark:hover:bg-red-900/10 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Logout
                </a>
            </div>
            @endauth
        </div>
    </div>
</header>