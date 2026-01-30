@extends('layouts.app')

@section('title', 'CSS Studio - Beautify, Minify, Sass Compiler | BestUpSkill')
@section('meta_description', 'Advanced CSS tools: Beautify and minify CSS, compile Sass/SCSS to CSS online.')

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
                <h1 class="mt-2 text-3xl font-extrabold text-gray-900 dark:text-white sm:text-4xl">CSS Studio</h1>
                <p class="mt-1 text-lg text-gray-500 dark:text-gray-400">Format, Minify, and Compile your stylesheets.</p>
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

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 overflow-hidden min-h-[600px] flex flex-col">
            
            <!-- Toolbar -->
            <div class="bg-gray-50 dark:bg-gray-900/50 border-b border-gray-200 dark:border-gray-700 px-4 sm:px-6 py-3 flex flex-wrap gap-2 items-center justify-between">
                <div class="flex space-x-2">
                    <button onclick="beautifyCss()" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md shadow-sm text-white bg-teal-600 hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition-colors">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                        Beautify
                    </button>
                    <button onclick="minifyCss()" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md shadow-sm text-teal-700 bg-teal-100 hover:bg-teal-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition-colors">
                        Minify
                    </button>
                     <button onclick="compileSass()" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md shadow-sm text-white bg-pink-600 hover:bg-pink-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500 transition-colors">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                        Compile SCSS
                    </button>
                </div>
                
                 <div class="flex items-center text-sm text-gray-500 dark:text-gray-400">
                     <span id="input-stats">0 B</span>
                </div>
            </div>

            <!-- Workspace -->
            <div class="flex-1 grid grid-cols-1 lg:grid-cols-2 divide-y lg:divide-y-0 lg:divide-x divide-gray-200 dark:divide-gray-700 min-h-0">
                
                <!-- Input Column -->
                <div class="flex flex-col h-full p-4 bg-white dark:bg-gray-800">
                    <div class="flex justify-between items-center mb-2">
                        <label for="input" class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Input CSS / SCSS</label>
                    </div>
                    <textarea id="input" class="flex-1 w-full p-4 font-mono text-sm bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none resize-none transition-shadow" placeholder="/* Paste your CSS or SCSS here */
.container {
    color: red;
    .child {
        color: blue;
    }
}" spellcheck="false"></textarea>
                     <div id="error-msg-box" class="mt-2 p-3 text-sm text-red-700 bg-red-100 rounded-md hidden border border-red-200"></div>
                </div>

                <!-- Output Column -->
                <div class="flex flex-col h-full p-4 bg-gray-50 dark:bg-gray-900/30">
                    <div class="flex justify-between items-center mb-2">
                        <label for="output" class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Output CSS</label>
                        <div class="flex space-x-2">
                             <button onclick="copyToClipboard('output')" class="inline-flex items-center px-2 py-1 text-xs font-medium rounded text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-700">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"></path></svg>
                                Copy
                            </button>
                             <button onclick="downloadOutput()" class="inline-flex items-center px-2 py-1 text-xs font-medium rounded text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-700">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                Download
                            </button>
                        </div>
                    </div>
                    <textarea id="output" readonly class="flex-1 w-full p-4 font-mono text-sm bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none resize-none" placeholder="Result will appear here..."></textarea>
                </div>

            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="{{ asset('js/beautify-css.min.js') }}"></script>
<script src="{{ asset('js/sass.sync.min.js') }}"></script>
<script>
    const inputArea = document.getElementById('input');
    const outputArea = document.getElementById('output');
    const errorBox = document.getElementById('error-msg-box');
    const inputStats = document.getElementById('input-stats');

    inputArea.addEventListener('input', () => {
        updateStats();
    });

    function updateStats() {
        const bytes = new Blob([inputArea.value]).size;
        let size = bytes + ' B';
        if (bytes > 1024) size = (bytes / 1024).toFixed(2) + ' KB';
        if (bytes > 1024 * 1024) size = (bytes / (1024 * 1024)).toFixed(2) + ' MB';
        inputStats.textContent = size;
    }

    window.beautifyCss = function() {
        const input = inputArea.value;
        if(!input) return;
        try {
            const output = css_beautify(input, { indent_size: 4 });
            outputArea.value = output;
            errorBox.classList.add('hidden');
        } catch(e) {
            showError(e.message);
        }
    };

    window.minifyCss = function() {
        const input = inputArea.value;
        if(!input) return;
        // Client-side minification
        let output = input
            .replace(/\/\*[\s\S]*?\*\//g, "") // Remove comments
            .replace(/\s+/g, " ")             // Collapse whitespace
            .replace(/\s*([{}:;,])\s*/g, "$1") // Remove space around brackets/colons
            .replace(/;}/g, "}")              // Remove last semicolon
            .trim();
        outputArea.value = output;
        errorBox.classList.add('hidden');
    };

    window.compileSass = function() {
        const input = inputArea.value;
        if(!input) return;
        
        Sass.compile(input, function(result) {
            if (result.status === 0) {
                 outputArea.value = result.text;
                 errorBox.classList.add('hidden');
            } else {
                 showError(result.message + " (Line " + result.line + ")");
            }
        });
    };
    
    function showError(msg) {
        errorBox.textContent = "Error: " + msg;
        errorBox.classList.remove('hidden');
        outputArea.value = "";
    }

    window.clearAll = function() {
        if(inputArea.value && confirm('Clear editor?')) {
            inputArea.value = '';
            outputArea.value = '';
            errorBox.classList.add('hidden');
            updateStats();
        } else if (!inputArea.value) {
            outputArea.value = '';
        }
    };

    window.loadSample = function() {
        const sample = `$primary-color: #0d9488;

body {
  font-family: 'Inter', sans-serif;
  color: #333;
  
  .container {
    max-width: 1200px;
    margin: 0 auto;
    
    h1 {
      color: $primary-color;
      font-size: 2rem;
    }
  }
}`;
        inputArea.value = sample;
        updateStats();
        compileSass(); // Auto compile
    };

    window.copyToClipboard = function(id) {
        const copyText = document.getElementById(id);
        if(!copyText.value) return;
        copyText.select();
        navigator.clipboard.writeText(copyText.value);
    }

    window.downloadOutput = function() {
        const text = outputArea.value;
        if(!text) return;
        
        const blob = new Blob([text], { type: 'text/css' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'style.css';
        a.click();
        window.URL.revokeObjectURL(url);
    }
</script>
@endpush
@endsection