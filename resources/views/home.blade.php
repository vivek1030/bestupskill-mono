@extends('layouts.app')

@section('title', 'BestUpSkill - Master Real-World Tech Skills')
@section('meta_description', 'Learn by building. Master JavaScript, Python, and more through project-based courses.')

@section('content')

<!-- 🔍 Hero Section -->
<section class="bg-white pt-24 pb-20 relative overflow-hidden">
    <!-- Sophisticated Background Elements -->
    <div class="absolute inset-0 bg-grid-slate-100 [mask-image:linear-gradient(0deg,white,rgba(255,255,255,0.5))] bg-[length:30px_30px]"></div>
    <div class="absolute -top-24 -left-24 w-96 h-96 bg-teal-50 rounded-full blur-3xl opacity-50"></div>
    <div class="absolute top-1/2 -right-24 w-72 h-72 bg-indigo-50 rounded-full blur-3xl opacity-50"></div>

    <div class="max-w-5xl mx-auto px-4 text-center relative z-10">
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-teal-50 border border-teal-100 text-teal-700 text-xs font-bold mb-8">
            <span class="relative flex h-2 w-2">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-teal-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-teal-500"></span>
            </span>
            Free Project-Based Curriculum
        </div>

        <h1 class="text-4xl md:text-6xl font-black text-slate-900 mb-8 tracking-tight leading-[1.1]">
            Master Real-World Tech Skills, <br class="hidden md:block" /> 
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-600 to-emerald-600">Practical Tech. Clear Tutorials.</span>
        </h1>

        <p class="text-lg text-slate-500 max-w-2xl mx-auto mb-10 leading-relaxed">
           No more endless tutorials—learn with purpose and <br class="hidden md:block" /> build real-world skills.
        </p>

        <!-- Search Bar -->
        <form action="{{ route('courses') }}" method="GET" class="relative max-w-2xl mx-auto mb-12 group">
            <div class="absolute -inset-1 bg-gradient-to-r from-teal-500/20 to-emerald-500/20 rounded-full blur opacity-0 group-focus-within:opacity-100 transition duration-300"></div>
            <div class="relative flex items-center bg-white rounded-full shadow-[0_8px_30px_rgb(0,0,0,0.06)] border border-gray-100 p-1.5 focus-within:border-teal-500/50 transition-all">
                <div class="pl-5 text-gray-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" 
                       name="search"
                       placeholder="Search projects (e.g. 'React API', 'Python Automation')..." 
                       class="w-full px-4 py-4 rounded-full text-lg text-gray-800 placeholder-gray-400 focus:outline-none bg-transparent">
                <button type="submit" class="px-8 py-3.5 bg-slate-900 hover:bg-black text-white rounded-full font-bold transition-all shadow-md active:scale-95">
                    Search
                </button>
            </div>
        </form>

        <!-- Quick Filters (Pills) -->
        <div class="flex flex-wrap justify-center gap-2">
            <a href="{{ route('home').'#courses' }}" 
               class="px-5 py-2.5 rounded-full border border-gray-100 bg-white text-sm font-bold text-gray-600 hover:border-teal-500 hover:text-teal-600 hover:bg-teal-50 transition-all shadow-sm">
                All Tracks
            </a>
            @foreach ($categories as $cat)
            <a href="{{ route('home') . '?cat=' . $cat.'#courses' }}" 
               class="px-5 py-2.5 rounded-full border border-gray-100 bg-white text-sm font-bold text-gray-600 hover:border-teal-500 hover:text-teal-600 hover:bg-teal-50 transition-all shadow-sm">
                {{ $cat }}
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- 🚀 Explore Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
            <div>
                <h2 class="text-3xl font-black text-slate-900 tracking-tight">Curated Learning Paths</h2>
                <p class="text-slate-500 mt-2">Step-by-step tracks from beginner to advanced.</p>
            </div>
        </div>
        
        <div class="grid md:grid-cols-2 gap-8">
            @foreach($featuredCategories as $index => $featCat)
                <a href="{{ route('courses') }}?cat={{ Str::slug($featCat) }}" class="group relative overflow-hidden rounded-[2rem] h-72 shadow-2xl transition-all duration-500 hover:-translate-y-2">
                    @if($loop->first)
                        <div class="absolute inset-0 bg-gradient-to-br from-indigo-600 via-blue-700 to-indigo-900"></div>
                        <!-- Glassy effect -->
                        <div class="absolute -right-20 -top-20 w-64 h-64 bg-white/10 rounded-full blur-3xl group-hover:bg-white/20 transition-all duration-700"></div>
                    @else
                        <div class="absolute inset-0 bg-gradient-to-br from-teal-500 via-emerald-600 to-teal-800"></div>
                        <div class="absolute -right-20 -top-20 w-64 h-64 bg-white/10 rounded-full blur-3xl group-hover:bg-white/20 transition-all duration-700"></div>
                    @endif
                    
                    <div class="relative h-full flex flex-col justify-center p-12">
                        <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center text-white mb-6 border border-white/30">
                            <span class="text-xl font-black">{{ substr($featCat, 0, 1) }}</span>
                        </div>
                        <h3 class="text-4xl font-black text-white mb-4 tracking-tight">{{ $featCat }}</h3>
                        <div class="mt-auto flex items-center gap-2 text-white font-bold group-hover:gap-4 transition-all">
                            Explore Track
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- 📚 Courses List -->
<section id="courses" class="py-24 bg-slate-50 relative border-t border-gray-100">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-end mb-12">
            <div>
                <h2 class="text-3xl font-black text-slate-900 tracking-tight">Recent Tutorials</h2>
                <p class="text-slate-500 mt-2">The latest hands-on challenges added to our platform.</p>
            </div>
            <a href="{{ route('courses') }}" class="group flex items-center gap-2 text-teal-600 font-black hover:text-teal-700 transition-colors">
                View All Tutorials
                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($courses as $course)
            <div class="group flex flex-col bg-white rounded-[2rem] border border-slate-100 overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 hover:-translate-y-2">
                <!-- Thumbnail -->
                <div class="h-48 relative overflow-hidden bg-slate-900">
                     @php
                        $gradients = [
                            'from-indigo-600 to-blue-700',
                            'from-emerald-500 to-teal-600',
                            'from-rose-500 to-orange-600',
                            'from-purple-600 to-indigo-700',
                            'from-cyan-500 to-blue-600',
                        ];
                        $gradient = $gradients[$course->id % count($gradients)];
                     @endphp
                    <div class="absolute inset-0 bg-gradient-to-br {{ $gradient }} opacity-90 group-hover:scale-110 transition-transform duration-700"></div>
                    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-white via-transparent to-transparent"></div>

                    <div class="absolute inset-0 flex flex-col items-center justify-center text-white">
                        <span class="text-4xl font-black opacity-30 select-none transform group-hover:scale-125 transition-transform duration-500">
                             {{ strtoupper(substr($course->category ?? 'JS', 0, 2)) }}
                        </span>
                    </div>
                    
                    @if($course->created_at->diffInDays(now()) < 30)
                    <div class="absolute top-5 left-5">
                        <span class="px-2.5 py-1 rounded-xl text-[10px] font-black uppercase tracking-widest bg-white/95 backdrop-blur-sm text-slate-900 shadow-xl">
                            New
                        </span>
                    </div>
                    @endif
                </div>

                <!-- Content Area -->
                <div class="p-8 flex-1 flex flex-col">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-widest bg-teal-50 text-teal-600 border border-teal-100/50">
                            {{ $course->category ?? 'Project' }}
                        </span>
                        <div class="flex items-center gap-1.5">
                            <div class="w-1.5 h-1.5 rounded-full {{ $course->difficulty_level == 3 ? 'bg-red-500' : ($course->difficulty_level == 2 ? 'bg-orange-500' : 'bg-emerald-500') }}"></div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $course->getDifficultyLevel() }}</span>
                        </div>
                    </div>

                    <h3 class="text-xl font-bold text-slate-900 mb-4 line-clamp-2 leading-tight group-hover:text-teal-600 transition-colors">
                        <a href="{{ route('courses').'/'.$course->getTitleSlug() }}">
                            {{ $course['title'] }}
                        </a>
                    </h3>
                    
                    <p class="text-sm text-slate-500 line-clamp-2 mb-8 leading-relaxed opacity-80">
                        {{ Str::limit(strip_tags($course->description), 100) }}
                    </p>
                    
                    <div class="mt-auto pt-6 border-t border-slate-50">
                        <a href="{{ route('courses').'/'.$course->getTitleSlug() }}" class="flex items-center justify-center w-full py-4 bg-slate-900 hover:bg-black text-white text-sm font-black uppercase tracking-widest rounded-2xl transition-all shadow-lg shadow-slate-900/10 active:scale-[0.98]">
                            View Tutorial
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 🌟 Must Explore -->
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Level Up Faster</h2>
            <p class="text-slate-500 mt-2">Exclusive tools and resources for BestUpSkill members.</p>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-8">
            <a href="{{ route('courses') }}" class="group relative bg-white rounded-[2rem] p-10 border border-slate-100 shadow-[0_4px_20px_-5px_rgba(0,0,0,0.05)] hover:shadow-2xl transition-all duration-300 flex flex-col gap-6 overflow-hidden">
                <div class="w-16 h-16 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-all duration-500">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                </div>
                <div>
                    <h3 class="font-black text-slate-900 text-xl mb-2">Trending Now</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">See what projects other developers are shipping today.</p>
                </div>
                <div class="mt-4 text-blue-600 font-bold flex items-center gap-2 group-hover:gap-4 transition-all">
                    Explore Trends <span class="text-xl">→</span>
                </div>
            </a>

            <a href="{{ route('page.playground') }}" class="group relative bg-white rounded-[2rem] p-10 border border-slate-100 shadow-[0_4px_20px_-5px_rgba(0,0,0,0.05)] hover:shadow-2xl transition-all duration-300 flex flex-col gap-6 overflow-hidden">
                <div class="w-16 h-16 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center group-hover:bg-purple-600 group-hover:text-white transition-all duration-500">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                </div>
                <div>
                    <h3 class="font-black text-slate-900 text-xl mb-2">Code Playground</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">Test your snippets in our browser-based IDE.</p>
                </div>
                <div class="mt-4 text-purple-600 font-bold flex items-center gap-2 group-hover:gap-4 transition-all">
                    Open Editor <span class="text-xl">→</span>
                </div>
            </a>

            <a href="{{ route('blog.index') }}" class="group relative bg-white rounded-[2rem] p-10 border border-slate-100 shadow-[0_4px_20px_-5px_rgba(0,0,0,0.05)] hover:shadow-2xl transition-all duration-300 flex flex-col gap-6 overflow-hidden">
                <div class="w-16 h-16 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center group-hover:bg-teal-600 group-hover:text-white transition-all duration-500">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                </div>
                <div>
                    <h3 class="font-black text-slate-900 text-xl mb-2">Tech Blog</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">Stay updated with the latest in software engineering.</p>
                </div>
                <div class="mt-4 text-teal-600 font-bold flex items-center gap-2 group-hover:gap-4 transition-all">
                    Read Articles <span class="text-xl">→</span>
                </div>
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