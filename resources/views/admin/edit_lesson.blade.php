@extends('admin.master')

@section('title', 'Lesson Management')

@section('admin_page_content')

<div x-data="{ 
    showCreate: false, 
    expandedTopic: null 
}" class="max-w-5xl mx-auto space-y-10 pb-20">

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.courses.edit', $lesson['course_id'] ?? 0) }}" class="p-2 bg-white border border-slate-200 rounded-xl text-slate-400 hover:text-teal-600 hover:border-teal-500 transition-all shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Lesson Management</h1>
                <p class="text-slate-500 mt-1">Refining topics for <span class="text-teal-600 font-bold">"{{ $lesson['title'] }}"</span></p>
            </div>
        </div>
    </div>

    <!-- Lesson Info Card -->
    <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-8 py-6 border-b border-slate-50 bg-slate-50/30">
            <h2 class="text-xl font-bold text-slate-900 flex items-center gap-2">
                <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                Lesson Overview
            </h2>
        </div>

        <div class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="md:col-span-3 space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Lesson Title</label>
                    <div class="px-6 py-4 bg-slate-50 rounded-2xl border border-slate-200/60 text-slate-900 font-bold">
                        {{ $lesson['title'] }}
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Order</label>
                    <div class="px-6 py-4 bg-teal-50 rounded-2xl border border-teal-100 text-teal-700 font-black text-center">
                        #{{ $lesson['order'] }}
                    </div>
                </div>

                <div class="md:col-span-4 space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Description</label>
                    <div class="px-6 py-4 bg-slate-50 rounded-2xl border border-slate-200/60 text-slate-600 font-medium leading-relaxed">
                        {{ $lesson['description'] }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Topics Section -->
    <div class="space-y-6">
        <div class="flex items-center justify-between px-2">
            <div>
                <h2 class="text-2xl font-black text-slate-900 tracking-tight">Curriculum Topics</h2>
                <p class="text-sm font-bold text-slate-400 uppercase tracking-widest mt-1">{{ count($topics) }} Items Total</p>
            </div>
            <button @click="showCreate = !showCreate" 
                    class="inline-flex items-center gap-2 px-6 py-3 bg-teal-600 text-white rounded-2xl font-bold shadow-lg shadow-teal-500/20 hover:bg-teal-700 hover:-translate-y-0.5 transition-all text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Topic
            </button>
        </div>

        <!-- Create Topic Form -->
        <div x-show="showCreate" x-cloak x-collapse>
            <div class="bg-white rounded-[2rem] shadow-xl border border-slate-100 overflow-hidden mb-8">
                <div class="px-8 py-6 border-b border-slate-50 bg-slate-50/30 flex justify-between items-center">
                    <h3 class="font-bold text-slate-900">New Topic Details</h3>
                    <button @click="showCreate = false" class="text-slate-400 hover:text-slate-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
                </div>
                <form action="{{ route('admin.topic.create') }}" method="POST" class="p-8 space-y-6">
                    @csrf
                    <input type="hidden" name="lesson_id" value="{{ $lesson['id'] }}">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                        <div class="md:col-span-3 space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Topic Title *</label>
                            <input type="text" name="title" required placeholder="Enter topic title..."
                                   class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-bold">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Order *</label>
                            <input type="number" name="order" required placeholder="No."
                                   class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-bold text-center">
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Description *</label>
                        <textarea name="description" required rows="2" placeholder="Briefly describe what this topic covers..."
                                  class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-medium"></textarea>
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Full Content (Markdown/HTML) *</label>
                        <textarea name="content" required rows="6" placeholder="The core learning material goes here..."
                                  class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-mono text-sm"></textarea>
                    </div>
                    <div class="flex justify-end gap-3">
                        <button type="button" @click="showCreate = false" class="px-6 py-3 border border-slate-200 text-slate-600 font-bold rounded-xl hover:bg-slate-50 transition-all">Cancel</button>
                        <button type="submit" class="px-8 py-3 bg-teal-600 text-white font-black rounded-xl shadow-lg shadow-teal-500/20 hover:bg-teal-700 transition-all uppercase tracking-widest text-xs">Create Topic</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Topics List -->
        <div class="space-y-4">
            @forelse ($topics as $index => $topic)
            <div x-data="{ open: expandedTopic === {{ $topic['id'] }} }" 
                 class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden transition-all hover:shadow-md"
                 :class="open ? 'ring-2 ring-teal-500/20 border-teal-500/20 shadow-lg' : ''">
                
                <div class="px-8 py-5 flex items-center gap-6">
                    <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-slate-50 text-slate-400 font-black text-sm flex items-center justify-center border border-slate-100">
                        {{ $topic['order'] }}
                    </div>
                    
                    <div class="flex-1 min-w-0 cursor-pointer" @click="open = !open; expandedTopic = open ? {{ $topic['id'] }} : null">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="font-bold text-slate-900 group-hover:text-teal-600 transition-colors">{{ $topic['title'] }}</h4>
                                <p class="text-xs font-medium text-slate-400 truncate mt-0.5">{{ $topic['description'] }}</p>
                            </div>
                            <div class="flex items-center gap-4">
                                <span class="hidden sm:inline-flex px-2 py-1 bg-slate-50 text-slate-400 text-[10px] font-bold uppercase tracking-wider rounded-lg border border-slate-100">
                                    {{ Str::length($topic['content']) }} chars
                                </span>
                                <svg :class="open ? 'rotate-180 text-teal-600' : 'text-slate-300'" class="w-5 h-5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-1 border-l border-slate-50 pl-4 ml-2">
                        <button type="button" @click="open = !open; expandedTopic = open ? {{ $topic['id'] }} : null" 
                                class="p-2 text-slate-400 hover:text-teal-600 hover:bg-teal-50 rounded-xl transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        </button>
                        <form x-data @submit.prevent="if (confirm('Delete this topic permanently?')) $el.submit()" action="{{ route('admin.topic.delete', $topic->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </div>

                <div x-show="open" x-collapse class="bg-slate-50/50 border-t border-slate-100">
                    <form action="{{ route('admin.topic.update', $topic->id) }}" method="POST" class="p-8 space-y-6">
                        @csrf @method('PUT')
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                            <div class="md:col-span-3 space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Title</label>
                                <input type="text" name="title" value="{{ $topic['title'] }}" required
                                       class="w-full px-5 py-4 bg-white border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-bold">
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Order</label>
                                <input type="number" name="order" value="{{ $topic['order'] }}" required
                                       class="w-full px-5 py-4 bg-white border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-bold text-center">
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Description</label>
                            <textarea name="description" required rows="2"
                                      class="w-full px-5 py-4 bg-white border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-medium">{{ $topic['description'] }}</textarea>
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Content</label>
                            <textarea name="content" required rows="10"
                                      class="w-full px-5 py-4 bg-white border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-mono text-sm leading-relaxed">{{ $topic['content'] }}</textarea>
                        </div>
                        <div class="flex justify-end gap-3 pt-2">
                            <button type="button" @click="open = false; expandedTopic = null" 
                                    class="px-6 py-3 border border-slate-200 text-slate-600 font-bold rounded-xl hover:bg-white transition-all">Cancel</button>
                            <button type="submit" 
                                    class="px-8 py-3 bg-teal-600 text-white font-black rounded-xl shadow-lg shadow-teal-500/20 hover:bg-teal-700 transition-all uppercase tracking-widest text-xs">Update Topic</button>
                        </div>
                    </form>
                </div>
            </div>
            @empty
            <div class="py-20 text-center bg-white rounded-[2rem] border border-dashed border-slate-200">
                <div class="w-20 h-20 bg-slate-50 text-slate-200 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900">No topics found</h3>
                <p class="text-slate-500 font-medium">Start building your curriculum by adding the first topic.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

<style>
    [x-cloak] { display: none !important; }
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
</style>

@endsection
