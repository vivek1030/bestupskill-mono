@extends('profile.master')

@section('profile_page_content')

<div class="space-y-8">
    <!-- Welcome Card -->
    <div class="relative bg-white dark:bg-gray-900 rounded-[2.5rem] p-10 shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-teal-50 dark:bg-teal-900/10 rounded-full -mr-20 -mt-20 blur-3xl opacity-50"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-blue-50 dark:bg-blue-900/10 rounded-full -ml-20 -mb-20 blur-3xl opacity-50"></div>
        
        <div class="relative z-10">
            <h1 class="text-4xl md:text-5xl font-black text-gray-900 dark:text-white mb-4 tracking-tight leading-tight">
                Welcome back,<br><span class="text-teal-600">{{ Auth::user()->username }}!</span> 👋
            </h1>
            <p class="text-lg text-gray-500 dark:text-gray-400 font-medium max-w-xl mb-10 leading-relaxed">
                Your personal learning space is ready. Continue your journey and master the skills that matter.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('courses') }}" class="inline-flex items-center justify-center gap-2 bg-teal-600 hover:bg-teal-700 text-white px-8 py-4 rounded-2xl font-bold shadow-xl shadow-teal-500/20 transition-all hover:-translate-y-0.5 active:scale-95">
                    <span>Continue Learning</span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
                <a href="{{ route('blog.index') }}" class="inline-flex items-center justify-center gap-2 bg-slate-900 dark:bg-white dark:text-slate-900 text-white px-8 py-4 rounded-2xl font-bold transition-all hover:bg-slate-800 dark:hover:bg-slate-50 hover:-translate-y-0.5 active:scale-95">
                    <span>Read Articles</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Quick Info -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-900 p-8 rounded-[2rem] border border-gray-100 dark:border-gray-800 flex items-center gap-6">
            <div class="w-14 h-14 rounded-2xl bg-teal-50 dark:bg-teal-900/30 text-teal-600 dark:text-teal-400 flex items-center justify-center">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            </div>
            <div>
                <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Knowledge Hub</p>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white leading-tight">Project-Based Learning</h3>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-900 p-8 rounded-[2rem] border border-gray-100 dark:border-gray-800 flex items-center gap-6">
            <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <div>
                <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Community Power</p>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white leading-tight">Open Source Spirit</h3>
            </div>
        </div>
    </div>
</div>

@endsection