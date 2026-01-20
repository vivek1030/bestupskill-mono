@extends('layouts.app')

@section('title', 'Free Tutorials – Learn JavaScript, Python, Go, and More | BestUpSkill')

@section('meta_description', 'Explore free, project-based coding tutorials in JavaScript, Python, Go, Rust, TypeScript, and more. Learn by building real projects — perfect for beginners and developers.')

@section('content')

<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-teal-600 via-teal-700 to-cyan-700 text-white text-center py-20 md:py-28 overflow-hidden">
  <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmZmZmYiIGZpbGwtb3BhY2l0eT0iMC4xIj48cGF0aCBkPSJNMzYgMzRjMC0yLjIxLTEuNzktNC00LTRzLTQgMS43OS00IDQgMS43OSA0IDQgNCA0LTEuNzkgNC00em0wLTIwYzAtMi4yMS0xLjc5LTQtNC00cy00IDEuNzktNCA0IDEuNzkgNCA0IDQgNC0xLjc5IDQtNHoiLz48L2c+PC9nPjwvc3ZnPg==')] opacity-10"></div>

  <div class="relative max-w-4xl mx-auto px-4">
    <div class="inline-block px-4 py-1.5 mb-4 bg-white/20 backdrop-blur-sm rounded-full border border-white/30">
      <span class="text-sm font-semibold">Free Learning Platform</span>
    </div>

    <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight mb-4 drop-shadow-2xl leading-tight">
      Explore {{ $activeTab }} Courses
    </h1>
    <p class="text-lg md:text-xl font-light text-white/90 max-w-2xl mx-auto">
      Learn, grow, and level up with expert-led online training.
    </p>
  </div>
</section>

<!-- Sticky Filter Navigation -->
<nav class="sticky top-16 bg-white/95 backdrop-blur-xl border-b border-gray-200/60 py-4 z-40 shadow-sm">
  <div class="max-w-7xl mx-auto px-4">
    <div class="flex items-center justify-between mb-4">
      <h2 class="text-sm font-semibold text-gray-700">Filter by Category</h2>
      <span class="text-xs text-gray-500">{{ $courses->count() }} courses</span>
    </div>

    <ul class="flex flex-wrap gap-2">
      <li>
        <a href="{{ route('courses') }}"
          class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl text-sm font-medium border transition-all duration-200
                      {{ ($activeTab ?? '') == 'All'
                        ? 'bg-teal-600 text-white border-teal-600 shadow-lg shadow-teal-200/50'
                        : 'bg-gray-50 text-gray-700 border-gray-200 hover:bg-teal-50 hover:text-teal-700 hover:border-teal-300' }}">
          <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
            <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z" />
          </svg>
          All
        </a>
      </li>

      @foreach ($categories as $cat)
      <li>
        <a href="{{ route('courses') . '?type=' . $cat }}"
          class="inline-block px-5 py-2.5 rounded-xl text-sm font-medium border transition-all duration-200
                      {{ ($activeTab ?? '') == $cat
                        ? 'bg-teal-600 text-white border-teal-600 shadow-lg shadow-teal-200/50'
                        : 'bg-gray-50 text-gray-700 border-gray-200 hover:bg-teal-50 hover:text-teal-700 hover:border-teal-300' }}">
          {{ $cat }}
        </a>
      </li>
      @endforeach
    </ul>
  </div>
</nav>

<!-- Search Section -->
<div class="max-w-4xl mx-auto px-6 py-12">
  <form action="{{ route('courses') }}" method="GET" class="relative">
    <div class="flex flex-col sm:flex-row gap-3">
      <div class="relative flex-grow">
        <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none">
          <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
        </div>
        <input type="text"
          name="search"
          required
          autocomplete="off"
          placeholder="Search for courses..."
          class="w-full pl-12 pr-4 py-3.5 rounded-xl bg-white border border-gray-300 shadow-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 text-sm transition-all duration-200" />
      </div>
      <button type="submit"
        class="px-8 py-3.5 bg-gradient-to-r from-teal-600 to-teal-700 text-white text-sm font-semibold rounded-xl shadow-lg hover:shadow-xl hover:from-teal-700 hover:to-teal-800 transition-all duration-200 whitespace-nowrap">
        Search
      </button>
    </div>
  </form>
</div>

<!-- Courses Grid -->
<section class="max-w-7xl mx-auto px-6 pb-20">
  @if($courses->isNotEmpty())
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach ($courses as $course)
    <article class="group bg-white border border-gray-200 rounded-2xl shadow-sm hover:shadow-xl hover:border-teal-200 hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col">
      <!-- Card Header with Icon -->
      <div class="p-6 pb-4">
        <div class="flex items-start justify-between mb-4">
          <div class="w-12 h-12 bg-teal-100 rounded-xl flex items-center justify-center group-hover:bg-teal-200 transition-colors duration-300">
            <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
          </div>

          <span class="px-3 py-1 bg-teal-100 text-teal-700 text-xs font-semibold rounded-full">
            {{ $course->category }}
          </span>
        </div>

        <h3 class="text-xl font-semibold text-gray-900 mb-2 group-hover:text-teal-700 transition-colors duration-300">
          {{ $course->title }}
        </h3>

        <p class="text-sm text-gray-600 leading-relaxed mb-4">
          {{ Str::limit($course->description, 100) }}
        </p>
      </div>

      <!-- Card Footer -->
      <div class="mt-auto p-6 pt-4 border-t border-gray-100 bg-gray-50/50">
        <div class="flex items-center justify-between mb-4">
          <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-white border border-gray-200 text-gray-700 text-xs font-medium rounded-lg">
              <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M2 5a2 2 0 012-2h8a2 2 0 012 2v10a2 2 0 002 2H4a2 2 0 01-2-2V5zm3 1h6v4H5V6zm6 6H5v2h6v-2z" clip-rule="evenodd" />
                <path d="M15 7h1a2 2 0 012 2v5.5a1.5 1.5 0 01-3 0V7z" />
              </svg>
              {{ ucfirst($course->getDifficultyLevel()) }}
            </span>
          </div>
        </div>

        <a href="{{ route('courses') . '/' . $course->getTitleSlug() }}"
          class="group/link flex items-center justify-between px-4 py-2.5 bg-white hover:bg-teal-50 border border-gray-200 hover:border-teal-300 rounded-xl text-sm font-semibold text-teal-600 transition-all duration-200">
          <span>View Course</span>
          <svg class="w-4 h-4 transition-transform group-hover/link:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
          </svg>
        </a>
      </div>

      <!-- Hover gradient overlay -->
      <div class="absolute inset-0 bg-gradient-to-br from-teal-500/5 to-cyan-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none"></div>
    </article>
    @endforeach
  </div>
  @else
  <div class="text-center py-16">
    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
      <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
      </svg>
    </div>
    <p class="text-gray-500 text-lg font-medium">No courses available</p>
    <p class="text-gray-400 text-sm mt-1">Try adjusting your filters or search terms</p>
  </div>
  @endif
</section>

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
    "item": "{{ url()->current() }}"
  }]
}
</script>
@endpush