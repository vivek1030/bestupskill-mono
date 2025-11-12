@extends('layouts.app')

@section('title', 'Dashboard - '.Auth::user()->username.' | Learning Management System')
@section('meta_description', 'Access your personalized learning dashboard. Track course progress, view achievements, monitor recent activity, and explore recommended courses tailored to your learning journey.')

@section('content')

<div class="container mx-auto px-4 py-8 flex flex-col lg:flex-row gap-6">
    <!-- Sidebar -->
    <aside class="w-full lg:w-80 flex-shrink-0">
        <div class="bg-white shadow-xl rounded-2xl p-6 sticky top-6 border border-gray-100">
            <!-- User Profile Header -->
            <div class="flex items-center gap-4 pb-6 border-b border-gray-100">
                <div class="relative">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 via-blue-600 to-indigo-600 flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-blue-500/30">
                        {{ substr(Auth::user()->username, 0, 1) }}
                    </div>
                    <div class="absolute -bottom-1 -right-1 w-5 h-5 bg-green-500 border-2 border-white rounded-full"></div>
                </div>
                <div class="flex-1 min-w-0">
                    <h2 class="font-bold text-lg text-gray-900 truncate">{{ Auth::user()->username }}</h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gradient-to-r from-amber-100 to-amber-50 text-amber-800 border border-amber-200">
                        Premium
                    </span>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="mt-6">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3 px-3">Dashboard</h3>
                @php
                $menuItems = [
                ['name' => 'View Profile', 'route' => 'user.dashboard'],
                ['name' => 'Edit Profile', 'route' => 'user.profile']
                ];
                @endphp
                <ul class="space-y-1">
                    @foreach ($menuItems as $item)
                    <li>
                        <a
                            href="{{ route($item['route']) }}"
                            class="block px-4 py-3 rounded-xl font-medium transition-all duration-200
                       {{ Route::currentRouteName() === $item['route']
                            ? 'text-white bg-gradient-to-r from-blue-600 to-blue-500 shadow-lg shadow-blue-500/30'
                            : 'text-gray-700 hover:text-blue-600 hover:bg-blue-50/80' }}">
                            {{ $item['name'] }}
                        </a>
                    </li>
                    @endforeach
                </ul>
            </nav>

            <!-- Progress Card -->
            <div class="mt-6 pt-6 border-t border-gray-100">
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-4 border border-blue-100">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-sm font-semibold text-gray-700">Profile Completion</span>
                        <span class="text-lg font-bold text-blue-600">80%</span>
                    </div>
                    <div class="h-2.5 bg-white rounded-full overflow-hidden shadow-inner">
                        <div class="h-full bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full transition-all duration-500 ease-out shadow-lg shadow-blue-500/50" style="width: 80%"></div>
                    </div>
                    <p class="text-xs text-gray-600 mt-2">Complete your profile to unlock all features</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 min-w-0">
        @yield('profile_page_content')
    </main>
</div>

@endsection