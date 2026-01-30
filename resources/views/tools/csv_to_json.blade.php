@extends('layouts.app')

@section('title', 'CSV to JSON Studio | BestUpSkill')
@section('meta_description', 'Professional CSV to JSON converter. Transform, format, and export your data instantly.')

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
                <h1 class="mt-2 text-3xl font-extrabold text-gray-900 dark:text-white sm:text-4xl">CSV Studio</h1>
                <p class="mt-1 text-lg text-gray-500 dark:text-gray-400">Transform CSV data into JSON objects instantly.</p>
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
                <div class="flex items-center space-x-4">
                     <button onclick="convertCsvToJson()" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-teal-600 hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"></path></svg>
                        Convert to JSON
                    </button>
                    
                    <div class="flex items-center space-x-2 border-l border-gray-300 dark:border-gray-600 pl-4">
                        <label class="inline-flex items-center">
                            <input type="checkbox" id="header-row" class="rounded border-gray-300 text-teal-600 shadow-sm focus:border-teal-300 focus:ring focus:ring-teal-200 focus:ring-opacity-50" checked onchange="convertCsvToJson()">
                            <span class="ml-2 text-sm text-gray-600 dark:text-gray-300">Header Row</span>
                        </label>
                    </div>
                </div>
                
                 <div class="flex items-center text-sm text-gray-500 dark:text-gray-400">
                     <span id="record-count" class="font-mono">0 records</span>
                </div>
            </div>

            <!-- Workspace -->
            <div class="flex-1 grid grid-cols-1 lg:grid-cols-2 divide-y lg:divide-y-0 lg:divide-x divide-gray-200 dark:divide-gray-700 min-h-0">
                
                <!-- Input Column -->
                <div class="flex flex-col h-full p-4 bg-white dark:bg-gray-800">
                    <div class="flex justify-between items-center mb-2">
                        <label for="input" class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Input CSV</label>
                         <span id="input-stats" class="text-xs text-gray-400">0 KB</span>
                    </div>
                    <textarea id="input" class="flex-1 w-full p-4 font-mono text-sm bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none resize-none transition-shadow" placeholder="id,name,email
1,John Doe,john@example.com
2,Jane Smith,jane@example.com" spellcheck="false"></textarea>
                     <div id="error-msg-box" class="mt-2 p-3 text-sm text-red-700 bg-red-100 rounded-md hidden border border-red-200"></div>
                </div>

                <!-- Output Column -->
                <div class="flex flex-col h-full p-4 bg-gray-50 dark:bg-gray-900/30">
                    <div class="flex justify-between items-center mb-2">
                        <label for="output" class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">JSON Output</label>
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
                    <textarea id="output" readonly class="flex-1 w-full p-4 font-mono text-sm bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none resize-none" placeholder="JSON result will appear here..."></textarea>
                </div>

            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="{{ asset('js/papaparse.min.js') }}"></script>
<script>
    const inputArea = document.getElementById('input');
    const outputArea = document.getElementById('output');
    const errorBox = document.getElementById('error-msg-box');
    const inputStats = document.getElementById('input-stats');
    const recordCount = document.getElementById('record-count');
    const headerRowCheckbox = document.getElementById('header-row');

    inputArea.addEventListener('input', () => {
        updateStats();
        // Debounce conversion or auto-convert?
        // Let's do auto-convert for smooth UX, PapaParse is fast
        convertCsvToJson();
    });

    function updateStats() {
        const bytes = new Blob([inputArea.value]).size;
        let size = bytes + ' B';
        if (bytes > 1024) size = (bytes / 1024).toFixed(2) + ' KB';
        if (bytes > 1024 * 1024) size = (bytes / (1024 * 1024)).toFixed(2) + ' MB';
        inputStats.textContent = size;
    }

    window.convertCsvToJson = function() {
        const input = inputArea.value.trim();
        if(!input) {
            outputArea.value = '';
            recordCount.textContent = '0 records';
            return;
        }
        
        // Configuration
        const hasHeader = headerRowCheckbox.checked;

        Papa.parse(input, {
            header: hasHeader,
            skipEmptyLines: true,
            complete: function(results) {
                if (results.errors.length > 0) {
                     // Basic error display
                     errorBox.textContent = "Error: " + results.errors[0].message + " (Row " + results.errors[0].row + ")";
                     errorBox.classList.remove('hidden');
                     
                     // Still show partial data if available
                     if(results.data && results.data.length > 0) {
                        outputArea.value = JSON.stringify(results.data, null, 4);
                     }
                } else {
                     errorBox.classList.add('hidden');
                     outputArea.value = JSON.stringify(results.data, null, 4);
                     recordCount.textContent = results.data.length + ' records';
                }
            }
        });
    };

    window.clearAll = function() {
        if(inputArea.value && confirm('Clear editor?')) {
            inputArea.value = '';
            outputArea.value = '';
            recordCount.textContent = '0 records';
            errorBox.classList.add('hidden');
            updateStats();
        } else if (!inputArea.value) {
            outputArea.value = '';
        }
    };

    window.loadSample = function() {
        const sample = `id,name,role,department,joined_date
101,Alice Johnson,Developer,Engineering,2023-01-15
102,Bob Smith,Designer,Creative,2023-02-20
103,Charlie Brown,Manager,Sales,2022-11-05
104,Diana Prince,Analyst,Data,2023-03-10`;
        inputArea.value = sample;
        updateStats();
        headerRowCheckbox.checked = true;
        convertCsvToJson();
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
        
        const blob = new Blob([text], { type: 'application/json' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'data.json';
        a.click();
        window.URL.revokeObjectURL(url);
    }
</script>
@endpush
@endsection