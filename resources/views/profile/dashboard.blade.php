@extends('profile.master')

@section('profile_page_content')

<!-- Welcome Section -->
<div class="bg-gradient-to-br from-white via-blue-50/30 to-indigo-50/30 shadow-xl rounded-2xl p-8 mb-6 border border-gray-100">
    <!-- Header -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Welcome back, {{ Auth::user()->username }}! 👋</h1>
            <p class="text-gray-600">Here's what's happening with your learning today.</p>
        </div>
        <button class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white px-6 py-3 rounded-xl font-semibold shadow-lg shadow-blue-500/30 transition-all duration-200 hover:scale-105 hover:shadow-xl hover:shadow-blue-500/40">
            <span>+ New Course</span>
        </button>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Card 1 -->
        <div class="group relative bg-gradient-to-br from-blue-500 via-blue-600 to-indigo-600 text-white p-6 rounded-2xl shadow-lg shadow-blue-500/40 hover:shadow-2xl hover:shadow-blue-500/50 transition-all duration-300 hover:scale-105 overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-16 -mt-16"></div>
            <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/5 rounded-full -ml-12 -mb-12"></div>
            <div class="relative">
                <p class="text-blue-100 text-sm font-medium mb-2">Courses Completed</p>
                <p class="text-4xl font-bold mb-4">5</p>
                <p class="text-blue-100 text-sm font-medium">↑ 2 more than last month</p>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="group relative bg-gradient-to-br from-emerald-500 via-green-600 to-teal-600 text-white p-6 rounded-2xl shadow-lg shadow-emerald-500/40 hover:shadow-2xl hover:shadow-emerald-500/50 transition-all duration-300 hover:scale-105 overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-16 -mt-16"></div>
            <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/5 rounded-full -ml-12 -mb-12"></div>
            <div class="relative">
                <p class="text-emerald-100 text-sm font-medium mb-2">Active Courses</p>
                <p class="text-4xl font-bold mb-4">2</p>
                <p class="text-emerald-100 text-sm font-medium">Continue learning</p>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="group relative bg-gradient-to-br from-purple-500 via-purple-600 to-indigo-600 text-white p-6 rounded-2xl shadow-lg shadow-purple-500/40 hover:shadow-2xl hover:shadow-purple-500/50 transition-all duration-300 hover:scale-105 overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-16 -mt-16"></div>
            <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/5 rounded-full -ml-12 -mb-12"></div>
            <div class="relative">
                <p class="text-purple-100 text-sm font-medium mb-2">Achievements</p>
                <p class="text-4xl font-bold mb-4">3</p>
                <p class="text-purple-100 text-sm font-medium">★ Earned 1 new badge</p>
            </div>
        </div>
    </div>

    <!-- Progress Section -->
    <div>
        <h2 class="text-xl font-bold text-gray-900 mb-5">Your Learning Progress</h2>
        <div class="bg-white/80 backdrop-blur-sm p-6 rounded-xl border border-gray-200 space-y-6">
            <!-- Progress Item 1 -->
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="font-semibold text-gray-900">Web Development Bootcamp</span>
                    <span class="text-blue-600 font-bold text-lg">65%</span>
                </div>
                <div class="h-3 bg-gray-200 rounded-full overflow-hidden shadow-inner">
                    <div class="h-full bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full transition-all duration-500 shadow-lg shadow-blue-500/50" style="width: 65%"></div>
                </div>
            </div>

            <!-- Progress Item 2 -->
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="font-semibold text-gray-900">Data Science Fundamentals</span>
                    <span class="text-purple-600 font-bold text-lg">30%</span>
                </div>
                <div class="h-3 bg-gray-200 rounded-full overflow-hidden shadow-inner">
                    <div class="h-full bg-gradient-to-r from-purple-500 to-pink-600 rounded-full transition-all duration-500 shadow-lg shadow-purple-500/50" style="width: 30%"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity and Courses Section -->
<div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
    <!-- Recent Activity -->
    <div class="bg-white shadow-xl rounded-2xl p-6 border border-gray-100">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-900">Recent Activity</h2>
            <a href="#" class="text-blue-600 text-sm font-semibold hover:text-blue-700 transition-colors">View All →</a>
        </div>
        <ul class="space-y-4">
            <li class="group p-4 rounded-xl hover:bg-gray-50 transition-all duration-200 border border-transparent hover:border-gray-200">
                <div class="flex items-start justify-between gap-2 mb-1">
                    <span class="font-semibold text-gray-900">Completed "Laravel Basics" course</span>
                    <span class="text-gray-500 text-xs whitespace-nowrap">2 hours ago</span>
                </div>
                <p class="text-gray-600 text-sm">You've successfully completed the Laravel Basics course with 95% score.</p>
            </li>
            <li class="group p-4 rounded-xl hover:bg-gray-50 transition-all duration-200 border border-transparent hover:border-gray-200">
                <div class="flex items-start justify-between gap-2">
                    <span class="font-semibold text-gray-900">Updated profile picture</span>
                    <span class="text-gray-500 text-xs whitespace-nowrap">1 day ago</span>
                </div>
            </li>
            <li class="group p-4 rounded-xl hover:bg-gray-50 transition-all duration-200 border border-transparent hover:border-gray-200">
                <div class="flex items-start justify-between gap-2 mb-1">
                    <span class="font-semibold text-gray-900">Earned "Beginner Coder" badge</span>
                    <span class="text-gray-500 text-xs whitespace-nowrap">2 days ago</span>
                </div>
                <p class="text-gray-600 text-sm">Congratulations! You've earned the Beginner Coder badge.</p>
            </li>
            <li class="group p-4 rounded-xl hover:bg-gray-50 transition-all duration-200 border border-transparent hover:border-gray-200">
                <div class="flex items-start justify-between gap-2">
                    <span class="font-semibold text-gray-900">Started "Advanced JavaScript" course</span>
                    <span class="text-gray-500 text-xs whitespace-nowrap">3 days ago</span>
                </div>
            </li>
        </ul>
    </div>

    <!-- Recommended Courses -->
    <div class="bg-white shadow-xl rounded-2xl p-6 border border-gray-100">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-900">Recommended Courses</h2>
            <a href="#" class="text-blue-600 text-sm font-semibold hover:text-blue-700 transition-colors">Browse All →</a>
        </div>
        <div class="space-y-4">
            <!-- Course Card 1 -->
            <div class="group border-2 border-gray-200 rounded-xl p-5 hover:border-blue-400 hover:shadow-lg hover:shadow-blue-500/10 transition-all duration-300 cursor-pointer">
                <h3 class="font-bold text-gray-900 mb-1 group-hover:text-blue-600 transition-colors">Advanced CSS & Sass</h3>
                <p class="text-gray-600 text-sm mb-3">Take your CSS skills to the next level</p>
                <div class="flex items-center gap-4 text-sm text-gray-500">
                    <span>12 hours</span>
                    <span>•</span>
                    <span>★ 4.8 (2.1k)</span>
                </div>
            </div>

            <!-- Course Card 2 -->
            <div class="group border-2 border-gray-200 rounded-xl p-5 hover:border-purple-400 hover:shadow-lg hover:shadow-purple-500/10 transition-all duration-300 cursor-pointer">
                <h3 class="font-bold text-gray-900 mb-1 group-hover:text-purple-600 transition-colors">React Native Mobile Development</h3>
                <p class="text-gray-600 text-sm mb-3">Build cross-platform mobile apps</p>
                <div class="flex items-center gap-4 text-sm text-gray-500">
                    <span>18 hours</span>
                    <span>•</span>
                    <span>★ 4.9 (3.5k)</span>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection