@extends('admin.master')

@section('title', 'Edit Course')

@section('admin_page_content')
<div x-data="{ 
        showAddForm: false, 
        showEditModal: false, 
        showDeleteModal: false,
        selectedLesson: { id: null, order: '', title: '', description: '' },
        lessonToDelete: null,
        editLesson(lesson) {
            this.selectedLesson = { ...lesson };
            this.showEditModal = true;
        },
        confirmDelete(id) {
            this.lessonToDelete = id;
            this.showDeleteModal = true;
        }
     }">

    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <a href="{{ route('admin.courses.list') }}" class="p-2 bg-white border border-slate-200 rounded-xl text-slate-400 hover:text-teal-600 hover:border-teal-500 transition-all shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Edit Course</h1>
            </div>
            <p class="text-slate-500 ml-11">Refining <span class="text-teal-600 font-bold">"{{ $course->title }}"</span></p>
        </div>
        <div class="flex items-center gap-3 ml-11 md:ml-0">
            <a href="{{ route('admin.courses.smart', $course->id) }}" target="_blank"
               class="inline-flex items-center gap-2 px-5 py-3 bg-indigo-600 text-white rounded-2xl font-bold shadow-lg shadow-indigo-500/20 hover:bg-indigo-700 hover:-translate-y-0.5 transition-all text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                Smart Update
            </a>
            <a href="{{ route('courses.show', $course->getTitleSlug()) }}" target="_blank"
               class="inline-flex items-center gap-2 px-5 py-3 bg-slate-900 text-white rounded-2xl font-bold shadow-lg shadow-slate-900/20 hover:bg-slate-800 hover:-translate-y-0.5 transition-all text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                Preview
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Form Column -->
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-8 py-6 border-b border-slate-50 bg-slate-50/30">
                    <h2 class="text-xl font-bold text-slate-900">Course Details</h2>
                </div>

                <form method="POST" action="{{ route('admin.courses.update', $course->id) }}" class="p-8 space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-slate-700 uppercase tracking-wider ml-1">Course Title *</label>
                        <input type="text" name="title" value="{{ old('title', $course->title) }}" required
                               class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-medium text-slate-900">
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-slate-700 uppercase tracking-wider ml-1">Description</label>
                        <textarea name="description" rows="5" required
                                  class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-medium text-slate-900">{{ old('description', $course->description) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-slate-700 uppercase tracking-wider ml-1">Category</label>
                            <input type="text" name="category" value="{{ old('category', $course->category) }}" placeholder="e.g. Web Development"
                                   class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-medium text-slate-900">
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-bold text-slate-700 uppercase tracking-wider ml-1">Difficulty Level</label>
                            <div class="relative">
                                <select name="difficulty_level"
                                        class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 appearance-none font-bold text-slate-600">
                                    <option value="1" {{ old('difficulty_level', $course->difficulty_level) == 1 ? 'selected' : '' }}>Beginner</option>
                                    <option value="2" {{ old('difficulty_level', $course->difficulty_level) == 2 ? 'selected' : '' }}>Intermediate</option>
                                    <option value="3" {{ old('difficulty_level', $course->difficulty_level) == 3 ? 'selected' : '' }}>Advanced</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none text-slate-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-slate-50 rounded-3xl p-6 border border-slate-100">
                        <h3 class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-6 ml-1">Configuration</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="flex items-center justify-between bg-white px-6 py-4 rounded-2xl border border-slate-200/60 shadow-sm">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </div>
                                    <span class="text-sm font-bold text-slate-700">Paid Course</span>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="is_paid" value="1" {{ $course->is_paid ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-11 h-6 bg-slate-200 rounded-full peer peer-focus:ring-4 peer-focus:ring-blue-500/10 peer-checked:bg-blue-600 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full"></div>
                                </label>
                            </div>

                            <div class="flex items-center justify-between bg-white px-6 py-4 rounded-2xl border border-slate-200/60 shadow-sm">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </div>
                                    <span class="text-sm font-bold text-slate-700">Active Status</span>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="is_active" value="1" {{ $course->is_active ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-11 h-6 bg-slate-200 rounded-full peer peer-focus:ring-4 peer-focus:ring-teal-500/10 peer-checked:bg-teal-600 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full"></div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end pt-4">
                        <button type="submit" class="px-8 py-4 bg-teal-600 text-white font-black rounded-2xl shadow-xl shadow-teal-500/20 hover:bg-teal-700 hover:-translate-y-0.5 transition-all uppercase tracking-widest text-xs">
                            Update Course Details
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Lessons Sidebar Column -->
        <div class="lg:col-span-1 space-y-8">
            <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-8 py-6 border-b border-slate-50 flex items-center justify-between bg-slate-50/30">
                    <div>
                        <h2 class="text-xl font-bold text-slate-900">Lessons</h2>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">{{ count($lessons) }} Items</p>
                    </div>
                    <button @click="showAddForm = !showAddForm" 
                            class="p-2.5 bg-teal-50 text-teal-600 rounded-xl hover:bg-teal-600 hover:text-white transition-all shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </button>
                </div>

                <div x-show="showAddForm" x-cloak x-collapse class="p-6 bg-slate-50/50 border-b border-slate-100">
                    <form action="{{ route('admin.lesson.create', $course->id) }}" method="POST" class="space-y-4">
                        @csrf @method('PUT')
                        <div class="flex gap-3">
                            <input type="number" name="order" placeholder="No." class="w-20 px-4 py-3 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all text-sm font-bold" required>
                            <input type="text" name="title" placeholder="Lesson Title *" class="flex-1 px-4 py-3 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all text-sm font-bold" required>
                        </div>
                        <textarea name="description" placeholder="Brief lesson overview..." rows="3" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all text-sm font-medium" required></textarea>
                        <div class="flex gap-2">
                            <button type="submit" class="flex-1 bg-teal-600 text-white py-3 rounded-xl text-xs font-black uppercase tracking-widest hover:bg-teal-700 transition-all shadow-lg shadow-teal-500/10">Save Lesson</button>
                            <button type="button" @click="showAddForm = false" class="px-4 py-3 bg-white border border-slate-200 text-slate-400 rounded-xl text-xs font-black uppercase tracking-widest hover:bg-slate-50">Cancel</button>
                        </div>
                    </form>
                </div>

                <div class="divide-y divide-slate-50 max-h-[600px] overflow-y-auto custom-scrollbar">
                    @forelse($lessons as $lesson)
                    <div class="px-8 py-5 flex items-center justify-between hover:bg-slate-50/50 transition-all group">
                        <div class="flex items-center gap-4 min-w-0">
                            <span class="flex-shrink-0 w-8 h-8 rounded-lg bg-teal-50 text-teal-600 text-xs font-black flex items-center justify-center border border-teal-100 shadow-sm">
                                {{ $lesson['order'] }}
                            </span>
                            <div class="min-w-0">
                                <a href="{{ route('admin.lesson.details', $lesson['id']) }}" class="block">
                                    <p class="text-sm font-bold text-slate-900 truncate hover:text-teal-600 transition-colors">{{ $lesson['title'] }}</p>
                                </a>
                                <p class="text-[11px] font-medium text-slate-400 truncate">{{ $lesson['description'] }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-all">
                            <button @click="editLesson({{ json_encode($lesson) }})" class="p-2 text-slate-400 hover:text-teal-600 hover:bg-teal-50 rounded-lg transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                            </button>
                            <button @click="confirmDelete({{ $lesson['id'] }})" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </div>
                    @empty
                    <div class="p-12 text-center">
                        <div class="w-16 h-16 bg-slate-50 text-slate-300 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        </div>
                        <p class="text-sm font-bold text-slate-400">No lessons created yet</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Lesson Modal -->
    <div x-show="showEditModal" x-cloak class="fixed inset-0 z-[100] overflow-y-auto">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-md" @click="showEditModal = false"></div>
        <div class="relative min-h-screen flex items-center justify-center p-4">
            <div @click.away="showEditModal = false" 
                 class="relative bg-white rounded-[2rem] shadow-2xl w-full max-w-lg overflow-hidden border border-slate-100">
                <div class="p-8 border-b border-slate-50 bg-slate-50/50">
                    <div class="flex justify-between items-center">
                        <h3 class="text-2xl font-black text-slate-900 tracking-tight">Edit Lesson</h3>
                        <button @click="showEditModal = false" class="p-2.5 hover:bg-white rounded-2xl text-slate-400 hover:text-slate-600 transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>

                <div class="p-8">
                    <form action="{{ route('admin.lesson.update') }}" method="POST" class="space-y-6">
                        @csrf @method('PUT')
                        <input type="hidden" name="id" x-model="selectedLesson.id">
                        
                        <div class="grid grid-cols-4 gap-4">
                            <div class="col-span-1 space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Order</label>
                                <input type="number" x-model="selectedLesson.order" name="order" required
                                       class="w-full px-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-bold">
                            </div>
                            <div class="col-span-3 space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Lesson Title</label>
                                <input type="text" x-model="selectedLesson.title" name="title" required
                                       class="w-full px-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-bold">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Description</label>
                            <textarea x-model="selectedLesson.description" name="description" rows="4" required
                                      class="w-full px-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-medium"></textarea>
                        </div>

                        <div class="flex gap-4 pt-4">
                            <button type="button" @click="showEditModal = false"
                                    class="flex-1 px-6 py-4 border border-slate-200 text-slate-600 font-bold rounded-2xl hover:bg-slate-50 transition-all">
                                Cancel
                            </button>
                            <button type="submit"
                                    class="flex-1 px-6 py-4 bg-teal-600 text-white font-bold rounded-2xl shadow-lg shadow-teal-500/20 hover:bg-teal-700 transition-all">
                                Update Lesson
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div x-show="showDeleteModal" x-cloak class="fixed inset-0 z-[100] overflow-y-auto">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-md" @click="showDeleteModal = false"></div>
        <div class="relative min-h-screen flex items-center justify-center p-4">
            <div @click.away="showDeleteModal = false" 
                 class="relative bg-white rounded-[2rem] shadow-2xl w-full max-w-sm overflow-hidden border border-slate-100 p-8 text-center">
                <div class="w-20 h-20 bg-rose-50 text-rose-500 rounded-[2rem] flex items-center justify-center mx-auto mb-6 shadow-sm">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </div>
                <h3 class="text-2xl font-black text-slate-900 tracking-tight mb-2">Delete Lesson?</h3>
                <p class="text-slate-500 font-medium mb-8">This action will permanently remove all topics associated with this lesson.</p>
                
                <div class="flex gap-3">
                    <button @click="showDeleteModal = false" class="flex-1 py-4 bg-slate-100 rounded-2xl font-bold text-slate-600 hover:bg-slate-200 transition-all">Keep</button>
                    <form :action="`{{ route('admin.lesson.delete', ':id') }}`.replace(':id', lessonToDelete)" method="POST" class="flex-1">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full py-4 bg-rose-600 rounded-2xl font-bold text-white shadow-lg shadow-rose-500/20 hover:bg-rose-700 transition-all">Delete</button>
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
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
</style>
@endsection
