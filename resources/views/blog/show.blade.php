@extends('layouts.app')

@section('title', $post['title'] . ' | BestUpSkill Blog')
@section('meta_description', $post['excerpt'])

@section('content')

<div class="bg-white dark:bg-gray-950 min-h-screen pt-24 pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-12">
            
            <!-- 📄 Article Column -->
            <div class="lg:w-2/3">
                
                <!-- Breadcrumb -->
                <nav class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400 mb-6">
                    <a href="{{ route('blog.index') }}" class="hover:text-teal-600 dark:hover:text-teal-400">Blog</a>
                    <span>/</span>
                    <a href="{{ route('blog.index', ['category' => $post['category']]) }}" class="hover:text-teal-600 dark:hover:text-teal-400">{{ $post['category'] }}</a>
                </nav>

                <header class="mb-8">
                    <h1 class="text-3xl md:text-5xl font-extrabold text-gray-900 dark:text-white mb-4 leading-tight">
                        {{ $post['title'] }}
                    </h1>
                    <div class="flex items-center text-sm text-gray-500 dark:text-gray-400 gap-4">
                        <span class="font-medium text-gray-900 dark:text-gray-300">By {{ $post['author'] }}</span>
                        <span>&bull;</span>
                        <span>{{ $post['date'] }}</span>
                        <span>&bull;</span>
                        <span>{{ $post['read_time'] }}</span>
                    </div>
                </header>

                <div class="mb-10 rounded-xl overflow-hidden shadow-sm border border-gray-100 dark:border-gray-800">
                    <img src="{{ $post['image'] }}" alt="{{ $post['title'] }}" class="w-full h-auto">
                </div>

                <article class="doc-readable mb-12">
                    {!! $post['content'] !!}
                </article>

                <!-- Tags & Share -->
                <div class="border-t border-gray-200 dark:border-gray-800 pt-8 pb-8 flex flex-col sm:flex-row justify-between items-center gap-4">
                    <div class="flex gap-2">
                        <span class="text-sm font-semibold text-gray-500">Share this:</span>
                        <a href="#" class="text-gray-400 hover:text-teal-600 transition-colors"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg></a>
                        <a href="#" class="text-gray-400 hover:text-teal-600 transition-colors"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.762 2.239 5 5 5h14c2.762 0 5-2.238 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.783-1.75-1.75s.784-1.75 1.75-1.75 1.75.783 1.75 1.75-.784 1.75-1.75 1.75zm13.5 12.268h-3v-5.604c0-1.337-.026-3.059-1.865-3.059-1.868 0-2.155 1.46-2.155 2.967v5.696h-3v-11h2.879v1.507h.041c.401-.76 1.379-1.562 2.838-1.562 3.034 0 3.595 2 3.595 4.594v6.461z"/></svg></a>
                    </div>
                </div>

                <!-- Related Posts (In content area or below) -->
                @if($related->isNotEmpty())
                <div class="mt-12">
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-6 border-b border-gray-200 dark:border-gray-800 pb-2">Related Articles</h3>
                    <div class="grid sm:grid-cols-2 gap-6">
                        @foreach($related as $relPost)
                        <a href="{{ route('blog.show', $relPost['slug']) }}" class="group block">
                            <div class="aspect-video bg-gray-100 rounded-lg overflow-hidden mb-3">
                                <img src="{{ $relPost['image'] }}" alt="{{ $relPost['title'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            </div>
                            <h4 class="font-bold text-gray-900 dark:text-white group-hover:text-teal-600 dark:group-hover:text-teal-400 transition-colors leading-tight">
                                {{ $relPost['title'] }}
                            </h4>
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
  "headline": "{{ $post['title'] }}",
  "image": "{{ $post['image'] }}",
  "author": {
    "@@type": "Person",
    "name": "{{ $post['author'] }}"
  },
  "publisher": {
    "@@type": "Organization",
    "name": "BestUpSkill",
    "logo": {
      "@@type": "ImageObject",
      "url": "{{ asset('img/logo.png') }}"
    }
  },
  "datePublished": "{{ date('Y-m-d', strtotime($post['date'])) }}",
  "description": "{{ $post['excerpt'] }}"
}
</script>
@endpush