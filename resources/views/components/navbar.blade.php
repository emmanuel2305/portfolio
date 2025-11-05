<nav id="navbar" class="fixed w-full top-0 z-50 px-4 sm:px-6 lg:px-8 py-6 transition-transform duration-300 ease-in-out">
    <div class="max-w-7xl mx-auto flex justify-center">
        <!-- Desktop Navigation - Pill Style (Centered) -->
        <div class="hidden md:flex items-center">
            <div class="bg-white/95 backdrop-blur-md rounded-full shadow-2xl px-8 py-4 flex items-center gap-1 border border-gray-100">
                <a href="/" class="px-6 py-2.5 text-gray-700 hover:text-indigo-600 transition-colors duration-300 font-medium rounded-full hover:bg-indigo-50">
                    Home
                </a>
                <a href="/about" class="px-6 py-2.5 text-gray-700 hover:text-indigo-600 transition-colors duration-300 font-medium rounded-full hover:bg-indigo-50">
                    About
                </a>
                <a href="/services" class="px-6 py-2.5 text-gray-700 hover:text-indigo-600 transition-colors duration-300 font-medium rounded-full hover:bg-indigo-50">
                    Services
                </a>
                
                <!-- Avatar/Profile Button -->
                <button id="profile-button" class="w-12 h-12 bg-gradient-to-br from-pink-500 to-purple-600 rounded-full flex items-center justify-center text-white font-bold shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 mx-2">
                    @auth
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    @else
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    @endauth
                </button>
                
                <a href="/projects" class="px-6 py-2.5 text-gray-700 hover:text-indigo-600 transition-colors duration-300 font-medium rounded-full hover:bg-indigo-50">
                    Projects
                </a>
                <a href="/blog" class="px-6 py-2.5 text-gray-700 hover:text-indigo-600 transition-colors duration-300 font-medium rounded-full hover:bg-indigo-50">
                    Blog
                </a>
                <a href="/contact" class="px-6 py-2.5 text-gray-700 hover:text-indigo-600 transition-colors duration-300 font-medium rounded-full hover:bg-indigo-50">
                    Contact
                </a>
            </div>
        </div>

        <!-- Mobile menu button -->
        <div class="md:hidden flex items-center gap-4">
            <button id="mobile-menu-button" class="w-12 h-12 bg-white/95 backdrop-blur-md rounded-full flex items-center justify-center text-gray-700 hover:text-indigo-600 focus:outline-none shadow-lg border border-gray-100">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
            
            <button id="mobile-profile-button" class="w-12 h-12 bg-gradient-to-br from-pink-500 to-purple-600 rounded-full flex items-center justify-center text-white font-bold shadow-lg">
                @auth
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                @else
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                @endauth
            </button>
        </div>
    </div>

    <!-- Mobile menu -->
    <div id="mobile-menu" class="hidden md:hidden mt-4">
        <div class="bg-white/95 backdrop-blur-md rounded-3xl shadow-2xl p-6 space-y-2 border border-gray-100">
            <a href="/" class="block px-6 py-3 text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-full transition-colors duration-300 font-medium">
                Home
            </a>
            <a href="/about" class="block px-6 py-3 text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-full transition-colors duration-300 font-medium">
                About
            </a>
            <a href="/services" class="block px-6 py-3 text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-full transition-colors duration-300 font-medium">
                Services
            </a>
            <a href="/projects" class="block px-6 py-3 text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-full transition-colors duration-300 font-medium">
                Projects
            </a>
            <a href="/blog" class="block px-6 py-3 text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-full transition-colors duration-300 font-medium">
                Blog
            </a>
            <a href="/contact" class="block px-6 py-3 text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-full transition-colors duration-300 font-medium">
                Contact
            </a>
        </div>
    </div>

    <!-- Profile Dropdown Modal -->
    <div id="profile-dropdown" class="hidden fixed inset-0 z-50 flex items-start justify-center pt-20 px-4">
        <!-- Backdrop -->
        <div id="profile-backdrop" class="absolute inset-0 bg-black/20 backdrop-blur-sm"></div>
        
        <!-- Dropdown Content -->
        <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-sm overflow-hidden">
            @auth
                <!-- Logged In User View -->
                <!-- Header with gradient -->
                <div class="bg-gradient-to-br from-indigo-400 via-purple-400 to-pink-400 p-6 relative">
                    <!-- Close button -->
                    <button id="close-profile" class="absolute top-4 right-4 w-8 h-8 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center text-white hover:bg-white/30 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>

                    <!-- Profile Info -->
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-16 h-16 bg-gradient-to-br from-pink-500 to-purple-600 rounded-2xl flex items-center justify-center text-white font-bold text-2xl shadow-lg">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div class="text-white">
                            <h3 class="font-bold text-xl">{{ Auth::user()->name }}</h3>
                            <div class="flex items-center gap-1 text-sm opacity-90">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                <span>{{ Auth::user()->email }}</span>
                            </div>
                            <p class="text-xs opacity-75 mt-1 capitalize">{{ Auth::user()->role }}</p>
                        </div>
                    </div>

                    <!-- Stats Cards -->
                    <div class="grid grid-cols-3 gap-3">
                        <div class="bg-white/20 backdrop-blur-sm rounded-2xl p-4 text-center">
                            <div class="text-2xl font-bold text-white">0</div>
                            <div class="text-xs text-white/80 mt-1">Projects</div>
                        </div>
                        <div class="bg-white/20 backdrop-blur-sm rounded-2xl p-4 text-center">
                            <div class="text-2xl font-bold text-white">0</div>
                            <div class="text-xs text-white/80 mt-1">Messages</div>
                        </div>
                        <div class="bg-white/20 backdrop-blur-sm rounded-2xl p-4 text-center">
                            <div class="text-2xl font-bold text-white">0</div>
                            <div class="text-xs text-white/80 mt-1">Bookings</div>
                        </div>
                    </div>
                </div>

                <!-- Content -->
                <div class="p-6">
                    @if(Auth::user()->hasAdminAccess())
                        <a href="/admin/dashboard" class="w-full mb-3 py-3 bg-indigo-50 text-indigo-600 rounded-2xl font-semibold hover:bg-indigo-100 transition-colors duration-300 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            Admin Dashboard
                        </a>
                    @endif

                    <!-- Logout Button -->
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-3 bg-red-50 text-red-600 rounded-2xl font-semibold hover:bg-red-100 transition-colors duration-300 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                            Logout
                        </button>
                    </form>
                </div>
            @else
                <!-- Guest User View -->
                <div class="bg-gradient-to-br from-indigo-400 via-purple-400 to-pink-400 p-6 relative">
                    <!-- Close button -->
                    <button id="close-profile-guest" class="absolute top-4 right-4 w-8 h-8 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center text-white hover:bg-white/30 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>

                    <div class="text-center text-white">
                        <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <h3 class="font-bold text-xl mb-2">Welcome!</h3>
                        <p class="text-sm opacity-90">Sign in to access all features</p>
                    </div>
                </div>

                <div class="p-6 space-y-3">
                    <a href="{{ route('login') }}" class="block w-full py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white font-semibold rounded-2xl hover:shadow-xl transform hover:scale-[1.02] transition-all duration-300 text-center">
                        Sign In
                    </a>
                    <a href="{{ route('register') }}" class="block w-full py-3 bg-gray-100 text-gray-700 font-semibold rounded-2xl hover:bg-gray-200 transition-colors duration-300 text-center">
                        Create Account
                    </a>
                </div>
            @endauth
        </div>
    </div>
</nav>

<script>
    let lastScrollTop = 0;
    const navbar = document.getElementById('navbar');
    const scrollThreshold = 100;

    window.addEventListener('scroll', function() {
        let scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        if (scrollTop > scrollThreshold) {
            if (scrollTop > lastScrollTop) {
                navbar.style.transform = 'translateY(-100%)';
            } else {
                navbar.style.transform = 'translateY(0)';
            }
        } else {
            navbar.style.transform = 'translateY(0)';
        }
        
        lastScrollTop = scrollTop;
    });

    document.getElementById('mobile-menu-button').addEventListener('click', function() {
        const menu = document.getElementById('mobile-menu');
        menu.classList.toggle('hidden');
    });

    document.getElementById('profile-button').addEventListener('click', function() {
        const dropdown = document.getElementById('profile-dropdown');
        dropdown.classList.remove('hidden');
    });

    document.getElementById('mobile-profile-button').addEventListener('click', function() {
        const dropdown = document.getElementById('profile-dropdown');
        dropdown.classList.remove('hidden');
    });

    // Close buttons
    const closeButtons = document.querySelectorAll('#close-profile, #close-profile-guest');
    closeButtons.forEach(button => {
        button.addEventListener('click', function() {
            const dropdown = document.getElementById('profile-dropdown');
            dropdown.classList.add('hidden');
        });
    });

    document.getElementById('profile-backdrop').addEventListener('click', function() {
        const dropdown = document.getElementById('profile-dropdown');
        dropdown.classList.add('hidden');
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const dropdown = document.getElementById('profile-dropdown');
            dropdown.classList.add('hidden');
        }
    });
</script>