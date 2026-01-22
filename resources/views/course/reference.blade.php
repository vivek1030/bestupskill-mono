@extends('layouts.app')

@section('title', $topic->title . ' | ' . $currentLesson . ' Tutorial | BestUpSkill')
@section('meta_description', 'Learn ' . $topic->title . ' in our ' . $currentLesson . ' tutorial series. Step-by-step coding lessons, free projects, and practice examples on BestUpSkill.')

@section('content')
<div class="relative flex min-h-screen bg-white dark:bg-gray-950">
  
  <!-- Mobile Backdrop -->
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
    class="fixed inset-0 bg-gray-900/80 backdrop-blur-sm z-40 lg:hidden"></div>

  <!-- Sidebar Navigation -->
  <aside
    x-cloak
    class="fixed lg:sticky top-16 left-0 z-50 lg:z-30 w-80 h-[calc(100vh-4rem)] bg-gray-50 dark:bg-gray-900 border-r border-gray-200 dark:border-gray-800 flex flex-col transform transition-transform duration-300 ease-in-out lg:translate-x-0"
    :class="{ 'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen }">
    
    <!-- Sidebar Header -->
    <div class="flex-shrink-0 p-5 border-b border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-900 z-10">
      <div class="flex items-center justify-between mb-4">
        <h2 class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
          Course Content
        </h2>
        <button @click="sidebarOpen = false" class="lg:hidden p-2 text-gray-500 hover:bg-gray-200 dark:hover:bg-gray-800 rounded-lg">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
      </div>

      <!-- Progress -->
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
      <div class="space-y-2">
        <div class="flex justify-between text-xs font-medium text-gray-600 dark:text-gray-400">
          <span>Your Progress</span>
          <span>{{ $progress }}%</span>
        </div>
        <div class="h-1.5 bg-gray-200 dark:bg-gray-800 rounded-full overflow-hidden">
          <div class="h-full bg-teal-500 rounded-full transition-all duration-500" style="width: {{ $progress }}%"></div>
        </div>
      </div>
    </div>

    <!-- Sidebar Content -->
    <nav class="flex-1 overflow-y-auto p-3 space-y-1 custom-scrollbar">
      @foreach ($lessonMap as $index => $map)
      <div 
        x-data="{ open: {{ $map['lessonTitle'] == $currentLesson ? 'true' : 'false' }} }" 
        class="group">
        
        <button
          @click="open = !open"
          class="w-full flex items-center justify-between p-3 rounded-lg text-left transition-colors hover:bg-white dark:hover:bg-gray-800"
          :class="{ 'bg-white dark:bg-gray-800 shadow-sm': open }">
          <div class="flex items-center gap-3">
             <div class="flex items-center justify-center w-6 h-6 rounded-md bg-gray-200 dark:bg-gray-800 text-xs font-bold text-gray-600 dark:text-gray-400">
                {{ $index + 1 }}
             </div>
             <span class="text-sm font-semibold text-gray-800 dark:text-gray-200">
                {{ $map['lessonTitle'] }}
             </span>
          </div>
          <svg
            class="w-4 h-4 text-gray-400 transition-transform duration-200"
            :class="{ 'rotate-180': open }"
            fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
          </svg>
        </button>

        <div x-show="open" x-collapse class="mt-1 space-y-0.5 ml-3 pl-3 border-l border-gray-200 dark:border-gray-800">
          @foreach ($map['topics'] as $topicItem)
          <a
            href="{{ route('courses.lesson', ['course' => $courseSlug, 'lesson' => $map['lessonTitle']]) . '?topic=' . $topicItem['topicId'] }}"
            class="flex items-center gap-3 px-3 py-2 text-sm rounded-lg transition-all duration-200
            {{ $topicItem['topicId'] == ($topic->id ?? null) 
               ? 'text-teal-700 dark:text-teal-400 font-medium bg-teal-50 dark:bg-teal-900/20' 
               : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800/50' }}">
            <span class="w-1.5 h-1.5 rounded-full {{ $topicItem['topicId'] == ($topic->id ?? null) ? 'bg-teal-500' : 'bg-gray-300 dark:bg-gray-600' }}"></span>
            <span class="truncate">{{ $topicItem['topicTitle'] }}</span>
          </a>
          @endforeach
        </div>
      </div>
      @endforeach
    </nav>
  </aside>

  <!-- Main Content Area -->
  <main class="flex-1 w-full min-w-0 bg-white dark:bg-gray-950">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
      
      @if(isset($topic))
      <!-- Topic Header -->
      <header class="mb-8 pb-6 border-b border-gray-100 dark:border-gray-800">
        <div class="flex items-center gap-2 text-sm text-teal-600 dark:text-teal-400 font-medium mb-3">
          <span class="uppercase tracking-wide text-xs font-bold text-gray-400 dark:text-gray-500">Module:</span>
          <span>{{ $currentLesson }}</span>
        </div>
        
        <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 dark:text-white tracking-tight leading-tight">
            {{ $topic->title }}
        </h1>
      </header>

      <!-- Content -->
      <article class="doc-readable">
        {!! $topic->content !!}
      </article>

      <!-- Navigation Footer -->
      @php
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

      <nav class="grid grid-cols-1 sm:grid-cols-2 gap-6 mt-16 pt-8 border-t border-gray-100 dark:border-gray-800">
        <!-- Previous -->
        @if($prevTopic)
        <a href="{{ route('courses.lesson', ['course' => $courseSlug, 'lesson' => $prevTopic['lesson']]) . '?topic=' . $prevTopic['id'] }}" 
           class="group flex flex-col p-5 rounded-2xl border border-gray-200 dark:border-gray-800 hover:border-teal-500 dark:hover:border-teal-500 bg-gray-50 dark:bg-gray-900/50 transition-all hover:shadow-md">
          <span class="text-xs font-bold uppercase tracking-wide text-gray-400 dark:text-gray-500 mb-2 group-hover:text-teal-600 dark:group-hover:text-teal-400 transition-colors">
            &larr; Previous Lesson
          </span>
          <span class="text-base sm:text-lg font-bold text-gray-900 dark:text-white group-hover:text-teal-700 dark:group-hover:text-teal-300">
            {{ $prevTopic['title'] }}
          </span>
        </a>
        @else
        <div></div> 
        @endif

        <!-- Next -->
        @if($nextTopic)
        <a href="{{ route('courses.lesson', ['course' => $courseSlug, 'lesson' => $nextTopic['lesson']]) . '?topic=' . $nextTopic['id'] }}" 
           class="group flex flex-col items-end text-right p-5 rounded-2xl border border-gray-200 dark:border-gray-800 hover:border-teal-500 dark:hover:border-teal-500 bg-gray-50 dark:bg-gray-900/50 transition-all hover:shadow-md">
          <span class="text-xs font-bold uppercase tracking-wide text-gray-400 dark:text-gray-500 mb-2 group-hover:text-teal-600 dark:group-hover:text-teal-400 transition-colors">
            Next Lesson &rarr;
          </span>
          <span class="text-base sm:text-lg font-bold text-gray-900 dark:text-white group-hover:text-teal-700 dark:group-hover:text-teal-300">
            {{ $nextTopic['title'] }}
          </span>
        </a>
        @elseif($currentTopicIndex === count($allTopics) - 1)
        <div class="flex items-center justify-end">
            <a href="{{ route('courses.show', $courseSlug) }}" class="inline-flex items-center px-8 py-4 bg-teal-600 hover:bg-teal-700 text-white font-bold rounded-xl shadow-lg shadow-teal-200/50 dark:shadow-none transition-all hover:scale-105">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Complete Course
            </a>
        </div>
        @endif
      </nav>

      @else
      <!-- Empty State -->
      <div class="flex flex-col items-center justify-center min-h-[60vh] text-center">
        <div class="w-24 h-24 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center mb-6">
            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
        </div>
        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">Ready to start?</h3>
        <p class="text-gray-500 dark:text-gray-400 max-w-md mx-auto">Select a module from the sidebar to begin your learning journey.</p>
        <button @click="sidebarOpen = true" class="mt-8 lg:hidden px-8 py-3 bg-teal-600 text-white rounded-xl font-bold hover:bg-teal-700 transition-colors">Open Course Content</button>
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