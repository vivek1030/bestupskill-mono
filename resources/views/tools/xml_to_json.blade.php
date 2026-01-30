@extends('layouts.app')

@section('title', 'XML Studio - Converter & Formatter | BestUpSkill')
@section('meta_description', 'Advanced XML tools: Convert XML to JSON, Beautify XML, and Minify XML online.')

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
                <h1 class="mt-2 text-3xl font-extrabold text-gray-900 dark:text-white sm:text-4xl">XML Studio</h1>
                <p class="mt-1 text-lg text-gray-500 dark:text-gray-400">Validate, Format, Minify, and Convert XML.</p>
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
                    <button onclick="formatXml()" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md shadow-sm text-white bg-teal-600 hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition-colors">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                        Beautify XML
                    </button>
                    <button onclick="minifyXml()" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md shadow-sm text-teal-700 bg-teal-100 hover:bg-teal-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition-colors">
                        Minify
                    </button>
                    <button onclick="convertXmlToJson()" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        To JSON
                    </button>
                </div>
                
                 <div class="flex items-center text-sm text-gray-500 dark:text-gray-400">
                    <span id="status-indicator" class="flex items-center hidden">
                        <span class="h-2.5 w-2.5 rounded-full bg-green-500 mr-2"></span>
                        Valid XML
                    </span>
                    <span id="error-indicator" class="flex items-center hidden text-red-500">
                        <span class="h-2.5 w-2.5 rounded-full bg-red-500 mr-2"></span>
                        Invalid XML
                    </span>
                </div>
            </div>

            <!-- Workspace -->
            <div class="flex-1 grid grid-cols-1 lg:grid-cols-2 divide-y lg:divide-y-0 lg:divide-x divide-gray-200 dark:divide-gray-700 min-h-0">
                
                <!-- Input Column -->
                <div class="flex flex-col h-full p-4 bg-white dark:bg-gray-800">
                    <div class="flex justify-between items-center mb-2">
                        <label for="input" class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Input XML</label>
                         <span id="input-stats" class="text-xs text-gray-400">0 KB</span>
                    </div>
                    <textarea id="input" class="flex-1 w-full p-4 font-mono text-sm bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none resize-none transition-shadow" placeholder='<root>
    <child>value</child>
</root>' spellcheck="false"></textarea>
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
                    <textarea id="output" readonly class="flex-1 w-full p-4 font-mono text-sm bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none resize-none" placeholder="Result will appear here..."></textarea>
                </div>

            </div>
        </div>
    </div>
</div>

@push('scripts')
<!-- Using xml-js library -->
<script src="{{ asset('js/xml-js.min.js') }}"></script>
<script>
    const inputArea = document.getElementById('input');
    const outputArea = document.getElementById('output');
    const errorBox = document.getElementById('error-msg-box');
    const validIndicator = document.getElementById('status-indicator');
    const invalidIndicator = document.getElementById('error-indicator');
    const inputStats = document.getElementById('input-stats');
    
    // Using DOMParser for validation
    const parser = new DOMParser();

    inputArea.addEventListener('input', () => {
        updateStats();
        // Validation on every keystroke might be heavy for XML, but basic syntax check is okay
        validateXml(true); 
    });

    function updateStats() {
        const bytes = new Blob([inputArea.value]).size;
        let size = bytes + ' B';
        if (bytes > 1024) size = (bytes / 1024).toFixed(2) + ' KB';
        if (bytes > 1024 * 1024) size = (bytes / (1024 * 1024)).toFixed(2) + ' MB';
        inputStats.textContent = size;
    }

    function validateXml(silent = true) {
        const input = inputArea.value.trim();
        if (!input) {
            resetStatus();
            return false;
        }

        const doc = parser.parseFromString(input, "application/xml");
        const errorNode = doc.querySelector('parsererror');
        
        if (errorNode) {
            showInvalid(errorNode.textContent, silent);
            return false;
        } else {
            showValid();
            return true;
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
            // Clean up error message if possible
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

    // --- Actions ---

    window.convertXmlToJson = function() {
        if(!validateXml(false)) return;
        const input = inputArea.value;
        
        let converter = null;
        if (typeof xml2json === 'function') {
            converter = xml2json;
        } else if (typeof window.xml2json === 'function') {
            converter = window.xml2json;
        } else if (typeof window.xmljs !== 'undefined' && typeof window.xmljs.xml2json === 'function') {
            converter = window.xmljs.xml2json;
        }

        if (!converter) {
            outputArea.value = "Error: XML conversion library not loaded. Please refresh the page.";
            console.error("xml2json not found. Available globals:", Object.keys(window).filter(k => k.toLowerCase().includes('xml')));
            return;
        }

        try {
            const result = converter(input, {compact: true, spaces: 4});
            outputArea.value = result;
        } catch (e) {
            outputArea.value = "Conversion Error: " + e.message;
        }
    };
    
    window.formatXml = function() {
        if(!validateXml(false)) return;
        const xml = inputArea.value;
        
        // Use a more robust formatting logic or the previous regex-based one
        let formatted = '';
        let reg = /(>)(<)(\/?)/g;
        let xmlStr = xml.replace(reg, '$1\r\n$2$3');
        let pad = 0;
        
        xmlStr.split('\r\n').forEach(function(node) {
            let indent = 0;
            if (node.match(/.+<\/\w[^>]*>$/)) {
                indent = 0;
            } else if (node.match(/^<\/\w/)) {
                if (pad != 0) {
                    pad -= 1;
                }
            } else if (node.match(/^<\w[^>]*[^\/]>.*$/)) {
                indent = 1;
            } else {
                indent = 0;
            }
            
            let padding = '';
            for (let i = 0; i < pad; i++) {
                padding += '  ';
            }
            
            formatted += padding + node + '\r\n';
            pad += indent;
        });
        
        outputArea.value = formatted.trim();
    }

    window.minifyXml = function() {
        if(!validateXml(false)) return;
        const xml = inputArea.value;
        // Simple minify regex
        const minified = xml.replace(/>\s+</g, '><').trim();
        outputArea.value = minified;
    }

    // --- Utils ---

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
        const sample = `<?xml version="1.0" encoding="UTF-8"?>
<library>
    <book id="1">
        <title>Clean Code</title>
        <author>Robert C. Martin</author>
        <year>2008</year>
        <price currency="USD">45.00</price>
    </book>
    <book id="2">
        <title>The Pragmatic Programmer</title>
        <author>Andrew Hunt</author>
        <year>1999</year>
        <price currency="USD">39.99</price>
    </book>
</library>`;
        inputArea.value = sample;
        validateXml();
        updateStats();
        formatXml(); // Auto format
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
        
        let ext = 'xml';
        // Try to guess extension based on content (is it JSON?)
        if (text.trim().startsWith('{') || text.trim().startsWith('[')) {
            ext = 'json';
        }

        const blob = new Blob([text], { type: 'text/plain' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'output.' + ext;
        a.click();
        window.URL.revokeObjectURL(url);
    }
</script>
@endpush
@endsection