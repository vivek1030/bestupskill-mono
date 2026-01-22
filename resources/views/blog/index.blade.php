@extends('layouts.app')

@section('title', 'Blog - Tutorials & Insights | BestUpSkill')
@section('meta_description', 'In-depth tutorials and articles on web development, software engineering, and best practices.')

@section('content')

<div class="bg-white dark:bg-gray-950 min-h-screen pt-24 pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-12">
            
            <!-- 📄 Main Content Column -->
            <div class="lg:w-2/3">
                
                <header class="mb-12 border-b border-gray-200 dark:border-gray-800 pb-8">
                    <h1 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-2">
                        @if($currentCategory)
                            {{ $currentCategory }} Articles
                        @else
                            Latest Articles
                        @endif
                    </h1>
                    <p class="text-gray-600 dark:text-gray-400">
                        Explore our technical guides and tutorials.
                    </p>
                </header>

                @if($posts->isNotEmpty())
                <div class="space-y-12">
                    @foreach ($posts as $post)
                    <article class="flex flex-col group pb-12 border-b border-gray-100 dark:border-gray-800 last:border-0">
                        <!-- Meta -->
                        <div class="text-sm text-gray-500 dark:text-gray-400 mb-3 flex items-center gap-2">
                            <span class="font-medium text-teal-600 dark:text-teal-400 uppercase tracking-wider text-xs">
                                {{ $post['category'] }}
                            </span>
                            <span>&bull;</span>
                            <span>{{ $post['date'] }}</span>
                            <span>&bull;</span>
                            <span>{{ $post['read_time'] }}</span>
                        </div>

                        <!-- Title -->
                        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-white mb-3 group-hover:text-teal-600 dark:group-hover:text-teal-400 transition-colors leading-tight">
                            <a href="{{ route('blog.show', $post['slug']) }}">
                                {{ $post['title'] }}
                            </a>
                        </h2>

                        <!-- Excerpt -->
                        <p class="text-gray-600 dark:text-gray-300 mb-4 leading-relaxed line-clamp-3 text-lg">
                            {{ $post['excerpt'] }}
                        </p>

                        <!-- Author & Read More -->
                        <div class="flex items-center justify-between mt-2">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-gray-200 to-gray-300 dark:from-gray-700 dark:to-gray-800 flex items-center justify-center text-xs font-bold text-gray-600 dark:text-gray-300">
                                    {{ substr($post['author'], 0, 1) }}
                                </div>
                                <span class="text-sm font-medium text-gray-900 dark:text-gray-200">By {{ $post['author'] }}</span>
                            </div>
                            <a href="{{ route('blog.show', $post['slug']) }}" class="inline-flex items-center text-sm font-bold text-teal-600 hover:text-teal-700 dark:text-teal-400 dark:hover:text-teal-300 transition-colors group-hover:translate-x-1 duration-200">
                                Read Article &rarr;
                            </a>
                        </div>
                    </article>
                    @endforeach
                </div>
                @else
                <div class="py-12 text-center text-gray-500 dark:text-gray-400">
                    No articles found in this category.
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