@extends('admin.master')

@section('admin_page_content')
<div class="min-h-screen bg-gray-50 py-8"
    x-data="{ 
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

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Edit Course</h1>
                <p class="mt-2 text-sm text-gray-600">Update course details and manage lessons</p>
            </div>
            <a href="{{ route('admin.courses.smart', $course->id) }}" target="_blank"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg text-sm font-semibold
                        text-white bg-indigo-600 hover:bg-indigo-700
                        focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2
                        transition">

                <!-- Plus Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 4v16m8-8H4" />
                </svg>

                Smart Course Update
            </a>

            <a href="{{ route('admin.courses.list') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Courses
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="px-6 py-5 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900">Course Information</h2>
                    </div>

                    <form method="POST" action="{{ route('admin.courses.update', $course->id) }}" class="p-6">
                        @csrf
                        @method('PUT')

                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Course Title *</label>
                            <input type="text" name="title" value="{{ old('title', $course->title) }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition" required>
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                            <textarea name="description" rows="4"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition" required>{{ old('description', $course->description) }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                                <input type="text" name="category" value="{{ old('category', $course->category) }}"
                                    placeholder="e.g. Web Development"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Difficulty Level</label>
                                <select name="difficulty_level"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition bg-white appearance-none">
                                    <option value="1" {{ old('difficulty_level', $course->difficulty_level) == 1 ? 'selected' : '' }}>Beginner</option>
                                    <option value="2" {{ old('difficulty_level', $course->difficulty_level) == 2 ? 'selected' : '' }}>Intermediate</option>
                                    <option value="3" {{ old('difficulty_level', $course->difficulty_level) == 3 ? 'selected' : '' }}>Advanced</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-8 bg-gray-50 rounded-lg p-4">
                            <h3 class="text-sm font-medium text-gray-700 mb-3">Course Status</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="flex items-center justify-between bg-white p-3 rounded-md border border-gray-200">
                                    <span class="text-sm font-medium text-gray-900">Paid Course</span>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="is_paid" value="1" {{ $course->is_paid ? 'checked' : '' }} class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 rounded-full peer peer-focus:ring-2 peer-focus:ring-blue-300 peer-checked:bg-blue-600 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full"></div>
                                    </label>
                                </div>

                                <div class="flex items-center justify-between bg-white p-3 rounded-md border border-gray-200">
                                    <span class="text-sm font-medium text-gray-900">Active Course</span>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="is_active" value="1" {{ $course->is_active ? 'checked' : '' }} class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 rounded-full peer peer-focus:ring-2 peer-focus:ring-green-300 peer-checked:bg-green-600 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full"></div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg text-white font-medium shadow-sm hover:from-blue-700 transition">Update Course</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="px-6 py-5 border-b border-gray-200 flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Lessons</h3>
                            <p class="text-xs text-gray-500">Manage order and content</p>
                        </div>
                        <button @click="showAddForm = !showAddForm" class="inline-flex items-center px-3 py-2 bg-green-500 text-white text-xs font-bold rounded-lg hover:bg-green-600 transition shadow-sm">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            ADD
                        </button>
                    </div>

                    <div x-show="showAddForm" x-cloak x-transition class="p-4 bg-gray-50 border-b border-gray-200">
                        <form action="{{ route('admin.lesson.create', $course->id) }}" method="POST" class="space-y-3">
                            @csrf
                            @method('PUT')
                            <div class="grid grid-cols-4 gap-2">
                                <input type="number" name="order" placeholder="No." class="col-span-1 px-3 py-2 border rounded-lg text-sm outline-none focus:ring-2 focus:ring-green-500" required>
                                <input type="text" name="title" placeholder="Title *" class="col-span-3 px-3 py-2 border rounded-lg text-sm outline-none focus:ring-2 focus:ring-green-500" required>
                            </div>
                            <textarea name="description" placeholder="Short Description" class="w-full px-3 py-2 border rounded-lg text-sm outline-none focus:ring-2 focus:ring-green-500" required></textarea>
                            <div class="flex space-x-2">
                                <button type="submit" class="flex-1 bg-green-600 text-white py-2 rounded-lg text-xs font-bold uppercase tracking-wider">Save Lesson</button>
                                <button type="button" @click="showAddForm = false" class="px-3 py-2 bg-white border border-gray-300 rounded-lg text-xs font-bold text-gray-600">CANCEL</button>
                            </div>
                        </form>
                    </div>

                    <div class="divide-y divide-gray-100 max-h-[500px] overflow-y-auto">
                        @foreach($lessons as $lesson)
                        <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50 transition group">
                            <div class="flex items-center space-x-3 overflow-hidden">
                                <span class="flex-shrink-0 text-xs font-bold text-blue-600 bg-blue-50 w-6 h-6 flex items-center justify-center rounded">{{ $lesson['order'] }}</span>
                                <div class="overflow-hidden">
                                    <a href="{{ route('admin.lesson.details', $lesson['id']) }}" target="_blank">
                                        <p class="text-sm font-medium text-gray-800 truncate">
                                            {{ $lesson['title'] }}
                                        </p>
                                    </a>
                                    <p class="text-xs text-gray-400 truncate">{{ $lesson['description'] }}</p>
                                </div>
                            </div>
                            <div class="flex-shrink-0 flex space-x-1 opacity-0 group-hover:opacity-100 transition">
                                <button @click="editLesson({{ json_encode($lesson) }})" class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                                <button @click="confirmDelete({{ $lesson['id'] }})" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <template x-teleport="body">
        <div x-show="showEditModal" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm transition-opacity">
            <div @click.away="showEditModal = false" x-transition class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all">
                <div class="px-6 py-4 border-b bg-gray-50 flex justify-between items-center">
                    <h3 class="font-bold text-gray-800">Edit Lesson</h3>
                    <button @click="showEditModal = false" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
                </div>
                <form action="{{ route('admin.lesson.update') }}" method="POST" class="p-6 space-y-4">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-4 gap-4">
                        <input type="hidden" name="id" x-model="selectedLesson.id">
                        <div class="col-span-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-1">Order</label>
                            <input type="number" x-model="selectedLesson.order" name="order" class="w-full border border-gray-300 p-2 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-500" required>
                        </div>
                        <div class="col-span-3">
                            <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-1">Lesson Title</label>
                            <input type="text" x-model="selectedLesson.title" name="title" class="w-full border border-gray-300 p-2 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-500" required>
                        </div>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-1">Description</label>
                        <textarea x-model="selectedLesson.description" name="description" rows="3" class="w-full border border-gray-300 p-2 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-500" required></textarea>
                    </div>
                    <div class="pt-4 flex justify-end space-x-3">
                        <button type="button" @click="showEditModal = false" class="px-4 py-2 text-sm font-medium text-gray-500 hover:text-gray-700">Cancel</button>
                        <button type="submit" class="px-6 py-2 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg text-sm font-bold shadow-md hover:shadow-lg transition">UPDATE LESSON</button>
                    </div>
                </form>
            </div>
        </div>
    </template>

    <template x-teleport="body">
        <div x-show="showDeleteModal" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
            <div @click.away="showDeleteModal = false" x-transition class="bg-white rounded-xl p-6 max-w-sm w-full text-center shadow-2xl">
                <div class="w-16 h-16 bg-red-50 text-red-500 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900">Remove Lesson?</h3>
                <p class="text-sm text-gray-500 mt-2">Are you sure you want to delete this lesson? This action cannot be undone.</p>
                <div class="mt-8 flex space-x-3">
                    <button @click="showDeleteModal = false" class="flex-1 py-2.5 bg-gray-100 rounded-lg font-bold text-gray-600 text-sm hover:bg-gray-200 transition">KEEP IT</button>
                    <form :action="`{{ route('admin.lesson.delete', ':id') }}`.replace(':id', lessonToDelete)" method="POST" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full py-2.5 bg-red-600 rounded-lg font-bold text-white text-sm shadow-md hover:bg-red-700 transition">DELETE</button>
                    </form>
                </div>
            </div>
        </div>
    </template>
</div>

<style>
    [x-cloak] {
        display: none !important;
    }
</style>
@endsection