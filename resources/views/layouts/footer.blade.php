<footer class="bg-gray-50 dark:bg-gray-950 border-t border-gray-200 dark:border-gray-800">
    
    <!-- 💌 Newsletter Section -->
    <div class="max-w-7xl mx-auto px-6 pt-16">
        <div class="bg-gradient-to-br from-teal-600 to-teal-700 rounded-3xl p-8 md:p-12 shadow-xl shadow-teal-500/20 flex flex-col lg:flex-row items-center justify-between gap-8">
            <div class="max-w-md text-center lg:text-left">
                <h3 class="text-2xl md:text-3xl font-bold text-white mb-2">Advance Your Career</h3>
                <p class="text-teal-50 text-opacity-90 leading-relaxed">
                    Get the latest project-based tutorials and industry insights delivered straight to your inbox.
                </p>
                @if(session('newsletter_success'))
                    <p class="mt-2 text-white font-bold bg-white/20 px-4 py-2 rounded-xl backdrop-blur-sm inline-block">
                        {{ session('newsletter_success') }}
                    </p>
                @endif
                @if(session('newsletter_error'))
                    <p class="mt-2 text-red-200 font-bold bg-red-500/20 px-4 py-2 rounded-xl backdrop-blur-sm inline-block border border-red-500/30">
                        {{ session('newsletter_error') }}
                    </p>
                @endif
            </div>
            <form action="{{ route('newsletter.subscribe') }}" method="POST" class="w-full lg:max-w-md flex flex-col sm:flex-row gap-3">
                @csrf
                <input type="email" name="email" required placeholder="Enter your email" 
                    class="flex-1 px-5 py-3.5 rounded-2xl bg-white/10 border border-white/20 text-white placeholder-teal-100 focus:outline-none focus:ring-2 focus:ring-white/30 backdrop-blur-sm transition-all">
                <button type="submit" class="px-8 py-3.5 bg-white text-teal-700 font-bold rounded-2xl shadow-lg hover:bg-teal-50 transition-colors whitespace-nowrap">
                    Join Now
                </button>
            </form>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
            <!-- Brand & Mission -->
            <div class="space-y-6">
                <a href="/" class="flex items-center gap-2 group">
                    <img src="{{ asset('img/logo.png') }}" alt="BestUpSkill" class="h-8 w-auto">
                    <span class="text-xl font-black text-gray-900 dark:text-white tracking-tight">BestUpSkill</span>
                </a>
                <p class="text-gray-500 dark:text-gray-400 leading-relaxed">
                    Mastering the art of software engineering through high-impact, project-based learning. Building the next generation of world-class developers.
                </p>
                <!-- Social Links -->
                <div class="flex items-center gap-4">
                    <a href="https://github.com/vivek1030" class="w-10 h-10 rounded-xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 flex items-center justify-center text-gray-500 hover:text-gray-900 dark:hover:text-white hover:border-gray-900 dark:hover:border-white transition-all shadow-sm">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clip-rule="evenodd" /></svg>
                    </a>
                    <a href="https://www.linkedin.com/in/vivek-nishant/" class="w-10 h-10 rounded-xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 flex items-center justify-center text-gray-500 hover:text-blue-600 hover:border-blue-600 transition-all shadow-sm">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.762 2.239 5 5 5h14c2.762 0 5-2.238 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.783-1.75-1.75s.784-1.75 1.75-1.75 1.75.783 1.75 1.75-.784 1.75-1.75 1.75zm13.5 12.268h-3v-5.604c0-1.337-.026-3.059-1.865-3.059-1.868 0-2.155 1.46-2.155 2.967v5.696h-3v-11h2.879v1.507h.041c.401-.76 1.379-1.562 2.838-1.562 3.034 0 3.595 2 3.595 4.594v6.461z"/></svg>
                    </a>
                </div>
            </div>

            <!-- Navigation Links -->
            <div class="lg:col-span-2 grid grid-cols-2 gap-8">
                <div>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider mb-6">Learning</h3>
                    <ul class="space-y-4">
                        <li><a href="{{ route('courses') }}" class="text-gray-500 dark:text-gray-400 hover:text-teal-600 transition-colors">Courses</a></li>
                        <li><a href="{{ route('page.playground') }}" class="text-gray-500 dark:text-gray-400 hover:text-teal-600 transition-colors">Code Playground</a></li>
                        <li><a href="{{ route('blog.index') }}" class="text-gray-500 dark:text-gray-400 hover:text-teal-600 transition-colors">Technical Blog</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider mb-6">Company</h3>
                    <ul class="space-y-4">
                        <li><a href="{{ route('page.about') }}" class="text-gray-500 dark:text-gray-400 hover:text-teal-600 transition-colors">Our Mission</a></li>
                        <li><a href="{{ route('page.privacy') }}" class="text-gray-500 dark:text-gray-400 hover:text-teal-600 transition-colors">Privacy</a></li>
                        <li><a href="{{ route('page.terms') }}" class="text-gray-500 dark:text-gray-400 hover:text-teal-600 transition-colors">Terms</a></li>
                    </ul>
                </div>
            </div>

            <!-- Contact/Support -->
            <div>
                <h3 class="text-sm font-bold text-gray-900 dark:text-white uppercase tracking-wider mb-6">Support</h3>
                <div class="space-y-4">
                    <p class="text-gray-500 dark:text-gray-400 text-sm leading-relaxed">
                        Have questions? We're here to help you on your learning journey.
                    </p>
                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="pt-10 border-t border-gray-100 dark:border-gray-800 flex flex-col md:flex-row justify-between items-center gap-6">
            <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">
                &copy; {{ date('Y') }} BestUpSkill. Handcrafted for the community.
            </p>
        </div>
    </div>
</footer>
