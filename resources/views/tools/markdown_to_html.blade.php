@extends('layouts.app')

@section('title', 'Markdown Editor & Converter | BestUpSkill')
@section('meta_description', 'Advanced Markdown tool: Real-time Preview, Edit, and Convert between Markdown and HTML.')

@section('content')
<div class="bg-gray-50 dark:bg-gray-900 min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <a href="{{ route('tools.index') }}" class="text-teal-600 hover:text-teal-700 font-medium inline-flex items-center transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Back to Tools
                </a>
                <h1 class="mt-2 text-3xl font-extrabold text-gray-900 dark:text-white sm:text-4xl">Markdown Studio</h1>
                <p class="mt-1 text-lg text-gray-500 dark:text-gray-400">Write, Preview, and Convert Markdown with ease.</p>
            </div>
            <!-- Global Actions -->
            <div class="mt-4 sm:mt-0 flex space-x-3">
                 <button onclick="clearAll()" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none dark:bg-gray-800 dark:text-gray-200 dark:border-gray-600 dark:hover:bg-gray-700">
                    <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    Clear
                </button>
                <button onclick="loadSample()" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none dark:bg-gray-800 dark:text-gray-200 dark:border-gray-600 dark:hover:bg-gray-700">
                    <svg class="w-4 h-4 mr-2 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                    Load Sample
                </button>
            </div>
        </div>

        <div x-data="{ mode: 'md2html', activeTab: 'preview' }" class="bg-white dark:bg-gray-800 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 overflow-hidden min-h-[600px] flex flex-col">
            
            <!-- Toolbar / Tabs -->
            <div class="bg-gray-50 dark:bg-gray-900/50 border-b border-gray-200 dark:border-gray-700 px-4 sm:px-6 flex flex-col sm:flex-row justify-between items-center space-y-2 sm:space-y-0">
                <!-- Mode Switcher -->
                <nav class="-mb-px flex space-x-6 overflow-x-auto" aria-label="Tabs">
                    <button @click="mode = 'md2html'; activeTab = 'preview'; updateConversion()" :class="mode === 'md2html' ? 'border-teal-500 text-teal-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="group inline-flex items-center py-4 px-1 border-b-2 font-medium text-sm whitespace-nowrap transition-colors">
                        <svg class="w-5 h-5 mr-2" :class="mode === 'md2html' ? 'text-teal-500' : 'text-gray-400 group-hover:text-gray-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" /></svg>
                        Markdown Editor
                    </button>
                    <button @click="mode = 'html2md'; activeTab = 'markdown'; updateConversion()" :class="mode === 'html2md' ? 'border-teal-500 text-teal-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="group inline-flex items-center py-4 px-1 border-b-2 font-medium text-sm whitespace-nowrap transition-colors">
                        <svg class="w-5 h-5 mr-2" :class="mode === 'html2md' ? 'text-teal-500' : 'text-gray-400 group-hover:text-gray-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" /></svg>
                        HTML to Markdown
                    </button>
                </nav>

                <!-- Markdown Toolbar (Visible only in Editor Mode) -->
                <div x-show="mode === 'md2html'" class="flex space-x-1 bg-white dark:bg-gray-800 rounded-md border border-gray-200 dark:border-gray-600 p-1">
                    <button onclick="insertMarkdown('**', '**')" class="p-1.5 text-gray-500 hover:text-teal-600 hover:bg-gray-100 dark:hover:bg-gray-700 rounded" title="Bold"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 12h8a4 4 0 100-8H6v8zm0 0h8a4 4 0 110 8H6v-8z" /></svg></button>
                    <button onclick="insertMarkdown('*', '*')" class="p-1.5 text-gray-500 hover:text-teal-600 hover:bg-gray-100 dark:hover:bg-gray-700 rounded" title="Italic"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" /></svg></button>
                    <div class="w-px h-6 bg-gray-200 dark:bg-gray-600 mx-1"></div>
                    <button onclick="insertMarkdown('# ', '')" class="p-1.5 text-gray-500 hover:text-teal-600 hover:bg-gray-100 dark:hover:bg-gray-700 rounded" title="Heading 1"><span class="font-bold text-xs">H1</span></button>
                    <button onclick="insertMarkdown('## ', '')" class="p-1.5 text-gray-500 hover:text-teal-600 hover:bg-gray-100 dark:hover:bg-gray-700 rounded" title="Heading 2"><span class="font-bold text-xs">H2</span></button>
                    <button onclick="insertMarkdown('### ', '')" class="p-1.5 text-gray-500 hover:text-teal-600 hover:bg-gray-100 dark:hover:bg-gray-700 rounded" title="Heading 3"><span class="font-bold text-xs">H3</span></button>
                    <div class="w-px h-6 bg-gray-200 dark:bg-gray-600 mx-1"></div>
                    <button onclick="insertMarkdown('> ', '')" class="p-1.5 text-gray-500 hover:text-teal-600 hover:bg-gray-100 dark:hover:bg-gray-700 rounded" title="Quote"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" /></svg></button>
                    <button onclick="insertMarkdown('```\n', '\n```')" class="p-1.5 text-gray-500 hover:text-teal-600 hover:bg-gray-100 dark:hover:bg-gray-700 rounded" title="Code Block"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" /></svg></button>
                    <div class="w-px h-6 bg-gray-200 dark:bg-gray-600 mx-1"></div>
                    <button onclick="insertMarkdown('[', '](url)')" class="p-1.5 text-gray-500 hover:text-teal-600 hover:bg-gray-100 dark:hover:bg-gray-700 rounded" title="Link"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" /></svg></button>
                    <button onclick="insertMarkdown('![alt text](', ')')" class="p-1.5 text-gray-500 hover:text-teal-600 hover:bg-gray-100 dark:hover:bg-gray-700 rounded" title="Image"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg></button>
                </div>
            </div>

            <!-- Workspace -->
            <div class="flex-1 grid grid-cols-1 lg:grid-cols-2 divide-y lg:divide-y-0 lg:divide-x divide-gray-200 dark:divide-gray-700 min-h-0">
                
                <!-- Input Column -->
                <div class="flex flex-col h-full p-4 bg-white dark:bg-gray-800">
                    <div class="flex justify-between items-center mb-3">
                        <label class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400" x-text="mode === 'md2html' ? 'Markdown Input' : 'HTML Input'"></label>
                        <div x-show="mode === 'html2md'" class="space-x-2">
                             <button onclick="formatHtmlInput()" class="inline-flex items-center px-2 py-1 text-xs font-medium rounded text-gray-700 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600">
                                Format HTML
                            </button>
                        </div>
                    </div>
                    <textarea id="input" class="flex-1 w-full p-4 font-mono text-sm bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none resize-none transition-shadow" placeholder="Type here..."></textarea>
                    <div class="mt-2 text-right text-xs text-gray-400" id="stats">0 words, 0 characters</div>
                </div>

                <!-- Output Column -->
                <div class="flex flex-col h-full p-4 bg-gray-50 dark:bg-gray-900/30">
                     <div class="flex justify-between items-center mb-3">
                         <!-- Output Tabs (Only for MD to HTML mode) -->
                        <div x-show="mode === 'md2html'" class="flex space-x-2">
                            <button @click="activeTab = 'preview'" :class="activeTab === 'preview' ? 'bg-gray-200 text-gray-800 dark:bg-gray-700 dark:text-white' : 'text-gray-500 hover:text-gray-700 dark:text-gray-400'" class="px-2 py-1 text-xs font-medium rounded transition-colors">Preview</button>
                            <button @click="activeTab = 'html_source'" :class="activeTab === 'html_source' ? 'bg-gray-200 text-gray-800 dark:bg-gray-700 dark:text-white' : 'text-gray-500 hover:text-gray-700 dark:text-gray-400'" class="px-2 py-1 text-xs font-medium rounded transition-colors">HTML Source</button>
                        </div>
                        <label x-show="mode === 'html2md'" class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Markdown Result</label>
                        
                        <!-- Actions -->
                        <div class="flex space-x-2">
                             <button onclick="copyOutput()" class="inline-flex items-center px-2 py-1 text-xs font-medium rounded text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-700">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"></path></svg>
                                Copy
                            </button>
                             <button onclick="downloadOutput()" class="inline-flex items-center px-2 py-1 text-xs font-medium rounded text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-700">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                Download
                            </button>
                        </div>
                    </div>
                    
                    <!-- Markdown Preview (HTML Rendered) -->
                    <div x-show="mode === 'md2html' && activeTab === 'preview'" class="flex-1 w-full bg-white rounded-lg border border-gray-200 shadow-inner overflow-hidden prose dark:prose-invert max-w-none p-6 overflow-y-auto" id="preview-div">
                        <!-- Content injected via JS -->
                    </div>

                    <!-- HTML Source / Markdown Result Textarea -->
                    <textarea x-show="(mode === 'md2html' && activeTab === 'html_source') || mode === 'html2md'" id="output-text" readonly class="flex-1 w-full p-4 font-mono text-sm bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none resize-none" placeholder="Output..."></textarea>
                </div>

            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="{{ asset('js/marked.min.js') }}"></script>
<script src="{{ asset('js/turndown.js') }}"></script>
<script src="{{ asset('js/beautify-html.min.js') }}"></script>
<script>
    const inputArea = document.getElementById('input');
    const outputText = document.getElementById('output-text');
    const previewDiv = document.getElementById('preview-div');
    const statsDiv = document.getElementById('stats');
    const turndownService = new TurndownService({ headingStyle: 'atx', codeBlockStyle: 'fenced' });

    // --- Core Logic ---
    function updateStats() {
        const text = inputArea.value;
        const charCount = text.length;
        const wordCount = text.trim() === '' ? 0 : text.trim().split(/\s+/).length;
        statsDiv.textContent = `${wordCount} words, ${charCount} characters`;
    }

    window.updateConversion = function() {
        const mode = Alpine.store('mode') || 'md2html'; // Fallback if store not ready, though x-data covers it usually
        // Actually, we can check a global var or just infer from DOM state managed by Alpine
        // Best way: check the active class or let the function be driven by input event.
        // We will assume 'md2html' is default.
        
        // Since we are inside x-data, accessing state outside is tricky without passing it.
        // Let's rely on checking the mode from the bound DOM element or variable if accessible.
        // However, Alpine scope is local. 
        // Simple fix: Store mode in a global var updated by Alpine watchers? 
        // Or simpler: Check which button is active? No. 
        // Let's just use a dedicated function that Alpine calls with the current mode.
        
        // But for simplicity in this script block without complex Alpine setup:
        // We will detect mode based on what's visible or a data attribute.
        // Actually, we can just run both conversions based on context or have Alpine pass it.
        // Let's make updateConversion accept the mode.
    }

    // Since we used x-data="{ mode: ... }", we can't easily access 'mode' in global JS scope 
    // without `Alpine.store`.
    // Let's bind the input event to a generic handler that checks the current state via a hidden input or data attr
    // OR just use Alpine $watch in the HTML.
    
    // Better approach: Let's make the JS robust to handle both. 
    
    inputArea.addEventListener('input', () => {
        updateStats();
        runConversion();
    });

    function runConversion() {
        // We need to know the mode. 
        // We can inspect the "Markdown Editor" button's class? No that's brittle.
        // Let's put the mode on a data attribute of the container.
        // Or just `Alpine.evaluate(document.querySelector('[x-data]'), 'mode')`?
        
        // Easiest: The textarea placeholder changes.
        // If placeholder is "Type here..." (generic) -> wait.
        // Let's actually look at the label text which is bound to mode.
        const labelText = document.querySelector('label[x-text]').textContent; // "Markdown Input" or "HTML Input"
        
        const text = inputArea.value;

        if (labelText.includes('Markdown')) {
            // Mode: MD -> HTML
            const html = marked.parse(text);
            previewDiv.innerHTML = html;
            outputText.value = html_beautify(html, { indent_size: 2, wrap_line_length: 80 });
        } else {
            // Mode: HTML -> MD
            const md = turndownService.turndown(text);
            outputText.value = md;
        }
    }

    // Call runConversion whenever mode changes (Alpine @click handles this via updateConversion wrapper?)
    // Let's expose a global function for Alpine to call.
    window.updateConversion = function() {
        // Small delay to let Alpine update DOM/Text
        setTimeout(runConversion, 50);
    };

    // --- Toolbar ---
    window.insertMarkdown = function(before, after) {
        const start = inputArea.selectionStart;
        const end = inputArea.selectionEnd;
        const text = inputArea.value;
        const selected = text.substring(start, end);
        
        const replacement = before + selected + after;
        inputArea.value = text.substring(0, start) + replacement + text.substring(end);
        
        inputArea.focus();
        inputArea.selectionStart = start + before.length;
        inputArea.selectionEnd = start + before.length + selected.length;
        
        runConversion();
        updateStats();
    };

    // --- Utils ---
    window.formatHtmlInput = function() {
        const text = inputArea.value;
        inputArea.value = html_beautify(text, { indent_size: 2 });
        runConversion();
    };

    window.clearAll = function() {
        if(confirm('Clear editor?')) {
            inputArea.value = '';
            runConversion();
            updateStats();
        }
    };

    window.loadSample = function() {
        const sample = `# Markdown Sample

Welcome to **Markdown Studio**!

## Features
- Real-time preview
- *Easy* conversion
- Code blocks support:

    
    console.log('Hello World');
    

> "Simplicity is the ultimate sophistication."

| Feature | Status |
| :--- | :--- |
| Preview | ✅ |
| Export | ✅ |

[Learn more about Markdown](https://www.markdownguide.org)
`;
        inputArea.value = sample;
        runConversion();
        updateStats();
    };

    window.copyOutput = function() {
        // Determine what to copy: Source Textarea or Preview text? 
        // Generally copy the Source code result.
        // If in MD->HTML Preview tab, maybe copy HTML? 
        // Let's copy the content of outputText (which is always populated)
        // Note: in Preview mode, outputText holds the HTML source too.
        
        outputText.select();
        navigator.clipboard.writeText(outputText.value).then(() => {
            // alert('Copied!');
        });
    };

    window.downloadOutput = function() {
        const text = outputText.value;
        if(!text) return;
        
        // Determine extension
        const labelText = document.querySelector('label[x-text]').textContent;
        const ext = labelText.includes('Markdown') ? '.html' : '.md';
        
        const blob = new Blob([text], { type: 'text/plain' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'document' + ext;
        a.click();
        window.URL.revokeObjectURL(url);
    };

    // Init
    // runConversion(); // Don't run initially if empty, but maybe good to clear preview
</script>
@endpush
@endsection