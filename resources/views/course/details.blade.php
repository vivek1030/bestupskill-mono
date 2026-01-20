@extends('layouts.app')

@section('title', $course->title . ' Tutorial | BestUpSkill')

@section('meta_description', $course->description)

@section('content')

<!-- Hero Section -->
<section class="relative overflow-hidden text-center mb-20 max-w-6xl mx-auto px-6 py-20 md:py-24 mt-4">
    <div class="absolute inset-0 bg-gradient-to-br from-teal-600 via-cyan-700 to-teal-800 rounded-3xl animate-gradient-x opacity-95"></div>
    <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmZmZmYiIGZpbGwtb3BhY2l0eT0iMC4xIj48cGF0aCBkPSJNMzYgMzRjMC0yLjIxLTEuNzktNC00LTRzLTQgMS43OS00IDQgMS43OSA0IDQgNCA0LTEuNzkgNC00em0wLTIwYzAtMi4yMS0xLjc5LTQtNC00cy00IDEuNzktNCA0IDEuNzkgNCA0IDQgNC0xLjc5IDQtNHoiLz48L2c+PC9nPjwvc3ZnPg==')] opacity-10 rounded-3xl"></div>

    <div class="relative z-10">
        <!-- Badge -->
        <div class="inline-flex items-center gap-2 px-4 py-2 mb-6 bg-white/20 backdrop-blur-sm rounded-full border border-white/30">
            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
            </svg>
            <span class="text-sm font-semibold text-white">Featured Course</span>
        </div>

        <h1 class="text-4xl md:text-6xl font-extrabold mb-6 tracking-tight text-white drop-shadow-2xl leading-tight">
            {{ $course->title }}
        </h1>
        <p class="max-w-2xl mx-auto text-base md:text-lg font-light mb-10 leading-relaxed text-white/90 drop-shadow-lg">
            {{ $course->description }}
        </p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="#lessons"
                class="group inline-flex items-center bg-white text-teal-700 font-semibold px-8 py-4 rounded-2xl shadow-2xl hover:shadow-white/20 hover:scale-105 transition-all duration-300 focus:outline-none focus:ring-4 focus:ring-white/50">
                <span>Start Learning Now</span>
                <svg class="ml-2 w-5 h-5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14M12 5l7 7-7 7"></path>
                </svg>
            </a>

            <button class="inline-flex items-center gap-2 text-white font-medium px-8 py-4 rounded-2xl border-2 border-white/30 hover:bg-white/10 hover:border-white/50 backdrop-blur-sm transition-all duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                </svg>
                <span>Save for Later</span>
            </button>
        </div>

        <!-- Stats -->
        <div class="flex flex-wrap items-center justify-center gap-8 mt-12 text-white">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z" />
                </svg>
                <span class="text-sm font-medium">{{ count($lessons) }} Lessons</span>
            </div>
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                </svg>
                <span class="text-sm font-medium">Self-paced</span>
            </div>
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M6 2a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V7.414A2 2 0 0015.414 6L12 2.586A2 2 0 0010.586 2H6zm5 6a1 1 0 10-2 0v3.586l-1.293-1.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 11.586V8z" clip-rule="evenodd" />
                </svg>
                <span class="text-sm font-medium">Free resources</span>
            </div>
        </div>
    </div>
</section>

<!-- Lessons Section -->
<section id="lessons" class="max-w-7xl mx-auto px-6 py-16">
    <div class="mb-12 text-center">
        <div class="inline-block px-4 py-1.5 mb-4 bg-teal-100 text-teal-700 rounded-full text-sm font-semibold">
            Curriculum
        </div>
        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Course Lessons</h2>
        <p class="text-gray-600 text-lg max-w-2xl mx-auto">Explore expertly crafted lessons that take you from beginner to confident coder.</p>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($lessons as $index => $lesson)
        <a href="{{ route('courses.lesson', ['course' => $course->getTitleSlug(), 'lesson' => $lesson->title]) }}"
            class="group relative flex flex-col p-6 bg-white rounded-2xl shadow-sm border border-gray-200 hover:shadow-xl hover:border-teal-200 transition-all duration-300 hover:-translate-y-1 overflow-hidden">

            <!-- Lesson Number Badge -->
            <div class="absolute top-4 right-4 w-10 h-10 bg-gradient-to-br from-teal-500 to-cyan-600 rounded-full flex items-center justify-center text-white text-sm font-bold shadow-lg">
                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
            </div>

            <!-- Icon -->
            <div class="w-12 h-12 mb-4 bg-teal-100 rounded-xl flex items-center justify-center group-hover:bg-teal-200 transition-colors duration-300">
                <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>

            <h3 class="text-xl font-semibold text-gray-900 mb-3 group-hover:text-teal-700 transition-colors duration-300">
                {{ $lesson->title }}
            </h3>

            <div class="mt-auto pt-4 border-t border-gray-100">
                <span class="text-sm font-medium text-teal-600 flex items-center gap-2 group-hover:gap-3 transition-all duration-300">
                    <span>Start lesson</span>
                    <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14M12 5l7 7-7 7"></path>
                    </svg>
                </span>
            </div>

            <!-- Hover gradient effect -->
            <div class="absolute inset-0 bg-gradient-to-br from-teal-500/5 to-cyan-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none rounded-2xl"></div>
        </a>
        @endforeach
    </div>
</section>

<!-- FAQ Section -->
<section class="max-w-4xl mx-auto px-6 py-16">
    <div class="mb-12 text-center">
        <div class="inline-block px-4 py-1.5 mb-4 bg-cyan-100 text-cyan-700 rounded-full text-sm font-semibold">
            Support
        </div>
        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Frequently Asked Questions</h2>
        <p class="text-gray-600 text-lg max-w-lg mx-auto">Everything you want to know about this course, answered clearly.</p>
    </div>

    <div class="space-y-4" x-data="{ openIndex: null }">
        @foreach (config('faqs.course_Details') as $index => $faq)
        <div class="group rounded-2xl bg-white border border-gray-200 hover:border-teal-200 hover:shadow-md transition-all duration-300 overflow-hidden">
            <button
                @click="openIndex = openIndex === {{ $index }} ? null : {{ $index }}"
                class="w-full flex justify-between items-center p-6 text-left focus:outline-none">
                <span class="text-base md:text-lg font-semibold text-gray-900 pr-8" :class="openIndex === {{ $index }} ? 'text-teal-700' : ''">
                    {{ $faq['question'] }}
                </span>
                <div class="flex-shrink-0 w-8 h-8 bg-teal-100 rounded-full flex items-center justify-center transition-all duration-300"
                    :class="openIndex === {{ $index }} ? 'bg-teal-600 rotate-180' : 'group-hover:bg-teal-200'">
                    <svg class="w-5 h-5 transition-colors duration-300"
                        :class="openIndex === {{ $index }} ? 'text-white' : 'text-teal-600'"
                        fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
            </button>
            <div
                x-show="openIndex === {{ $index }}"
                x-collapse
                class="border-t border-gray-100">
                <div class="p-6 pt-4 text-gray-700 leading-relaxed">
                    {{ $faq['answer'] }}
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>

<!-- CTA Section -->
<section class="max-w-5xl mx-auto px-6 py-16 mb-16">
    <div class="relative overflow-hidden bg-gradient-to-r from-teal-600 to-cyan-700 rounded-3xl p-8 md:p-12 text-center shadow-2xl">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmZmZmYiIGZpbGwtb3BhY2l0eT0iMC4xIj48cGF0aCBkPSJNMzYgMzRjMC0yLjIxLTEuNzktNC00LTRzLTQgMS43OS00IDQgMS43OSA0IDQgNCA0LTEuNzkgNC00em0wLTIwYzAtMi4yMS0xLjc5LTQtNC00cy00IDEuNzktNCA0IDEuNzkgNCA0IDQgNC0xLjc5IDQtNHoiLz48L2c+PC9nPjwvc3ZnPg==')] opacity-10"></div>

        <div class="relative z-10">
            <h3 class="text-2xl md:text-3xl font-bold text-white mb-4">Ready to Level Up Your Skills?</h3>
            <p class="text-white/90 text-lg mb-8 max-w-2xl mx-auto">Join thousands of learners who have transformed their careers with our courses.</p>
            <a href="#lessons" class="inline-flex items-center gap-2 bg-white text-teal-700 font-semibold px-8 py-4 rounded-2xl shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-300">
                <span>Start Your Journey</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
            </a>
        </div>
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

@push('styles')
<style>
    @keyframes gradient-x {

        0%,
        100% {
            background-position: 0% 50%;
        }

        50% {
            background-position: 100% 50%;
        }
    }

    .animate-gradient-x {
        background-size: 200% 200%;
        animation: gradient-x 15s ease infinite;
    }
</style>
@endpush