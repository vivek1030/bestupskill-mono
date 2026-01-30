@extends('layouts.app')

@section('title', 'HTML Tools - Viewer, Formatter, Minifier & Converter | BestUpSkill')
@section('meta_description', 'Advanced HTML tools: Real-time Viewer, Beautifier, Minifier, and HTML to JSX Converter.')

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
                <h1 class="mt-2 text-3xl font-extrabold text-gray-900 dark:text-white sm:text-4xl">HTML Studio</h1>
                <p class="mt-1 text-lg text-gray-500 dark:text-gray-400">Edit, Preview, Format, Minify, and Convert.</p>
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

        <div x-data="{ activeTab: 'viewer' }" class="bg-white dark:bg-gray-800 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 overflow-hidden min-h-[600px] flex flex-col">
            
            <!-- Toolbar / Tabs -->
            <div class="bg-gray-50 dark:bg-gray-900/50 border-b border-gray-200 dark:border-gray-700 px-4 sm:px-6">
                <nav class="-mb-px flex space-x-6 overflow-x-auto" aria-label="Tabs">
                    <button @click="activeTab = 'viewer'" :class="activeTab === 'viewer' ? 'border-teal-500 text-teal-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="group inline-flex items-center py-4 px-1 border-b-2 font-medium text-sm whitespace-nowrap transition-colors">
                        <svg class="w-5 h-5 mr-2" :class="activeTab === 'viewer' ? 'text-teal-500' : 'text-gray-400 group-hover:text-gray-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                        Viewer & Formatter
                    </button>
                    <button @click="activeTab = 'minifier'" :class="activeTab === 'minifier' ? 'border-teal-500 text-teal-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="group inline-flex items-center py-4 px-1 border-b-2 font-medium text-sm whitespace-nowrap transition-colors">
                        <svg class="w-5 h-5 mr-2" :class="activeTab === 'minifier' ? 'text-teal-500' : 'text-gray-400 group-hover:text-gray-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                        Minifier
                    </button>
                    <button @click="activeTab = 'jsx'" :class="activeTab === 'jsx' ? 'border-teal-500 text-teal-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="group inline-flex items-center py-4 px-1 border-b-2 font-medium text-sm whitespace-nowrap transition-colors">
                        <svg class="w-5 h-5 mr-2" :class="activeTab === 'jsx' ? 'text-teal-500' : 'text-gray-400 group-hover:text-gray-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" /></svg>
                        HTML to JSX
                    </button>
                </nav>
            </div>

            <!-- Workspace -->
            <div class="flex-1 grid grid-cols-1 lg:grid-cols-2 divide-y lg:divide-y-0 lg:divide-x divide-gray-200 dark:divide-gray-700 min-h-0">
                
                <!-- Input Column -->
                <div class="flex flex-col h-full p-4 bg-white dark:bg-gray-800">
                    <div class="flex justify-between items-center mb-3">
                        <label class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Source Code</label>
                        <div class="space-x-2">
                             <button onclick="formatHtml()" class="inline-flex items-center px-2 py-1 text-xs font-medium rounded text-gray-700 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600" title="Beautify HTML">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                                Format
                            </button>
                        </div>
                    </div>
                    <textarea id="input" class="flex-1 w-full p-4 font-mono text-sm bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none resize-none transition-shadow" placeholder="Paste your HTML here..."></textarea>
                    <div class="mt-2 text-right text-xs text-gray-400" id="char-count">0 characters</div>
                </div>

                <!-- Output Column -->
                <div class="flex flex-col h-full p-4 bg-gray-50 dark:bg-gray-900/30">
                     <div class="flex justify-between items-center mb-3">
                        <label class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400" x-text="activeTab === 'viewer' ? 'Live Preview' : 'Result'"></label>
                        
                        <!-- Dynamic Actions -->
                        <div class="flex space-x-2">
                            <!-- Run Button for Viewer -->
                            <button x-show="activeTab === 'viewer'" onclick="updatePreview()" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md shadow-sm text-white bg-teal-600 hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                Run
                            </button>

                            <!-- Process Buttons for other tabs -->
                             <button x-show="activeTab === 'minifier'" onclick="minifyHtml()" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md shadow-sm text-white bg-teal-600 hover:bg-teal-700 focus:outline-none">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                                Minify Now
                            </button>
                             <button x-show="activeTab === 'jsx'" onclick="convertHtmlToJsx()" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md shadow-sm text-white bg-purple-600 hover:bg-purple-700 focus:outline-none">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" /></svg>
                                Convert
                            </button>

                             <!-- Copy/Download -->
                            <button x-show="activeTab !== 'viewer'" onclick="copyToClipboard('output-text')" class="inline-flex items-center px-2 py-1 text-xs font-medium rounded text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-700">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"></path></svg>
                                Copy
                            </button>
                             <button x-show="activeTab !== 'viewer'" onclick="downloadOutput()" class="inline-flex items-center px-2 py-1 text-xs font-medium rounded text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-700">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                Download
                            </button>
                        </div>
                    </div>
                    
                    <!-- Preview Frame -->
                    <div x-show="activeTab === 'viewer'" class="flex-1 w-full bg-white rounded-lg border border-gray-200 shadow-inner overflow-hidden relative">
                         <div class="absolute inset-0 bg-pattern opacity-5 pointer-events-none"></div>
                        <iframe id="preview-frame" class="w-full h-full border-0" sandbox="allow-scripts allow-same-origin"></iframe>
                    </div>

                    <!-- Text Output -->
                    <textarea x-show="activeTab !== 'viewer'" id="output-text" readonly class="flex-1 w-full p-4 font-mono text-sm bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent outline-none resize-none" placeholder="Output will appear here..."></textarea>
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
    const previewFrame = document.getElementById('preview-frame');
    const outputText = document.getElementById('output-text');
    const charCount = document.getElementById('char-count');

    // Stats
    inputArea.addEventListener('input', () => {
        charCount.textContent = `${inputArea.value.length} characters`;
    });

    // --- Viewer ---
    window.updatePreview = function() {
        const html = inputArea.value;
        const doc = previewFrame.contentDocument || previewFrame.contentWindow.document;
        doc.open();
        doc.write(html);
        doc.close();
    }

    // --- Formatter ---
    window.formatHtml = function() {
        const input = inputArea.value;
        const options = { indent_size: 2, wrap_line_length: 80 };
        const output = html_beautify(input, options);
        inputArea.value = output; // Update input with formatted code
        // Also update output if we are in another tab? No, usually format applies to source.
        if (Alpine.store('activeTab') === 'viewer') {
            updatePreview();
        }
    };

    // --- Minifier ---
    window.minifyHtml = function() {
        let input = inputArea.value;
        let output = input
            .replace(/\<!--[\s\S]*?--\>/g, "")
            .replace(/\>\s+\</g, "><")
            .replace(/\s{2,}/g, " ")
            .trim();
        outputText.value = output;
    };

    // --- JSX Converter ---
    window.convertHtmlToJsx = function() {
        let input = inputArea.value;
        
        let output = input
            .replace(/class=/g, "className=")
            .replace(/for=/g, "htmlFor=")
            .replace(/<!--/g, "{/*")
            .replace(/-->/g, "*/}")
            .replace(/tabindex=/g, "tabIndex=")
            .replace(/autoplay=/g, "autoPlay=")
            .replace(/autocomplete=/g, "autoComplete=")
            .replace(/fill-rule=/g, "fillRule=")
            .replace(/stroke-width=/g, "strokeWidth=")
            .replace(/stroke-linecap=/g, "strokeLinecap=")
            .replace(/stroke-linejoin=/g, "strokeLinejoin=");

        // Style handling
        output = output.replace(/style="([^"]*)"/g, (match, styleString) => {
            const styles = styleString.split(';')
                .map(s => s.trim())
                .filter(s => s.includes(':'))
                .map(s => {
                    const [key, ...valParts] = s.split(':');
                    const value = valParts.join(':').trim();
                    const k = key.trim();
                    const camelKey = k.replace(/-([a-z])/g, (g) => g[1].toUpperCase());
                    return `${camelKey}: '${value}'`;
                }).join(', ');
            return 'style={{ ' + styles + ' }}';
        });

        // Self-closing tags
        const voidTags = ['area', 'base', 'br', 'col', 'embed', 'hr', 'img', 'input', 'link', 'meta', 'param', 'source', 'track', 'wbr'];
        voidTags.forEach(tag => {
             const regex = new RegExp(`<(${tag})([^>]*)(?<!/)>`, 'gi');
             output = output.replace(regex, '<$1$2 />');
        });

        outputText.value = output;
    };

    // --- Utils ---
    window.clearAll = function() {
        if(confirm('Are you sure you want to clear the editor?')) {
            inputArea.value = '';
            outputText.value = '';
            charCount.textContent = '0 characters';
            updatePreview();
        }
    }

    window.loadSample = function() {
        const sample = `<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sample Page</title>
    <style>
        body { font-family: sans-serif; background: #f0fdf4; color: #333; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 2rem; border-radius: 1rem; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); max-width: 400px; text-align: center; }
        h1 { color: #0d9488; }
        button { background: #0d9488; color: white; border: none; padding: 0.5rem 1rem; border-radius: 0.5rem; cursor: pointer; margin-top: 1rem; }
        button:hover { background: #0f766e; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Hello World!</h1>
        <p>This is a sample HTML document to test the viewer and tools.</p>
        <button onclick="alert('Clicked!')">Click Me</button>
    </div>
</body>
</html>`;
        inputArea.value = sample;
        charCount.textContent = `${sample.length} characters`;
        updatePreview();
    }

    window.copyToClipboard = function(id) {
        const copyText = document.getElementById(id);
        copyText.select();
        navigator.clipboard.writeText(copyText.value).then(() => {
            // Optional: visual feedback
            alert('Copied to clipboard!');
        });
    }

    window.downloadOutput = function() {
        const text = outputText.value;
        if(!text) return;
        
        let filename = 'output.txt';
        // Determine extension based on active tab?
        // But we don't have easy access to Alpine scope here outside of x-data easily without tricks.
        // We can just guess or generic.
        // Let's make it simple:
        filename = 'result.txt'; 
        
        const blob = new Blob([text], { type: 'text/plain' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = filename;
        a.click();
        window.URL.revokeObjectURL(url);
    }
</script>
@endpush
@endsection