@extends('admin.master')

@section('admin_page_content')

@if ($errors->any())
<div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4">
    <div class="flex items-center gap-2 text-red-700 font-medium">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        Please fix the errors below
    </div>
    <ul class="mt-2 text-sm text-red-600 list-disc list-inside">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

@if(session('success'))
<div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded mb-4">
    {{ session('success') }}
</div>
@endif

<div class="space-y-8 p-6" x-data="adminForm">
    <!-- Form 1 -->
    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
        <h2 class="text-2xl font-bold mb-6 text-gray-800 flex items-center gap-2">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
            Content Generator
            <span class="text-sm font-normal text-gray-500">
                ( {{$course->title}})
            </span>
        </h2>


        <form action="{{ route('admin.courses.smarttopic', $course->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            <div>
                <label for="content" class="block text-sm font-medium text-gray-700 mb-2 flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Enter lesson topics json
                </label>
                <div class="relative">
                    <textarea
                        id="content"
                        name="content"
                        rows="8"
                        placeholder='Eg. {"lesson 1":{"topics":["topic 1","topic 2"],"desc":"desc."},"lesson 2":{"topics":["topic 1","topic 2"],"desc":"desc."}}'
                        class="w-full px-4 py-3.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition bg-gray-50 placeholder-gray-400"
                        x-data="{ resize: () => { $el.style.height = 'auto'; $el.style.height = $el.scrollHeight + 'px' } }"
                        x-init="resize()"
                        @input="resize()"
                        required></textarea>
                </div>
            </div>
            <button
                type="submit"
                class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium py-3 px-8 rounded-xl transition-all duration-200 transform hover:-translate-y-0.5 shadow-md hover:shadow-lg flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Submit
            </button>
        </form>
    </div>

    <!-- Form 2 -->
    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
        <!-- Lessons and Topics Section -->
        <div class="mt-8">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    Lessons and Topics
                </h3>
            </div>



            @if(count($lessons) > 0)
            <div class="space-y-4" id="lessonsContainer">
                @foreach($lessons as $lessonIndex => $lesson)
                <div class="border border-gray-200 rounded-xl p-5 hover:border-purple-200 hover:shadow-sm transition-all duration-200">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <h4 class="font-semibold text-gray-800">{{ $lesson['lessonTitle'] }}</h4>
                            <span class="px-3 py-1 {{ count($lesson['topics']) > 0 ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-600' }} text-xs font-medium rounded-full">
                                {{ count($lesson['topics']) }} {{ Str::plural('Topic', count($lesson['topics'])) }}
                            </span>
                            @if(count($lesson['topics']) === 0)
                            <span class="text-xs text-red-500 bg-red-50 px-2 py-1 rounded">Empty Lesson</span>
                            @endif
                        </div>
                        <form action="{{ route('admin.lesson.delete', $lesson['lessonId']) }}"
                            method="POST"
                            onsubmit="return confirm('Are you sure you want to delete this lesson? All topics in this lesson will also be deleted.')"
                            class="inline">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="text-gray-400 hover:text-red-600 transition p-2"
                                title="Delete Lesson">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </form>

                    </div>

                    @if(count($lesson['topics']) > 0)
                    <div class="space-y-3 pl-2">
                        @foreach($lesson['topics'] as $topicIndex => $topic)
                        <div class="flex items-center gap-3 p-3 border-l-4 rounded-r-lg group transition 
                                       bg-gradient-to-r from-green-50 to-green-25 border-green-400 hover:from-green-100">
                            <div class="w-2 h-2 rounded-full bg-green-400"></div>
                            <span class="text-green-700 font-medium">
                                {{ $topic['topicTitle'] }}
                            </span>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-8 px-4">
                        <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <p class="text-gray-500 text-sm">This lesson has no topics yet.</p>
                        <p class="text-gray-400 text-xs mt-1">Add topics from the content generator above.</p>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-12 px-4 border-2 border-dashed border-gray-200 rounded-xl">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <h4 class="text-lg font-medium text-gray-500 mb-2">No lessons available</h4>
                <p class="text-gray-400 text-sm">Generate lessons using the content generator above.</p>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
    /* Custom scrollbar for topics list */
    .topic-list::-webkit-scrollbar {
        width: 6px;
    }

    .topic-list::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .topic-list::-webkit-scrollbar-thumb {
        background: #cbd5e0;
        border-radius: 10px;
    }

    .topic-list::-webkit-scrollbar-thumb:hover {
        background: #a0aec0;
    }

    /* Smooth transitions */
    .transition-all {
        transition-property: all;
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        transition-duration: 200ms;
    }
</style>
@endsection