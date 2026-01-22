@extends('admin.master')

@section('title', 'Dashboard Overview')

@section('admin_page_content')

<!-- Header -->
<div class="mb-10">
    <h1 class="text-3xl font-black text-slate-900 tracking-tight">Dashboard Overview</h1>
    <p class="text-slate-500 mt-1">Welcome back, <span class="text-teal-600 font-semibold">{{ auth()->user()->username }}</span>! Here's what's happening today.</p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
    <!-- Total Users -->
    <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm transition-all hover:shadow-md group">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-teal-50 text-teal-600 rounded-2xl flex items-center justify-center transition-colors group-hover:bg-teal-600 group-hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-7.75a3.5 3.5 0 11-7 0 3.5 3.5 0 017 0z"/></svg>
            </div>
            <span class="flex items-center text-xs font-bold text-teal-600 bg-teal-50 px-2 py-1 rounded-lg">
                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                12%
            </span>
        </div>
        <p class="text-slate-500 text-sm font-bold uppercase tracking-widest">Total Users</p>
        <h3 class="text-3xl font-black text-slate-900 mt-1">1,234</h3>
    </div>

    <!-- Total Courses -->
    <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm transition-all hover:shadow-md group">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center transition-colors group-hover:bg-blue-600 group-hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            </div>
            <span class="flex items-center text-xs font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded-lg">
                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                5%
            </span>
        </div>
        <p class="text-slate-500 text-sm font-bold uppercase tracking-widest">Courses</p>
        <h3 class="text-3xl font-black text-slate-900 mt-1">89</h3>
    </div>

    <!-- Active Sessions -->
    <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm transition-all hover:shadow-md group">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center transition-colors group-hover:bg-indigo-600 group-hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <span class="flex items-center text-xs font-bold text-rose-600 bg-rose-50 px-2 py-1 rounded-lg">
                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                2%
            </span>
        </div>
        <p class="text-slate-500 text-sm font-bold uppercase tracking-widest">Active Now</p>
        <h3 class="text-3xl font-black text-slate-900 mt-1">342</h3>
    </div>

    <!-- Completion Rate -->
    <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm transition-all hover:shadow-md group">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center transition-colors group-hover:bg-amber-600 group-hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <span class="flex items-center text-xs font-bold text-teal-600 bg-teal-50 px-2 py-1 rounded-lg">
                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                8%
            </span>
        </div>
        <p class="text-slate-500 text-sm font-bold uppercase tracking-widest">Completion</p>
        <h3 class="text-3xl font-black text-slate-900 mt-1">78%</h3>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Recent Activity -->
    <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-8 py-6 border-b border-slate-50 flex items-center justify-between">
            <h2 class="text-xl font-bold text-slate-900">Recent Activity</h2>
            <button class="text-sm font-bold text-teal-600 hover:text-teal-700">View All Updates</button>
        </div>
        <div class="p-8">
            <div class="space-y-8 relative before:absolute before:inset-0 before:left-5 before:w-0.5 before:bg-slate-100 before:h-full">
                <div class="relative flex gap-6">
                    <div class="z-10 w-10 h-10 rounded-full bg-teal-100 border-4 border-white flex items-center justify-center text-teal-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    </div>
                    <div>
                        <p class="font-bold text-slate-900">New user registration</p>
                        <p class="text-slate-500 text-sm">John Doe just signed up for BestUpSkill</p>
                        <time class="text-xs font-bold text-slate-400 uppercase tracking-wider mt-1 block">10 minutes ago</time>
                    </div>
                </div>
                
                <div class="relative flex gap-6">
                    <div class="z-10 w-10 h-10 rounded-full bg-blue-100 border-4 border-white flex items-center justify-center text-blue-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="font-bold text-slate-900">Course completed</p>
                        <p class="text-slate-500 text-sm">Sarah Williams completed <span class="text-blue-600 font-semibold">"Advanced JavaScript"</span> course</p>
                        <time class="text-xs font-bold text-slate-400 uppercase tracking-wider mt-1 block">2 hours ago</time>
                    </div>
                </div>

                <div class="relative flex gap-6">
                    <div class="z-10 w-10 h-10 rounded-full bg-indigo-100 border-4 border-white flex items-center justify-center text-indigo-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <div>
                        <p class="font-bold text-slate-900">New course added</p>
                        <p class="text-slate-500 text-sm">"Machine Learning Fundamentals" published by Dr. Alex Johnson</p>
                        <time class="text-xs font-bold text-slate-400 uppercase tracking-wider mt-1 block">1 day ago</time>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Courses -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-8 py-6 border-b border-slate-50">
            <h2 class="text-xl font-bold text-slate-900">Top Performing</h2>
        </div>
        <div class="p-8 space-y-6">
            <div class="flex items-center justify-between group">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-slate-50 text-slate-900 font-black rounded-2xl flex items-center justify-center group-hover:bg-teal-600 group-hover:text-white transition-colors">JS</div>
                    <div>
                        <p class="font-bold text-slate-900">Advanced JavaScript</p>
                        <p class="text-slate-400 text-sm font-medium">342 active students</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-slate-900">4.9</p>
                    <div class="flex gap-0.5">
                        @for($i=0; $i<5; $i++) <svg class="w-3 h-3 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg> @endfor
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between group">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-slate-50 text-slate-900 font-black rounded-2xl flex items-center justify-center group-hover:bg-teal-600 group-hover:text-white transition-colors">PY</div>
                    <div>
                        <p class="font-bold text-slate-900">Python for Data Science</p>
                        <p class="text-slate-400 text-sm font-medium">287 active students</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-slate-900">4.8</p>
                    <div class="flex gap-0.5">
                        @for($i=0; $i<5; $i++) <svg class="w-3 h-3 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg> @endfor
                    </div>
                </div>
            </div>

            <div class="mt-8 pt-8 border-t border-slate-50">
                <h3 class="font-bold text-slate-900 mb-4">Uptime & Health</h3>
                <div class="space-y-4">
                    <div>
                        <div class="flex justify-between text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">
                            <span>Main API</span>
                            <span class="text-teal-600">99.8%</span>
                        </div>
                        <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-teal-500 rounded-full" style="width: 99.8%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">
                            <span>Storage Service</span>
                            <span class="text-teal-600">100%</span>
                        </div>
                        <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-teal-500 rounded-full" style="width: 100%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
