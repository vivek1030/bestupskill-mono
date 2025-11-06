@extends('layouts.app')

@section('content')

  {{-- HERO SECTION --}}
  <section class="relative bg-gradient-to-br from-blue-700 via-blue-600 to-indigo-600 text-white text-center py-24 overflow-hidden">
    <div class="absolute inset-0 bg-[url('/images/pattern.svg')] opacity-10"></div>
    <div class="relative max-w-3xl mx-auto px-4">
      <h1 class="text-5xl font-extrabold tracking-tight mb-4 drop-shadow-lg">
        Explore <span class="text-blue-200">Web Development</span> Courses
      </h1>
      <p class="text-lg font-light text-blue-100">
        Learn, grow, and level up with expert-led online training.
      </p>
    </div>
  </section>

  {{-- CATEGORY NAV --}}
  <nav class="sticky top-0 bg-white/90 backdrop-blur border-b border-gray-200 py-4 z-30 shadow-sm">
    <ul class="flex flex-wrap gap-3 justify-center px-4 max-w-7xl mx-auto">
      @php
        $categories = [
          ['label' => 'All Courses', 'href' => '/course', 'active' => false],
          ['label' => 'Programming', 'href' => '/course?cat=programming', 'active' => false],
          ['label' => 'Web Development', 'href' => '/course?cat=web-development', 'active' => true],
          ['label' => 'Data Science', 'href' => '/course?cat=data-science', 'active' => false],
          ['label' => 'Database', 'href' => '/course?cat=database', 'active' => false],
        ];
      @endphp

      @foreach ($categories as $cat)
        <li>
          <a href="{{ $cat['href'] }}"
             class="inline-block px-6 py-2.5 rounded-full text-sm font-medium border transition-all duration-200
                    {{ $cat['active']
                      ? 'bg-blue-600 text-white border-blue-600 shadow-md shadow-blue-200 hover:bg-blue-700'
                      : 'bg-gray-100 text-gray-700 border-gray-200 hover:bg-blue-50 hover:text-blue-700 hover:border-blue-400' }}">
            {{ $cat['label'] }}
          </a>
        </li>
      @endforeach
    </ul>
  </nav>

  {{-- SEARCH --}}
  <div class="max-w-3xl mx-auto px-6 py-10">
    <form action="/course" method="GET" class="flex items-center gap-3">
      <div class="relative flex-grow">
        <input type="text"
               name="search"
               required
               autocomplete="off"
               placeholder="🔍 Search for courses..."
               class="w-full px-5 py-3 rounded-2xl bg-white/80 border border-gray-200 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400 text-sm backdrop-blur" />
      </div>
      <button type="submit"
              class="px-6 py-3 bg-blue-600 text-white text-sm rounded-xl shadow hover:bg-blue-700 transition">
        Search
      </button>
    </form>
  </div>

  {{-- COURSES GRID --}}
  <section class="max-w-6xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 px-6 pb-20">

    @php
      $courses = [
        ['title' => 'HTML for Beginners', 'desc' => 'Start your web development journey by learning how to structure content with semantic HTML5 elements.', 'slug' => 'html-for-beginners'],
        ['title' => 'CSS Beginner', 'desc' => 'Learn how to style websites using core CSS concepts like selectors, box model, positioning, and responsive design.', 'slug' => 'css-beginner'],
        ['title' => 'Getting Started with Sass', 'desc' => 'Explore the basics of Sass: variables, nesting, mixins, and partials to write cleaner and more efficient CSS.', 'slug' => 'getting-started-with-sass'],
        ['title' => 'Tailwind CSS Crash Course', 'desc' => 'Learn utility-first CSS with Tailwind. Build responsive and custom designs without writing traditional CSS.', 'slug' => 'tailwind-css-crash-course'],
        ['title' => 'jQuery Basics', 'desc' => 'Discover how to use jQuery to simplify JavaScript code for DOM manipulation, events, animations, and AJAX.', 'slug' => 'jquery-basics'],
      ];
    @endphp

    @foreach ($courses as $course)
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all p-6 flex flex-col">
      <div class="mb-3">
        <h3 class="text-xl font-semibold text-gray-900">{{ $course['title'] }}</h3>
        <p class="text-sm text-gray-500 mt-1">Web Development</p>
      </div>

      <div class="flex flex-wrap gap-2 text-xs font-medium mb-4">
        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full">Web Development</span>
        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full capitalize">Beginner</span>
      </div>

      <p class="text-gray-600 text-sm flex-grow">{{ $course['desc'] }}</p>

      <div class="mt-6">
        <a href="/course/{{ $course['slug'] }}" class="text-sm font-semibold text-blue-600 hover:underline">
          View Course →
        </a>
      </div>
    </div>
    @endforeach

  </section>
@endsection
