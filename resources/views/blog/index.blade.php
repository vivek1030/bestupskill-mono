@extends('layouts.app')

@section('title', 'Blog - Tutorials & Insights | BestUpSkill')
@section('meta_description', 'In-depth tutorials and articles on web development, software engineering, and best practices.')

@section('content')

<div class="bg-white dark:bg-gray-950 min-h-screen pt-24 pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Page Header -->
        <div class="mb-16">
            <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 dark:text-white mb-4 tracking-tight">
                @if($currentCategory)
                    <span class="text-teal-600">{{ $currentCategory }}</span> Insights
                @else
                    The <span class="text-teal-600">BestUpSkill</span> Blog
                @endif
            </h1>
            <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl leading-relaxed">
                Expert-led tutorials, industry insights, and career advice for the modern software engineer.
            </p>
        </div>

        <div class="flex flex-col lg:flex-row gap-16">
            
            <!-- 📄 Main Content Column -->
            <div class="lg:w-2/3">
                
                @if($posts->isNotEmpty())
                <div class="space-y-16">
                    @foreach ($posts as $post)
                    <article class="relative group">
                        <div class="absolute -inset-y-4 -inset-x-4 z-0 scale-95 bg-gray-50 dark:bg-gray-900/50 opacity-0 transition group-hover:scale-100 group-hover:opacity-100 rounded-2xl"></div>
                        
                        <div class="relative z-10">
                            <!-- Meta -->
                            <div class="flex items-center gap-3 mb-4">
                                <span class="px-2.5 py-1 rounded-md bg-teal-50 dark:bg-teal-900/30 text-teal-700 dark:text-teal-400 text-xs font-bold uppercase tracking-widest">
                                    {{ $post->category }}
                                </span>
                                <time datetime="{{ $post->created_at->toDateString() }}" class="text-sm text-gray-500 dark:text-gray-400 font-medium">
                                    {{ $post->created_at->format('M d, Y') }}
                                </time>
                            </div>

                            <!-- Content -->
                            <div class="space-y-3">
                                <h2 class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-white group-hover:text-teal-600 transition-colors leading-tight">
                                    <a href="{{ route('blog.show', $post->slug) }}">
                                        {{ $post->title }}
                                    </a>
                                </h2>
                                
                                <p class="text-gray-600 dark:text-gray-400 leading-relaxed line-clamp-3 text-lg">
                                    {{ $post->description }}
                                </p>
                            </div>

                            <!-- Action -->
                            <div class="mt-6 flex items-center">
                                <a href="{{ route('blog.show', $post->slug) }}" class="inline-flex items-center text-sm font-bold text-teal-600 dark:text-teal-400 hover:text-teal-700 transition-colors gap-2">
                                    Continue Reading
                                    <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                                </a>
                            </div>
                        </div>
                    </article>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-20 pt-10 border-t border-gray-100 dark:border-gray-800">
                    {{ $posts->links() }}
                </div>
                @else
                <div class="py-20 text-center bg-gray-50 dark:bg-gray-900 rounded-3xl border-2 border-dashed border-gray-200 dark:border-gray-800">
                    <svg class="w-16 h-16 text-gray-300 dark:text-gray-700 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">No articles found</h3>
                    <p class="text-gray-600 dark:text-gray-400">Try adjusting your search or filter to find what you're looking for.</p>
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
  "@@type": "Blog",
  "name": "BestUpSkill Blog",
  "url": "{{ route('blog.index') }}",
  "description": "Tech insights, tutorials, and career advice for developers."
}
</script>
@endpush