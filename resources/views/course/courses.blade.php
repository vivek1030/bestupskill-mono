@extends('layouts.app')

@section('title', 'Free Tutorials – Learn JavaScript, Python, Go, and More | BestUpSkill')

@section('meta_description', 'Explore free, project-based coding tutorials in JavaScript, Python, Go, Rust, TypeScript, and more. Learn by building real projects — perfect for beginners and developers.')

@section('content')

<section class="relative bg-gradient-to-br from-blue-700 via-blue-600 to-indigo-600 text-white text-center py-24 overflow-hidden">
  <div class="absolute inset-0 bg-[url('/images/pattern.svg')] opacity-10"></div>
  <div class="relative max-w-3xl mx-auto px-4">
    <h1 class="text-5xl font-extrabold tracking-tight mb-4 drop-shadow-lg">
      Explore {{ $activeTab }} Courses
    </h1>
    <p class="text-lg font-light text-blue-100">
      Learn, grow, and level up with expert-led online training.
    </p>
  </div>
</section>

<nav class="sticky top-0 bg-white/90 backdrop-blur border-b border-gray-200 py-4 z-30 shadow-sm">
  <ul class="flex flex-wrap gap-3 justify-center px-4 max-w-7xl mx-auto">

    <li>
      <a href="{{ route('courses') }}"
        class="inline-block px-6 py-2.5 rounded-full text-sm font-medium border transition-all duration-200
                    {{ ($activeTab ?? '') == 'All'
                      ? 'bg-blue-600 text-white border-blue-600 shadow-md shadow-blue-200 hover:bg-blue-700'
                      : 'bg-gray-100 text-gray-700 border-gray-200 hover:bg-blue-50 hover:text-blue-700 hover:border-blue-400' }}">
        All
      </a>
    </li>

    @foreach ($categories as $cat)
    <li>
      <a href="{{ route('courses') . '?type=' . $cat }}"
        class="inline-block px-6 py-2.5 rounded-full text-sm font-medium border transition-all duration-200
                    {{ ($activeTab ?? '') == $cat
                      ? 'bg-blue-600 text-white border-blue-600 shadow-md shadow-blue-200 hover:bg-blue-700'
                      : 'bg-gray-100 text-gray-700 border-gray-200 hover:bg-blue-50 hover:text-blue-700 hover:border-blue-400' }}">
        {{ $cat }}
      </a>
    </li>
    @endforeach
  </ul>
</nav>

<div class="max-w-3xl mx-auto px-6 py-10">
  <form action="{{ route('courses') }}" method="GET" class="flex items-center gap-3">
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

<section class="max-w-6xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 px-6 pb-20">

  @if($courses->isNotEmpty())
  @foreach ($courses as $course)
  <div class="bg-white border border-gray-200 rounded-2xl shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all p-6 flex flex-col">
    <div class="mb-3">
      <h3 class="text-xl font-semibold text-gray-900">{{ $course->title }}</h3>
      <p class="text-sm text-gray-500 mt-1">{{ $course->category }}</p>
    </div>

    <div class="flex flex-wrap gap-2 text-xs font-medium mb-4">
      <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full">{{ $course->category }}</span>
      <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full capitalize">{{ $course->getDifficultyLevel() }}</span>
    </div>

    <p class="text-gray-600 text-sm flex-grow">{{ $course->description }}</p>

    <div class="mt-6">
      <a href="{{ route('courses') . '/' . $course->getTitleSlug() }}" class="text-sm font-semibold text-blue-600 hover:underline">
        View Course →
      </a>
    </div>
  </div>
  @endforeach
  @else
  <p class="text-gray-500 text-center mt-6">No courses available.</p>
  @endif

</section>
@endsection