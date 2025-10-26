<header class="sticky top-0 z-50 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex justify-between items-center">
        {{-- Logo --}}
        <a class="flex items-center gap-2" aria-label="Home" href="{{ url('/') }}">
            <img alt="Logo" width="150" height="40" class="w-auto h-10 max-w-[160px]" src="{{ asset('img/logo.png') }}">
        </a>

        {{-- Navigation --}}
        <nav class="hidden md:flex items-center gap-8 text-lg font-semibold" aria-label="Main navigation">
            <a class="relative px-4 py-2.5 transition focus:outline-none text-gray-800 hover:text-blue-700 hover:bg-blue-50" href="{{ url('/course') }}">Explore</a>

            {{-- Tutorial Dropdown --}}
            <div class="relative" data-dropdown>
                <button type="button" data-dropdown-button aria-expanded="false" class="flex items-center gap-1 px-4 py-2.5 text-gray-800 hover:text-blue-700 hover:bg-blue-50 focus:outline-none transition">
                    Tutorial
                    <svg class="w-5 h-5 transform transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div data-dropdown-menu class="absolute left-0 top-full mt-2 w-64 bg-white border border-gray-100 z-50 transition-all duration-200 shadow-lg opacity-0 invisible pointer-events-none translate-y-2 rounded-md" role="menu">
                    <a class="block px-5 py-3 text-base transition text-gray-800 hover:bg-blue-100 hover:text-blue-700" href="{{ url('/course/javascript-beginner') }}">JavaScript Beginner</a>
                    <a class="block px-5 py-3 text-base transition text-gray-800 hover:bg-blue-100 hover:text-blue-700" href="{{ url('/course/java-core') }}">Java Core</a>
                    <a class="block px-5 py-3 text-base transition text-gray-800 hover:bg-blue-100 hover:text-blue-700" href="{{ url('/course/python-basics') }}">Python Basics</a>
                    <a class="block px-5 py-3 text-base transition text-gray-800 hover:bg-blue-100 hover:text-blue-700" href="{{ url('/course/go-fundamentals') }}">Go Fundamentals</a>
                    <a class="block px-5 py-3 text-base transition text-gray-800 hover:bg-blue-100 hover:text-blue-700" href="{{ url('/course/rust') }}">Rust</a>
                    <a class="block px-5 py-3 text-base transition text-gray-800 hover:bg-blue-100 hover:text-blue-700" href="{{ url('/course/typescript') }}">TypeScript</a>
                </div>
            </div>

            {{-- Category Dropdown --}}
            <div class="relative" data-dropdown>
                <button type="button" data-dropdown-button aria-expanded="false" class="flex items-center gap-1 px-4 py-2.5 text-gray-800 hover:text-blue-700 hover:bg-blue-50 focus:outline-none transition">
                    Category
                    <svg class="w-5 h-5 transform transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div data-dropdown-menu class="absolute left-0 top-full mt-2 w-64 bg-white border border-gray-100 z-50 transition-all duration-200 shadow-lg opacity-0 invisible pointer-events-none translate-y-2 rounded-md" role="menu">
                    <a class="block px-5 py-3 text-base transition text-gray-800 hover:bg-blue-100 hover:text-blue-700" href="{{ url('/course?cat=programming') }}">Programming</a>
                    <a class="block px-5 py-3 text-base transition text-gray-800 hover:bg-blue-100 hover:text-blue-700" href="{{ url('/course?cat=web-development') }}">Web Development</a>
                    <a class="block px-5 py-3 text-base transition text-gray-800 hover:bg-blue-100 hover:text-blue-700" href="{{ url('/course?cat=data-science') }}">Data Science</a>
                </div>
            </div>

            <a class="relative px-4 py-2.5 transition text-gray-800 hover:text-blue-700 hover:bg-blue-50" href="{{ url('/package') }}">Package</a>
            <a class="relative px-4 py-2.5 transition text-gray-800 hover:text-blue-700 hover:bg-blue-50" href="{{ url('/playground') }}">Playground</a>
        </nav>

        {{-- Auth Buttons --}}
        <div class="hidden md:flex gap-3">
            <a class="relative px-4 py-2.5 transition text-gray-800 hover:text-blue-700 hover:bg-blue-50 flex items-center gap-1" href="{{ url('/auth/login') }}">
                Sign in
            </a>
            <a class="flex items-center gap-1 px-5 py-2.5 text-base font-semibold text-white bg-blue-600 hover:bg-blue-700 transition" href="{{ url('/auth/register') }}">
                Get started
            </a>
        </div>

        {{-- Mobile Menu Button --}}
            <button data-mobile-button class="md:hidden p-2.5 hover:bg-gray-50 focus:outline-none" aria-label="Open menu" aria-controls="mobile-menu" aria-expanded="false">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </button>
    </div>

        {{-- Mobile menu (hidden by default) --}}
        <div id="mobile-menu" data-mobile-menu class="md:hidden fixed inset-0 z-40 hidden bg-white overflow-auto">
            <div class="max-w-3xl mx-auto px-6 py-6">
                <div class="flex items-center justify-between">
                    <a class="flex items-center gap-2" aria-label="Home" href="{{ url('/') }}">
                        <img alt="Logo" width="150" height="40" class="w-auto h-10 max-w-[160px]" src="{{ asset('img/logo.png') }}">
                    </a>
                    <button data-mobile-close aria-label="Close menu" class="p-2.5 hover:bg-gray-50 focus:outline-none">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <nav class="mt-6 divide-y divide-gray-100">
                    <div class="py-4">
                        <a class="block text-lg font-semibold text-gray-900 py-2" href="{{ url('/course') }}">Explore</a>
                    </div>

                    <div class="py-4">
                        <button data-mobile-submenu-button class="w-full flex items-center justify-between py-3 text-gray-900 text-base font-semibold focus:outline-none">
                            Tutorial
                            <svg class="w-5 h-5 transform transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div data-mobile-submenu class="mt-2 pl-4 hidden">
                            <a class="block py-2 text-gray-800" href="{{ url('/course/javascript-beginner') }}">JavaScript Beginner</a>
                            <a class="block py-2 text-gray-800" href="{{ url('/course/java-core') }}">Java Core</a>
                            <a class="block py-2 text-gray-800" href="{{ url('/course/python-basics') }}">Python Basics</a>
                            <a class="block py-2 text-gray-800" href="{{ url('/course/go-fundamentals') }}">Go Fundamentals</a>
                            <a class="block py-2 text-gray-800" href="{{ url('/course/rust') }}">Rust</a>
                            <a class="block py-2 text-gray-800" href="{{ url('/course/typescript') }}">TypeScript</a>
                        </div>
                    </div>

                    <div class="py-4">
                        <button data-mobile-submenu-button class="w-full flex items-center justify-between py-3 text-gray-900 text-base font-semibold focus:outline-none">
                            Category
                            <svg class="w-5 h-5 transform transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div data-mobile-submenu class="mt-2 pl-4 hidden">
                            <a class="block py-2 text-gray-800" href="{{ url('/course?cat=programming') }}">Programming</a>
                            <a class="block py-2 text-gray-800" href="{{ url('/course?cat=web-development') }}">Web Development</a>
                            <a class="block py-2 text-gray-800" href="{{ url('/course?cat=data-science') }}">Data Science</a>
                        </div>
                    </div>

                    <div class="py-4">
                        <a class="block py-3 text-gray-900 text-base font-semibold" href="{{ url('/package') }}">Package</a>
                        <a class="block py-3 text-gray-900 text-base font-semibold" href="{{ url('/playground') }}">Playground</a>
                    </div>

                    <div class="py-4">
                        <a class="block py-3 text-gray-900" href="{{ url('/auth/login') }}">Sign in</a>
                        <a class="block mt-2 py-3 text-center text-white bg-blue-600 rounded-md font-semibold" href="{{ url('/auth/register') }}">Get started</a>
                    </div>
                </nav>
            </div>
        </div>

    </header>
</header>

<script>
    (function(){
        const openMenu = (menu, btn) => {
            menu.classList.remove('opacity-0','invisible','pointer-events-none','translate-y-2');
            menu.classList.add('opacity-100','visible','pointer-events-auto','translate-y-0');
            btn.setAttribute('aria-expanded','true');
            const svg = btn.querySelector('svg');
            if(svg) svg.classList.add('rotate-180');
        };
        const closeMenu = (menu, btn) => {
            menu.classList.add('opacity-0','invisible','pointer-events-none','translate-y-2');
            menu.classList.remove('opacity-100','visible','pointer-events-auto','translate-y-0');
            btn.setAttribute('aria-expanded','false');
            const svg = btn.querySelector('svg');
            if(svg) svg.classList.remove('rotate-180');
        };

        document.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-dropdown-button]');
            if(btn){
                const menu = btn.nextElementSibling;
                const isOpen = menu.classList.contains('opacity-100');
                // close other menus
                document.querySelectorAll('[data-dropdown-menu]').forEach(m => {
                    if(m !== menu){
                        const otherBtn = m.previousElementSibling;
                        closeMenu(m, otherBtn);
                    }
                });
                isOpen ? closeMenu(menu, btn) : openMenu(menu, btn);
                return;
            }

            // click outside any dropdown: close all
            if(!e.target.closest('[data-dropdown]')){
                document.querySelectorAll('[data-dropdown-menu]').forEach(m => {
                    const b = m.previousElementSibling;
                    closeMenu(m,b);
                });
            }
        });

        // Mobile menu toggle
        const mobileButton = document.querySelector('[data-mobile-button]');
        const mobileMenu = document.querySelector('[data-mobile-menu]');
        const mobileClose = document.querySelector('[data-mobile-close]');

        const openMobile = () => {
            if(!mobileMenu) return;
            mobileMenu.classList.remove('hidden');
            mobileButton && mobileButton.setAttribute('aria-expanded','true');
            // prevent body scroll
            document.documentElement.classList.add('overflow-hidden');
            document.body.classList.add('overflow-hidden');
        };
        const closeMobile = () => {
            if(!mobileMenu) return;
            mobileMenu.classList.add('hidden');
            mobileButton && mobileButton.setAttribute('aria-expanded','false');
            document.documentElement.classList.remove('overflow-hidden');
            document.body.classList.remove('overflow-hidden');
        };

        if(mobileButton){
            mobileButton.addEventListener('click', (e) => {
                const expanded = mobileButton.getAttribute('aria-expanded') === 'true';
                expanded ? closeMobile() : openMobile();
            });
        }
        if(mobileClose){
            mobileClose.addEventListener('click', closeMobile);
        }

        // Mobile submenu toggles (accordion style)
        document.querySelectorAll('[data-mobile-submenu-button]').forEach(btn => {
            btn.addEventListener('click', () => {
                const submenu = btn.nextElementSibling;
                const svg = btn.querySelector('svg');
                if(!submenu) return;
                const isOpen = !submenu.classList.contains('hidden');
                if(isOpen){
                    submenu.classList.add('hidden');
                    if(svg) svg.classList.remove('rotate-180');
                } else {
                    submenu.classList.remove('hidden');
                    if(svg) svg.classList.add('rotate-180');
                }
            });
        });

        document.addEventListener('keydown', (e) => {
            if(e.key === 'Escape'){
                document.querySelectorAll('[data-dropdown-menu]').forEach(m => {
                    const b = m.previousElementSibling;
                    closeMenu(m,b);
                });
            }
        });
    })();
</script>