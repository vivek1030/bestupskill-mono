@extends('layouts.app')

@section('content')
<div class="relative flex min-h-screen bg-gray-50 dark:bg-gray-950">
  <!-- Mobile overlay -->
  <div
    x-show="sidebarOpen"
    x-cloak
    x-transition:enter="transition-opacity duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition-opacity duration-300"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    @click="sidebarOpen = false"
    class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm z-40 md:hidden"></div>

  <!-- Sidebar -->
  <aside
    x-cloak
    class="fixed md:sticky top-0 left-0 z-50 md:z-30 w-80 h-screen bg-white dark:bg-gray-900 border-r border-gray-200/80 dark:border-gray-800 shadow-lg md:shadow-none overflow-y-auto transform transition-all duration-300 ease-out md:translate-x-0"
    :class="{ 'translate-x-0 shadow-xl': sidebarOpen, '-translate-x-full': !sidebarOpen }"
    @keydown.escape.window="sidebarOpen = false">
    <div class="sticky top-0 bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800 px-6 py-4">
      <div class="flex items-center justify-between">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
          Course Content
        </h2>
        <button
          @click="sidebarOpen = false"
          class="md:hidden p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
          <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
      <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
        {{ count($lessonMap) }} sections • {{ array_sum(array_map(fn($map) => count($map['topics']), $lessonMap)) }} topics
      </p>
    </div>

    <nav class="p-6 space-y-4">
      @foreach ($lessonMap as $index => $map)
      <div
        x-data="{ open: {{ $map['lessonTitle'] == $currentLesson ? 'true' : 'false' }}, isCurrent: {{ $map['lessonTitle'] == $currentLesson ? 'true' : 'false' }} }"
        class="border-l-2 transition-colors"
        :class="isCurrent ? 'border-indigo-500' : 'border-transparent'">
        <button
          @click="open = !open"
          class="w-full flex items-center justify-between p-3 rounded-xl transition-all duration-200 hover:bg-gray-50 dark:hover:bg-gray-800/50 group"
          :class="isCurrent ? 'bg-indigo-50 dark:bg-indigo-900/20' : ''">
          <div class="flex items-center space-x-3">
            <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-gray-100 dark:bg-gray-800 group-hover:bg-white dark:group-hover:bg-gray-700 transition-colors">
              <span class="text-sm font-medium text-gray-600 dark:text-gray-300">{{ $index + 1 }}</span>
            </div>
            <span class="text-left text-sm font-semibold text-gray-700 dark:text-gray-200 leading-tight">
              {{ $map['lessonTitle'] }}
            </span>
          </div>
          <svg
            class="w-4 h-4 text-gray-400 transition-transform duration-200 flex-shrink-0"
            :class="open ? 'rotate-180' : ''"
            fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
          </svg>
        </button>

        <div
          x-show="open"
          x-collapse
          x-cloak
          class="mt-2 space-y-1 pl-4 ml-4 border-l border-gray-200 dark:border-gray-700">
          @foreach ($map['topics'] as $topicItem)
          <a
            href="{{ route('courses.lesson', ['course' => $courseSlug, 'lesson' => $map['lessonTitle']]) . '?topic=' . $topicItem['topicId'] }}"
            class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-sm transition-all duration-200 group relative overflow-hidden"
            :class="{{ $topicItem['topicId'] == ($topic->id ?? null) ?
                                    '\'bg-gradient-to-r from-indigo-500 to-purple-600 text-white shadow-lg shadow-indigo-500/25\'' :
                                    '\'hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200\'' }}">
            <div class="flex-shrink-0 w-2 h-2 rounded-full bg-current opacity-60"></div>
            <span class="font-medium flex-1">{{ $topicItem['topicTitle'] }}</span>
            @if($topicItem['topicId'] == ($topic->id ?? null))
            <div class="flex-shrink-0 w-2 h-2 rounded-full bg-white animate-pulse"></div>
            @endif
          </a>
          @endforeach
        </div>
      </div>
      @endforeach
    </nav>
  </aside>

  <!-- Main Content -->
  <main class="flex-1 min-w-0">
    <header class="sticky top-0 z-20 bg-white/80 dark:bg-gray-900/80 backdrop-blur-md border-b border-gray-200 dark:border-gray-800">
      <div class="flex items-center justify-between px-6 py-4 max-w-6xl mx-auto">
        <button
          @click="sidebarOpen = true"
          class="md:hidden p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
          <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>

        <div class="flex items-center space-x-2 text-sm text-gray-600 dark:text-gray-400">
          <a href="{{ route('courses') }}" class="hover:text-gray-900 dark:hover:text-gray-200 transition-colors">
            Courses
          </a>
          <span>/</span>
          <span class="text-gray-900 dark:text-gray-200 font-medium">{{ $courseSlug }}</span>
          <span>/</span>
          <span class="text-gray-900 dark:text-gray-200 font-medium">{{ $currentLesson }}</span>
        </div>

        <div class="flex items-center space-x-3">
          <div
            x-show="isLoading"
            x-cloak
            class="flex items-center space-x-2 text-sm text-gray-500">
            <div class="w-4 h-4 border-2 border-indigo-500 border-t-transparent rounded-full animate-spin"></div>
            <span>Loading...</span>
          </div>
        </div>
      </div>
    </header>

    <div class="max-w-4xl mx-auto px-6 py-8">
      <template x-if="isLoading">
        <div class="space-y-4 animate-pulse">
          <div class="h-8 bg-gray-200 dark:bg-gray-700 rounded w-3/4"></div>
          <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded"></div>
          <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded w-5/6"></div>
          <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded w-4/6"></div>
        </div>
      </template>

      <article
        class="prose prose-lg prose-neutral dark:prose-invert max-w-none prose-headings:font-semibold prose-headings:text-gray-900 dark:prose-headings:text-gray-100 prose-a:text-indigo-600 dark:prose-a:text-indigo-400 prose-code:bg-gray-100 dark:prose-code:bg-gray-800 prose-pre:bg-gray-900 dark:prose-pre:bg-gray-800 hover:prose-a:text-indigo-700 dark:hover:prose-a:text-indigo-300">
        {!! Str::markdown($topic->content ?? '## Select a topic to begin learning') !!}
      </article>

      @empty($topic->content)
      <div class="text-center py-12">
        <div class="w-24 h-24 mx-auto mb-4 text-gray-300 dark:text-gray-600">
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
          </svg>
        </div>
        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-2">
          No content available
        </h3>
        <p class="text-gray-500 dark:text-gray-400 max-w-md mx-auto">
          Select a topic from the sidebar to start learning. The content will appear here.
        </p>
      </div>
      @endempty
    </div>
  </main>
</div>
@endsection