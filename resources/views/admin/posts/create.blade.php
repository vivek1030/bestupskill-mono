@extends('admin.master')

@section('title', 'Create New Post')

@section('admin_page_content')
<div class="max-w-5xl mx-auto">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.posts.index') }}" class="p-2 bg-white border border-slate-200 rounded-xl text-slate-400 hover:text-teal-600 hover:border-teal-500 transition-all shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Create Post</h1>
                <p class="text-slate-500 mt-1">Draft a new technical article for the community</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-8 py-6 border-b border-slate-50 bg-slate-50/30">
            <h2 class="text-xl font-bold text-slate-900">Article Details</h2>
        </div>

        <form action="{{ route('admin.posts.store') }}" method="POST" class="p-8 space-y-8" x-data="{ 
            title: '{{ old('title') }}',
            slug: '{{ old('slug') }}',
            generateSlug() {
                this.slug = this.title
                    .toLowerCase()
                    .replace(/[^\w\s-]/g, '')
                    .replace(/[\s_-]+/g, '-')
                    .replace(/^-+|-+$/g, '');
            }
        }">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="md:col-span-2 space-y-2">
                    <label class="text-sm font-bold text-slate-700 uppercase tracking-wider ml-1">Article Title *</label>
                    <input type="text" name="title" x-model="title" required placeholder="e.g., Understanding Laravel Service Container"
                           class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-bold text-slate-900">
                </div>

                <div class="md:col-span-2 space-y-2">
                    <div class="flex items-center justify-between ml-1">
                        <label class="text-sm font-bold text-slate-700 uppercase tracking-wider">URL Slug *</label>
                        <button type="button" @click="generateSlug()" class="text-[10px] font-black uppercase tracking-widest text-teal-600 hover:text-teal-700 transition-colors">
                            Auto Fill from Title
                        </button>
                    </div>
                    <input type="text" name="slug" x-model="slug" required placeholder="e.g., understanding-laravel-service-container"
                           class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-mono text-sm text-slate-600">
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700 uppercase tracking-wider ml-1">Category *</label>
                    <input type="text" name="category" value="{{ old('category') }}" required placeholder="e.g., Backend"
                           class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-bold text-slate-900">
                </div>

                <div class="space-y-2 flex flex-col justify-end pb-2">
                    <label class="flex items-center gap-3 cursor-pointer group bg-slate-50 px-6 py-4 rounded-2xl border border-slate-200/60 transition-all hover:bg-white hover:border-teal-500/30">
                        <div class="relative">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 rounded-full peer peer-focus:ring-4 peer-focus:ring-teal-500/10 peer-checked:bg-teal-600 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full"></div>
                        </div>
                        <span class="text-sm font-bold text-slate-700 group-hover:text-slate-900 transition-colors">Publish Immediately</span>
                    </label>
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-sm font-bold text-slate-700 uppercase tracking-wider ml-1">Short Description *</label>
                <textarea name="description" rows="3" required placeholder="A brief summary for the post list..."
                          class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-medium text-slate-600 leading-relaxed">{{ old('description') }}</textarea>
            </div>

            <div class="space-y-2">
                <label class="text-sm font-bold text-slate-700 uppercase tracking-wider ml-1">Full Content (HTML Supported) *</label>
                <textarea name="content" rows="15" required placeholder="Write your technical masterpiece here..."
                          class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-teal-500/10 focus:border-teal-500 transition-all font-mono text-sm leading-relaxed text-slate-700">{{ old('content') }}</textarea>
            </div>

            <div class="flex justify-end gap-4 pt-4">
                <a href="{{ route('admin.posts.index') }}" 
                   class="px-8 py-4 border border-slate-200 text-slate-600 font-bold rounded-2xl hover:bg-slate-50 transition-all">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-10 py-4 bg-teal-600 text-white font-black rounded-2xl shadow-xl shadow-teal-500/20 hover:bg-teal-700 hover:-translate-y-0.5 transition-all uppercase tracking-widest text-xs">
                    Create Article
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
