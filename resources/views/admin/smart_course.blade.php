@extends('admin.master')

@section('title', 'Smart Course Update')

@section('admin_page_content')

<div class="max-w-6xl mx-auto space-y-10 pb-20">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.courses.edit', $course->id) }}" class="p-2 bg-white border border-slate-200 rounded-xl text-slate-400 hover:text-teal-600 hover:border-teal-500 transition-all shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Smart Content Generator</h1>
                <p class="text-slate-500 mt-1">Generate lessons and topics for <span class="text-teal-600 font-bold">"{{ $course->title }}"</span> using JSON</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Generator Column -->
        <div class="lg:col-span-1 space-y-8">
            <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden sticky top-8">
                <div class="px-8 py-6 border-b border-slate-50 bg-slate-50/30">
                    <h2 class="text-xl font-bold text-slate-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        Generator
                    </h2>
                </div>

                <form action="{{ route('admin.courses.smarttopic', $course->id) }}" method="POST" class="p-8 space-y-6">
                    @csrf
                    @method('PUT')
                    <div class="space-y-3">
                        <div class="flex items-center justify-between ml-1">
                            <label for="content" class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Input JSON Schema</label>
                            <button type="button" 
                                @click="$refs.jsonInput.value = JSON.stringify({
                                    'Getting Started': {
                                        'topics': ['Installation', 'Environment Setup'],
                                        'desc': 'Initial configuration and setup.'
                                    },
                                    'Basic Concepts': {
                                        'topics': ['Fundamentals', 'Syntax Guide'],
                                        'desc': 'Core language features.'
                                    }
                                }, null, 2)" 
                                class="text-[10px] font-black text-teal-600 uppercase tracking-widest hover:text-teal-700 transition-colors">
                                Auto Fill Example
                            </button>
                        </div>
                        <textarea
                            id="content"
                            name="content"
                            x-ref="jsonInput"
                            rows="12"
                            placeholder='{"Lesson 1": {"topics": ["T1", "T2"], "desc": "..."}}'
                            class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-mono text-xs leading-relaxed text-slate-600 custom-scrollbar"
                            required>{{ old('content') }}</textarea>
                    </div>
                    
                    <div class="bg-blue-50/50 rounded-2xl p-4 border border-blue-100/50">
                        <div class="flex gap-3">
                            <svg class="w-4 h-4 text-blue-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <p class="text-[10px] font-bold text-blue-600 leading-relaxed uppercase tracking-wider">
                                Use valid JSON format with lesson titles as keys, including "topics" array and "desc" string.
                            </p>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-4 bg-teal-600 text-white font-black rounded-2xl shadow-xl shadow-teal-500/20 hover:bg-teal-700 hover:-translate-y-0.5 transition-all uppercase tracking-widest text-xs">
                        Generate Content
                    </button>
                </form>
            </div>
        </div>

        <!-- Preview Column -->
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-8 py-6 border-b border-slate-50 flex items-center justify-between bg-slate-50/30">
                    <div>
                        <h2 class="text-xl font-bold text-slate-900">Current Curriculum</h2>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">{{ count($lessons) }} Lessons Live</p>
                    </div>
                </div>

                <div class="p-8">
                    @if(count($lessons) > 0)
                    <div class="space-y-6">
                        @foreach($lessons as $lesson)
                        <div class="group bg-slate-50/50 rounded-3xl border border-slate-100 overflow-hidden transition-all hover:shadow-md hover:border-teal-500/20 hover:bg-white">
                            <div class="px-8 py-5 flex items-center justify-between">
                                <div class="flex items-center gap-4 min-w-0">
                                    <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-600 font-black text-sm flex items-center justify-center border border-teal-100 shadow-sm">
                                        L
                                    </div>
                                    <div class="min-w-0">
                                        <h4 class="font-bold text-slate-900 truncate group-hover:text-teal-600 transition-colors">{{ $lesson['lessonTitle'] }}</h4>
                                        <div class="flex items-center gap-3 mt-0.5">
                                            <span class="text-[10px] font-black uppercase tracking-widest {{ count($lesson['topics']) > 0 ? 'text-teal-500' : 'text-rose-400' }}">
                                                {{ count($lesson['topics']) }} {{ Str::plural('Topic', count($lesson['topics'])) }}
                                            </span>
                                            @if(count($lesson['topics']) === 0)
                                            <span class="px-2 py-0.5 rounded-lg bg-rose-50 text-rose-600 text-[9px] font-black uppercase tracking-widest">Action Required</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <form action="{{ route('admin.lesson.delete', $lesson['lessonId']) }}" method="POST" 
                                      onsubmit="return confirm('Permanently delete this lesson and all its topics?')" class="opacity-0 group-hover:opacity-100 transition-all">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-2.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-all" title="Remove Lesson">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>

                            @if(count($lesson['topics']) > 0)
                            <div class="px-8 pb-6 grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @foreach($lesson['topics'] as $topic)
                                <div class="flex items-center gap-3 p-3 bg-white rounded-2xl border border-slate-100/80 shadow-sm group/topic transition-all hover:border-teal-500/30">
                                    <div class="w-1.5 h-1.5 rounded-full bg-teal-400 group-hover/topic:scale-125 transition-transform"></div>
                                    <span class="text-xs font-bold text-slate-600 group-hover/topic:text-teal-700 transition-colors truncate">{{ $topic['topicTitle'] }}</span>
                                </div>
                                @endforeach
                            </div>
                            @else
                            <div class="px-8 pb-8 text-center">
                                <div class="py-10 bg-slate-100/50 rounded-[2rem] border border-dashed border-slate-200">
                                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">No topics generated for this lesson</p>
                                </div>
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="py-32 text-center">
                        <div class="w-24 h-24 bg-slate-50 text-slate-200 rounded-[2.5rem] flex items-center justify-center mx-auto mb-6">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        </div>
                        <h3 class="text-2xl font-black text-slate-900 tracking-tight mb-2">Curriculum is Empty</h3>
                        <p class="text-slate-500 font-medium">Use the JSON generator on the left to build your course structure.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
</style>

@endsection
