@extends('layouts.app')

@section('title', 'About Us | BestUpSkill')
@section('meta_description', 'Learn more about BestUpSkill — our mission to make real-world tech education free and accessible for everyone.')

@section('content')
<section class="py-20 bg-white dark:bg-gray-900">
    <div class="max-w-5xl mx-auto px-6">
        <!-- Hero -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-extrabold text-gray-900 dark:text-white mb-4">
                About <span class="text-teal-600">BestUpSkill</span>
            </h1>
            <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                Empowering learners with free, practical, and project-based tech education designed to help you grow your career.
            </p>
        </div>

        <!-- Mission -->
        <div class="mb-16">
            <h2 class="text-2xl font-semibold text-gray-900 dark:text-gray-100 mb-3">Our Mission</h2>
            <p class="text-gray-600 dark:text-gray-400 leading-relaxed">
                BestUpSkill was built with a single mission — to make real-world tech skills accessible to everyone, regardless of location or financial background.
                Our tutorials focus on practical, project-driven learning that helps you build a portfolio and gain confidence as a developer.
            </p>
        </div>

        <!-- Vision -->
        <div class="mb-16">
            <h2 class="text-2xl font-semibold text-gray-900 dark:text-gray-100 mb-3">Our Vision</h2>
            <p class="text-gray-600 dark:text-gray-400 leading-relaxed">
                We believe learning should be simple, hands-on, and open to all. Our vision is to create a global community of self-taught developers
                who learn by doing — not by memorizing. Every tutorial we create is designed to move you closer to real professional skills.
            </p>
        </div>

        <!-- CTA -->
        <div class="text-center">
            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">
                Ready to start learning?
            </h3>
            <a href="{{ url('/tutorials') }}"
                class="inline-block px-6 py-3 font-semibold text-white bg-teal-600 rounded-lg shadow hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-500 transition">
                Explore Tutorials
            </a>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "AboutPage",
  "name": "About BestUpSkill",
  "description": "Learn more about BestUpSkill — our mission to make real-world tech education free and accessible for everyone.",
  "mainEntity": {
    "@@type": "Organization",
    "name": "BestUpSkill",
    "logo": "{{ asset('img/logo.png') }}",
    "url": "{{ route('home') }}"
  }
}
</script>
@endpush