@extends('layouts.app')

@section('title', 'Dashboard - '.Auth::user()->username)

@section('content')
<div class="bg-gray-50 dark:bg-gray-950 min-h-screen pt-24 pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col lg:flex-row gap-10">
            <!-- Sidebar -->
            <aside class="w-full lg:w-72 flex-shrink-0">
                <div class="bg-white dark:bg-gray-900 rounded-[2rem] shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden sticky top-24">
                    <!-- User Info Section -->
                    <div class="p-8 text-center bg-slate-50/50 dark:bg-gray-800/50 border-b border-gray-100 dark:border-gray-800">
                        <div class="relative inline-block mb-4">
                            <div class="w-20 h-20 rounded-3xl bg-teal-600 flex items-center justify-center text-white font-black text-3xl shadow-xl shadow-teal-500/20">
                                {{ substr(Auth::user()->username, 0, 1) }}
                            </div>
                            <div class="absolute -bottom-1 -right-1 w-6 h-6 bg-green-500 border-4 border-white dark:border-gray-900 rounded-full shadow-sm"></div>
                        </div>
                        <h2 class="text-xl font-black text-gray-900 dark:text-white truncate tracking-tight">{{ Auth::user()->username }}</h2>
                        <p class="text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest mt-1">{{ Auth::user()->email }}</p>
                    </div>

                    <!-- Sidebar Navigation -->
                    <nav class="p-4 space-y-1">
                        <a href="{{ route('user.dashboard') }}" 
                           class="flex items-center gap-3 px-5 py-3.5 rounded-2xl transition-all group {{ request()->routeIs('user.dashboard') ? 'bg-teal-600 text-white shadow-lg shadow-teal-500/20' : 'text-slate-600 dark:text-gray-400 hover:bg-slate-50 dark:hover:bg-gray-800 hover:text-teal-600 dark:hover:text-teal-400' }}">
                            <svg class="w-5 h-5 {{ request()->routeIs('user.dashboard') ? 'text-white' : 'text-slate-400 dark:text-gray-500 group-hover:text-teal-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            <span class="font-bold text-sm">Dashboard Overview</span>
                        </a>

                        <a href="{{ route('user.profile') }}" 
                           class="flex items-center gap-3 px-5 py-3.5 rounded-2xl transition-all group {{ request()->routeIs('user.profile') ? 'bg-teal-600 text-white shadow-lg shadow-teal-500/20' : 'text-slate-600 dark:text-gray-400 hover:bg-slate-50 dark:hover:bg-gray-800 hover:text-teal-600 dark:hover:text-teal-400' }}">
                            <svg class="w-5 h-5 {{ request()->routeIs('user.profile') ? 'text-white' : 'text-slate-400 dark:text-gray-500 group-hover:text-teal-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            <span class="font-bold text-sm">Edit Personal Profile</span>
                        </a>

                        <div class="pt-4 mt-4 border-t border-gray-100 dark:border-gray-800">
                            <a href="{{ route('logout') }}" 
                               class="flex items-center gap-3 px-5 py-3.5 rounded-2xl transition-all group text-rose-500 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-500/10">
                                <svg class="w-5 h-5 text-rose-400 group-hover:text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                <span class="font-bold text-sm">Logout Session</span>
                            </a>
                        </div>
                    </nav>
                </div>
            </aside>

            <!-- Main Content Area -->
            <main class="flex-1 min-w-0">
                <div class="animate-fade-in">
                    @yield('profile_page_content')
                </div>
            </main>
        </div>
    </div>
</div>

<style>
    [x-cloak] { display: none !important; }
    .animate-fade-in { animation: fadeIn 0.4s ease-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endsection
