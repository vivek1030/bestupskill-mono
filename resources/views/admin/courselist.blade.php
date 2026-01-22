@extends('admin.master')

@section('title', 'Course Management')

@section('admin_page_content')
<div x-data="{ openModal: false }">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
        <div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">Course Management</h1>
            <p class="text-slate-500 mt-1">Total <span class="text-teal-600 font-bold">{{ $totalRecords }}</span> courses currently in the system</p>
        </div>
        <button @click="openModal = true"
                class="inline-flex items-center gap-2 px-6 py-3 bg-teal-600 text-white rounded-2xl font-bold shadow-lg shadow-teal-500/20 hover:bg-teal-700 hover:-translate-y-0.5 transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add New Course
        </button>
    </div>

    <!-- Search and Filter Section -->
    <div class="bg-white rounded-3xl shadow-sm p-6 mb-8 border border-slate-100">
        <form method="GET" action="#" class="flex flex-col lg:flex-row items-center gap-4">
            <div class="relative flex-1 w-full">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" name="search" placeholder="Search by title, category..." value="{{ request('search') }}"
                       class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all text-sm">
            </div>

            <div class="flex flex-wrap items-center gap-3 w-full lg:w-auto">
                <select name="category" class="px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all text-sm font-bold text-slate-600">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                    <option value="{{$category}}" {{ request('category') == $category ? 'selected' : '' }}>{{$category}}</option>
                    @endforeach
                </select>

                <select name="status" class="px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all text-sm font-bold text-slate-600">
                    <option value="">All Status</option>
                    <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Inactive</option>
                </select>

                <button type="submit" class="w-full sm:w-auto px-6 py-3 bg-slate-900 text-white rounded-2xl font-bold hover:bg-slate-800 transition-all text-sm shadow-sm">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Course Table -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100">
                        <th class="px-8 py-5 text-xs font-black text-slate-500 uppercase tracking-widest">Course Information</th>
                        <th class="px-6 py-5 text-xs font-black text-slate-500 uppercase tracking-widest text-center">Category</th>
                        <th class="px-6 py-5 text-xs font-black text-slate-500 uppercase tracking-widest text-center">Type</th>
                        <th class="px-6 py-5 text-xs font-black text-slate-500 uppercase tracking-widest text-center">Status</th>
                        <th class="px-6 py-5 text-xs font-black text-slate-500 uppercase tracking-widest">Added Date</th>
                        <th class="px-8 py-5 text-xs font-black text-slate-500 uppercase tracking-widest text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach ($courses as $course)
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-teal-50 text-teal-600 font-black rounded-2xl flex items-center justify-center group-hover:bg-teal-600 group-hover:text-white transition-all">
                                    {{ mb_substr($course['title'], 0, 1) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-900 truncate">{{ $course['title'] }}</p>
                                    <div class="flex items-center gap-2 text-xs font-bold text-slate-400 mt-0.5">
                                        <span class="flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                                            {{ $course->getDifficultyLevel() }}
                                        </span>
                                        <span>&bull;</span>
                                        <span>by Admin</span>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-6 text-center">
                            <span class="px-3 py-1.5 rounded-xl bg-blue-50 text-blue-700 text-xs font-bold">{{ $course['category'] }}</span>
                        </td>
                        <td class="px-6 py-6 text-center">
                            <span class="px-3 py-1.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">{{ $course['is_paid'] ? 'Paid' : 'Free' }}</span>
                        </td>
                        <td class="px-6 py-6 text-center">
                            <span class="px-3 py-1.5 rounded-xl text-xs font-bold {{ $course['is_active'] ? 'bg-teal-50 text-teal-700' : 'bg-rose-50 text-rose-700' }}">
                                {{ $course['is_active'] ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-6 whitespace-nowrap">
                            <div class="flex items-center gap-2 text-sm font-medium text-slate-500">
                                <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                {{ \Carbon\Carbon::parse($course['created_at'])->format('M d, Y') }}
                            </div>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.courses.edit', $course->id) }}" class="p-2 text-slate-400 hover:text-teal-600 hover:bg-teal-50 rounded-xl transition-all" title="Edit Course">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </a>
                                <a href="{{ route('courses.show', $course->getTitleSlug()) }}" target="_blank" class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all" title="View Course">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                                <form x-data @submit.prevent="if (confirm('Permanently delete this course?')) $el.submit()" action="{{ route('admin.courses.delete', $course->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-all" title="Delete Course">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($totalPages > 1)
    <div class="mt-10 flex flex-col sm:flex-row items-center justify-between gap-6 border-t border-slate-100 pt-8">
        <p class="text-sm font-bold text-slate-500 uppercase tracking-widest">
            Page <span class="text-teal-600">{{ $page }}</span> of <span class="text-slate-900">{{ $totalPages }}</span>
        </p>
        <div class="flex items-center gap-1.5">
            <a href="{{ $page > 1 ? request()->fullUrlWithQuery(['page' => $page - 1]) : '#' }}" 
               class="p-2.5 rounded-xl border border-slate-200 hover:bg-white hover:border-teal-500 hover:text-teal-600 transition-all {{ $page <= 1 ? 'opacity-50 pointer-events-none' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            @for ($i = 1; $i <= $totalPages; $i++)
            <a href="{{ request()->fullUrlWithQuery(['page' => $i]) }}" 
               class="w-10 h-10 flex items-center justify-center rounded-xl text-sm font-bold transition-all {{ $page == $i ? 'bg-teal-600 text-white shadow-lg shadow-teal-500/20' : 'text-slate-500 hover:bg-white hover:text-teal-600 border border-transparent hover:border-slate-200' }}">
                {{ $i }}
            </a>
            @endfor
            <a href="{{ $page < $totalPages ? request()->fullUrlWithQuery(['page' => $page + 1]) : '#' }}" 
               class="p-2.5 rounded-xl border border-slate-200 hover:bg-white hover:border-teal-500 hover:text-teal-600 transition-all {{ $page >= $totalPages ? 'opacity-50 pointer-events-none' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
    @endif

    <!-- Create Course Modal -->
    <div x-show="openModal" 
         class="fixed inset-0 z-[100] overflow-y-auto" 
         x-cloak>
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-md" @click="openModal = false"></div>
        <div class="relative min-h-screen flex items-center justify-center p-4">
            <div @click.away="openModal = false" 
                 class="relative bg-white rounded-[2rem] shadow-2xl w-full max-w-lg overflow-hidden border border-slate-100">
                <div class="p-8 border-b border-slate-50 bg-slate-50/50">
                    <div class="flex justify-between items-center">
                        <h3 class="text-2xl font-black text-slate-900 tracking-tight">Create New Course</h3>
                        <button @click="openModal = false" class="p-2.5 hover:bg-white rounded-2xl text-slate-400 hover:text-slate-600 transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>

                <div class="p-8">
                    <form action="{{ route('admin.courses.create') }}" method="POST" class="space-y-6">
                        @csrf
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-slate-700 uppercase tracking-wider ml-1">Course Title *</label>
                            <input type="text" name="title" required placeholder="e.g., Advanced Laravel Mastery"
                                   class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all">
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-bold text-slate-700 uppercase tracking-wider ml-1">Category *</label>
                            <input type="text" name="category" required placeholder="e.g., Web Development"
                                   class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all">
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-bold text-slate-700 uppercase tracking-wider ml-1">Short Description *</label>
                            <textarea name="description" required rows="3" placeholder="Briefly describe what this course covers..."
                                      class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all"></textarea>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-slate-700 uppercase tracking-wider ml-1">Difficulty</label>
                                <select name="difficulty" class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 appearance-none font-semibold text-slate-600">
                                    <option value="1">Beginner</option>
                                    <option value="2">Intermediate</option>
                                    <option value="3">Advanced</option>
                                </select>
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-slate-700 uppercase tracking-wider ml-1">Type</label>
                                <select name="is_paid" class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 appearance-none font-semibold text-slate-600">
                                    <option value="0">Free</option>
                                    <option value="1">Paid</option>
                                </select>
                            </div>
                        </div>

                        <div class="flex gap-4 pt-6">
                            <button type="button" @click="openModal = false"
                                    class="flex-1 px-6 py-4 border border-slate-200 text-slate-600 font-bold rounded-2xl hover:bg-slate-50 transition-all">
                                Cancel
                            </button>
                            <button type="submit"
                                    class="flex-1 px-6 py-4 bg-teal-600 text-white font-bold rounded-2xl shadow-lg shadow-teal-500/20 hover:bg-teal-700 transition-all">
                                Create Course
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    [x-cloak] { display: none !important; }
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    .animate-fade-in { animation: fadeIn 0.3s ease-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endsection