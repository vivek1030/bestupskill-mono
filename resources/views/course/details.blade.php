@extends('layouts.app')

@section('content')
<section class="relative overflow-hidden text-center mb-28 max-w-5xl mx-auto px-6 py-28 rounded-3xl shadow-2xl bg-gradient-to-r from-indigo-600 via-purple-700 to-pink-600 animate-gradient-x">
    <h1 class="text-6xl font-extrabold mb-6 tracking-tight text-white drop-shadow-lg">HTML for Beginners</h1>
    <p class="max-w-3xl mx-auto text-lg font-light mb-12 tracking-wide text-indigo-100 drop-shadow-sm">Kickstart your web development journey with semantic HTML5 essentials, structured for beginners and enthusiasts alike.</p>
    <a href="#lessons" class="inline-flex items-center bg-white text-indigo-700 font-semibold px-12 py-4 rounded-full shadow-xl hover:shadow-2xl hover:scale-105 transition transform focus:outline-none focus:ring-4 focus:ring-indigo-300">
        Start Learning Now
        <svg class="ml-3 w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
            <path d="M5 12h14M12 5l7 7-7 7"></path>
        </svg>
    </a>
</section>

<section id="lessons" class="max-w-7xl mx-auto px-6 py-20">
    <div class="mb-14 text-center">
        <h2 class="text-4xl font-bold text-gray-900 mb-3">Course Lessons</h2>
        <p class="text-gray-600 tracking-wide max-w-xl mx-auto">Explore expertly crafted lessons that take you from beginner to confident coder.</p>
    </div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-10">
        @foreach ([
        ['title' => 'Intro to HTML', 'lesson' => 113],
        ['title' => 'HTML Page Structure', 'lesson' => 114],
        ['title' => 'Text & Headings', 'lesson' => 115],
        ['title' => 'Links & Images', 'lesson' => 116],
        ['title' => 'HTML Lists', 'lesson' => 117],
        ['title' => 'Creating Tables', 'lesson' => 118],
        ['title' => 'Building Forms', 'lesson' => 119],
        ['title' => 'Semantic HTML5', 'lesson' => 120],
        ['title' => 'Basic HTML Styling', 'lesson' => 121],
        ['title' => 'Your First Page', 'lesson' => 122],
        ] as $lesson)
        <a href="/topic/{{ Str::slug($lesson['title']) }}?course_id=10&amp;lesson={{ $lesson['lesson'] }}"
            class="group relative flex flex-col justify-between p-8 bg-white rounded-3xl shadow-lg border border-gray-200 hover:ring-4 hover:ring-indigo-400 transition transform hover:-translate-y-1 hover:scale-105">
            <h3 class="text-2xl font-semibold text-indigo-700 mb-5 group-hover:text-indigo-900 transition">{{ $lesson['title'] }}</h3>
            <span class="text-gray-500 font-medium flex items-center gap-1 group-hover:text-indigo-600">
                Click to explore
                <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14M12 5l7 7-7 7"></path>
                </svg>
            </span>
        </a>
        @endforeach
    </div>
</section>

<section class="max-w-4xl mx-auto px-6 pb-20">
    <div class="mb-12 text-center">
        <h2 class="text-3xl font-bold text-gray-900 mb-4 tracking-wide">Frequently Asked Questions</h2>
        <p class="text-gray-600 tracking-wide max-w-lg mx-auto">Everything you want to know about this course, answered clearly.</p>
    </div>
    <div class="space-y-6">
        @foreach ([
        ['q' => 'Who is this course for?', 'a' => 'This course is for anyone looking to learn a new skill, whether you\'re a beginner or have some prior experience.'],
        ['q' => 'Is this course free?', 'a' => 'Yes, this course is completely free to access.'],
        ['q' => 'Do I get a certificate after completing the course?', 'a' => 'No, this course does not provide a certificate upon completion.'],
        ['q' => 'How long will it take to complete this tutorial?', 'a' => 'The time required depends on your pace, but most users complete it within a few hours to a few days.'],
        ['q' => 'Do I need any prior knowledge?', 'a' => 'No prior knowledge is required. The tutorial is designed to be beginner-friendly.'],
        ['q' => 'Can I access this tutorial anytime?', 'a' => 'Yes, you can access this tutorial anytime at your convenience.'],
        ] as $faq)
        <details class="group rounded-2xl p-6 bg-white shadow-md border border-gray-200 cursor-pointer hover:shadow-xl transition relative">
            <summary class="flex justify-between items-center text-lg font-semibold text-indigo-700 group-open:text-indigo-900">
                {{ $faq['q'] }}
                <svg class="transform transition-transform w-6 h-6 text-indigo-500 group-open:rotate-45" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 5v14m-7-7h14"></path>
                </svg>
            </summary>
            <p class="mt-4 text-gray-700 text-base">{{ $faq['a'] }}</p>
        </details>
        @endforeach
    </div>
</section>

@endsection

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