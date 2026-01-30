@extends('layouts.app')

@section('title', 'Developer Tools | BestUpSkill')
@section('meta_description', 'Free online developer tools to help with your daily development tasks.')

@section('content')
<div class="bg-gray-50 dark:bg-gray-900 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center mb-16">
            <h1 class="text-4xl font-extrabold text-gray-900 dark:text-white sm:text-5xl sm:tracking-tight lg:text-6xl">
                Developer <span class="text-teal-600">Tools</span>
            </h1>
            <p class="mt-5 max-w-xl mx-auto text-xl text-gray-500 dark:text-gray-400">
                Simple, fast, and free utilities to help with your daily development tasks.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
            
            <!-- HTML Tools -->
            <a href="{{ route('tools.html-tools') }}" class="group relative bg-white dark:bg-gray-800 p-6 focus-within:ring-2 focus-within:ring-inset focus-within:ring-teal-500 rounded-2xl shadow-sm hover:shadow-lg transition-all duration-200 border border-gray-100 dark:border-gray-700">
                <div>
                    <span class="rounded-lg inline-flex p-3 bg-teal-50 dark:bg-teal-900/50 text-teal-600 dark:text-teal-400 ring-4 ring-white dark:ring-gray-800">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                        </svg>
                    </span>
                </div>
                <div class="mt-8">
                    <h3 class="text-lg font-medium">
                        <span class="absolute inset-0" aria-hidden="true"></span>
                        HTML Tools
                    </h3>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                        All-in-one: Viewer, Minifier, and HTML to JSX Converter.
                    </p>
                </div>
            </a>

            <!-- Markdown to HTML -->
            <a href="{{ route('tools.markdown-to-html') }}" class="group relative bg-white dark:bg-gray-800 p-6 focus-within:ring-2 focus-within:ring-inset focus-within:ring-teal-500 rounded-2xl shadow-sm hover:shadow-lg transition-all duration-200 border border-gray-100 dark:border-gray-700">
                <div>
                    <span class="rounded-lg inline-flex p-3 bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-400 ring-4 ring-white dark:ring-gray-800">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                        </svg>
                    </span>
                </div>
                <div class="mt-8">
                    <h3 class="text-lg font-medium">
                        <span class="absolute inset-0" aria-hidden="true"></span>
                        Markdown Converter
                    </h3>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                        Convert Markdown to HTML and vice versa.
                    </p>
                </div>
            </a>

            <!-- JSON Formatter -->
            <a href="{{ route('tools.json-formatter') }}" class="group relative bg-white dark:bg-gray-800 p-6 focus-within:ring-2 focus-within:ring-inset focus-within:ring-teal-500 rounded-2xl shadow-sm hover:shadow-lg transition-all duration-200 border border-gray-100 dark:border-gray-700">
                <div>
                    <span class="rounded-lg inline-flex p-3 bg-yellow-50 dark:bg-yellow-900/50 text-yellow-600 dark:text-yellow-400 ring-4 ring-white dark:ring-gray-800">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                        </svg>
                    </span>
                </div>
                <div class="mt-8">
                    <h3 class="text-lg font-medium">
                        <span class="absolute inset-0" aria-hidden="true"></span>
                        JSON Formatter
                    </h3>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                        Beautify, minify, and validate JSON data.
                    </p>
                </div>
            </a>

            <!-- XML to JSON -->
            <a href="{{ route('tools.xml-to-json') }}" class="group relative bg-white dark:bg-gray-800 p-6 focus-within:ring-2 focus-within:ring-inset focus-within:ring-teal-500 rounded-2xl shadow-sm hover:shadow-lg transition-all duration-200 border border-gray-100 dark:border-gray-700">
                <div>
                    <span class="rounded-lg inline-flex p-3 bg-orange-50 dark:bg-orange-900/50 text-orange-600 dark:text-orange-400 ring-4 ring-white dark:ring-gray-800">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </span>
                </div>
                <div class="mt-8">
                    <h3 class="text-lg font-medium">
                        <span class="absolute inset-0" aria-hidden="true"></span>
                        XML Tools
                    </h3>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                        Convert XML to JSON and beautify XML.
                    </p>
                </div>
            </a>
            
             <!-- CSV to JSON -->
            <a href="{{ route('tools.csv-to-json') }}" class="group relative bg-white dark:bg-gray-800 p-6 focus-within:ring-2 focus-within:ring-inset focus-within:ring-teal-500 rounded-2xl shadow-sm hover:shadow-lg transition-all duration-200 border border-gray-100 dark:border-gray-700">
                <div>
                    <span class="rounded-lg inline-flex p-3 bg-green-50 dark:bg-green-900/50 text-green-600 dark:text-green-400 ring-4 ring-white dark:ring-gray-800">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                        </svg>
                    </span>
                </div>
                <div class="mt-8">
                    <h3 class="text-lg font-medium">
                        <span class="absolute inset-0" aria-hidden="true"></span>
                        CSV Converter
                    </h3>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                        Convert CSV to JSON and other formats.
                    </p>
                </div>
            </a>

             <!-- CSS Tools -->
            <a href="{{ route('tools.css-tools') }}" class="group relative bg-white dark:bg-gray-800 p-6 focus-within:ring-2 focus-within:ring-inset focus-within:ring-teal-500 rounded-2xl shadow-sm hover:shadow-lg transition-all duration-200 border border-gray-100 dark:border-gray-700">
                <div>
                    <span class="rounded-lg inline-flex p-3 bg-pink-50 dark:bg-pink-900/50 text-pink-600 dark:text-pink-400 ring-4 ring-white dark:ring-gray-800">
                         <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                        </svg>
                    </span>
                </div>
                <div class="mt-8">
                    <h3 class="text-lg font-medium">
                        <span class="absolute inset-0" aria-hidden="true"></span>
                        CSS Tools
                    </h3>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                        Beautify CSS, Minify CSS, and Sass conversion.
                    </p>
                </div>
            </a>

        </div>
    </div>
</div>
@endsection
