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
        </div>
        <p class="text-slate-500 text-sm font-bold uppercase tracking-widest">Total Users</p>
        <h3 class="text-3xl font-black text-slate-900 mt-1">{{ number_format($stats['total_users']) }}</h3>
    </div>

    <!-- Total Courses -->
    <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm transition-all hover:shadow-md group">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center transition-colors group-hover:bg-blue-600 group-hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            </div>
        </div>
        <p class="text-slate-500 text-sm font-bold uppercase tracking-widest">Courses</p>
        <h3 class="text-3xl font-black text-slate-900 mt-1">{{ number_format($stats['total_courses']) }}</h3>
    </div>

    <!-- Total Posts -->
    <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm transition-all hover:shadow-md group">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center transition-colors group-hover:bg-indigo-600 group-hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
            </div>
        </div>
        <p class="text-slate-500 text-sm font-bold uppercase tracking-widest">Articles</p>
        <h3 class="text-3xl font-black text-slate-900 mt-1">{{ number_format($stats['total_posts']) }}</h3>
    </div>

    <!-- Newsletter -->
    <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm transition-all hover:shadow-md group">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center transition-colors group-hover:bg-amber-600 group-hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
        </div>
        <p class="text-slate-500 text-sm font-bold uppercase tracking-widest">Subscribers</p>
        <h3 class="text-3xl font-black text-slate-900 mt-1">{{ number_format($stats['total_newsletter']) }}</h3>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Recent Activity -->
    <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-8 py-6 border-b border-slate-50 flex items-center justify-between">
            <h2 class="text-xl font-bold text-slate-900">Recent Activity</h2>
        </div>
        <div class="p-8">
            @if($activities->isNotEmpty())
            <div class="space-y-8 relative before:absolute before:inset-0 before:left-5 before:w-0.5 before:bg-slate-100 before:h-full">
                @foreach($activities as $activity)
                <div class="relative flex gap-6">
                    <div class="z-10 w-10 h-10 rounded-full bg-{{ $activity['color'] }}-100 border-4 border-white flex items-center justify-center text-{{ $activity['color'] }}-600">
                        @if($activity['type'] === 'user')
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                        @elseif($activity['type'] === 'course')
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        @else
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                        @endif
                    </div>
                    <div>
                        <p class="font-bold text-slate-900">{{ $activity['title'] }}</p>
                        <p class="text-slate-500 text-sm">{{ $activity['description'] }}</p>
                        <time class="text-xs font-bold text-slate-400 uppercase tracking-wider mt-1 block">{{ $activity['date']->diffForHumans() }}</time>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-10">
                <p class="text-slate-400 font-medium">No recent activity found.</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Top Courses -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-8 py-6 border-b border-slate-50">
            <h2 class="text-xl font-bold text-slate-900">Recent Courses</h2>
        </div>
        <div class="p-8 space-y-6">
            @forelse($topCourses as $course)
            <div class="flex items-center justify-between group">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-slate-50 text-slate-900 font-black rounded-2xl flex items-center justify-center group-hover:bg-teal-600 group-hover:text-white transition-colors">
                        {{ mb_substr($course->title, 0, 2) }}
                    </div>
                    <div>
                        <p class="font-bold text-slate-900 line-clamp-1">{{ $course->title }}</p>
                        <p class="text-slate-400 text-sm font-medium">{{ $course->category }}</p>
                    </div>
                </div>
            </div>
            @empty
            <p class="text-slate-400 font-medium text-center">No courses yet.</p>
            @endforelse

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