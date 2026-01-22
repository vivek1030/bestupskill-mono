@extends('layouts.app')

@section('title', '84+ Online Compilers | BestUpSkill')
@section('meta_description', 'Run code instantly in your browser with our 84+ online compilers. No setup required.')

@section('content')
<style>
    .language-card {
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1),
            box-shadow 0.3s ease,
            border-color 0.3s ease,
            opacity 0.2s ease;
    }

    /* Animation for initial page load */
    @keyframes cardFadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-card {
        animation: cardFadeIn 0.5s ease forwards;
    }

    /* Prevent layout shift during search */
    #languageCards {
        display: grid;
        grid-auto-rows: 1fr;
    }

    .line-clamp-1 {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>

<div class="min-h-screen bg-gray-50 dark:bg-gray-950 py-24">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">

        <header class="text-center mb-16">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 mb-6 bg-teal-50 dark:bg-teal-900/30 border border-teal-200 dark:border-teal-800 rounded-full">
                <span class="relative flex h-2.5 w-2.5">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-teal-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-teal-500"></span>
                </span>
                <span class="text-xs font-bold text-teal-700 dark:text-teal-300 uppercase tracking-wide">Online Compilers</span>
            </div>
            
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-gray-900 dark:text-white mb-6 tracking-tight leading-tight">
                Code, Compile & Run <span class="text-teal-600 dark:text-teal-400">Instantly.</span>
            </h1>
            
            <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto leading-relaxed">
                Choose your favorite programming language and start coding practice in our high-performance cloud environment.
            </p>
        </header>

        <div class="max-w-3xl mx-auto mb-16">
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none">
                    <svg class="h-6 w-6 text-gray-400 dark:text-gray-500 group-focus-within:text-teal-600 dark:group-focus-within:text-teal-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input
                    type="text"
                    id="searchInput"
                    placeholder="Search by language (e.g. Python, Java, Rust)..."
                    class="block w-full pl-16 pr-6 py-5 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-3xl shadow-xl dark:shadow-none text-xl placeholder-gray-400 dark:placeholder-gray-500 text-gray-900 dark:text-white focus:ring-4 focus:ring-teal-500/20 dark:focus:ring-teal-500/10 focus:border-teal-500 dark:focus:border-teal-500 transition-all duration-300">
                <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                    <span id="resultCount" class="text-xs font-bold text-gray-500 dark:text-gray-400 bg-gray-100 dark:bg-gray-800 px-3 py-1 rounded-full uppercase">
                        {{ count($languages) }} Languages
                    </span>
                </div>
            </div>

            <div class="mt-8 flex flex-wrap justify-center gap-6">
                <div class="flex items-center text-gray-500 dark:text-gray-400 text-sm font-medium">
                    <div class="p-1.5 bg-green-100 dark:bg-green-900/30 rounded-md mr-2">
                        <svg class="w-4 h-4 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" />
                        </svg>
                    </div>
                    Cloud Sandbox
                </div>
                <div class="flex items-center text-gray-500 dark:text-gray-400 text-sm font-medium">
                    <div class="p-1.5 bg-blue-100 dark:bg-blue-900/30 rounded-md mr-2">
                        <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M11 3a1 1 0 10-2 0v1a1 1 0 102 0V3zM5.884 6.607a1 1 0 01-.226 1.388L4.83 8.562a1 1 0 11-1.162-1.628l.827-.567a1 1 0 011.388.24zM15.746 8.562l.828.567a1 1 0 01-1.163 1.628l-.827-.567a1 1 0 01.226-1.388 1 1 0 011.136-.24zM4.333 14.416a1 1 0 011.333.333 1 1 0 01-.333 1.333l-.833.5a1 1 0 11-1-1.733l.833-.433zM14.667 14.416l.833.433a1 1 0 11-1 1.733l-.833-.5a1 1 0 01-.333-1.333 1 1 0 011.333-.333zM9 16a1 1 0 102 0v1a1 1 0 10-2 0v-1z" />
                        </svg>
                    </div>
                    Real-time Output
                </div>
            </div>
        </div>

        <div id="languageCards" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-5 md:gap-7">
            @foreach($languages as $index => $language)
            <div class="language-card group animate-card"
                data-name="{{ strtolower($language['name']) }}"
                style="animation-delay: {{ $loop->index * 0.02 }}s">
                <a href="{{ route('page.code', ['slug' => $language['language']]) }}"
                    class="flex flex-col h-full bg-white dark:bg-gray-900 rounded-2xl p-5 shadow-sm border border-gray-200 dark:border-gray-800 hover:border-teal-500 dark:hover:border-teal-500 hover:shadow-xl hover:shadow-teal-500/10 transition-all duration-300 transform hover:-translate-y-1">

                    <div class="w-12 h-12 bg-gray-50 dark:bg-gray-800 rounded-xl flex items-center justify-center mb-4 group-hover:bg-teal-600 group-hover:text-white transition-all duration-300">
                        <span class="text-lg font-bold uppercase text-gray-400 dark:text-gray-500 group-hover:text-white">{{ substr($language['name'], 0, 1) }}</span>
                    </div>

                    <div class="flex-1">
                        <h3 class="text-base font-bold text-gray-900 dark:text-white group-hover:text-teal-600 dark:group-hover:text-teal-400 transition-colors line-clamp-1">
                            {{ $language['name'] }}
                        </h3>
                        <p class="text-[10px] font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest mt-1">
                            {{ $language['version'] ?? 'Stable' }}
                        </p>
                    </div>

                    <div class="mt-5 pt-4 border-t border-gray-100 dark:border-gray-800 flex items-center justify-between text-teal-600 dark:text-teal-400 font-bold text-xs uppercase tracking-tight opacity-0 group-hover:opacity-100 transition-all duration-300">
                        <span>Run Code</span>
                        <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </div>
                </a>
            </div>
            @endforeach
        </div>

        <div id="noResults" class="hidden py-24 text-center">
            <div class="bg-white dark:bg-gray-900 inline-flex p-8 rounded-full shadow-inner mb-6">
                <svg class="w-16 h-16 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 dark:text-white">Language not found</h3>
            <p class="text-gray-500 dark:text-gray-400 mt-2 max-w-sm mx-auto">We couldn't find a compiler for that query. Try searching for something else!</p>
            <button onclick="clearSearch()" class="mt-6 text-teal-600 dark:text-teal-400 font-bold hover:underline">Clear Search</button>
        </div>

    </div>
</div>

@push('scripts')
<script>
    const searchInput = document.getElementById('searchInput');
    const cards = document.querySelectorAll('.language-card');
    const noResults = document.getElementById('noResults');
    const resultCountDisplay = document.getElementById('resultCount');
    const totalCount = cards.length;

    function clearSearch() {
        searchInput.value = '';
        handleSearch('');
        searchInput.focus();
    }

    function handleSearch(query) {
        const lowerQuery = query.toLowerCase().trim();
        let visibleCount = 0;

        cards.forEach(card => {
            const name = card.getAttribute('data-name');
            if (name.includes(lowerQuery)) {
                card.classList.remove('hidden');
                card.style.opacity = "1";
                visibleCount++;
            } else {
                card.classList.add('hidden');
                card.style.opacity = "0";
            }
        });

        // Update UI States
        noResults.classList.toggle('hidden', visibleCount > 0);
        resultCountDisplay.innerText = visibleCount === totalCount ?
            `${totalCount} Languages` :
            `${visibleCount} Found`;
    }

    // Event Listeners
    searchInput.addEventListener('input', (e) => handleSearch(e.target.value));

    searchInput.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') clearSearch();
    });
</script>
@endpush

@endsection