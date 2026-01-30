<header
    x-data="{ navOpen: false, scrolled: false }"
    @scroll.window="scrolled = (window.pageYOffset > 20)"
    :class="{ 'bg-white/80 dark:bg-gray-950/80 backdrop-blur-xl shadow-sm border-slate-200/60 dark:border-gray-800/60 h-16': scrolled, 'bg-transparent border-transparent h-20': !scrolled }"
    class="fixed top-0 left-0 z-50 w-full transition-all duration-300 border-b flex items-center">
    
    <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between">
            
            <!-- Left: Logo Area -->
            <div class="flex items-center gap-4">
                @if (Route::currentRouteName() === 'courses.lesson')
                <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 text-slate-500 hover:bg-slate-100 dark:hover:bg-gray-800 rounded-xl transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                @endif
                <a href="/" class="flex items-center gap-2.5 group">
                    <img alt="Logo" class="h-8 w-auto transition-transform duration-500 group-hover:rotate-12" src="{{ asset('img/logo.png') }}">
                </a>
            </div>

            <!-- Right: Navigation & Actions -->
            <div class="flex items-center gap-2 sm:gap-6">
                <!-- Desktop Nav Links -->
                <nav class="hidden md:flex items-center gap-1">
                    <a href="{{ route('courses') }}" 
                       class="px-4 py-2 text-sm font-semibold transition-all rounded-xl {{ request()->routeIs('courses*') ? 'text-teal-600 bg-teal-50/50 dark:bg-teal-900/20' : 'text-slate-600 dark:text-gray-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-50 dark:hover:bg-gray-800' }}">
                        Tutorials
                    </a>
                    <a href="{{ route('blog.index') }}" 
                       class="px-4 py-2 text-sm font-semibold transition-all rounded-xl {{ request()->routeIs('blog*') ? 'text-teal-600 bg-teal-50/50 dark:bg-teal-900/20' : 'text-slate-600 dark:text-gray-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-50 dark:hover:bg-gray-800' }}">
                        Articles
                    </a>
                    <a href="{{ route('page.playground') }}" 
                       class="px-4 py-2 text-sm font-semibold transition-all rounded-xl flex items-center gap-2 {{ request()->routeIs('page.playground*') ? 'text-teal-600 bg-teal-50/50 dark:bg-teal-900/20' : 'text-slate-600 dark:text-gray-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-50 dark:hover:bg-gray-800' }}">
                        <svg class="w-4 h-4 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                        Playground
                    </a>
                    <a href="{{ route('tools.index') }}" 
                       class="px-4 py-2 text-sm font-semibold transition-all rounded-xl {{ request()->routeIs('tools*') ? 'text-teal-600 bg-teal-50/50 dark:bg-teal-900/20' : 'text-slate-600 dark:text-gray-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-50 dark:hover:bg-gray-800' }}">
                        Tools
                    </a>
                </nav>

                <div class="h-6 w-px bg-slate-200 dark:bg-gray-800 hidden md:block"></div>

                @guest
                <div class="hidden sm:flex items-center gap-2 sm:gap-3">
                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-bold text-slate-600 dark:text-gray-300 hover:text-teal-600 transition-colors">Sign In</a>
                    <a href="{{ route('register') }}" class="px-5 py-2.5 text-sm font-black text-white bg-teal-600 hover:bg-teal-700 rounded-xl shadow-lg shadow-teal-500/20 transition-all hover:-translate-y-0.5 active:scale-95">Get Started</a>
                </div>
                @endguest

                @auth
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center gap-2 p-1 pr-2.5 rounded-xl border border-transparent hover:border-slate-200 dark:hover:border-gray-700 hover:bg-white dark:hover:bg-gray-800 transition-all group">
                        <div class="w-8 h-8 rounded-lg bg-teal-600 flex items-center justify-center text-white font-black text-xs shadow-md shadow-teal-500/20">
                            {{ substr(Auth::user()->username, 0, 1) }}
                        </div>
                        <span class="text-xs font-bold text-slate-700 dark:text-gray-200 hidden sm:inline">{{ Auth::user()->username }}</span>
                        <svg class="w-3 h-3 text-slate-400 group-hover:text-teal-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"/></svg>
                    </button>

                    <div x-show="open" @click.away="open = false" x-cloak
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         class="absolute right-0 mt-3 w-64 bg-white dark:bg-gray-900 border border-slate-100 dark:border-gray-800 rounded-[2rem] shadow-2xl overflow-hidden z-50">
                        
                        <div class="p-6 bg-slate-50/50 dark:bg-gray-800/50 border-b border-slate-100 dark:border-gray-800 text-center">
                            <div class="w-16 h-16 rounded-3xl bg-teal-600 flex items-center justify-center text-white font-black text-2xl mx-auto mb-3 shadow-xl shadow-teal-500/20">
                                {{ substr(Auth::user()->username, 0, 1) }}
                            </div>
                            <p class="font-black text-slate-900 dark:text-white truncate">{{ Auth::user()->username }}</p>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ Auth::user()->email }}</p>
                        </div>

                        <div class="p-3 space-y-1">
                            @if(auth()->user()->role->value == 2)
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-bold text-slate-600 dark:text-gray-400 hover:bg-teal-50 dark:hover:bg-teal-900/20 hover:text-teal-600 transition-all">
                                <svg class="w-5 h-5 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6z"/></svg>
                                Admin Center
                            </a>
                            @endif
                            <a href="{{ route('user.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-bold text-slate-600 dark:text-gray-400 hover:bg-slate-50 dark:hover:bg-gray-800 hover:text-teal-600 transition-all">
                                <svg class="w-5 h-5 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                Dashboard
                            </a>
                            <a href="{{ route('user.profile') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-bold text-slate-600 dark:text-gray-400 hover:bg-slate-50 dark:hover:bg-gray-800 hover:text-teal-600 transition-all">
                                <svg class="w-5 h-5 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                Edit Profile
                            </a>
                            <a href="{{ route('logout') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-bold text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-900/10 transition-all">
                                <svg class="w-5 h-5 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                Logout
                            </a>
                        </div>
                    </div>
                </div>
                @endauth

                <!-- Mobile Menu Toggle -->
                <button @click="navOpen = !navOpen" class="md:hidden p-2 text-slate-600 dark:text-gray-300 hover:bg-slate-100 dark:hover:bg-gray-800 rounded-xl transition-all">
                    <svg x-show="!navOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg x-show="navOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Overlay -->
    <div x-show="navOpen" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
         class="md:hidden absolute top-20 left-0 w-full bg-white dark:bg-gray-950 border-b border-slate-100 dark:border-gray-800 shadow-2xl z-40 overflow-hidden">
        <div class="p-6 space-y-2">
            <a href="{{ route('courses') }}" @click="navOpen = false" class="flex items-center justify-between p-4 rounded-2xl bg-slate-50 dark:bg-gray-900 text-slate-900 dark:text-white font-bold transition-all hover:bg-teal-50 dark:hover:bg-teal-900/20 hover:text-teal-600">
                Tutorials <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
            <a href="{{ route('blog.index') }}" @click="navOpen = false" class="flex items-center justify-between p-4 rounded-2xl bg-slate-50 dark:bg-gray-900 text-slate-900 dark:text-white font-bold transition-all hover:bg-teal-50 dark:hover:bg-teal-900/20 hover:text-teal-600">
                Articles <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
            <a href="{{ route('page.playground') }}" @click="navOpen = false" class="flex items-center justify-between p-4 rounded-2xl bg-slate-50 dark:bg-gray-900 text-slate-900 dark:text-white font-bold transition-all hover:bg-teal-50 dark:hover:bg-teal-900/20 hover:text-teal-600">
                Code Playground <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
            <a href="{{ route('tools.index') }}" @click="navOpen = false" class="flex items-center justify-between p-4 rounded-2xl bg-slate-50 dark:bg-gray-900 text-slate-900 dark:text-white font-bold transition-all hover:bg-teal-50 dark:hover:bg-teal-900/20 hover:text-teal-600">
                Tools <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
            
            @guest
            <div class="pt-6 mt-4 border-t border-slate-100 dark:border-gray-800 grid grid-cols-2 gap-4">
                <a href="{{ route('login') }}" class="p-4 text-center rounded-2xl bg-slate-100 dark:bg-gray-900 text-slate-600 dark:text-gray-400 font-bold">Sign In</a>
                <a href="{{ route('register') }}" class="p-4 text-center rounded-2xl bg-teal-600 text-white font-bold shadow-lg shadow-teal-500/20">Get Started</a>
            </div>
            @endguest
        </div>
    </div>
</header>

<style>
    [x-cloak] { display: none !important; }
</style>