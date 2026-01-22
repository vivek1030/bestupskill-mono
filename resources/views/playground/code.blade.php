@extends('layouts.app')

@section('title', $pageTitle ?? 'Online Code Playground | BestUpSkill')

@section('meta_description', $pageDescription ?? 'BestUpSkill Code Playground - Practice coding in multiple languages')

@section('content')

<div class="bg-gray-50 dark:bg-gray-950 min-h-[calc(100vh-4rem)] flex flex-col">
    <!-- Toolbar (Sticky on Mobile) -->
    <div class="sticky top-16 z-30 bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800 px-4 py-3 sm:px-6">
        <div class="max-w-7xl mx-auto flex items-center justify-between gap-4">
            
            <!-- Left: Language & Title -->
            <div class="flex items-center gap-3 min-w-0">
                <button id="openLanguageModal" class="flex items-center gap-2 px-3 py-2 bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 rounded-xl transition-colors group">
                    <div class="w-6 h-6 rounded-lg bg-gradient-to-br from-teal-500 to-emerald-600 flex items-center justify-center text-white shadow-sm">
                        <span class="text-xs font-bold uppercase">{{ substr($current_language['name'], 0, 1) }}</span>
                    </div>
                    <span class="font-bold text-sm text-gray-700 dark:text-gray-200 truncate hidden sm:inline">{{ $current_language['name'] }}</span>
                    <svg class="w-4 h-4 text-gray-400 group-hover:text-gray-600 dark:group-hover:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
            </div>

            <!-- Right: Actions -->
            <div class="flex items-center gap-2 sm:gap-3">
                
                <!-- Theme Selector (Desktop only for space, or icon on mobile) -->
                <div class="relative hidden sm:block">
                    <select id="theme" class="appearance-none bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 pl-3 pr-8 py-2 rounded-lg text-xs font-semibold cursor-pointer focus:outline-none focus:ring-2 focus:ring-teal-500 transition-colors">
                        <option value="textmate">Light</option>
                        <option value="monokai">Dark</option>
                        <option value="github">GitHub</option>
                        <option value="dracula">Dracula</option>
                    </select>
                    <svg class="w-3 h-3 text-gray-500 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </div>

                <!-- Run Button -->
                <button id="runBtn" class="flex items-center gap-2 px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-sm font-bold shadow-lg shadow-teal-500/20 transition-all active:scale-95">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"/></svg>
                    <span>Run</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Main Workspace -->
    <div class="flex-1 max-w-7xl mx-auto w-full p-4 sm:px-6 lg:px-8 flex flex-col lg:flex-row gap-4 lg:gap-6 min-h-0">
        
        <!-- Mobile Tabs -->
        <div class="lg:hidden flex bg-gray-200 dark:bg-gray-800 p-1 rounded-xl mb-2">
            <button class="tab-btn active flex-1 py-1.5 text-xs font-bold rounded-lg transition-all" data-target="editor">Code</button>
            <button class="tab-btn flex-1 py-1.5 text-xs font-bold rounded-lg transition-all text-gray-500 dark:text-gray-400" data-target="output">Output</button>
        </div>

        <!-- Editor Pane -->
        <div id="editorPane" class="flex-1 flex flex-col bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-sm overflow-hidden h-[60vh] lg:h-auto">
            <div class="flex items-center justify-between px-4 py-2 bg-gray-50 dark:bg-gray-800/50 border-b border-gray-200 dark:border-gray-800">
                <span class="text-xs font-mono text-gray-500 dark:text-gray-400">main.{{ strtolower(substr($current_language['name'], 0, 3)) }}</span>
                <div class="flex gap-1.5">
                    <div class="w-2.5 h-2.5 rounded-full bg-red-400/80"></div>
                    <div class="w-2.5 h-2.5 rounded-full bg-yellow-400/80"></div>
                    <div class="w-2.5 h-2.5 rounded-full bg-green-400/80"></div>
                </div>
            </div>
            <div id="editor" class="flex-1 w-full text-sm"></div>
        </div>

        <!-- Output Pane (Hidden on mobile initially via class toggling) -->
        <div id="outputPane" class="lg:w-[40%] flex flex-col bg-gray-900 rounded-2xl shadow-sm overflow-hidden border border-gray-800 h-[60vh] lg:h-auto hidden lg:flex">
            <div class="flex items-center justify-between px-4 py-2 bg-gray-800 border-b border-gray-700">
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Terminal</span>
                <button id="clearBtn" class="text-xs text-gray-500 hover:text-white transition-colors px-2 py-1 rounded hover:bg-gray-700">Clear</button>
            </div>
            
            <div class="relative flex-1 bg-[#1e1e1e] p-4 overflow-auto custom-scrollbar">
                <div id="loading" class="hidden absolute inset-0 bg-gray-900/80 z-10 flex items-center justify-center">
                    <div class="flex flex-col items-center">
                        <div class="w-8 h-8 border-2 border-teal-500 border-t-transparent rounded-full animate-spin"></div>
                        <span class="text-teal-500 text-xs mt-2 font-mono">Running...</span>
                    </div>
                </div>
                <pre id="output" class="font-mono text-sm text-gray-300 whitespace-pre-wrap font-ligatures"></pre>
                <div id="placeholder" class="text-gray-600 text-xs font-mono mt-2">
                    > Ready to compile...<br>
                    > Click "Run" to see output
                </div>
            </div>
        </div>

    </div>

    <!-- Language Modal -->
    <div id="languageModal" class="hidden fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
        <div class="flex items-end sm:items-center justify-center min-h-screen px-4 pb-20 text-center sm:p-0">
            <div id="modalBackdrop" class="fixed inset-0 bg-gray-900/80 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>

            <div class="relative inline-block align-bottom bg-white dark:bg-gray-900 rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-200 dark:border-gray-800 w-full">
                <div class="px-4 py-3 border-b border-gray-200 dark:border-gray-800 flex items-center justify-between bg-gray-50 dark:bg-gray-800/50">
                    <h3 class="text-base font-bold text-gray-900 dark:text-white">Select Language</h3>
                    <button id="closeModal" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="p-4">
                    <input type="text" id="languageSearch" placeholder="Search..." class="w-full px-4 py-2 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl focus:ring-2 focus:ring-teal-500 dark:text-white text-sm mb-4">
                    <div id="languageGrid" class="grid grid-cols-2 gap-2 max-h-64 overflow-y-auto pr-1 custom-scrollbar"></div>
                </div>
            </div>
        </div>
    </div>

</div>

<style>
    /* Custom Scrollbar for Terminal */
    .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #4b5563; border-radius: 3px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #6b7280; }

    /* Mobile Tab Styles */
    .tab-btn.active {
        background-color: white;
        color: #0f172a;
        box-shadow: 0 1px 2px rgba(0,0,0,0.1);
    }
    @media (prefers-color-scheme: dark) {
        .tab-btn.active {
            background-color: #1f2937;
            color: white;
        }
    }
</style>

<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "WebApplication",
  "name": "Online {{ $current_language['name'] }} Compiler",
  "url": "{{ url()->current() }}",
  "applicationCategory": "DeveloperApplication",
  "operatingSystem": "Any",
  "offers": { "@@type": "Offer", "price": "0", "priceCurrency": "USD" }
}
</script>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/ace-builds@1.36.2/src-min-noconflict/ace.js"></script>
<script>
    // Config
    const CONFIG = {
        languages: {!! $languages !!},
        currentLang: {!! json_encode($current_language['language']) !!},
        currentVersion: {!! json_encode($current_language['version'] ?? '') !!},
        csrf: '{{ csrf_token() }}',
        baseUrl: '{{ url('/') }}'
    };

    // DOM Elements
    const els = {
        editor: document.getElementById('editor'),
        output: document.getElementById('output'),
        placeholder: document.getElementById('placeholder'),
        loading: document.getElementById('loading'),
        runBtn: document.getElementById('runBtn'),
        clearBtn: document.getElementById('clearBtn'),
        themeSelect: document.getElementById('theme'),
        modal: document.getElementById('languageModal'),
        openModalBtn: document.getElementById('openLanguageModal'),
        closeModalBtn: document.getElementById('closeModal'),
        backdrop: document.getElementById('modalBackdrop'),
        search: document.getElementById('languageSearch'),
        grid: document.getElementById('languageGrid'),
        
        // Mobile Tabs
        tabs: document.querySelectorAll('.tab-btn'),
        editorPane: document.getElementById('editorPane'),
        outputPane: document.getElementById('outputPane')
    };

    // Init Ace Editor
    const editor = ace.edit("editor");
    editor.setTheme("ace/theme/textmate"); // Start light, match OS pref later if needed
    editor.session.setMode("ace/mode/javascript");
    editor.setOptions({
        fontSize: 14,
        fontFamily: "'JetBrains Mono', 'Fira Code', monospace",
        showPrintMargin: false,
        showGutter: true,
        highlightActiveLine: true,
        wrap: true,
        displayIndentGuides: false,
    });
    
    // Set content & mode
    const initialCode = {!! json_encode($current_language['sample_code'] ?? '') !!};
    editor.setValue(initialCode, -1);
    
    const modeMap = {
        'python': 'python', 'javascript': 'javascript', 'java': 'java', 
        'cpp': 'c_cpp', 'c': 'c_cpp', 'go': 'golang', 'php': 'php',
        'rust': 'rust', 'ruby': 'ruby', 'swift': 'swift', 'kotlin': 'swift' // fallback
    };
    const aceMode = modeMap[CONFIG.currentLang.toLowerCase()] || 'text';
    editor.session.setMode(`ace/mode/${aceMode}`);

    // --- Mobile Tabs Logic ---
    function switchTab(target) {
        els.tabs.forEach(t => {
            t.classList.toggle('active', t.dataset.target === target);
            t.classList.toggle('text-gray-500', t.dataset.target !== target);
        });

        if (window.innerWidth < 1024) { // Only on mobile/tablet
            if (target === 'editor') {
                els.editorPane.classList.remove('hidden');
                els.outputPane.classList.add('hidden');
            } else {
                els.editorPane.classList.add('hidden');
                els.outputPane.classList.remove('hidden');
                els.outputPane.classList.add('flex'); // Ensure flex display
            }
        }
    }

    els.tabs.forEach(btn => btn.addEventListener('click', () => switchTab(btn.dataset.target)));

    // Handle resize to reset visibility on desktop
    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024) {
            els.editorPane.classList.remove('hidden');
            els.outputPane.classList.remove('hidden');
            els.outputPane.classList.add('flex');
        } else {
            // Re-apply current tab state
            const activeTab = document.querySelector('.tab-btn.active').dataset.target;
            switchTab(activeTab);
        }
    });

    // --- Execution Logic ---
    els.runBtn.addEventListener('click', async () => {
        const code = editor.getValue();
        if (!code.trim()) return;

        // Auto-switch to output on mobile
        if (window.innerWidth < 1024) switchTab('output');

        els.loading.classList.remove('hidden');
        els.placeholder.classList.add('hidden');
        els.output.textContent = '';

        try {
            const res = await fetch('/api/code/execute', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CONFIG.csrf },
                body: JSON.stringify({
                    language: CONFIG.currentLang,
                    version: CONFIG.currentVersion,
                    content: code
                })
            });

            const data = await res.json();
            els.output.textContent = data.output || data.error || 'No output returned.';
            els.output.className = `font-mono text-sm whitespace-pre-wrap ${data.error ? 'text-red-400' : 'text-green-400'}`;

        } catch (e) {
            els.output.textContent = "Error: Execution failed.";
            els.output.className = "font-mono text-sm text-red-400";
        } finally {
            els.loading.classList.add('hidden');
        }
    });

    // --- UI Helpers ---
    els.themeSelect.addEventListener('change', (e) => editor.setTheme(`ace/theme/${e.target.value}`));
    els.clearBtn.addEventListener('click', () => {
        els.output.textContent = '';
        els.placeholder.classList.remove('hidden');
    });

    // --- Modal Logic ---
    const toggleModal = (show) => {
        els.modal.classList.toggle('hidden', !show);
        if (show) {
            renderLanguages();
            setTimeout(() => els.search.focus(), 100);
        }
    };

    els.openModalBtn.addEventListener('click', () => toggleModal(true));
    els.closeModalBtn.addEventListener('click', () => toggleModal(false));
    els.backdrop.addEventListener('click', () => toggleModal(false));

    els.search.addEventListener('input', (e) => renderLanguages(e.target.value));

    function renderLanguages(query = '') {
        const q = query.toLowerCase();
        const filtered = CONFIG.languages.filter(l => l.name.toLowerCase().includes(q));
        
        els.grid.innerHTML = filtered.length ? filtered.map(lang => `
            <a href="${CONFIG.baseUrl}/playground/${lang.language}" 
               class="flex items-center gap-2 p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors group">
                <div class="w-8 h-8 rounded bg-gray-200 dark:bg-gray-800 flex items-center justify-center text-xs font-bold text-gray-500 uppercase">
                    ${lang.name.substr(0, 1)}
                </div>
                <span class="text-sm font-medium text-gray-700 dark:text-gray-200 group-hover:text-teal-600">${lang.name}</span>
            </a>
        `).join('') : '<p class="col-span-2 text-center text-gray-400 text-sm py-4">No languages found</p>';
    }

</script>
@endpush