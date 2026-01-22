@extends('layouts.app')

@section('title', $post->title . ' | BestUpSkill Blog')
@section('meta_description', $post->description)

@section('content')

<div class="bg-white dark:bg-gray-950 min-h-screen pt-24 pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-16">
            
            <!-- 📄 Article Column -->
            <div class="lg:w-2/3">
                
                <!-- Breadcrumb -->
                <nav class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400 mb-8 font-medium">
                    <a href="{{ route('blog.index') }}" class="hover:text-teal-600 dark:hover:text-teal-400 transition-colors">Blog</a>
                    <svg class="w-4 h-4 text-gray-300 dark:text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    <a href="{{ route('blog.index', ['category' => $post->category]) }}" class="hover:text-teal-600 dark:hover:text-teal-400 transition-colors">{{ $post->category }}</a>
                </nav>

                <header class="mb-12">
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-gray-900 dark:text-white mb-6 leading-tight tracking-tight">
                        {{ $post->title }}
                    </h1>
                    <div class="flex items-center gap-4">
                        <span class="px-3 py-1 rounded-full bg-teal-50 dark:bg-teal-900/30 text-teal-700 dark:text-teal-400 text-xs font-bold uppercase tracking-widest">
                            {{ $post->category }}
                        </span>
                        <span class="text-gray-300 dark:text-gray-700">|</span>
                        <time datetime="{{ $post->created_at->toDateString() }}" class="text-gray-500 dark:text-gray-400 font-medium">
                            {{ $post->created_at->format('F d, Y') }}
                        </time>
                    </div>
                </header>

                <article class="doc-readable prose prose-teal dark:prose-invert max-w-none mb-16">
                    {!! $post->content !!}
                </article>

                <!-- Tags & Share -->
                <div class="border-y border-gray-100 dark:border-gray-800 py-8 mb-16 flex flex-col sm:flex-row justify-between items-center gap-6">
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider">Share Article</span>
                        <div class="flex gap-3">
                            {{-- Facebook --}}
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}" 
                               target="_blank" rel="noopener noreferrer"
                               class="w-10 h-10 rounded-full bg-gray-50 dark:bg-gray-900 flex items-center justify-center text-gray-400 hover:text-blue-600 hover:bg-blue-50 transition-all shadow-sm"
                               title="Share on Facebook">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            </a>
                            {{-- X (Twitter) --}}
                            <a href="https://twitter.com/intent/tweet?text={{ urlencode($post->title) }}&url={{ urlencode(request()->fullUrl()) }}" 
                               target="_blank" rel="noopener noreferrer"
                               class="w-10 h-10 rounded-full bg-gray-50 dark:bg-gray-900 flex items-center justify-center text-gray-400 hover:text-black dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-800 transition-all shadow-sm"
                               title="Share on X">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                            </a>
                            {{-- LinkedIn --}}
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->fullUrl()) }}" 
                               target="_blank" rel="noopener noreferrer"
                               class="w-10 h-10 rounded-full bg-gray-50 dark:bg-gray-900 flex items-center justify-center text-gray-400 hover:text-blue-700 hover:bg-blue-50 transition-all shadow-sm"
                               title="Share on LinkedIn">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.762 2.239 5 5 5h14c2.762 0 5-2.238 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.783-1.75-1.75s.784-1.75 1.75-1.75 1.75.783 1.75 1.75-.784 1.75-1.75 1.75zm13.5 12.268h-3v-5.604c0-1.337-.026-3.059-1.865-3.059-1.868 0-2.155 1.46-2.155 2.967v5.696h-3v-11h2.879v1.507h.041c.401-.76 1.379-1.562 2.838-1.562 3.034 0 3.595 2 3.595 4.594v6.461z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Related Posts -->
                @if($related->isNotEmpty())
                <div class="mt-12">
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-8 flex items-center gap-3">
                        <span class="w-8 h-1 bg-teal-500 rounded-full"></span>
                        Related Articles
                    </h3>
                    <div class="grid sm:grid-cols-2 gap-8">
                        @foreach($related as $relPost)
                        <a href="{{ route('blog.show', $relPost->slug) }}" class="group block space-y-3">
                            <span class="text-xs font-bold text-teal-600 uppercase tracking-widest">{{ $relPost->category }}</span>
                            <h4 class="text-xl font-bold text-gray-900 dark:text-white group-hover:text-teal-600 transition-colors leading-tight">
                                {{ $relPost->title }}
                            </h4>
                            <p class="text-sm text-gray-500 font-medium">{{ $relPost->created_at->format('M d, Y') }}</p>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif

            </div>

            <!-- 🗂️ Sidebar Column -->
            @include('blog.sidebar')

        </div>
    </div>
</div>

@endsection

@push('scripts')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "BlogPosting",
  "headline": "{{ $post->title }}",
  "publisher": {
    "@@type": "Organization",
    "name": "BestUpSkill",
    "logo": {
      "@@type": "ImageObject",
      "url": "{{ asset('img/logo.png') }}"
    }
  },
  "datePublished": "{{ $post->created_at->toIso8601String() }}",
  "description": "{{ $post->description }}"
}
</script>
@endpush