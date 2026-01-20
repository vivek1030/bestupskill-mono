@extends('layouts.app')

@section('title', $pageTitle ?? 'Online Code Playground | BestUpSkill')

@section('meta_description', $pageDescription ?? 'BestUpSkill Code Playground - Practice coding in multiple languages')

@section('content')

<div class="container mx-auto max-w-7xl py-8">
    <!-- Header -->
    <div class="bg-white border border-gray-200 rounded-3xl shadow-lg px-4 sm:px-6 py-4 sm:py-5 mb-6">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <!-- Logo & Title -->
            <div class="flex items-center gap-3">
                <div class="bg-gradient-to-br from-blue-500 to-indigo-600 p-3 rounded-2xl">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-bold text-gray-900">
                        {{ $current_language['name'] }} Playground
                    </h1>
                    <p class="text-gray-600 text-xs sm:text-sm">Write, run and test {{ $current_language['name'] }} code instantly</p>
                </div>
            </div>

            <!-- Controls -->
            <div class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
                <!-- Language Selector -->
                <button id="openLanguageModal" class="bg-white border border-gray-300 hover:border-blue-400 px-4 py-2.5 rounded-2xl text-sm font-semibold transition-all duration-300 hover:shadow-md w-full sm:w-auto flex items-center gap-2.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129" />
                    </svg>
                    <span id="currentLanguageName" class="font-bold"></span>
                </button>

                <!-- Theme Selector -->
                <div class="relative w-full sm:w-auto">
                    <select id="theme" class="appearance-none bg-white border border-gray-300 hover:border-purple-400 px-4 py-2.5 pr-10 rounded-2xl text-sm font-semibold text-gray-700 transition-all duration-300 cursor-pointer w-full focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <option value="textmate">Light Theme</option>
                        <option value="github">GitHub</option>
                        <option value="monokai">Dark</option>
                        <option value="dracula">Dracula</option>
                    </select>
                    <div class="absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Editor & Output Container -->
    <div class="bg-white border border-gray-200 rounded-3xl shadow-lg overflow-hidden">
        <!-- Tab Bar -->
        <div class="bg-gray-50 px-4 py-3 border-b border-gray-200 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-2">
                    <div class="flex gap-2">
                        <div class="w-3 h-3 rounded-full bg-red-400"></div>
                        <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                        <div class="w-3 h-3 rounded-full bg-green-400"></div>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button class="tab-btn active flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200" data-tab="editor">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                        </svg>
                        <span id="fileName" class="font-mono text-xs">code</span>
                    </button>
                    <button class="tab-btn flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200" data-tab="output">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Output
                    </button>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <button id="clearBtn" class="flex items-center gap-2 bg-white hover:bg-red-50 border border-gray-300 hover:border-red-300 text-gray-600 hover:text-red-600 px-3 py-2 rounded-xl text-sm font-semibold transition-all duration-200 shadow-sm hover:shadow-md">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    <span class="hidden sm:inline">Clear</span>
                </button>

                <button id="runBtn" class="bg-green-500 hover:bg-green-600 text-white px-5 py-2 rounded-xl font-bold transition-all duration-300 text-sm shadow hover:shadow-md hover:scale-105 active:scale-95 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd" />
                    </svg>
                    <span>Run Code</span>
                </button>
            </div>
        </div>

        <!-- Content Area -->
        <div class="relative">
            <!-- Editor -->
            <div id="editorTab" class="tab-content">
                <div id="editor" class="h-[500px] sm:h-[550px] lg:h-[600px]"></div>
            </div>

            <!-- Output -->
            <div id="outputTab" class="tab-content hidden">
                <div id="loading" class="hidden p-8 text-center h-[500px] sm:h-[550px] lg:h-[600px] flex items-center justify-center bg-gray-50">
                    <div class="text-center">
                        <div class="inline-block animate-spin rounded-full h-14 w-14 border-4 border-blue-200 border-t-blue-600"></div>
                        <p class="text-gray-700 mt-5 text-sm font-semibold">Running your code...</p>
                    </div>
                </div>
                <pre id="output" class="p-4 text-gray-800 font-mono text-xs sm:text-sm overflow-auto h-[500px] sm:h-[550px] lg:h-[600px] bg-gray-50"></pre>
            </div>
        </div>
    </div>

    <!-- Language Modal -->
    <div id="languageModal" class="hidden fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <!-- Backdrop -->
            <div id="modalBackdrop" class="fixed inset-0 bg-gray-900/80"></div>

            <!-- Modal Content -->
            <div class="relative inline-block align-bottom bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-3xl sm:w-full">
                <!-- Header -->
                <div class="bg-gradient-to-br from-blue-500 to-indigo-600 px-6 py-6">
                    <div class="relative flex items-center justify-between">
                        <div>
                            <h3 class="text-2xl font-bold text-white">Select Language</h3>
                            <p class="text-blue-100 text-sm mt-1">Choose your programming language</p>
                        </div>
                        <button id="closeModal" class="bg-white/20 hover:bg-white/30 text-white rounded-xl p-2 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Search Bar -->
                <div class="p-5 border-b border-gray-200 bg-gray-50">
                    <div class="relative">
                        <input
                            type="text"
                            id="languageSearch"
                            placeholder="Search languages..."
                            class="w-full px-4 py-3.5 pl-12 pr-4 rounded-2xl border border-gray-300 focus:border-blue-400 focus:ring-2 focus:ring-blue-100 outline-none transition-all text-sm bg-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>

                <!-- Language List -->
                <div class="p-6 max-h-96 overflow-y-auto">
                    <div id="noResults" class="hidden text-center py-12">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-300 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="text-gray-600 font-bold text-lg">No languages found</p>
                        <p class="text-gray-400 text-sm mt-2">Try a different search term</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2.5" id="languageGrid"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .tab-btn {
        color: #6b7280;
        background: transparent;
    }

    .tab-btn.active {
        background: white;
        color: #1f2937;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .tab-btn:hover:not(.active) {
        background: rgba(0, 0, 0, 0.05);
        color: #374151;
    }
</style>

<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "WebApplication",
  "name": "Online {{ $current_language['name'] }} Compiler",
  "url": "{{ url()->current() }}",
  "description": "Free online {{ $current_language['name'] }} compiler and playground. Write, run, and test code instantly.",
  "applicationCategory": "DeveloperApplication",
  "operatingSystem": "Any",
  "offers": {
    "@@type": "Offer",
    "price": "0",
    "priceCurrency": "USD"
  },
  "featureList": "Code compilation, Syntax highlighting, Multiple themes, Instant execution"
}
</script>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/ace-builds@1.36.2/src-min-noconflict/ace.js"></script>
<script>
    // Cache DOM elements
    const DOM = {
        editor: null,
        theme: document.getElementById('theme'),
        currentLanguageName: document.getElementById('currentLanguageName'),
        languageModal: document.getElementById('languageModal'),
        languageSearch: document.getElementById('languageSearch'),
        languageGrid: document.getElementById('languageGrid'),
        noResults: document.getElementById('noResults'),
        openLanguageModal: document.getElementById('openLanguageModal'),
        closeModal: document.getElementById('closeModal'),
        modalBackdrop: document.getElementById('modalBackdrop'),
        runBtn: document.getElementById('runBtn'),
        clearBtn: document.getElementById('clearBtn'),
        output: document.getElementById('output'),
        loading: document.getElementById('loading'),
        editorTab: document.getElementById('editorTab'),
        outputTab: document.getElementById('outputTab')
    };

    let currentLanguage = '<?= $current_language['language']; ?>';
    const languageString = '<?= $languages; ?>';
    const languagesList = JSON.parse(languageString);

    // Initialize editor
    DOM.editor = ace.edit("editor");
    DOM.editor.setTheme("ace/theme/textmate");
    DOM.editor.session.setMode("ace/mode/javascript");
    DOM.editor.setOptions({
        fontSize: 14,
        wrap: true,
        showPrintMargin: false,
        showLineNumbers: true,
        showGutter: true,
        useWorker: true // Enable syntax checking worker
    });

    // Set initial value based on language
    DOM.editor.setValue("<?= $current_language['sample_code']; ?>", -1);

    // Initialize language name
    DOM.currentLanguageName.textContent = currentLanguage;

    // Event Listeners
    function initEventListeners() {
        // Tab switching
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const tab = btn.dataset.tab;
                document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                DOM.editorTab.classList.toggle('hidden', tab !== 'editor');
                DOM.outputTab.classList.toggle('hidden', tab !== 'output');
            });
        });

        // Theme change
        DOM.theme.addEventListener('change', (e) => {
            DOM.editor.setTheme('ace/theme/' + e.target.value);
        });

        // Modal controls
        DOM.openLanguageModal.addEventListener('click', openModal);
        DOM.closeModal.addEventListener('click', closeModal);
        DOM.modalBackdrop.addEventListener('click', closeModal);

        // Language search
        DOM.languageSearch.addEventListener('input', debounce((e) => {
            populateLanguages(e.target.value);
        }, 300));

        // Run code
        DOM.runBtn.addEventListener('click', runCode);

        // Clear output
        DOM.clearBtn.addEventListener('click', () => {
            DOM.output.textContent = '';
        });

        // Escape key to close modal
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !DOM.languageModal.classList.contains('hidden')) {
                closeModal();
            }
        });

        // Window resize for editor
        window.addEventListener('resize', debounce(() => {
            DOM.editor.setFontSize(window.innerWidth < 640 ? 12 : 14);
        }, 250));
    }

    // Language functions
    function populateLanguages(filter = '') {
        const filtered = languagesList.filter(lang =>
            lang.name.toLowerCase().includes(filter.toLowerCase())
        );

        if (filtered.length === 0) {
            DOM.languageGrid.innerHTML = '';
            DOM.noResults.classList.remove('hidden');
            return;
        }

        DOM.noResults.classList.add('hidden');
        DOM.languageGrid.innerHTML = filtered.map(lang => `
            <button 
                class="language-card text-left p-3.5 rounded-xl border border-gray-300 hover:border-blue-400 hover:bg-blue-50 transition-all duration-200"
                data-lang="${lang.name}"
            >
                <div class="font-bold text-gray-800 hover:text-blue-600 mb-1">${lang.name}</div>
                <div class="text-xs text-gray-500">${lang.version}</div>
            </button>
        `).join('');

        // Add event listeners to language cards
        document.querySelectorAll('.language-card').forEach(card => {
            card.addEventListener('click', () => {
                const lang = card.dataset.lang;
                currentLanguage = lang;
                DOM.currentLanguageName.textContent = lang;
                // Redirect to language-specific playground
                window.location.href = "<?= url('/'); ?>" + "/playground/" + encodeURIComponent(lang);
            });
        });
    }

    // Modal functions
    function openModal() {
        DOM.languageModal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        setTimeout(() => DOM.languageSearch.focus(), 100);
        populateLanguages(); // Reset to show all languages
    }

    function closeModal() {
        DOM.languageModal.classList.add('hidden');
        document.body.style.overflow = 'auto';
        DOM.languageSearch.value = '';
    }

    // Run code function
    async function runCode() {
        const code = DOM.editor.getValue();

        // Switch to output tab
        document.querySelector('.tab-btn[data-tab="output"]').click();

        DOM.loading.classList.remove('hidden');
        DOM.output.classList.add('hidden');

        try {
            const response = await fetch('/api/code/execute', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '<?= csrf_token() ?>'
                },
                body: JSON.stringify({
                    content: code,
                    version: "<?= $current_language['version']; ?>",
                    language: currentLanguage
                })
            });

            const result = await response.json();
            DOM.output.textContent = result.output || result.error || 'No output';
        } catch (error) {
            DOM.output.textContent = 'Error: Failed to execute code';
            console.error('Execution error:', error);
        } finally {
            DOM.loading.classList.add('hidden');
            DOM.output.classList.remove('hidden');
        }
    }

    // Utility function
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    // Initialize everything when DOM is loaded
    document.addEventListener('DOMContentLoaded', () => {
        initEventListeners();
        populateLanguages(); // Initial population of languages
    });
</script>
@endpush