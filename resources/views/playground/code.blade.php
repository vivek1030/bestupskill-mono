@extends('layouts.app')

@section('title', 'Tutorial | BestUpSkill')

@section('meta_description', 'BestUpSkill Code Playground - Practice coding in multiple languages')

@section('content')

<div class="container mx-auto max-w-7xl py-8">
    <!-- Modern Header -->
    <div class="backdrop-blur-xl bg-white/80 border border-white/20 rounded-3xl shadow-xl px-4 sm:px-6 py-4 sm:py-5 mb-6">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <!-- Logo & Title -->
            <div class="flex items-center gap-3">
                <div class="relative">
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl blur-lg opacity-60"></div>
                    <div class="relative bg-gradient-to-br from-blue-500 to-indigo-600 p-3 rounded-2xl">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                        </svg>
                    </div>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-bold bg-gradient-to-r from-gray-900 via-gray-800 to-gray-700 bg-clip-text text-transparent">Code Playground</h1>
                    <p class="text-gray-600 text-xs sm:text-sm font-medium">Write, run and test instantly</p>
                </div>
            </div>

            <!-- Modern Controls -->
            <div class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
                <!-- Language Selector -->
                <button id="openLanguageModal" class="group relative overflow-hidden backdrop-blur-lg bg-gradient-to-br from-white/90 to-white/70 border border-gray-200/50 hover:border-blue-300/50 px-4 py-2.5 rounded-2xl text-sm font-semibold transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-105 w-full sm:w-auto flex items-center gap-2.5">
                    <div class="absolute inset-0 bg-gradient-to-r from-blue-500/10 to-indigo-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative flex items-center gap-2.5 text-gray-700 group-hover:text-gray-900">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129" />
                        </svg>
                        <span id="currentLanguageName" class="font-bold"></span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform group-hover:translate-y-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </button>

                <!-- Theme Selector -->
                <div class="relative w-full sm:w-auto">
                    <select id="theme" class="appearance-none relative backdrop-blur-lg bg-gradient-to-br from-white/90 to-white/70 border border-gray-200/50 hover:border-purple-300/50 px-4 py-2.5 pr-10 rounded-2xl text-sm font-semibold text-gray-700 transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-105 cursor-pointer w-full focus:outline-none focus:ring-2 focus:ring-purple-500/50">
                        <option value="textmate">☀️ Light Theme</option>
                        <option value="github">🌙 GitHub</option>
                        <option value="monokai">🌑 Dark</option>
                        <option value="dracula">🧛 Dracula</option>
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
    <div class="backdrop-blur-xl bg-white/90 border border-white/20 rounded-3xl shadow-2xl overflow-hidden">
        <!-- Tab Bar -->
        <div class="bg-gradient-to-r from-gray-50/80 to-gray-100/80 backdrop-blur-lg px-4 py-3 border-b border-gray-200/50 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-2">
                    <div class="flex gap-2">
                        <div class="w-3 h-3 rounded-full bg-gradient-to-br from-red-400 to-red-500 shadow-sm"></div>
                        <div class="w-3 h-3 rounded-full bg-gradient-to-br from-yellow-400 to-yellow-500 shadow-sm"></div>
                        <div class="w-3 h-3 rounded-full bg-gradient-to-br from-green-400 to-green-500 shadow-sm"></div>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button class="tab-btn active flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200" data-tab="editor">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                        </svg>
                        <span id="fileName" class="font-mono text-xs">script.js</span>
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
                <button id="clearBtn" class="group flex items-center gap-2 backdrop-blur-lg bg-gradient-to-br from-white/90 to-white/70 hover:from-red-50 hover:to-red-100/70 border border-gray-200/50 hover:border-red-300/50 text-gray-600 hover:text-red-600 px-3 py-2 rounded-xl text-sm font-semibold transition-all duration-200 shadow-sm hover:shadow-md">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    <span class="hidden sm:inline">Clear</span>
                </button>

                <button id="runBtn" class="group relative overflow-hidden backdrop-blur-lg bg-gradient-to-br from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white px-5 py-2 rounded-xl font-bold transition-all duration-300 text-sm shadow-lg shadow-green-500/30 hover:shadow-xl hover:shadow-green-500/40 hover:scale-105 active:scale-95 flex items-center gap-2">
                    <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="relative h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd" />
                    </svg>
                    <span class="relative">Run Code</span>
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
                <div id="loading" class="hidden p-8 text-center h-[500px] sm:h-[550px] lg:h-[600px] flex items-center justify-center bg-gradient-to-br from-blue-50/50 to-indigo-50/50 backdrop-blur-lg">
                    <div class="text-center">
                        <div class="inline-block animate-spin rounded-full h-14 w-14 border-4 border-blue-200 border-t-blue-600 shadow-lg"></div>
                        <p class="text-gray-700 mt-5 text-sm font-semibold">Running your code...</p>
                        <p class="text-gray-500 mt-1 text-xs">Please wait</p>
                    </div>
                </div>
                <pre id="output" class="p-4 text-gray-800 font-mono text-xs sm:text-sm overflow-auto h-[500px] sm:h-[550px] lg:h-[600px] bg-gray-50/50 backdrop-blur-lg"></pre>
            </div>
        </div>
    </div>

    <!-- Language Modal -->
    <div id="languageModal" class="hidden fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <!-- Backdrop -->
            <div id="modalBackdrop" class="fixed inset-0 transition-opacity bg-gray-900/80 backdrop-blur-md"></div>

            <!-- Modal Content -->
            <div class="relative inline-block align-bottom backdrop-blur-2xl bg-white/95 rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-3xl sm:w-full border border-white/20">
                <!-- Header -->
                <div class="relative overflow-hidden bg-gradient-to-br from-blue-500 via-indigo-600 to-purple-600 px-6 py-6">
                    <div class="absolute inset-0 bg-gradient-to-r from-white/10 to-transparent"></div>
                    <div class="relative flex items-center justify-between">
                        <div>
                            <h3 class="text-2xl font-bold text-white">Select Language</h3>
                            <p class="text-blue-100 text-sm mt-1 font-medium">Choose from languages</p>
                        </div>
                        <button id="closeModal" class="backdrop-blur-lg bg-white/20 hover:bg-white/30 text-white rounded-xl p-2 transition-all duration-200 hover:scale-110 active:scale-95">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Search Bar -->
                <div class="p-5 border-b border-gray-200/50 bg-gradient-to-br from-gray-50/50 to-white/50 backdrop-blur-lg">
                    <div class="relative">
                        <input
                            type="text"
                            id="languageSearch"
                            placeholder="Search languages... (e.g., Python, Java)"
                            class="w-full px-4 py-3.5 pl-12 pr-4 rounded-2xl border-2 border-gray-200/50 focus:border-blue-400 focus:ring-4 focus:ring-blue-100 outline-none transition-all text-sm font-medium backdrop-blur-lg bg-white/90 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>

                <!-- Language List -->
                <div class="p-6 max-h-96 overflow-y-auto bg-gradient-to-br from-white/50 to-gray-50/50 backdrop-blur-lg">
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
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.9) 0%, rgba(249, 250, 251, 0.9) 100%);
        backdrop-filter: blur(10px);
        color: #1f2937;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }

    .tab-btn:hover:not(.active) {
        background: rgba(255, 255, 255, 0.5);
        backdrop-filter: blur(5px);
        color: #374151;
    }
</style>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/ace-builds@1.36.2/src-min-noconflict/ace.js"></script>

<script>
    let currentLanguage = 'javascript';

    const languagesList = [
        {
            id: 'swift',
            name: 'Swift',
            mode: 'swift',
            ext: 'swift',
            version: '5.x'
        },
        {
            id: 'typescript',
            name: 'TypeScript',
            mode: 'typescript',
            ext: 'ts',
            version: '4.x'
        },
    ];

    const editor = ace.edit("editor");
    editor.setTheme("ace/theme/textmate");
    editor.session.setMode("ace/mode/javascript");
    editor.setOptions({
        fontSize: window.innerWidth < 640 ? 14 : 16,
        wrap: true,
        showPrintMargin: false,
        showLineNumbers: true,
        showGutter: true
    });
    editor.setValue("languageSamples.javascript", -1);

    window.addEventListener('resize', () => {
        editor.setFontSize(window.innerWidth < 640 ? 14 : 16);
    });

    // Tab switching
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const tab = btn.dataset.tab;

            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            document.querySelectorAll('.tab-content').forEach(content => content.classList.add('hidden'));
            document.getElementById(tab + 'Tab').classList.remove('hidden');
        });
    });

    // Populate languages
    function populateLanguages(filter = '') {
        const grid = document.getElementById('languageGrid');
        const noResults = document.getElementById('noResults');

        const filtered = languagesList.filter(lang =>
            lang.name.toLowerCase().includes(filter.toLowerCase())
        );

        if (filtered.length === 0) {
            grid.innerHTML = '';
            noResults.classList.remove('hidden');
            return;
        }

        noResults.classList.add('hidden');
        grid.innerHTML = filtered.map(lang => `
            <button 
                data-lang="${lang.id}" 
                data-mode="${lang.mode}"
                data-ext="${lang.ext}"
                class="language-card text-left p-3.5 rounded-xl border-2 border-gray-200/50 hover:border-blue-400 hover:bg-gradient-to-br hover:from-blue-50 hover:to-indigo-50 backdrop-blur-lg bg-white/80 transition-all duration-200 active:scale-95 group shadow-sm hover:shadow-md"
            >
                <div class="font-bold text-gray-800 group-hover:text-blue-600 mb-1 transition-colors">${lang.name}</div>
                <div class="text-xs text-gray-500 font-medium">${lang.version}</div>
            </button>
        `).join('');

        document.querySelectorAll('.language-card').forEach(card => {
            card.addEventListener('click', () => selectLanguage(card));
        });
    }

    function selectLanguage(card) {
        const lang = card.dataset.lang;
        const mode = card.dataset.mode;
        const ext = card.dataset.ext;
        const langName = card.querySelector('.font-bold').textContent;

        currentLanguage = lang;
        document.getElementById('currentLanguageName').textContent = langName;
        document.getElementById('fileName').textContent = `script.${ext}`;

        editor.session.setMode('ace/mode/' + mode);

        closeModal();
    }

    document.getElementById('languageSearch').addEventListener('input', (e) => {
        populateLanguages(e.target.value);
    });

    populateLanguages();

    // Modal
    const modal = document.getElementById('languageModal');
    const searchInput = document.getElementById('languageSearch');

    function openModal() {
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        setTimeout(() => searchInput.focus(), 100);
    }

    function closeModal() {
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
        searchInput.value = '';
        populateLanguages();
    }

    document.getElementById('openLanguageModal').addEventListener('click', openModal);
    document.getElementById('closeModal').addEventListener('click', closeModal);
    document.getElementById('modalBackdrop').addEventListener('click', closeModal);

    document.getElementById('theme').addEventListener('change', (e) => {
        editor.setTheme('ace/theme/' + e.target.value);
    });

    // Run code
    document.getElementById('runBtn').addEventListener('click', async () => {
        const code = editor.getValue();

        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelector('.tab-btn[data-tab="output"]').classList.add('active');
        document.getElementById('editorTab').classList.add('hidden');
        document.getElementById('outputTab').classList.remove('hidden');

        document.getElementById('loading').classList.remove('hidden');
        document.getElementById('output').classList.add('hidden');

        try {
            const response = await fetch('/api/execute-code', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    code,
                    language: currentLanguage
                })
            });

            const result = await response.json();
            document.getElementById('output').textContent = result.output || result.error || 'No output';
        } catch (error) {
            console.log(error)
            document.getElementById('output').textContent = 'Error: ' + error.message;
        } finally {
            document.getElementById('loading').classList.add('hidden');
            document.getElementById('output').classList.remove('hidden');
        }
    });

    document.getElementById('clearBtn').addEventListener('click', () => {
        document.getElementById('output').textContent = '';
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
</script>
@endpush