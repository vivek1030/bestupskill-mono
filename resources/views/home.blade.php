@extends('layouts.app')

@section('title', 'BestUpSkill – Free Project-Based Coding Courses in JavaScript, Python, Go, Rust & More')

@section('meta_description', 'BestUpSkill helps you master real-world tech skills through 100% free, project-based courses in JavaScript, Python, Java, Go, Rust, and TypeScript. Learn by building real projects and grow your developer career.')
@section('content')
<section class="relative py-16 overflow-hidden text-white bg-gradient-to-br from-teal-700 via-teal-600 to-teal-500">
    <svg class="absolute top-0 right-0 w-80 h-80 opacity-30 pointer-events-none" viewBox="0 0 200 200" aria-hidden="true">
        <circle cx="100" cy="100" r="80" fill="#0ea5a4"></circle>
    </svg>

    <div class="max-w-6xl px-4 mx-auto grid md:grid-cols-2 gap-10 items-center">
        <div>
            <h2 class="text-4xl sm:text-5xl font-extrabold leading-tight drop-shadow-lg">
                Learn tech skills<br>that get results — free.
            </h2>
            <p class="mt-4 text-lg text-teal-50/90 max-w-xl">
                Project-based courses in Java, JavaScript, Python, Go, Rust, TypeScript and more.
                Build a portfolio employers notice.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="#courses"
                    class="px-5 py-3 font-semibold text-teal-700 bg-white rounded-xl shadow transition hover:scale-105 hover:bg-teal-50">
                    Browse courses
                </a>
                <button @click="showSignup=true"
                    class="px-5 py-3 border rounded-xl border-white/30 text-white shadow transition hover:bg-teal-700">
                    Create free account
                </button>
            </div>
            <div class="mt-6 text-sm text-teal-100/80">
                100% free content • Focus on projects • No certificate required
            </div>
        </div>

        <div class="hidden md:block">
            <div class="grid grid-cols-2 gap-4">
                <article class="p-4 rounded-xl bg-white/80 backdrop-blur-sm border border-white/20 shadow-md hover:shadow-lg hover:bg-white/90 transition">
                    <div class="flex items-center gap-4">
                        <div class="flex items-center justify-center w-12 h-12 text-lg font-bold text-white rounded-lg bg-gradient-to-br from-indigo-500 to-purple-500 shadow-sm">
                            JS
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">JavaScript — Projects</h3>
                            <p class="mt-1 text-sm text-gray-600">To-Do App, Weather App</p>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>

<section id="features" class="py-20 bg-gradient-to-b from-white to-teal-50/30">
    <div class="max-w-6xl px-4 mx-auto">
        <!-- Heading -->
        <div class="max-w-2xl mx-auto text-center">
            <h2 class="text-3xl font-bold text-gray-900 sm:text-4xl">Why learners choose UpSkill</h2>
            <p class="mt-3 text-gray-600">
                Courses built around projects, compact lessons, and clear steps to build your portfolio fast.
            </p>
        </div>

        <!-- Features grid -->
        <div class="grid grid-cols-1 gap-6 mt-12 md:grid-cols-3">
            @php
            $features = [
            [
            'title' => 'Project-based',
            'desc' => 'Every course gives you hands-on projects to show your real skills.',
            'icon' => '
            <path stroke-width="2" d="M12 6v6l4 2" />',
            ],
            [
            'title' => 'Free & Open',
            'desc' => 'No fees, access anytime. Focus on skill, not certification costs.',
            'icon' => '
            <path stroke-width="2" d="M10 12h4" />',
            ],
            [
            'title' => 'Short lessons',
            'desc' => 'Complete video and example lessons in a single evening.',
            'icon' => '
            <path stroke-width="2" d="M4 8h16" />',
            ],
            ];
            @endphp

            @foreach ($features as $feature)
            <div class="flex flex-col items-center p-6 bg-white/80 backdrop-blur-sm rounded-2xl border border-white/30 shadow-sm hover:shadow-lg hover:bg-white/90 transition">
                <svg class="w-10 h-10 mb-3 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    {!! $feature['icon'] !!}
                </svg>
                <h3 class="text-lg font-semibold text-gray-900">{{ $feature['title'] }}</h3>
                <p class="mt-2 text-sm text-gray-600 text-center">{{ $feature['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section id="courses" class="py-20 bg-gradient-to-b from-white to-gray-50 dark:from-gray-900 dark:to-gray-800">
    <div class="max-w-6xl px-4 mx-auto">
        <!-- Section header -->
        <div class="flex flex-col items-center justify-between sm:flex-row">
            <h2 class="mb-3 text-2xl font-bold text-gray-900 sm:mb-0 dark:text-white">Popular courses</h2>
            <a href="#" class="text-sm font-medium text-teal-600 hover:text-teal-700 dark:text-teal-400 dark:hover:text-teal-300 transition">
                See all courses →
            </a>
        </div>

        @php
        $courses = [
        [
        'title' => 'JavaScript — Beginner',
        'description' => 'Learn the foundations of JavaScript and start building interactive web apps.',
        'lessons' => '30 lessons • 4 projects',
        ],
        [
        'title' => 'Python — Basics',
        'description' => 'Start your Python journey with clear explanations and mini projects.',
        'lessons' => '18 lessons • 3 projects',
        ],
        [
        'title' => 'Java — Core Concepts',
        'description' => 'Master object-oriented programming and core Java principles.',
        'lessons' => '25 lessons • 5 projects',
        ],
        [
        'title' => 'Go — Backend Fundamentals',
        'description' => 'Build backend APIs using Go and understand concurrent programming.',
        'lessons' => '20 lessons • 4 projects',
        ],
        [
        'title' => 'TypeScript — Modern Apps',
        'description' => 'Upgrade your JavaScript skills and learn to type your front-end apps with TypeScript.',
        'lessons' => '22 lessons • 4 projects',
        ],
        [
        'title' => 'Rust — Systems Programming',
        'description' => 'Dive into systems programming and learn Rust’s safe and powerful syntax.',
        'lessons' => '15 lessons • 3 projects',
        ],
        ];
        @endphp

        <!-- Course cards -->
        <div class="grid grid-cols-1 gap-6 mt-8 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($courses as $course)
            <article class="flex flex-col p-6 bg-white/80 dark:bg-gray-800/70 border border-gray-200/50 dark:border-gray-700/50 rounded-2xl shadow-sm hover:shadow-lg hover:bg-white/90 dark:hover:bg-gray-800/90 backdrop-blur-sm transition">
                <div class="flex items-center justify-between">
                    <h3 class="font-semibold text-gray-900 dark:text-white">{{ $course['title'] }}</h3>
                    <span class="px-2 py-1 text-xs font-medium text-teal-700 border border-teal-200 bg-teal-50 rounded dark:text-teal-400 dark:border-teal-600/40 dark:bg-teal-900/30">
                        Free
                    </span>
                </div>

                <p class="mt-3 text-sm text-gray-600 dark:text-gray-400 leading-relaxed">
                    {{ $course['description'] }}
                </p>

                <p class="mt-3 text-xs font-medium text-gray-500 dark:text-gray-400">
                    {{ $course['lessons'] }}
                </p>

                <div class="flex gap-3 mt-6">
                    <a href="#" class="text-sm font-medium text-teal-600 hover:text-teal-700 hover:underline dark:text-teal-400 dark:hover:text-teal-300 transition">
                        Start course →
                    </a>
                    <button
                        @click="showSignup = true"
                        class="ml-auto px-3 py-2 text-sm border border-gray-200 dark:border-gray-700 rounded-md shadow-sm hover:bg-teal-50 dark:hover:bg-teal-800/40 transition">
                        Create account
                    </button>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>

@endsection