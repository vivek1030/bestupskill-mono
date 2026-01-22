<aside class="lg:w-1/3 space-y-8">
    
    <!-- Search Widget -->
    <div class="bg-gray-50 dark:bg-gray-900 p-6 rounded-lg border border-gray-100 dark:border-gray-800">
        <h3 class="font-bold text-gray-900 dark:text-white mb-4">Search</h3>
        <form action="{{ route('blog.index') }}" method="GET" class="relative">
            <input type="text" name="search" placeholder="Search articles..." value="{{ request('search') }}" class="w-full px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-md focus:outline-none focus:ring-2 focus:ring-teal-500 text-sm">
            <button type="submit" class="absolute right-3 top-2.5 text-gray-400 hover:text-teal-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </button>
        </form>
    </div>

    <!-- About Widget (Only show if NOT on index, or maybe always? Let's keep it consistent) -->
    @if(Route::currentRouteName() !== 'blog.index')
    <div class="bg-white dark:bg-gray-900 p-6 rounded-lg border border-gray-200 dark:border-gray-800">
        <h3 class="font-bold text-gray-900 dark:text-white mb-3">About BestUpSkill</h3>
        <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed mb-4">
            We provide high-quality, project-based tutorials for developers. Master modern tech stacks with our expert guides.
        </p>
        <a href="{{ route('courses') }}" class="text-sm font-semibold text-teal-600 hover:underline">Browse Courses &rarr;</a>
    </div>
    @endif

    <!-- Categories Widget -->
    <div>
        <h3 class="font-bold text-gray-900 dark:text-white mb-4 text-lg border-b border-gray-200 dark:border-gray-800 pb-2">
            Categories
        </h3>
        <div class="max-h-80 overflow-y-auto pr-2 custom-scrollbar">
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('blog.index') }}" 
                       class="flex justify-between items-center px-2 py-1.5 rounded-md text-sm transition-colors
                       {{ request('category') === null ? 'bg-teal-50 dark:bg-teal-900/20 text-teal-700 dark:text-teal-300 font-medium' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800 hover:text-teal-600 dark:hover:text-teal-400' }}">
                        <span>All Posts</span>
                    </a>
                </li>
                @foreach ($categories as $cat)
                <li>
                    <a href="{{ route('blog.index', ['category' => $cat]) }}" 
                       class="flex justify-between items-center px-2 py-1.5 rounded-md text-sm transition-colors
                       {{ request('category') === $cat ? 'bg-teal-50 dark:bg-teal-900/20 text-teal-700 dark:text-teal-300 font-medium' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800 hover:text-teal-600 dark:hover:text-teal-400' }}">
                        <span>{{ $cat }}</span>
                    </a>
                </li>
                @endforeach
            </ul>
        </div>
    </div>

    <!-- Newsletter Widget -->
    <div class="bg-teal-50 dark:bg-teal-900/10 p-6 rounded-lg border border-teal-100 dark:border-teal-900/30">
        <h3 class="font-bold text-teal-900 dark:text-teal-100 mb-2">Weekly Newsletter</h3>
        <p class="text-sm text-teal-700 dark:text-teal-300 mb-4">Join 10,000+ developers getting our best content.</p>
        <form class="space-y-2">
            <input type="email" placeholder="Email address" class="w-full px-3 py-2 bg-white dark:bg-gray-800 border border-teal-200 dark:border-teal-800 rounded-md focus:outline-none focus:ring-2 focus:ring-teal-500 text-sm">
            <button type="button" class="w-full px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white text-sm font-bold rounded-md transition-colors">
                Sign Up
            </button>
        </form>
    </div>

</aside>