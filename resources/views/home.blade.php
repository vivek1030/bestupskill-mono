@extends('layouts.app')

@section('title', 'BestUpSkill - Free Project-Based Coding Courses in JavaScript, Python, Go, Rust & More')
@section('meta_description', 'BestUpSkill helps you master real-world tech skills through 100% free, project-based courses in JavaScript, Python, Java, Go, Rust, and TypeScript. Learn by building real projects and grow your developer career.')

@push('styles')
<style>
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    .animate-float {
        animation: float 6s ease-in-out infinite;
    }
    .animation-delay-1000 { animation-delay: 1s; }
    .animation-delay-2000 { animation-delay: 2s; }
</style>
@endpush

@section('content')

<!-- 🟢 Enhanced Hero Section -->
<section class="relative pt-32 pb-20 overflow-hidden bg-gray-900 text-white min-h-[85vh] flex items-center">
    <!-- Modern Gradient Background -->
    <div class="absolute inset-0 bg-gradient-to-br from-gray-900 via-gray-800 to-teal-900"></div>
    <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20 brightness-100 contrast-150 mix-blend-overlay"></div>
    
    <!-- Decorative Blobs -->
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-teal-500/20 rounded-full blur-3xl filter animate-pulse"></div>
    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-purple-500/10 rounded-full blur-3xl filter animate-pulse animation-delay-2000"></div>

    <div class="max-w-7xl px-6 mx-auto grid lg:grid-cols-2 gap-16 items-center relative z-10">
        <!-- Text Content -->
        <div class="space-y-8">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 text-xs font-semibold text-teal-300 bg-teal-900/40 border border-teal-500/30 rounded-full backdrop-blur-md">
                <span class="relative flex h-2 w-2">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-teal-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2 w-2 bg-teal-500"></span>
                </span>
                <span>100% Free • No Credit Card Required</span>
            </div>

            <h1 class="text-5xl sm:text-6xl lg:text-7xl font-extrabold leading-tight tracking-tight">
                Master <span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-400 to-emerald-400">Real-World</span> Tech Skills
            </h1>
            
            <p class="text-lg sm:text-xl text-gray-300 max-w-xl leading-relaxed">
                Stop watching endless tutorials. Start building. Project-based coding courses in JavaScript, Python, Go, Rust, and more.
            </p>

            <div class="flex flex-col sm:flex-row gap-4">
                <a href="#courses"
                    class="group px-8 py-4 font-bold text-gray-900 bg-teal-400 rounded-xl shadow-[0_0_20px_rgba(45,212,191,0.3)] hover:bg-teal-300 hover:shadow-[0_0_30px_rgba(45,212,191,0.5)] hover:scale-[1.02] transition-all duration-300 flex items-center justify-center gap-2">
                    <span>Start Learning Now</span>
                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </a>
                
                @guest
                <a href="{{ route('register') }}"
                    class="group px-8 py-4 font-semibold text-white border border-gray-600 bg-gray-800/50 hover:bg-gray-700/50 hover:border-gray-500 rounded-xl backdrop-blur-sm transition-all duration-300 flex items-center justify-center gap-2">
                    <span>Create Free Account</span>
                </a>
                @endguest
            </div>

            <div class="pt-4 flex items-center gap-6 text-sm font-medium text-gray-400">
                <div class="flex items-center gap-2">
                    <div class="p-1 rounded-full bg-teal-900/50 text-teal-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <span>Project-based</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="p-1 rounded-full bg-teal-900/50 text-teal-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <span>Career-focused</span>
                </div>
            </div>
        </div>

        <!-- Hero Visual/Grid -->
        <div class="hidden lg:block relative">
            <!-- Code Editor Mockup Effect -->
            <div class="relative z-10 bg-gray-900/80 backdrop-blur-md border border-gray-700/50 rounded-2xl p-6 shadow-2xl transform rotate-3 hover:rotate-0 transition-all duration-500 group">
                 <div class="flex items-center gap-2 mb-4">
                    <div class="w-3 h-3 rounded-full bg-red-500"></div>
                    <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                    <div class="w-3 h-3 rounded-full bg-green-500"></div>
                </div>
                <div class="space-y-3 font-mono text-sm">
                    <div class="flex gap-2">
                        <span class="text-purple-400">const</span>
                        <span class="text-blue-400">learner</span>
                        <span class="text-white">=</span>
                        <span class="text-yellow-300">{</span>
                    </div>
                    <div class="pl-4 flex gap-2">
                        <span class="text-blue-300">goal:</span>
                        <span class="text-green-300">'Master Fullstack Dev'</span><span class="text-white">,</span>
                    </div>
                    <div class="pl-4 flex gap-2">
                        <span class="text-blue-300">platform:</span>
                        <span class="text-green-300">'BestUpSkill'</span><span class="text-white">,</span>
                    </div>
                     <div class="pl-4 flex gap-2">
                        <span class="text-blue-300">cost:</span>
                        <span class="text-purple-400">0</span>
                    </div>
                    <div class="text-yellow-300">};</div>
                    <div class="flex gap-2 pt-2">
                         <span class="text-purple-400">await</span>
                         <span class="text-blue-400">learner</span><span class="text-white">.</span><span class="text-yellow-300">startLearning</span><span class="text-white">();</span>
                    </div>
                </div>
                
                <!-- Floating Tech Badges -->
                <div class="absolute -right-8 -top-8 p-3 bg-gray-800 rounded-xl border border-gray-700 shadow-xl animate-float">
                     <div class="w-10 h-10 flex items-center justify-center text-yellow-400 font-bold text-xl">JS</div>
                </div>
                <div class="absolute -left-8 -bottom-8 p-3 bg-gray-800 rounded-xl border border-gray-700 shadow-xl animate-float animation-delay-1000">
                     <div class="w-10 h-10 flex items-center justify-center text-blue-400 font-bold text-xl">PY</div>
                </div>
                 <div class="absolute right-10 -bottom-12 p-3 bg-gray-800 rounded-xl border border-gray-700 shadow-xl animate-float animation-delay-2000">
                     <div class="w-10 h-10 flex items-center justify-center text-cyan-400 font-bold text-xl">GO</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 📊 Stats Section -->
<section class="py-10 border-b border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-950">
    <div class="max-w-7xl px-6 mx-auto">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center divide-x divide-gray-200 dark:divide-gray-800">
            <div>
                <p class="text-3xl font-bold text-gray-900 dark:text-white">10k+</p>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Active Students</p>
            </div>
            <div>
                <p class="text-3xl font-bold text-gray-900 dark:text-white">50+</p>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Free Courses</p>
            </div>
            <div>
                <p class="text-3xl font-bold text-gray-900 dark:text-white">100k+</p>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Projects Built</p>
            </div>
            <div>
                <p class="text-3xl font-bold text-gray-900 dark:text-white">4.9/5</p>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">User Rating</p>
            </div>
        </div>
    </div>
</section>

<!-- 🧭 Features Grid -->
<section id="features" class="py-24 bg-gray-50 dark:bg-gray-900">
    <div class="max-w-7xl px-6 mx-auto">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white sm:text-4xl">Why Learn with Us?</h2>
            <p class="mt-4 text-gray-600 dark:text-gray-400 text-lg">
                We strip away the fluff. No long lectures about theory—just practical, hands-on building from day one.
            </p>
        </div>

        @php
        $features = [
            [
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>',
                'title' => 'Project-Based',
                'desc' => 'Learn by doing. Build real applications like APIs, dashboards, and clones.',
                'color' => 'bg-blue-50 text-blue-600 dark:bg-blue-900/20 dark:text-blue-400'
            ],
            [
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>',
                'title' => 'Completely Free',
                'desc' => 'Education should be accessible. No paywalls, no hidden fees. Just code.',
                'color' => 'bg-green-50 text-green-600 dark:bg-green-900/20 dark:text-green-400'
            ],
            [
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>',
                'title' => 'Fast-Track',
                'desc' => 'Curated paths to get you from beginner to job-ready without wasting time.',
                'color' => 'bg-amber-50 text-amber-600 dark:bg-amber-900/20 dark:text-amber-400'
            ]
        ];
        @endphp

        <div class="grid md:grid-cols-3 gap-8">
            @foreach ($features as $feature)
            <div class="p-8 bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                <div class="w-12 h-12 rounded-lg {{ $feature['color'] }} flex items-center justify-center mb-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        {!! $feature['icon'] !!}
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">{{ $feature['title'] }}</h3>
                <p class="text-gray-600 dark:text-gray-400 leading-relaxed">{{ $feature['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 📚 Courses Section -->
<section id="courses" class="py-24 bg-white dark:bg-gray-950">
    <div class="max-w-7xl px-6 mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6">
            <div>
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white sm:text-4xl">Explore Courses</h2>
                <p class="mt-2 text-gray-600 dark:text-gray-400">Start building your portfolio today.</p>
            </div>
            
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('home').'#courses' }}"
                    class="px-4 py-2 text-sm font-medium rounded-full transition-all border
                    {{ is_null($currentCategory) 
                        ? 'bg-teal-600 text-white border-teal-600' 
                        : 'bg-white text-gray-600 border-gray-200 hover:border-teal-500 hover:text-teal-600 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700' }}">
                    All
                </a>
                @foreach ($category as $cat)
                <a href="{{ route('home') . '?cat=' . $cat.'#courses' }}"
                    class="px-4 py-2 text-sm font-medium rounded-full transition-all border
                    {{ $currentCategory === $cat
                        ? 'bg-teal-600 text-white border-teal-600'
                        : 'bg-white text-gray-600 border-gray-200 hover:border-teal-500 hover:text-teal-600 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700' }}">
                    {{ $cat }}
                </a>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($courses as $course)
            <article class="flex flex-col h-full bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 hover:border-teal-500/50 hover:shadow-xl transition-all duration-300 group">
                
                <div class="p-6 flex-1 flex flex-col">
                    <!-- Header -->
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-12 h-12 bg-teal-50 dark:bg-teal-900/20 rounded-xl flex items-center justify-center group-hover:bg-teal-100 dark:group-hover:bg-teal-900/40 transition-colors">
                            <span class="text-lg font-bold text-teal-600 dark:text-teal-400">
                                {{ substr($course->topic->name ?? 'C', 0, 1) }}
                            </span>
                        </div>
                        <span class="px-2.5 py-1 text-xs font-semibold text-teal-700 bg-teal-50 dark:text-teal-300 dark:bg-teal-900/30 rounded-full border border-teal-100 dark:border-teal-800">
                            {{ $course->category ?? 'General' }}
                        </span>
                    </div>

                    <!-- Body -->
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2 line-clamp-2 group-hover:text-teal-600 dark:group-hover:text-teal-400 transition-colors">
                        {{ $course['title'] }}
                    </h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm mb-6 line-clamp-3 leading-relaxed flex-1">
                        {{ Str::limit($course['description'], 120) }}
                    </p>

                    <!-- Footer -->
                    <div class="pt-5 border-t border-gray-100 dark:border-gray-800 mt-auto flex items-center justify-between">
                        <div class="flex items-center gap-3 text-xs font-medium text-gray-500 dark:text-gray-400">
                            <span class="flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ $course->getDifficultyLevel() }}
                            </span>
                            <span class="w-1 h-1 rounded-full bg-gray-300 dark:bg-gray-700"></span>
                            <span class="{{ $course->is_paid == 0 ? 'text-green-600 dark:text-green-400' : 'text-purple-600 dark:text-purple-400' }}">
                                {{ $course->is_paid == 0 ? 'Free' : 'Premium' }}
                            </span>
                        </div>
                        
                        <a href="{{ route('courses').'/'.$course->getTitleSlug() }}"
                            class="inline-flex items-center gap-1 text-sm font-bold text-teal-600 hover:text-teal-700 dark:text-teal-400 dark:hover:text-teal-300 transition-colors">
                            Start
                            <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
        
        <div class="mt-12 text-center">
             <a href="{{ route('courses') }}" class="inline-flex items-center gap-2 text-teal-600 font-semibold hover:text-teal-700">
                View All Courses
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
             </a>
        </div>
    </div>
</section>

<!-- ⚡ CTA Section -->
<section class="py-24 relative overflow-hidden bg-teal-600">
    <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20 mix-blend-overlay"></div>
    <div class="max-w-4xl px-6 mx-auto text-center relative z-10">
        <h2 class="text-4xl font-bold text-white mb-6">Ready to level up your career?</h2>
        <p class="text-teal-100 text-lg mb-10 max-w-2xl mx-auto">
            Join thousands of developers building their future with BestUpSkill. Open source, free forever, and community driven.
        </p>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            @guest
            <a href="{{ route('register') }}" class="px-8 py-4 bg-white text-teal-900 font-bold rounded-xl shadow-xl hover:bg-gray-50 transition-colors">
                Get Started for Free
            </a>
            @endguest
            <a href="{{ route('courses') }}" class="px-8 py-4 bg-teal-700 text-white font-semibold rounded-xl border border-teal-500 hover:bg-teal-800 transition-colors">
                Browse Courses
            </a>
        </div>
    </div>
</section>

<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "Organization",
  "name": "BestUpSkill",
  "url": "{{ route('home') }}",
  "logo": "{{ asset('img/logo.png') }}",
  "description": "BestUpSkill provides free, project-based coding courses to help you master real-world tech skills.",
  "sameAs": []
}
</script>

@endsection