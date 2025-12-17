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

<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-12">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">

        <header class="text-center mb-12">
            <div class="inline-flex items-center bg-indigo-600 px-5 py-2 rounded-full mb-6 shadow-lg shadow-indigo-200">
                <span class="relative flex h-3 w-3 mr-3">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-white"></span>
                </span>
                <h1 class="text-sm md:text-base font-bold text-white tracking-wide uppercase">Online Compilers</h1>
            </div>
            <h2 class="text-4xl md:text-5xl font-extrabold text-slate-900 mb-4 tracking-tight">
                Code, Compile & Run <span class="text-indigo-600">Instantly.</span>
            </h2>
            <p class="text-lg text-slate-600 max-w-2xl mx-auto leading-relaxed">
                Choose your favorite programming language and start coding practice in our high-performance cloud environment.
            </p>
        </header>

        <div class="max-w-3xl mx-auto mb-16">
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none">
                    <svg class="h-6 w-6 text-slate-400 group-focus-within:text-indigo-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input
                    type="text"
                    id="searchInput"
                    placeholder="Search by language (e.g. Python, Java, Rust)..."
                    class="block w-full pl-16 pr-6 py-5 bg-white border-none rounded-3xl shadow-xl text-xl placeholder-slate-400 focus:ring-4 focus:ring-indigo-500/20 transition-all duration-300">
                <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                    <span id="resultCount" class="text-xs font-bold text-slate-400 bg-slate-100 px-3 py-1 rounded-full uppercase">84 Languages</span>
                </div>
            </div>

            <div class="mt-8 flex flex-wrap justify-center gap-6">
                <div class="flex items-center text-slate-500 text-sm font-medium">
                    <div class="p-1.5 bg-emerald-100 rounded-md mr-2">
                        <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" />
                        </svg>
                    </div>
                    Cloud Sandbox
                </div>
                <div class="flex items-center text-slate-500 text-sm font-medium">
                    <div class="p-1.5 bg-blue-100 rounded-md mr-2">
                        <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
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
                    class="flex flex-col h-full bg-white rounded-2xl p-5 shadow-sm border border-slate-200/60 hover:border-indigo-500 hover:shadow-2xl hover:shadow-indigo-500/10 transition-all duration-300 transform hover:-translate-y-2">

                    <div class="w-12 h-12 bg-slate-50 rounded-xl flex items-center justify-center mb-4 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300 shadow-inner">
                        <span class="text-xl font-black uppercase text-slate-400 group-hover:text-white">{{ substr($language['name'], 0, 1) }}</span>
                    </div>

                    <div class="flex-1">
                        <h3 class="text-base md:text-lg font-bold text-slate-800 group-hover:text-indigo-600 transition-colors line-clamp-1">
                            {{ $language['name'] }}
                        </h3>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">
                            {{ $language['version'] ?? 'Stable' }}
                        </p>
                    </div>

                    <div class="mt-5 pt-4 border-t border-slate-50 flex items-center justify-between text-indigo-600 font-bold text-xs uppercase tracking-tighter">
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
            <div class="bg-white inline-flex p-8 rounded-full shadow-inner mb-6">
                <svg class="w-16 h-16 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-slate-800">Language not found</h3>
            <p class="text-slate-500 mt-2 max-w-sm mx-auto">We couldn't find a compiler for that query. Try searching for something else!</p>
            <button onclick="clearSearch()" class="mt-6 text-indigo-600 font-bold hover:underline">Clear Search</button>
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