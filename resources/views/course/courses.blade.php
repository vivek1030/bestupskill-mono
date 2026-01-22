@extends('layouts.app')

@section('title', 'Free Tutorials – Learn JavaScript, Python, Go, and More | BestUpSkill')

@section('meta_description', 'Explore free, project-based coding tutorials in JavaScript, Python, Go, Rust, TypeScript, and more. Learn by building real projects — perfect for beginners and developers.')

@section('content')

<!-- 🟢 Hero Section -->
<section class="relative pt-32 pb-20 overflow-hidden bg-gray-900 text-white">
    <div class="absolute inset-0 bg-gradient-to-br from-gray-900 via-gray-800 to-teal-900"></div>
    <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20 brightness-100 contrast-150 mix-blend-overlay"></div>
    
    <!-- Decorative Blobs -->
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-teal-500/20 rounded-full blur-3xl filter animate-pulse"></div>
    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-purple-500/10 rounded-full blur-3xl filter animate-pulse animation-delay-2000"></div>

    <div class="max-w-4xl mx-auto px-6 relative z-10 text-center">
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold mb-6 tracking-tight leading-tight">
            Explore {{ $activeTab }} Courses
        </h1>
        <p class="text-lg text-gray-300 max-w-2xl mx-auto leading-relaxed">
            Free, project-based tutorials to help you master modern tech stacks.
        </p>
    </div>
</section>

<!-- 🔍 Filter & Search -->
<div class="sticky top-16 z-40 bg-white/80 dark:bg-gray-900/80 backdrop-blur-md border-b border-gray-200 dark:border-gray-800">
    <div class="max-w-7xl mx-auto px-6 py-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            
            <!-- Category Tabs -->
            <div class="flex overflow-x-auto pb-2 md:pb-0 gap-2 no-scrollbar">
                <a href="{{ route('courses') }}"
                   class="px-4 py-2 text-sm font-medium rounded-full transition-all border whitespace-nowrap
                   {{ ($activeTab ?? '') == 'All'
                       ? 'bg-teal-600 text-white border-teal-600' 
                       : 'bg-white text-gray-600 border-gray-200 hover:border-teal-500 hover:text-teal-600 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700' }}">
                    All
                </a>
                @foreach ($categories as $cat)
                <a href="{{ route('courses') . '?type=' . $cat }}"
                   class="px-4 py-2 text-sm font-medium rounded-full transition-all border whitespace-nowrap
                   {{ ($activeTab ?? '') == $cat
                       ? 'bg-teal-600 text-white border-teal-600'
                       : 'bg-white text-gray-600 border-gray-200 hover:border-teal-500 hover:text-teal-600 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700' }}">
                    {{ $cat }}
                </a>
                @endforeach
            </div>

            <!-- Search -->
            <form action="{{ route('courses') }}" method="GET" class="relative w-full md:w-64">
                <input type="text" 
                       name="search" 
                       placeholder="Search courses..." 
                       value="{{ request('search') }}"
                       class="w-full pl-10 pr-4 py-2 bg-gray-100 dark:bg-gray-800 border-none rounded-xl text-sm focus:ring-2 focus:ring-teal-500 dark:text-white placeholder-gray-500">
                <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </form>
        </div>
    </div>
</div>

<!-- 📚 Courses Grid -->
<section class="py-12 bg-gray-50 dark:bg-gray-950 min-h-screen">
    <div class="max-w-7xl mx-auto px-6">
        @if($courses->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($courses as $course)
            <article class="flex flex-col h-full bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 overflow-hidden hover:shadow-2xl hover:border-teal-500/30 transition-all duration-300 group">
                <!-- Card Header / Abstract Pattern since no images -->
                <div class="h-32 bg-gradient-to-r from-gray-100 to-gray-200 dark:from-gray-800 dark:to-gray-700 relative overflow-hidden group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-grid-pattern opacity-10"></div>
                    <div class="absolute top-4 left-4">
                        <span class="px-2.5 py-1 text-xs font-bold uppercase tracking-wide text-white bg-black/50 backdrop-blur-md rounded-md">
                            {{ $course->category }}
                        </span>
                    </div>
                </div>

                <div class="flex-1 p-6 flex flex-col">
                    <div class="flex items-center justify-between mb-3">
                         <div class="flex items-center gap-2">
                            <span class="text-xs font-semibold {{ $course->is_paid == 0 ? 'text-green-600 bg-green-50 dark:bg-green-900/20 dark:text-green-400' : 'text-purple-600 bg-purple-50 dark:bg-purple-900/20 dark:text-purple-400' }} px-2 py-1 rounded">
                                {{ $course->is_paid == 0 ? 'Free' : 'Premium' }}
                            </span>
                            <span class="text-xs font-medium text-gray-500 dark:text-gray-400 px-2 py-1 rounded border border-gray-100 dark:border-gray-800">
                                {{ $course->getDifficultyLevel() }}
                            </span>
                         </div>
                    </div>
                    
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2 line-clamp-2 group-hover:text-teal-600 dark:group-hover:text-teal-400 transition-colors">
                        {{ $course->title }}
                    </h3>
                    
                    <p class="text-gray-600 dark:text-gray-400 text-sm mb-6 line-clamp-3 flex-1">
                        {{ Str::limit($course->description, 120) }}
                    </p>

                    <div class="pt-6 border-t border-gray-100 dark:border-gray-800 mt-auto">
                        <a href="{{ route('courses').'/'.$course->getTitleSlug() }}"
                            class="inline-flex w-full items-center justify-center gap-2 px-4 py-2.5 text-sm font-semibold text-white bg-gray-900 dark:bg-white dark:text-gray-900 rounded-xl hover:bg-teal-600 dark:hover:bg-teal-400 dark:hover:text-gray-900 transition-all duration-200">
                            Start Learning
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
        
        <!-- Pagination if available -->
        @if($courses instanceof \Illuminate\Pagination\LengthAwarePaginator)
        <div class="mt-12">
            {{ $courses->links() }}
        </div>
        @endif

        @else
        <div class="text-center py-20">
            <div class="w-20 h-20 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">No courses found</h3>
            <p class="text-gray-500 dark:text-gray-400">Try adjusting your search or filter to find what you're looking for.</p>
            <a href="{{ route('courses') }}" class="inline-block mt-6 px-6 py-2.5 bg-teal-600 text-white font-medium rounded-xl hover:bg-teal-700 transition-colors">
                Clear Filters
            </a>
        </div>
        @endif
    </div>
</section>

@endsection

@push('scripts')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "BreadcrumbList",
  "itemListElement": [{
    "@@type": "ListItem",
    "position": 1,
    "name": "Home",
    "item": "{{ route('home') }}"
  }, {
    "@@type": "ListItem",
    "position": 2,
    "name": "Courses",
    "item": "{{ url()->current() }}"
  }]
}
</script>
@endpush