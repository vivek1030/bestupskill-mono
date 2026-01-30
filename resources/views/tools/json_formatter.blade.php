@extends('layouts.app')

@section('title', 'JSON Formatter & Validator | BestUpSkill')
@section('meta_description', 'Beautify, minify, validate and fix JSON data online. The best free JSON tool for developers.')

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
                <h1 class="mt-2 text-3xl font-extrabold text-gray-900 dark:text-white sm:text-4xl">JSON Studio</h1>
                <p class="mt-1 text-lg text-gray-500 dark:text-gray-400">Validate, Format, and Minify your JSON with ease.</p>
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
                    <button onclick="formatJson()" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md shadow-sm text-white bg-teal-600 hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition-colors">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                        Beautify (4 spaces)
                    </button>
                    <button onclick="formatJson(2)" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md shadow-sm text-teal-700 bg-teal-100 hover:bg-teal-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition-colors">
                        2 spaces
                    </button>
                    <button onclick="minifyJson()" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        Minify
                    </button>
                </div>
                
                <div class="flex items-center text-sm text-gray-500 dark:text-gray-400">
                    <span id="status-indicator" class="flex items-center hidden">
                        <span class="h-2.5 w-2.5 rounded-full bg-green-500 mr-2"></span>
                        Valid JSON
                    </span>
                    <span id="error-indicator" class="flex items-center hidden text-red-500">
                        <span class="h-2.5 w-2.5 rounded-full bg-red-500 mr-2"></span>
                        Invalid JSON
                    </span>
                </div>
            </div>

            <!-- Workspace -->
            <div class="flex-1 grid grid-cols-1 lg:grid-cols-2 divide-y lg:divide-y-0 lg:divide-x divide-gray-200 dark:divide-gray-700 min-h-0">
                
                <!-- Input Column -->
                <div class="flex flex-col h-full p-4 bg-white dark:bg-gray-800">
                    <div class="flex justify-between items-center mb-2">
                        <label for="input" class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Input JSON</label>
                        <span id="input-stats" class="text-xs text-gray-400">0 KB</span>
                    </div>
                    <textarea id="input" class="flex-1 w-full p-4 font-mono text-sm bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none resize-none transition-shadow" placeholder='{"paste": "your json here"}' spellcheck="false"></textarea>
                    <div id="error-msg-box" class="mt-2 p-3 text-sm text-red-700 bg-red-100 rounded-md hidden border border-red-200"></div>
                </div>

                <!-- Output Column -->
                <div class="flex flex-col h-full p-4 bg-gray-50 dark:bg-gray-900/30">
                    <div class="flex justify-between items-center mb-2">
                        <label for="output" class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Result</label>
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
                    <textarea id="output" readonly class="flex-1 w-full p-4 font-mono text-sm bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none resize-none" placeholder="Processed JSON will appear here..."></textarea>
                </div>

            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const inputArea = document.getElementById('input');
    const outputArea = document.getElementById('output');
    const errorBox = document.getElementById('error-msg-box');
    const validIndicator = document.getElementById('status-indicator');
    const invalidIndicator = document.getElementById('error-indicator');
    const inputStats = document.getElementById('input-stats');

    inputArea.addEventListener('input', () => {
        validateJson();
        updateStats();
    });

    function updateStats() {
        const bytes = new Blob([inputArea.value]).size;
        let size = bytes + ' B';
        if (bytes > 1024) size = (bytes / 1024).toFixed(2) + ' KB';
        if (bytes > 1024 * 1024) size = (bytes / (1024 * 1024)).toFixed(2) + ' MB';
        inputStats.textContent = size;
    }

    function validateJson(silent = true) {
        const input = inputArea.value.trim();
        if (!input) {
            resetStatus();
            return null;
        }

        try {
            const json = JSON.parse(input);
            showValid();
            return json;
        } catch (e) {
            showInvalid(e.message, silent);
            return null;
        }
    }

    function showValid() {
        validIndicator.classList.remove('hidden');
        invalidIndicator.classList.add('hidden');
        errorBox.classList.add('hidden');
        inputArea.classList.remove('border-red-500', 'focus:ring-red-500');
        inputArea.classList.add('focus:ring-teal-500');
    }

    function showInvalid(msg, silent) {
        validIndicator.classList.add('hidden');
        invalidIndicator.classList.remove('hidden');
        
        inputArea.classList.remove('focus:ring-teal-500');
        inputArea.classList.add('border-red-500', 'focus:ring-red-500');

        if (!silent) {
            errorBox.textContent = "Syntax Error: " + msg;
            errorBox.classList.remove('hidden');
        } else {
             errorBox.classList.add('hidden');
        }
    }

    function resetStatus() {
        validIndicator.classList.add('hidden');
        invalidIndicator.classList.add('hidden');
        errorBox.classList.add('hidden');
        inputArea.classList.remove('border-red-500', 'focus:ring-red-500');
        inputArea.classList.add('focus:ring-teal-500');
    }

    window.formatJson = function(spaces = 4) {
        const json = validateJson(false); // Validate and show errors if any
        if (json) {
            outputArea.value = JSON.stringify(json, null, spaces);
        } else {
            outputArea.value = "";
        }
    };

    window.minifyJson = function() {
        const json = validateJson(false);
        if (json) {
            outputArea.value = JSON.stringify(json);
        } else {
             outputArea.value = "";
        }
    };

    window.clearAll = function() {
        if(inputArea.value && confirm('Clear editor?')) {
            inputArea.value = '';
            outputArea.value = '';
            resetStatus();
            updateStats();
        } else if (!inputArea.value) {
            outputArea.value = '';
        }
    };

    window.loadSample = function() {
        const sample = {
            "project": "BestUpSkill",
            "active": true,
            "version": 1.0,
            "features": [
                "HTML Tools",
                "JSON Formatter",
                "Markdown Editor"
            ],
            "author": {
                "name": "DevTeam",
                "contact": null
            }
        };
        inputArea.value = JSON.stringify(sample); // Load unformatted
        validateJson();
        updateStats();
        formatJson(); // Auto format on load
    };

    window.copyToClipboard = function(id) {
        const copyText = document.getElementById(id);
        if(!copyText.value) return;
        
        copyText.select();
        navigator.clipboard.writeText(copyText.value).then(() => {
             // Optional visual feedback
        });
    };
    
    window.downloadOutput = function() {
        const text = outputArea.value;
        if(!text) return;
        
        const blob = new Blob([text], { type: 'application/json' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'data.json';
        a.click();
        window.URL.revokeObjectURL(url);
    };
</script>
@endpush
@endsection