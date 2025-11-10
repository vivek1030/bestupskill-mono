@extends('layouts.app')

@section('title', 'BestUpSkill - Free Project-Based Coding Courses in JavaScript, Python, Go, Rust & More')
@section('meta_description', 'BestUpSkill helps you master real-world tech skills through 100% free, project-based courses in JavaScript, Python, Java, Go, Rust, and TypeScript. Learn by building real projects and grow your developer career.')

@push('styles')
<style>
    @keyframes float {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-10px);
        }
    }

    .animate-float {
        animation: float 6s ease-in-out infinite;
    }

    .animation-delay-1000 {
        animation-delay: 1s;
    }

    .animation-delay-2000 {
        animation-delay: 2s;
    }
</style>
@endpush

@section('content')

<!-- 🟢 Enhanced Hero Section -->
<section class="relative py-20 overflow-hidden text-white bg-gradient-to-br from-teal-700 via-teal-600 to-emerald-500">
    <!-- Animated background elements -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-10 left-10 w-20 h-20 rounded-full bg-white animate-pulse"></div>
        <div class="absolute top-1/3 right-1/4 w-16 h-16 rounded-full bg-white animate-pulse animation-delay-1000"></div>
        <div class="absolute bottom-20 left-1/3 w-12 h-12 rounded-full bg-white animate-pulse animation-delay-2000"></div>
    </div>

    <div class="absolute inset-0 opacity-20 bg-[radial-gradient(circle_at_30%_30%,white,transparent_60%)]"></div>

    <div class="max-w-6xl px-6 mx-auto grid md:grid-cols-2 gap-12 items-center relative z-10">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 mb-4 text-xs font-medium text-teal-800 bg-white/90 rounded-full backdrop-blur-sm">
                <span class="w-2 h-2 bg-teal-500 rounded-full animate-ping"></span>
                <span>100% Free • No Credit Card Required</span>
            </div>

            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight drop-shadow-md">
                Master <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-amber-200">In-Demand</span> Tech Skills
            </h1>
            <p class="mt-4 text-lg text-teal-50/90 max-w-xl">
                Hands-on, project-based coding courses in JavaScript, Python, Go, Rust, and TypeScript.
                Build a portfolio that gets you hired.
            </p>

            <div class="mt-8 flex flex-wrap gap-4">
                <a href="#courses"
                    class="group px-6 py-3 font-semibold text-teal-800 bg-white rounded-xl shadow-md hover:bg-teal-50 hover:scale-105 transition-all duration-300 flex items-center gap-2">
                    <span>Browse courses</span>
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </a>

                @guest
                <a href="{{ route('register') }}"
                    class="group px-6 py-3 border border-white/40 rounded-xl text-white shadow hover:bg-white/10 backdrop-blur-sm transition-all duration-300 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <span>Create free account</span>
                </a>
                @endguest
            </div>

            <div class="mt-8 flex items-center gap-4 text-sm text-teal-100/70">
                <div class="flex items-center gap-1">
                    <svg class="w-4 h-4 text-teal-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span>Project-based learning</span>
                </div>
                <div class="flex items-center gap-1">
                    <svg class="w-4 h-4 text-teal-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span>Real-world coding skills</span>
                </div>
            </div>
        </div>

        <div class="hidden md:block relative">
            <div class="absolute -top-6 -right-6 w-24 h-24 bg-gradient-to-r from-amber-400 to-orange-400 rounded-full blur-xl opacity-40 animate-pulse"></div>

            <div class="grid grid-cols-2 gap-4 relative z-10">
                @php
                $techStacks = [
                'JS' => ['title' => 'JavaScript Projects', 'color' => 'from-yellow-400 to-yellow-600'],
                'PY' => ['title' => 'Python Projects', 'color' => 'from-blue-500 to-indigo-600'],
                'GO' => ['title' => 'Go Projects', 'color' => 'from-cyan-500 to-blue-600'],
                'RS' => ['title' => 'Rust Projects', 'color' => 'from-orange-500 to-red-600']
                ];
                @endphp

                @foreach ($techStacks as $abbr => $stack)
                <article class="p-5 rounded-2xl bg-white/90 backdrop-blur-sm border border-white/30 shadow-md hover:shadow-xl hover:bg-white transition-all duration-300 transform hover:-translate-y-1 animate-float" style="animation-delay: {{ $loop->index * 0.5 }}s">
                    <div class="flex items-center gap-4">
                        <div class="flex items-center justify-center w-14 h-14 text-lg font-bold text-white rounded-xl bg-gradient-to-br {{ $stack['color'] }} shadow">
                            {{ $abbr }}
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">{{ $stack['title'] }}</h3>
                            <p class="mt-1 text-sm text-gray-600">Real projects to add to your GitHub</p>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- 🧭 Enhanced Features -->
<section id="features" class="py-20 bg-gradient-to-b from-white to-teal-50/30 dark:from-gray-900 dark:to-gray-800">
    <div class="max-w-6xl px-6 mx-auto text-center">
        <div class="inline-flex items-center gap-2 px-4 py-2 mb-3 text-sm font-medium text-teal-700 bg-teal-100 rounded-full dark:text-teal-300 dark:bg-teal-900/30">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
            </svg>
            <span>Why learners choose BestUpSkill</span>
        </div>

        <h2 class="text-3xl font-bold text-gray-900 dark:text-white sm:text-4xl">Learn Smarter, Build Faster</h2>
        <p class="mt-3 text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
            Our project-based approach ensures you gain practical skills that employers value
        </p>

        @php
        $features = [
        [
        'icon' => '
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        ',
        'title' => 'Project-Based Learning',
        'desc' => 'Every course gives you hands-on projects to show your skills.',
        'color' => 'text-purple-500'
        ],
        [
        'icon' => '
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
        ',
        'title' => 'Free & Open',
        'desc' => 'Access everything with no cost or sign-up barrier.',
        'color' => 'text-green-500'
        ],
        [
        'icon' => '
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
        ',
        'title' => 'Compact Lessons',
        'desc' => 'Learn faster with short, focused lessons.',
        'color' => 'text-orange-500'
        ],
        [
        'icon' => '
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H8a2 2 0 01-2-2V8a2 2 0 012-2V6"></path>
        ',
        'title' => 'Career Focused',
        'desc' => 'Skills that matter in today\'s job market.',
        'color' => 'text-blue-500'
        ],
        [
        'icon' => '
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
        ',
        'title' => 'Real GitHub Projects',
        'desc' => 'Build portfolio pieces that impress recruiters.',
        'color' => 'text-indigo-500'
        ],
        [
        'icon' => '
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
        ',
        'title' => 'Community Support',
        'desc' => 'Learn with peers and get help when you need it.',
        'color' => 'text-teal-500'
        ]
        ];
        @endphp

        <div class="grid grid-cols-1 gap-8 mt-12 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($features as $feature)
            <div class="group p-6 rounded-2xl bg-white/80 dark:bg-gray-800/70 border border-gray-200/50 dark:border-gray-700/50 shadow-sm hover:shadow-lg hover:scale-[1.03] transition-all duration-300">
                <div class="inline-flex items-center justify-center w-14 h-14 mb-4 rounded-xl bg-gradient-to-br from-gray-50 to-white dark:from-gray-700 dark:to-gray-800 group-hover:shadow-md transition-shadow">
                    <svg class="w-6 h-6 {{ $feature['color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        {!! $feature['icon'] !!}
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $feature['title'] }}</h3>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">{{ $feature['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 📚 Enhanced Courses Section -->
<section id="courses" class="py-20 bg-gradient-to-b from-white to-gray-50 dark:from-gray-900 dark:to-gray-800">
    <div class="max-w-6xl px-6 mx-auto">
        <div class="text-center mb-12">
            <div class="inline-flex items-center gap-2 px-4 py-2 mb-3 text-sm font-medium text-teal-700 bg-teal-100 rounded-full dark:text-teal-300 dark:bg-teal-900/30">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14v6"></path>
                </svg>
                <span>Start Learning Today</span>
            </div>
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white sm:text-4xl">Popular Courses</h2>
            <p class="mt-3 text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                Choose from our most popular project-based courses and start building your portfolio
            </p>
        </div>

        <div class="flex flex-col sm:flex-row justify-between items-center mb-10">
            <div class="flex items-center gap-4 mb-4 sm:mb-0">
                <button class="px-4 py-2 text-sm font-medium text-teal-600 bg-teal-50 rounded-lg dark:text-teal-400 dark:bg-teal-900/30 transition-all">
                    All Courses
                </button>
                <button class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-teal-600 dark:text-gray-400 dark:hover:text-teal-400 transition-all">
                    Beginner
                </button>
                <button class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-teal-600 dark:text-gray-400 dark:hover:text-teal-400 transition-all">
                    Advanced
                </button>
            </div>
            <a href="{{ route('courses') }}"
                class="group text-sm font-medium text-teal-600 hover:text-teal-700 dark:text-teal-400 dark:hover:text-teal-300 transition-all flex items-center gap-1">
                <span>See all courses</span>
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($courses as $course)
            <article class="group flex flex-col justify-between p-6 rounded-2xl bg-white/80 dark:bg-gray-800/70 border border-gray-200/50 dark:border-gray-700/50 shadow-sm hover:shadow-lg hover:-translate-y-2 transition-all duration-300">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-2">
                            @php
                            $languageIcons = [
                            'JavaScript' => '
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14v6"></path>
                            ',
                            'Python' => '
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            ',
                            'Go' => '
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                            ',
                            'Rust' => '
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            ',
                            'TypeScript' => '
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            ',
                            'Java' => '
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            '
                            ];
                            $icon = $languageIcons[$course->language] ?? '
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                            ';
                            $color = [
                            'JavaScript' => 'text-yellow-500',
                            'Python' => 'text-blue-500',
                            'Go' => 'text-cyan-500',
                            'Rust' => 'text-orange-500',
                            'TypeScript' => 'text-blue-600',
                            'Java' => 'text-red-500'
                            ][$course->language] ?? 'text-teal-500';
                            @endphp
                            <svg class="w-5 h-5 {{ $color }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                {!! $icon !!}
                            </svg>
                            <span class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ $course->language }}</span>
                        </div>
                        <span class="px-2 py-1 text-xs font-medium text-teal-700 border border-teal-200 bg-teal-50 rounded-full dark:text-teal-400 dark:border-teal-600/40 dark:bg-teal-900/30">
                            {{ $course->is_paid == 0 ? 'Free' : 'Paid' }}
                        </span>
                    </div>

                    <h3 class="font-semibold text-gray-900 dark:text-white text-lg">{{ $course['title'] }}</h3>
                    <p class="mt-3 text-sm text-gray-600 dark:text-gray-400 leading-relaxed">
                        {{ Str::limit($course['description'], 120) }}
                    </p>

                    <div class="mt-4 flex items-center justify-between text-xs text-gray-500 dark:text-gray-400">
                        <div class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>{{ $course->duration ?? 'Self-paced' }}</span>
                        </div>
                        <div class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <span>{{ $course->projects_count ?? '5' }} projects</span>
                        </div>
                    </div>
                </div>

                <a href="{{ route('courses').'/'.$course->getTitleSlug() }}"
                    class="mt-5 inline-flex items-center gap-2 text-sm font-medium text-teal-600 hover:text-teal-700 hover:underline dark:text-teal-400 dark:hover:text-teal-300 transition-all group-hover:gap-3">
                    <span>Start course</span>
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </a>
            </article>
            @endforeach
        </div>
    </div>
</section>

<!-- 🎯 CTA Section -->
<section class="py-20 bg-gradient-to-r from-teal-600 to-emerald-500 text-white">
    <div class="max-w-4xl px-6 mx-auto text-center">
        <h2 class="text-3xl font-bold sm:text-4xl">Ready to Start Your Coding Journey?</h2>
        <p class="mt-4 text-lg text-teal-50/90 max-w-2xl mx-auto">
            Join thousands of learners building real-world projects and advancing their careers
        </p>

        <div class="mt-8 flex flex-wrap gap-4 justify-center">
            @guest
            <a href="{{ route('register') }}"
                class="group px-8 py-4 font-semibold text-teal-800 bg-white rounded-xl shadow-md hover:bg-teal-50 hover:scale-105 transition-all duration-300 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
                <span>Get Started Free</span>
            </a>
            @endguest

            <a href="#courses"
                class="group px-8 py-4 border border-white/40 rounded-xl text-white shadow hover:bg-white/10 backdrop-blur-sm transition-all duration-300 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
                <span>Browse Courses</span>
            </a>
        </div>

        <p class="mt-6 text-sm text-teal-100/70 flex items-center justify-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
            </svg>
            No credit card required • 100% free forever
        </p>
    </div>
</section>

@endsection