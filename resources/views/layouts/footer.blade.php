<footer class="bg-white/80 dark:bg-gray-900/80 backdrop-blur border-t border-gray-200/60 dark:border-gray-800/60">
    <div class="max-w-6xl mx-auto px-6 py-10 grid grid-cols-1 md:grid-cols-3 gap-8 items-center text-center md:text-left">

        <!-- Brand + Copyright -->
        <div>
            <a href="/" class="inline-flex items-center justify-center md:justify-start gap-2 group">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-teal-600 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6l4 2" />
                </svg>
                <span class="text-lg font-semibold text-gray-800 dark:text-gray-200">BestUpSkill</span>
            </a>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                Learn real-world tech skills. Free to learn.
            </p>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-500">
                © {{ date('Y') }} BestUpSkill. All rights reserved.
            </p>
        </div>

        <!-- Navigation Links -->
        <div class="flex flex-col md:items-center gap-2">
            <a href="{{ route('page.about') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-teal-600 dark:hover:text-teal-400 transition">About</a>
            <a href="{{ route('page.terms') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-teal-600 dark:hover:text-teal-400 transition">Terms</a>
            <a href="{{ route('page.privacy') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-teal-600 dark:hover:text-teal-400 transition">Privacy</a>
        </div>

        <!-- Social Icons -->
        <div class="flex justify-center md:justify-end gap-5">
            <a href="#" aria-label="Twitter" class="text-gray-500 hover:text-teal-600 dark:hover:text-teal-400 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M8.29 20.25c7.55 0 11.68-6.26 11.68-11.68v-.53A8.36 8.36 0 0022 5.92a8.19 8.19 0 01-2.36.65 4.1 4.1 0 001.8-2.26 8.21 8.21 0 01-2.6 1A4.1 4.1 0 0016 4a4.11 4.11 0 00-4.1 4.11c0 .32.04.63.1.93A11.65 11.65 0 013 5.1a4.11 4.11 0 001.27 5.48 4.07 4.07 0 01-1.86-.51v.05a4.1 4.1 0 003.29 4 4.1 4.1 0 01-1.85.07 4.11 4.11 0 003.83 2.85A8.24 8.24 0 012 18.57a11.63 11.63 0 006.29 1.84" />
                </svg>
            </a>
            <a href="#" aria-label="LinkedIn" class="text-gray-500 hover:text-teal-600 dark:hover:text-teal-400 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.762 2.239 5 5 5h14c2.762 0 5-2.238 5-5v-14c0-2.761-2.238-5-5-5zm-11.75 20h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.783-1.75-1.75s.784-1.75 1.75-1.75 1.75.783 1.75 1.75-.784 1.75-1.75 1.75zm13.25 12.268h-3v-5.604c0-1.337-.026-3.059-1.865-3.059-1.868 0-2.155 1.46-2.155 2.967v5.696h-3v-11h2.879v1.507h.041c.401-.76 1.379-1.562 2.838-1.562 3.034 0 3.595 2 3.595 4.594v6.461z" />
                </svg>
            </a>
            <a href="#" aria-label="GitHub" class="text-gray-500 hover:text-teal-600 dark:hover:text-teal-400 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.302 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577v-2.03c-3.338.726-4.033-1.416-4.033-1.416-.547-1.387-1.333-1.756-1.333-1.756-1.089-.744.083-.729.083-.729 1.205.084 1.84 1.237 1.84 1.237 1.07 1.834 2.807 1.304 3.492.997.108-.776.418-1.304.762-1.604-2.665-.304-5.466-1.332-5.466-5.93 0-1.31.469-2.381 1.236-3.221-.124-.303-.536-1.524.117-3.176 0 0 1.008-.322 3.301 1.23a11.47 11.47 0 016.002 0c2.291-1.552 3.297-1.23 3.297-1.23.655 1.652.243 2.873.12 3.176.77.84 1.235 1.911 1.235 3.221 0 4.61-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .322.216.694.825.576 4.765-1.586 8.2-6.083 8.2-11.384 0-6.627-5.373-12-12-12z" />
                </svg>
            </a>
        </div>
    </div>
</footer>