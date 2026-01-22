<aside class="lg:w-1/3">
    <div class="lg:sticky lg:top-24 space-y-8">
        
        <!-- Search Widget -->
        <div class="bg-white dark:bg-gray-900 p-6 rounded-2xl border border-gray-100 dark:border-gray-800 shadow-sm transition-shadow hover:shadow-md">
            <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider mb-4 flex items-center gap-2">
                <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                Search
            </h3>
            <form action="{{ route('blog.index') }}" method="GET" class="relative">
                <input type="text" name="search" placeholder="Search articles..." value="{{ request('search') }}" 
                    class="w-full px-4 py-2.5 bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-500 text-sm transition-all">
                <button type="submit" class="absolute right-3 top-3 text-gray-400 hover:text-teal-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>
            </form>
        </div>

        <!-- About Widget -->
        <div class="bg-gradient-to-br from-teal-600 to-teal-700 p-6 rounded-2xl shadow-lg shadow-teal-500/20 text-white">
            <h3 class="text-lg font-bold mb-3">Master Your Craft</h3>
            <p class="text-teal-50 text-sm leading-relaxed mb-6 opacity-90">
                Join our community of developers and master modern tech stacks through project-based learning and expert guides.
            </p>
            <a href="{{ route('courses') }}" class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors backdrop-blur-sm">
                Explore Courses
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
            </a>
        </div>

        <!-- Categories Widget -->
        <div class="bg-white dark:bg-gray-900 p-6 rounded-2xl border border-gray-100 dark:border-gray-800 shadow-sm">
            <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider mb-4 flex items-center gap-2">
                <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
                Categories
            </h3>
            <div class="space-y-1">
                <a href="{{ route('blog.index') }}" 
                   class="group flex justify-between items-center px-3 py-2.5 rounded-xl text-sm transition-all
                   {{ request('category') === null ? 'bg-teal-50 dark:bg-teal-900/20 text-teal-700 dark:text-teal-400 font-bold' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800 hover:text-teal-600 dark:hover:text-teal-400' }}">
                    <span class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full {{ request('category') === null ? 'bg-teal-500' : 'bg-gray-300 dark:bg-gray-600 group-hover:bg-teal-400' }}"></span>
                        All Articles
                    </span>
                </a>
                @foreach ($categories as $cat)
                <a href="{{ route('blog.index', ['category' => $cat]) }}" 
                   class="group flex justify-between items-center px-3 py-2.5 rounded-xl text-sm transition-all
                   {{ request('category') === $cat ? 'bg-teal-50 dark:bg-teal-900/20 text-teal-700 dark:text-teal-400 font-bold' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800 hover:text-teal-600 dark:hover:text-teal-400' }}">
                    <span class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full {{ request('category') === $cat ? 'bg-teal-500' : 'bg-gray-300 dark:bg-gray-600 group-hover:bg-teal-400' }}"></span>
                        {{ $cat }}
                    </span>
                </a>
                @endforeach
            </div>
        </div>

    </div>
</aside>
