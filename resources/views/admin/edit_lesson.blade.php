@extends('admin.master')

@section('admin_page_content')

<div x-data="{ 
    showCreate: false, 
    dragIndex: null,
    expandedTopic: null 
}" class="max-w-6xl mx-auto p-6 space-y-8">

    <!-- Lesson Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Lesson Management</h1>
            <p class="text-gray-600 mt-1">Manage topics and lesson details</p>
        </div>
        <a href="#" class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center gap-1">
            ← Back to Lessons
        </a>
    </div>

    <!-- Lesson Info Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100">
            <h2 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
                Lesson Details
            </h2>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="space-y-2">
                    <label class="text-sm font-medium text-gray-700">Lesson Title</label>
                    <div class="p-3 bg-gray-50 rounded-lg border border-gray-200">
                        <p class="text-gray-900">{{ $lesson['title'] }}</p>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium text-gray-700">Display Order</label>
                    <div class="p-3 bg-gray-50 rounded-lg border border-gray-200">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            #{{ $lesson['order'] }}
                        </span>
                    </div>
                </div>

                <div class="md:col-span-3 space-y-2">
                    <label class="text-sm font-medium text-gray-700">Description</label>
                    <div class="p-3 bg-gray-50 rounded-lg border border-gray-200">
                        <p class="text-gray-900">{{ $lesson['description'] }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Topics Section -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center">
            <div>
                <h2 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                    Topics
                    <span class="ml-2 px-2 py-1 text-xs font-medium bg-gray-100 text-gray-700 rounded-full">
                        {{ count($topics) }} items
                    </span>
                </h2>
                <p class="text-sm text-gray-600 mt-1">Drag and drop to reorder topics</p>
            </div>

            <button
                @click="showCreate = !showCreate"
                class="inline-flex items-center px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-medium rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-200 shadow-sm hover:shadow">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add Topic
            </button>
        </div>

        <!-- Create Topic Card -->
        <div x-show="showCreate" x-collapse
            class="border-b border-gray-200 bg-gradient-to-r from-gray-50 to-white">
            <div class="px-6 py-5">
                <h3 class="font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Create New Topic
                </h3>

                <form action="{{ route('admin.topic.create') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="lesson_id" value="{{ $lesson['id'] }}">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-gray-700">Title *</label>
                            <input
                                type="text"
                                name="title"
                                required
                                placeholder="Enter topic title"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-medium text-gray-700">Display Order *</label>
                            <input
                                type="number"
                                name="order"
                                required
                                placeholder="Sequence number"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-medium text-gray-700">Description *</label>
                        <textarea
                            name="description"
                            required
                            placeholder="Brief description of the topic"
                            rows="2"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"></textarea>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-medium text-gray-700">Content *</label>
                        <textarea
                            name="content"
                            required
                            placeholder="Detailed content for the topic"
                            rows="4"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"></textarea>
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <button
                            type="button"
                            @click="showCreate = false"
                            class="px-4 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition">
                            Cancel
                        </button>
                        <button
                            type="submit"
                            class="px-4 py-2.5 bg-gradient-to-r from-green-600 to-green-700 text-white font-medium rounded-lg hover:from-green-700 hover:to-green-800 transition shadow-sm">
                            Create Topic
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Topics List -->
        <div class="divide-y divide-gray-200">
            @foreach ($topics as $index => $topic)
            <div
                x-data="{ open: expandedTopic === {{ $topic['id'] }} }"
                class="group hover:bg-gray-50 transition duration-150"
                draggable="true"
                @dragstart="dragIndex = {{ $index }}">
                <!-- Topic Header -->
                <div class="px-6 py-4 flex items-center gap-4">
                    <!-- Drag Handle -->
                    <div class="cursor-move text-gray-400 hover:text-gray-600 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"></path>
                        </svg>
                    </div>

                    <!-- Order Badge -->
                    <div class="flex-shrink-0">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 text-blue-800 font-medium text-sm">
                            {{ $topic['order'] }}
                        </span>
                    </div>

                    <!-- Content -->
                    <div class="flex-1 cursor-pointer" @click="open = !open; expandedTopic = open ? {{ $topic['id'] }} : null">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="font-medium text-gray-900 group-hover:text-blue-700 transition">
                                    {{ $topic['title'] }}
                                </h4>
                                <p class="text-sm text-gray-600 mt-0.5">{{ $topic['description'] }}</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-xs text-gray-500">
                                    {{ Str::limit($topic['content'], 50) }}
                                </span>
                                <svg
                                    :class="open ? 'rotate-180 text-blue-600' : 'text-gray-400'"
                                    class="w-5 h-5 transition-transform duration-200"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            class="p-2 text-gray-500 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition"
                            @click="open = !open; expandedTopic = open ? {{ $topic['id'] }} : null"
                            title="Edit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>
                        <form
                            x-data
                            @submit.prevent="
                                if (confirm('Do you really want to delete this topic?')) {
                                    $el.submit()
                                }
                            "
                            action="{{ route('admin.topic.delete', $topic->id) }}"
                            method="POST">
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="p-2 text-gray-500 hover:text-red-600 hover:bg-red-50 rounded-lg transition"
                                title="Delete">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </form>

                    </div>
                </div>

                <!-- Edit Form -->
                <div x-show="open" x-collapse class="bg-gray-50 border-t border-gray-200">
                    <form action="{{ route('admin.topic.update', $topic->id) }}" method="POST" class="p-6 space-y-6">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-medium text-gray-700">Title</label>
                                <input
                                    type="text"
                                    name="title"
                                    value="{{ $topic['title'] }}"
                                    required
                                    class="w-full px-4 py-2.5 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-medium text-gray-700">Order</label>
                                <input
                                    type="number"
                                    name="order"
                                    value="{{ $topic['order'] }}"
                                    required
                                    class="w-full px-4 py-2.5 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            </div>

                            <div class="md:col-span-2 space-y-2">
                                <label class="text-sm font-medium text-gray-700">Description</label>
                                <textarea
                                    name="description"
                                    required
                                    rows="2"
                                    class="w-full px-4 py-2.5 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">{{ $topic['description'] }}</textarea>
                            </div>

                            <div class="md:col-span-2 space-y-2">
                                <label class="text-sm font-medium text-gray-700">Content</label>
                                <textarea
                                    name="content"
                                    required
                                    rows="4"
                                    class="w-full px-4 py-2.5 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">{{ $topic['content'] }}</textarea>
                            </div>
                        </div>

                        <div class="flex justify-end gap-3 pt-4">
                            <button
                                type="button"
                                @click="open = false; expandedTopic = null"
                                class="px-4 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition">
                                Cancel
                            </button>
                            <button
                                type="submit"
                                class="px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-medium rounded-lg hover:from-blue-700 hover:to-blue-800 transition shadow-sm">
                                Update Topic
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Empty State -->
        @if (count($topics) === 0)
        <div class="text-center py-12">
            <svg class="w-16 h-16 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <h3 class="mt-4 text-lg font-medium text-gray-900">No topics yet</h3>
            <p class="mt-1 text-gray-600">Get started by creating your first topic</p>
            <button
                @click="showCreate = true"
                class="mt-4 inline-flex items-center px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add Topic
            </button>
        </div>
        @endif
    </div>
</div>

@endsection