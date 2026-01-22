@extends('layouts.app')

@section('title', $course->title . ' - Free Tutorial | BestUpSkill')
@section('meta_description', Str::limit($course->description, 160))

@section('content')

<!-- 🌑 Dark Header / Breadcrumb Area -->
<div class="bg-gray-900 pt-24 pb-12 md:pb-20 text-white relative overflow-hidden">
    <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-10 mix-blend-overlay"></div>
    <div class="absolute top-0 right-0 w-96 h-96 bg-teal-500/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3"></div>

    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <!-- Breadcrumbs -->
        <nav class="flex items-center gap-2 text-sm text-gray-400 mb-6">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Home</a>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ route('courses') }}" class="hover:text-white transition-colors">Courses</a>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-teal-400 font-medium">{{ $course->category }}</span>
        </nav>

        <div class="flex flex-col lg:flex-row gap-12">
            <!-- Left: Course Info -->
            <div class="lg:w-2/3">
                <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold mb-4 leading-tight">
                    {{ $course->title }}
                </h1>
                <p class="text-lg text-gray-300 mb-6 leading-relaxed max-w-2xl">
                    {{ Str::limit($course->description, 150) }}
                </p>

                <div class="flex flex-wrap items-center gap-6 text-sm text-gray-300">
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded text-xs font-bold bg-yellow-500/20 text-yellow-400 border border-yellow-500/30">
                            {{ $course->getDifficultyLevel() }}
                        </span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Last updated {{ $course->updated_at->format('M Y') }}</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/></svg>
                        <span>English</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 📄 Main Content Layout -->
<div class="max-w-7xl mx-auto px-6 py-12">
    <div class="flex flex-col lg:flex-row gap-12">
        
        <!-- Left Column: Content -->
        <div class="lg:w-2/3 order-2 lg:order-1">
            
            <!-- What you'll learn -->
            <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-6 mb-10">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">What you'll learn</h2>
                <div class="grid md:grid-cols-2 gap-3">
                    <div class="flex gap-3">
                        <svg class="w-5 h-5 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span class="text-sm text-gray-600 dark:text-gray-300">Master core concepts of {{ $course->title }} through step-by-step documentation.</span>
                    </div>
                    <div class="flex gap-3">
                        <svg class="w-5 h-5 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span class="text-sm text-gray-600 dark:text-gray-300">Build real-world projects with hands-on coding exercises.</span>
                    </div>
                    <div class="flex gap-3">
                        <svg class="w-5 h-5 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span class="text-sm text-gray-600 dark:text-gray-300">Learn best practices and industry-standard design patterns.</span>
                    </div>
                    <div class="flex gap-3">
                        <svg class="w-5 h-5 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span class="text-sm text-gray-600 dark:text-gray-300">Gain confidence to tackle complex technical challenges.</span>
                    </div>
                </div>
            </div>

            <!-- Course Content -->
            <div class="mb-10">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Course Content</h2>
                
                <div class="flex items-center justify-between text-sm text-gray-500 dark:text-gray-400 mb-4">
                    <span>{{ count($lessons) }} text-based modules</span>
                    <span>Self-paced</span>
                </div>

                <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-xl divide-y divide-gray-100 dark:divide-gray-800 overflow-hidden">
                    @foreach ($lessons as $index => $lesson)
                    <a href="{{ route('courses.lesson', ['course' => $course->getTitleSlug(), 'lesson' => $lesson->title]) }}" 
                       class="flex items-start gap-4 p-4 hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors group">
                        
                        <div class="flex-shrink-0 mt-1">
                            <svg class="w-5 h-5 text-gray-400 group-hover:text-teal-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>

                        <div class="flex-grow">
                            <h3 class="text-sm font-medium text-gray-900 dark:text-white group-hover:text-teal-600 dark:group-hover:text-teal-400 transition-colors">
                                {{ $lesson->title }}
                            </h3>
                            @if($lesson->description)
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 line-clamp-1">
                                {{ $lesson->description }}
                            </p>
                            @endif
                        </div>

                        <div class="flex-shrink-0">
                            @if($index === 0)
                            <span class="text-xs font-semibold text-teal-600 bg-teal-50 px-2 py-0.5 rounded">Preview</span>
                            @endif
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>

            <!-- Description -->
            <div class="mb-10">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Description</h2>
                <div class="prose dark:prose-invert max-w-none text-gray-600 dark:text-gray-300">
                    <p>{{ $course->description }}</p>
                    <p>Our courses focus on deep understanding through comprehensive documentation and practical application. You will follow guided paths designed to build your skills incrementally.</p>
                </div>
            </div>

            <!-- Instructor -->
            <div class="mb-10">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Instructor</h2>
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-full bg-gradient-to-br from-teal-500 to-cyan-600 flex items-center justify-center text-white font-bold text-2xl">
                        B
                    </div>
                    <div>
                        <a href="#" class="text-lg font-bold text-teal-600 hover:underline">BestUpSkill Team</a>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Technical Content Creators</p>
                        <p class="text-sm text-gray-600 dark:text-gray-300 mt-2">Expert developers crafting high-quality, free educational modules for the tech community.</p>
                    </div>
                </div>
            </div>

        </div>

        <!-- Right Column: Sticky Sidebar -->
        <div class="lg:w-1/3 order-1 lg:order-2">
            <div class="sticky top-24 space-y-6">
                
                <!-- Course Card -->
                <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-xl overflow-hidden">
                    <!-- Thumbnail Area -->
                    <div class="h-48 bg-gradient-to-r from-gray-800 to-gray-900 relative flex items-center justify-center group overflow-hidden">
                        <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20 mix-blend-overlay"></div>
                        <div class="absolute inset-0 bg-grid-pattern opacity-10"></div>
                        
                        <!-- Document Icon Overlay -->
                        <div class="w-16 h-16 bg-white/10 backdrop-blur-sm rounded-full flex items-center justify-center border border-white/20 group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="flex items-end gap-3 mb-6">
                            @if($course->is_paid == 0)
                                <span class="text-3xl font-bold text-gray-900 dark:text-white">Free</span>
                            @else
                                <span class="text-3xl font-bold text-gray-900 dark:text-white">Premium</span>
                                <!-- Note: No specific price column in DB, showing label -->
                            @endif
                        </div>

                        @if($lessons->count() > 0)
                        <a href="{{ route('courses.lesson', ['course' => $course->getTitleSlug(), 'lesson' => $lessons->first()->title]) }}" 
                           class="block w-full py-3.5 bg-teal-600 hover:bg-teal-700 text-white text-center font-bold rounded-xl shadow-lg shadow-teal-200/50 dark:shadow-none transition-all duration-200 mb-4">
                            Start Learning Now
                        </a>
                        @else
                        <button disabled class="block w-full py-3.5 bg-gray-300 text-gray-500 font-bold rounded-xl cursor-not-allowed mb-4">
                            Coming Soon
                        </button>
                        @endif

                        <div class="space-y-3 mt-6">
                            <h4 class="font-semibold text-gray-900 dark:text-white text-sm">This course includes:</h4>
                            <ul class="space-y-2 text-sm text-gray-600 dark:text-gray-300">
                                <li class="flex items-center gap-3">
                                    <svg class="w-4 h-4 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <span>{{ count($lessons) }} text-based modules</span>
                                </li>
                                <li class="flex items-center gap-3">
                                    <svg class="w-4 h-4 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                    <span>Access on mobile and desktop</span>
                                </li>
                                <li class="flex items-center gap-3">
                                    <svg class="w-4 h-4 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span>Full lifetime access</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Share -->
                <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-xl p-5">
                    <h4 class="font-semibold text-gray-900 dark:text-white mb-3 text-sm">Share this course</h4>
                    <div class="flex gap-2">
                        <button onclick="navigator.clipboard.writeText(window.location.href); alert('Link copied!')" class="flex-1 py-2 rounded-lg border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800 text-gray-600 dark:text-gray-300 transition-colors">
                            Copy Link
                        </button>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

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
    "item": "{{ route('courses') }}"
  }, {
    "@@type": "ListItem",
    "position": 3,
    "name": "{{ $course->title }}",
    "item": "{{ url()->current() }}"
  }]
}
</script>

<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "Course",
  "name": "{{ $course->title }}",
  "description": "{{ $course->description }}",
  "provider": {
    "@@type": "Organization",
    "name": "BestUpSkill",
    "sameAs": "{{ route('home') }}"
  },
  "isAccessibleForFree": true,
  "hasCourseInstance": {
    "@@type": "CourseInstance",
    "courseMode": "online",
    "courseWorkload": "Self-paced"
  }
}
</script>
@endpush