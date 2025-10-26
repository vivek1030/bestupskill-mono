<footer class="bg-gradient-to-t from-gray-800 to-gray-900 text-gray-300 py-16">
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-16">
        {{-- Brand & Social --}}
        <div>
            <h2 class="text-4xl font-bold text-white">BestUpSkill</h2>
            <p class="mt-4 text-lg text-gray-400">
                Unlock career success through continuous learning and skill mastery today.
            </p>
            <div class="mt-6 flex space-x-4">
                <a href="https://twitter.com" class="text-gray-400 hover:text-blue-400 transition-colors duration-300 font-semibold">Twitter</a>
                <a href="https://linkedin.com" class="text-gray-400 hover:text-blue-400 transition-colors duration-300 font-semibold">LinkedIn</a>
                <a href="https://facebook.com" class="text-gray-400 hover:text-blue-400 transition-colors duration-300 font-semibold">Facebook</a>
            </div>
        </div>

        {{-- Tutorials --}}
        <nav aria-label="Tutorials">
            <h3 class="text-2xl font-semibold text-white mb-4">Tutorials</h3>
            <ul class="space-y-6">
                <li><a class="flex items-center text-lg text-gray-300 hover:text-blue-400 transition-colors duration-300" href="/course/javascript-beginner">JavaScript Beginner<span class="ml-2 text-sm text-gray-500">→</span></a></li>
                <li><a class="flex items-center text-lg text-gray-300 hover:text-blue-400 transition-colors duration-300" href="/course/java-core">Java Core<span class="ml-2 text-sm text-gray-500">→</span></a></li>
                <li><a class="flex items-center text-lg text-gray-300 hover:text-blue-400 transition-colors duration-300" href="/course/python-basics">Python Basics<span class="ml-2 text-sm text-gray-500">→</span></a></li>
                <li><a class="flex items-center text-lg text-gray-300 hover:text-blue-400 transition-colors duration-300" href="/course/go-fundamentals">Go Fundamentals<span class="ml-2 text-sm text-gray-500">→</span></a></li>
                <li><a class="flex items-center text-lg text-gray-300 hover:text-blue-400 transition-colors duration-300" href="/course/rust">Rust<span class="ml-2 text-sm text-gray-500">→</span></a></li>
                <li><a class="flex items-center text-lg text-gray-300 hover:text-blue-400 transition-colors duration-300" href="/course/typescript">TypeScript<span class="ml-2 text-sm text-gray-500">→</span></a></li>
            </ul>
        </nav>

        {{-- Categories --}}
        <nav aria-label="Categories">
            <h3 class="text-2xl font-semibold text-white mb-4">Categories</h3>
            <ul class="space-y-6">
                <li><a class="flex items-center text-lg text-gray-300 hover:text-blue-400 transition-colors duration-300" href="/course?cat=programming">Programming<span class="ml-2 text-sm text-gray-500">→</span></a></li>
                <li><a class="flex items-center text-lg text-gray-300 hover:text-blue-400 transition-colors duration-300" href="/course?cat=web-development">Web Development<span class="ml-2 text-sm text-gray-500">→</span></a></li>
                <li><a class="flex items-center text-lg text-gray-300 hover:text-blue-400 transition-colors duration-300" href="/course?cat=data-science">Data Science<span class="ml-2 text-sm text-gray-500">→</span></a></li>
            </ul>
        </nav>

        {{-- Subscribe --}}
        <div>
            <h3 class="text-2xl font-semibold text-white mb-4">Subscribe</h3>
            <p class="mt-2 text-lg text-gray-400">Get the latest updates and news.</p>
            <form class="mt-6 flex" aria-label="Subscribe to newsletter">
                <label for="email" class="sr-only">Email address</label>
                <input id="email" type="email" placeholder="Your email" required autocomplete="email" class="w-full px-4 py-3 rounded-l-md bg-gray-800 text-white border border-gray-700 focus:outline-none focus:border-blue-400 transition-all duration-300">
                <button type="submit" class="px-6 py-3 bg-blue-500 text-white font-semibold rounded-r-md hover:bg-blue-600 transition-colors duration-300">Join</button>
            </form>
        </div>
    </div>

    {{-- Footer bottom --}}
    <div class="border-t border-gray-700 my-8"></div>
    <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center">
        <p class="text-gray-400 text-sm">© 2025 BestUpSkill Learning Platform. All rights reserved.</p>
    </div>
</footer>