<footer class="bg-gray-50 dark:bg-gray-950 border-t border-gray-200 dark:border-gray-800">
    
    <!-- 💌 Newsletter Section (Integrated in Footer) -->
    <div class="border-b border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900/50">
        <div class="max-w-7xl px-6 py-12 mx-auto grid md:grid-cols-2 gap-8 items-center">
            <div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Stay updated with new courses</h3>
                <p class="text-gray-500 dark:text-gray-400 text-sm">Get the latest project ideas and tutorials delivered to your inbox.</p>
            </div>
            <form class="flex flex-col sm:flex-row gap-3">
                <input type="email" placeholder="Enter your email" class="flex-1 px-4 py-2.5 rounded-xl bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-all">
                <button type="button" class="px-6 py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-semibold rounded-xl shadow-sm transition-colors whitespace-nowrap">
                    Subscribe
                </button>
            </form>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 py-12 md:py-16">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12 md:gap-8 mb-12">
            <!-- Brand -->
            <div class="col-span-1 md:col-span-1">
                <a href="/" class="flex items-center gap-2 mb-4 group">
                    <img src="{{ asset('img/logo.png') }}" alt="BestUpSkill" class="h-8 w-auto">
                </a>
                <p class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed mb-6">
                    Master in-demand tech skills through project-based learning. Open source, free forever, and community driven.
                </p>
                <div class="flex gap-4">
                    <a href="#" class="text-gray-400 hover:text-teal-600 dark:hover:text-teal-400 transition-colors">
                        <span class="sr-only">Twitter</span>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M8.29 20.25c7.55 0 11.68-6.26 11.68-11.68v-.53A8.36 8.36 0 0022 5.92a8.19 8.19 0 01-2.36.65 4.1 4.1 0 001.8-2.26 8.21 8.21 0 01-2.6 1A4.1 4.1 0 0016 4a4.11 4.11 0 00-4.1 4.11c0 .32.04.63.1.93A11.65 11.65 0 013 5.1a4.11 4.11 0 001.27 5.48 4.07 4.07 0 01-1.86-.51v.05a4.1 4.1 0 003.29 4 4.1 4.1 0 01-1.85.07 4.11 4.11 0 003.83 2.85A8.24 8.24 0 012 18.57a11.63 11.63 0 006.29 1.84"/></svg>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-teal-600 dark:hover:text-teal-400 transition-colors">
                         <span class="sr-only">GitHub</span>
                         <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clip-rule="evenodd" /></svg>
                    </a>
                </div>
            </div>

            <!-- Links Column 1 -->
            <div>
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider mb-4">Platform</h3>
                <ul class="space-y-3">
                    <li><a href="{{ route('courses') }}" class="text-sm text-gray-500 dark:text-gray-400 hover:text-teal-600 dark:hover:text-teal-400 transition-colors">Browse Courses</a></li>
                    <li><a href="{{ route('page.playground') }}" class="text-sm text-gray-500 dark:text-gray-400 hover:text-teal-600 dark:hover:text-teal-400 transition-colors">Online Editor</a></li>
                    <li><a href="{{ route('blog.index') }}" class="text-sm text-gray-500 dark:text-gray-400 hover:text-teal-600 dark:hover:text-teal-400 transition-colors">Articles</a></li>
                    <li><a href="#" class="text-sm text-gray-500 dark:text-gray-400 hover:text-teal-600 dark:hover:text-teal-400 transition-colors">Learning Paths</a></li>
                </ul>
            </div>

             <!-- Links Column 2 -->
             <div>
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider mb-4">Company</h3>
                <ul class="space-y-3">
                    <li><a href="{{ route('page.about') }}" class="text-sm text-gray-500 dark:text-gray-400 hover:text-teal-600 dark:hover:text-teal-400 transition-colors">About Us</a></li>
                    <li><a href="#" class="text-sm text-gray-500 dark:text-gray-400 hover:text-teal-600 dark:hover:text-teal-400 transition-colors">Blog</a></li>
                    <li><a href="#" class="text-sm text-gray-500 dark:text-gray-400 hover:text-teal-600 dark:hover:text-teal-400 transition-colors">Careers</a></li>
                </ul>
            </div>

             <!-- Links Column 3 -->
             <div>
                <h3 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider mb-4">Legal</h3>
                <ul class="space-y-3">
                    <li><a href="{{ route('page.privacy') }}" class="text-sm text-gray-500 dark:text-gray-400 hover:text-teal-600 dark:hover:text-teal-400 transition-colors">Privacy Policy</a></li>
                    <li><a href="{{ route('page.terms') }}" class="text-sm text-gray-500 dark:text-gray-400 hover:text-teal-600 dark:hover:text-teal-400 transition-colors">Terms of Service</a></li>
                    <li><a href="#" class="text-sm text-gray-500 dark:text-gray-400 hover:text-teal-600 dark:hover:text-teal-400 transition-colors">Cookie Policy</a></li>
                </ul>
            </div>
        </div>

        <div class="pt-8 border-t border-gray-200 dark:border-gray-800 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-sm text-gray-400">
                &copy; {{ date('Y') }} BestUpSkill. All rights reserved.
            </p>
            <div class="flex items-center gap-2">
                 <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                 <span class="text-sm text-gray-500 dark:text-gray-400">All systems operational</span>
            </div>
        </div>
    </div>
</footer>