<header
    x-data="{ navOpen: false }"
    class="fixed top-0 left-0 z-50 w-full bg-white/90 backdrop-blur-xl border-b border-gray-200/60 shadow-sm transition-all duration-300 supports-[backdrop-filter]:bg-white/75 dark:bg-gray-900/90 dark:border-gray-700/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            @if (Route::currentRouteName() === 'courses.lesson')
            <button
                @click="sidebarOpen = !sidebarOpen"
                class="md:hidden p-2.5 rounded-xl text-gray-600 dark:text-gray-300 hover:bg-gradient-to-br hover:from-gray-50 hover:to-gray-100 dark:hover:from-gray-800 dark:hover:to-gray-700 focus:outline-none focus:ring-2 focus:ring-teal-500/50 transition-all duration-200"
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
                    class="h-9 w-auto max-w-[160px] transition-all duration-300 group-hover:scale-105 group-hover:drop-shadow-md"
                    src="{{ asset('img/logo.png') }}">
            </a>

            <!-- Desktop Nav -->
            <nav class="hidden md:flex items-center gap-1">
                <a href="{{ route('courses') }}"
                    class="relative px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-200 hover:text-teal-600 dark:hover:text-teal-400 rounded-lg hover:bg-teal-50/50 dark:hover:bg-teal-900/10 transition-all duration-200 group">
                    <span class="relative z-10">Explore</span>
                    <span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-0 h-0.5 bg-gradient-to-r from-teal-600 to-teal-500 rounded-full transition-all duration-300 group-hover:w-3/4"></span>
                </a>

                <a href="{{ route('page.playground')}}"
                    class="relative px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-200 hover:text-teal-600 dark:hover:text-teal-400 rounded-lg hover:bg-teal-50/50 dark:hover:bg-teal-900/10 transition-all duration-200 inline-flex items-center gap-2 group">
                    <svg class="w-4 h-4 transition-transform duration-300 group-hover:rotate-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                    </svg>
                    <span class="relative z-10">Online Editor</span>
                    <span class="absolute top-1 right-1 flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-teal-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-teal-500"></span>
                    </span>
                    <span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-0 h-0.5 bg-gradient-to-r from-teal-600 to-teal-500 rounded-full transition-all duration-300 group-hover:w-3/4"></span>
                </a>

                @guest
                <a href="{{ route('login') }}"
                    class="ml-2 inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-teal-600 via-teal-600 to-teal-700 hover:from-teal-700 hover:via-teal-700 hover:to-teal-800 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 relative overflow-hidden group">
                    <span class="relative z-10">Get started</span>
                    <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                    <span class="absolute inset-0 bg-gradient-to-r from-teal-700 to-teal-800 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                </a>
                @endguest

                @auth
                @if(auth()->user()->role->value == 2)
                <a href="{{ route('admin.dashboard') }}"
                    class="relative px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-200 hover:text-teal-600 dark:hover:text-teal-400 rounded-lg hover:bg-teal-50/50 dark:hover:bg-teal-900/10 transition-all duration-200 group">
                    <span class="relative z-10">Admin Panel</span>
                    <span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-0 h-0.5 bg-gradient-to-r from-teal-600 to-teal-500 rounded-full transition-all duration-300 group-hover:w-3/4"></span>
                </a>
                @endif

                <div class="relative ml-2" x-data="{ open: false }">
                    <!-- Avatar Button -->
                    <button
                        @click="open = !open"
                        class="relative flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-br from-teal-500 via-teal-600 to-teal-700 text-white text-sm font-bold hover:shadow-lg hover:shadow-teal-500/30 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900 transition-all duration-200 cursor-pointer overflow-hidden group">
                        <span class="relative z-10">{{ strtoupper(substr(Auth::user()->username, 0, 1)) }}</span>
                        <span class="absolute inset-0 bg-gradient-to-br from-teal-600 to-teal-800 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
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
                        class="absolute right-0 mt-3 w-64 bg-white/98 backdrop-blur-xl dark:bg-gray-800/98 border border-gray-200/80 dark:border-gray-700/80 rounded-2xl shadow-2xl overflow-hidden z-50"
                        style="display: none;">

                        <div class="px-4 py-4 border-b border-gray-100 dark:border-gray-700 bg-gradient-to-br from-gray-50/50 to-white dark:from-gray-900/50 dark:to-gray-800">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-teal-500 to-teal-700 flex items-center justify-center text-white font-bold shadow-md">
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

                        <div class="py-2 px-2">
                            <a href="{{ route('user.dashboard') }}"
                                class="flex items-center gap-3 px-3 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gradient-to-r hover:from-teal-50 hover:to-teal-100/50 dark:hover:from-teal-900/20 dark:hover:to-teal-800/10 transition-all duration-150 group">
                                <div class="w-8 h-8 flex items-center justify-center rounded-lg bg-gray-100 dark:bg-gray-700/50 group-hover:bg-teal-100 dark:group-hover:bg-teal-900/30 transition-colors duration-150">
                                    <svg class="w-4 h-4 text-gray-500 dark:text-gray-400 group-hover:text-teal-600 dark:group-hover:text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                    </svg>
                                </div>
                                <span>Dashboard</span>
                            </a>

                            <a href="{{ route('user.profile') }}"
                                class="flex items-center gap-3 px-3 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gradient-to-r hover:from-teal-50 hover:to-teal-100/50 dark:hover:from-teal-900/20 dark:hover:to-teal-800/10 transition-all duration-150 group">
                                <div class="w-8 h-8 flex items-center justify-center rounded-lg bg-gray-100 dark:bg-gray-700/50 group-hover:bg-teal-100 dark:group-hover:bg-teal-900/30 transition-colors duration-150">
                                    <svg class="w-4 h-4 text-gray-500 dark:text-gray-400 group-hover:text-teal-600 dark:group-hover:text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <span>Profile</span>
                            </a>
                        </div>

                        <div class="border-t border-gray-100 dark:border-gray-700 px-2 py-2">
                            <a href="{{ route('logout') }}"
                                class="flex items-center gap-3 px-3 py-2.5 text-sm font-medium text-red-600 dark:text-red-400 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-all duration-150 group">
                                <div class="w-8 h-8 flex items-center justify-center rounded-lg bg-red-50 dark:bg-red-900/20 group-hover:bg-red-100 dark:group-hover:bg-red-900/30 transition-colors duration-150">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                </div>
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
                    class="inline-flex items-center justify-center p-2.5 rounded-xl text-gray-600 dark:text-gray-200 hover:bg-gradient-to-br hover:from-gray-50 hover:to-gray-100 dark:hover:from-gray-800 dark:hover:to-gray-700 focus:outline-none focus:ring-2 focus:ring-teal-500/50 transition-all duration-200">
                    <span class="sr-only">Open menu</span>
                    <svg x-show="!navOpen" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="navOpen" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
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
        x-transition:enter-start="opacity-0 -translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-4"
        x-cloak
        class="absolute top-full left-0 w-full bg-white/98 dark:bg-gray-900/98 backdrop-blur-xl border-b border-gray-200/80 dark:border-gray-700/80 shadow-2xl md:hidden"
        style="display: none;">
        <div class="px-4 py-6 space-y-2">
            <a href="{{ route('courses') }}"
                @click="navOpen = false"
                class="flex items-center gap-3 px-4 py-3.5 text-gray-700 dark:text-gray-200 rounded-xl hover:bg-gradient-to-r hover:from-teal-50 hover:to-teal-100/50 dark:hover:from-teal-900/20 dark:hover:to-teal-800/10 transition-all duration-150 group">
                <div class="w-9 h-9 flex items-center justify-center rounded-lg bg-gray-100 dark:bg-gray-800 group-hover:bg-teal-100 dark:group-hover:bg-teal-900/30 transition-colors duration-150">
                    <svg class="w-5 h-5 text-gray-500 dark:text-gray-400 group-hover:text-teal-600 dark:group-hover:text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <span class="font-medium">Explore</span>
            </a>

            <a href="{{ route('page.playground')}}"
                @click="navOpen = false"
                class="flex items-center gap-3 px-4 py-3.5 text-gray-700 dark:text-gray-200 rounded-xl hover:bg-gradient-to-r hover:from-teal-50 hover:to-teal-100/50 dark:hover:from-teal-900/20 dark:hover:to-teal-800/10 transition-all duration-150 group relative">
                <div class="w-9 h-9 flex items-center justify-center rounded-lg bg-gray-100 dark:bg-gray-800 group-hover:bg-teal-100 dark:group-hover:bg-teal-900/30 transition-colors duration-150">
                    <svg class="w-5 h-5 text-gray-500 dark:text-gray-400 group-hover:text-teal-600 dark:group-hover:text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                    </svg>
                </div>
                <span class="font-medium">Online Editor</span>
                <span class="ml-auto flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-2 w-2 rounded-full bg-teal-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-teal-500"></span>
                </span>
            </a>

            @guest
            <a href="{{ route('login') }}"
                class="flex items-center justify-center gap-2 px-4 py-3.5 mt-4 rounded-xl text-white bg-gradient-to-r from-teal-600 to-teal-700 hover:from-teal-700 hover:to-teal-800 shadow-lg hover:shadow-xl transition-all duration-200 font-semibold">
                <span>Get started</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
            </a>
            @endguest

            @auth

            @if(auth()->user()->role->value == 2)
            <a href="{{ route('admin.dashboard') }}"
                @click="navOpen = false"
                class="flex items-center gap-3 px-4 py-3.5 text-gray-700 dark:text-gray-200 rounded-xl hover:bg-gradient-to-r hover:from-teal-50 hover:to-teal-100/50 dark:hover:from-teal-900/20 dark:hover:to-teal-800/10 transition-all duration-150 group">
                <div class="w-9 h-9 flex items-center justify-center rounded-lg bg-gray-100 dark:bg-gray-800 group-hover:bg-teal-100 dark:group-hover:bg-teal-900/30 transition-colors duration-150">
                    <svg class="w-5 h-5 text-gray-500 dark:text-gray-400 group-hover:text-teal-600 dark:group-hover:text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <span class="font-medium">Admin Panel</span>
            </a>
            @endif

            <div class="border-t border-gray-200 dark:border-gray-700 pt-4 mt-4">
                <div class="px-4 py-3 mb-3 bg-gradient-to-br from-gray-50 to-gray-100/50 dark:from-gray-800/50 dark:to-gray-800 rounded-xl border border-gray-200/50 dark:border-gray-700/50">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-teal-500 to-teal-700 flex items-center justify-center text-white font-bold shadow-md">
                            {{ strtoupper(substr(Auth::user()->username, 0, 1)) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs text-gray-500 dark:text-gray-400">Signed in as</p>
                            <p class="text-sm font-semibold text-gray-900 dark:text-gray-100 truncate mt-0.5">{{ Auth::user()->username }}</p>
                        </div>
                    </div>
                </div>

                <a href="{{ route('user.dashboard') }}"
                    class="flex items-center gap-3 px-4 py-3.5 text-gray-700 dark:text-gray-200 rounded-xl hover:bg-gradient-to-r hover:from-teal-50 hover:to-teal-100/50 dark:hover:from-teal-900/20 dark:hover:to-teal-800/10 transition-all duration-150 group">
                    <div class="w-9 h-9 flex items-center justify-center rounded-lg bg-gray-100 dark:bg-gray-800 group-hover:bg-teal-100 dark:group-hover:bg-teal-900/30 transition-colors duration-150">
                        <svg class="w-5 h-5 text-gray-500 dark:text-gray-400 group-hover:text-teal-600 dark:group-hover:text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                    </div>
                    <span class="font-medium">Dashboard</span>
                </a>

                <a href="{{ route('user.profile') }}"
                    class="flex items-center gap-3 px-4 py-3.5 text-gray-700 dark:text-gray-200 rounded-xl hover:bg-gradient-to-r hover:from-teal-50 hover:to-teal-100/50 dark:hover:from-teal-900/20 dark:hover:to-teal-800/10 transition-all duration-150 group">
                    <div class="w-9 h-9 flex items-center justify-center rounded-lg bg-gray-100 dark:bg-gray-800 group-hover:bg-teal-100 dark:group-hover:bg-teal-900/30 transition-colors duration-150">
                        <svg class="w-5 h-5 text-gray-500 dark:text-gray-400 group-hover:text-teal-600 dark:group-hover:text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <span class="font-medium">Profile</span>
                </a>

                <a href="{{ route('logout') }}"
                    class="flex items-center gap-3 px-4 py-3.5 text-red-600 dark:text-red-400 rounded-xl hover:bg-red-50 dark:hover:bg-red-900/20 transition-all duration-150 group">
                    <div class="w-9 h-9 flex items-center justify-center rounded-lg bg-red-50 dark:bg-red-900/20 group-hover:bg-red-100 dark:group-hover:bg-red-900/30 transition-colors duration-150">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </div>
                    <span class="font-medium">Logout</span>
                </a>
            </div>
            @endauth
        </div>
    </div>
</header>