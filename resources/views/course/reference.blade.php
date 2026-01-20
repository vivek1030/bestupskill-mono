@extends('layouts.app')

@section('title', $topic->title . ' | ' . $currentLesson . ' Tutorial | BestUpSkill')
@section('meta_description', 'Learn ' . $topic->title . ' in our ' . $currentLesson . ' tutorial series. Step-by-step coding lessons, free projects, and practice examples on BestUpSkill.')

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
    <div class="sticky top-0 bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800 px-6 py-4 z-10">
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

      <!-- Progress bar -->
      @php
      $totalTopics = array_sum(array_map(fn($map) => count($map['topics']), $lessonMap));
      $currentIndex = 0;
      foreach ($lessonMap as $map) {
      foreach ($map['topics'] as $topicItem) {
      if ($topicItem['topicId'] == ($topic->id ?? null)) break 2;
      $currentIndex++;
      }
      }
      $progress = $totalTopics > 0 ? round(($currentIndex / $totalTopics) * 100) : 0;
      @endphp
      <div class="mt-3">
        <div class="flex items-center justify-between text-xs text-gray-600 dark:text-gray-400 mb-1">
          <span>Progress</span>
          <span class="font-medium">{{ $progress }}%</span>
        </div>
        <div class="h-2 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
          <div class="h-full bg-gradient-to-r from-indigo-500 to-purple-600 rounded-full transition-all duration-500" style="width: {{ $progress }}%"></div>
        </div>
      </div>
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
    <div class="max-w-4xl w-full mx-auto px-2 py-6 sm:py-8">
      <!-- Topic Title Section -->
      @if(isset($topic))
      <div class="mb-6 sm:mb-8 pb-4 sm:pb-6 border-b border-gray-200 dark:border-gray-800">
        <div class="flex items-start justify-between mb-4">
          <div class="flex-1">
            <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-2">
              {{ $topic->title ?? 'Select a Topic' }}
            </h1>
            <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 flex items-center space-x-4">
              <span class="flex items-center">
                <svg class="w-3 h-3 sm:w-4 sm:h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                {{ $currentLesson }}
              </span>
            </p>
          </div>

          <!-- Bookmark / Favorite Button -->
          <button class="ml-2 sm:ml-4 p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors group">
            <svg class="w-5 h-5 sm:w-6 sm:h-6 text-gray-400 group-hover:text-indigo-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
            </svg>
          </button>
        </div>
      </div>
      @endif

      <!-- Content Area -->
      <article class="doc-readable">
        {!! $topic->content !!}
      </article>

      @empty($topic->content)
      <div class="text-center py-12">
        <div class="w-20 h-20 sm:w-24 sm:h-24 mx-auto mb-4 text-gray-300 dark:text-gray-600">
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
          </svg>
        </div>
        <h3 class="text-base sm:text-lg font-medium text-gray-900 dark:text-gray-100 mb-2">
          No content available
        </h3>
        <p class="text-sm sm:text-base text-gray-500 dark:text-gray-400 max-w-md mx-auto px-4">
          Select a topic from the sidebar to start learning. The content will appear here.
        </p>
      </div>
      @endempty

      <!-- Navigation Footer (Previous/Next) - Responsive -->
      @if(isset($topic))
      @php
      // Find previous and next topics
      $allTopics = [];
      foreach ($lessonMap as $map) {
      foreach ($map['topics'] as $topicItem) {
      $allTopics[] = [
      'id' => $topicItem['topicId'],
      'title' => $topicItem['topicTitle'],
      'lesson' => $map['lessonTitle']
      ];
      }
      }

      $currentTopicIndex = array_search($topic->id, array_column($allTopics, 'id'));
      $prevTopic = $currentTopicIndex > 0 ? $allTopics[$currentTopicIndex - 1] : null;
      $nextTopic = $currentTopicIndex < count($allTopics) - 1 ? $allTopics[$currentTopicIndex + 1] : null;
        @endphp

        <div class="mt-12 sm:mt-16 pt-6 sm:pt-8 border-t border-gray-200 dark:border-gray-800">
        <!-- Desktop: Side by side layout -->
        <div class="hidden sm:flex items-center justify-between gap-4">
          <!-- Previous Button -->
          @if($prevTopic)
          <a
            href="{{ route('courses.lesson', ['course' => $courseSlug, 'lesson' => $prevTopic['lesson']]) . '?topic=' . $prevTopic['id'] }}"
            class="flex items-center space-x-3 px-5 py-3 rounded-xl bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 transition-all duration-200 group flex-1 max-w-md">
            <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-white dark:bg-gray-900 group-hover:scale-110 transition-transform">
              <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
              </svg>
            </div>
            <div class="flex-1 min-w-0">
              <p class="text-xs text-gray-500 dark:text-gray-400 mb-0.5">Previous</p>
              <p class="text-sm font-semibold text-gray-900 dark:text-white truncate">{{ $prevTopic['title'] }}</p>
            </div>
          </a>
          @else
          <div class="flex-1 max-w-md"></div>
          @endif

          <!-- Next Button -->
          @if($nextTopic)
          <a
            href="{{ route('courses.lesson', ['course' => $courseSlug, 'lesson' => $nextTopic['lesson']]) . '?topic=' . $nextTopic['id'] }}"
            class="flex items-center space-x-3 px-5 py-3 rounded-xl bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white transition-all duration-200 shadow-lg shadow-indigo-500/25 hover:shadow-xl hover:shadow-indigo-500/40 group flex-1 max-w-md">
            <div class="flex-1 min-w-0 text-right">
              <p class="text-xs text-indigo-100 mb-0.5">Next</p>
              <p class="text-sm font-semibold truncate">{{ $nextTopic['title'] }}</p>
            </div>
            <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-white/20 group-hover:scale-110 transition-transform">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
              </svg>
            </div>
          </a>
          @else
          <div class="flex-1 max-w-md"></div>
          @endif
        </div>

        <!-- Mobile: Stacked layout -->
        <div class="flex flex-col space-y-3 sm:hidden">
          <!-- Previous Button (Mobile) -->
          @if($prevTopic)
          <a
            href="{{ route('courses.lesson', ['course' => $courseSlug, 'lesson' => $prevTopic['lesson']]) . '?topic=' . $prevTopic['id'] }}"
            class="flex items-center space-x-3 px-4 py-3 rounded-xl bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 transition-all duration-200 group w-full">
            <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-white dark:bg-gray-900 group-hover:scale-110 transition-transform flex-shrink-0">
              <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
              </svg>
            </div>
            <div class="flex-1 min-w-0">
              <p class="text-xs text-gray-500 dark:text-gray-400 mb-0.5">Previous</p>
              <p class="text-sm font-semibold text-gray-900 dark:text-white truncate">{{ $prevTopic['title'] }}</p>
            </div>
          </a>
          @endif

          <!-- Next Button (Mobile) -->
          @if($nextTopic)
          <a
            href="{{ route('courses.lesson', ['course' => $courseSlug, 'lesson' => $nextTopic['lesson']]) . '?topic=' . $nextTopic['id'] }}"
            class="flex items-center space-x-3 px-4 py-3 rounded-xl bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white transition-all duration-200 shadow-lg shadow-indigo-500/25 hover:shadow-xl hover:shadow-indigo-500/40 group w-full">
            <div class="flex-1 min-w-0">
              <p class="text-xs text-indigo-100 mb-0.5">Next</p>
              <p class="text-sm font-semibold truncate">{{ $nextTopic['title'] }}</p>
            </div>
            <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-white/20 group-hover:scale-110 transition-transform flex-shrink-0">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
              </svg>
            </div>
          </a>
          @endif
        </div>

        <!-- Completion Button (when on last topic) -->
        @if(!$nextTopic && $currentTopicIndex === count($allTopics) - 1)
        <div class="mt-4 sm:mt-6 text-center">
          <button class="inline-flex items-center justify-center space-x-2 px-5 sm:px-6 py-2.5 sm:py-3 rounded-xl bg-green-500 hover:bg-green-600 text-white text-sm sm:text-base font-semibold transition-all duration-200 shadow-lg shadow-green-500/25 hover:shadow-xl hover:shadow-green-500/40 w-full sm:w-auto">
            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>Mark Course as Complete</span>
          </button>
        </div>
        @endif
    </div>
    @endif
</div>
</main>
</div>
@endsection

@push('scripts')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "BreadcrumbList",
  "itemListElement": [{
    "@@type": "ListItem",
    "position": 1,
    "name": "Home",
    "item": "{{ route('home') }}"
  }, {
    "@@type": "ListItem",
    "position": 2,
    "name": "Courses",
    "item": "{{ route('courses') }}"
  }, {
    "@@type": "ListItem",
    "position": 3,
    "name": "{{ ucwords(str_replace('-', ' ', $courseSlug)) }}",
    "item": "{{ route('courses.show', $courseSlug) }}"
  }, {
    "@@type": "ListItem",
    "position": 4,
    "name": "{{ $currentLesson }}",
    "item": "{{ url()->current() }}"
  }]
}
</script>
@endpush