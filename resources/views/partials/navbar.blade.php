<nav class="bg-white/80 backdrop-blur-md shadow-sm sticky top-0 z-50 border-b border-gray-100">
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo / Brand (left edge) -->
            <div class="flex items-center">
                <a href="{{ auth()->check() ? route('dashboard') : url('/') }}" class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-gradient-to-br from-matrix-green to-matrix-blue rounded-lg flex items-center justify-center shadow-md">
                        <span class="text-white font-bold text-sm">M</span>
                    </div>
                    <span class="text-xl font-bold bg-gradient-to-r from-matrix-green to-matrix-blue bg-clip-text text-transparent">THE MATRIX</span>
                </a>
            </div>

            <!-- Right side -->
            <div class="flex items-center">
                @guest
                    <!-- Guest menu (desktop) -->
                    <div class="hidden md:flex items-center space-x-8">
                        <a href="{{ route('home') }}" class="text-gray-700 hover:text-matrix-green transition font-medium">Home</a>
                        <a href="{{ route('about') }}" class="text-gray-700 hover:text-matrix-green transition font-medium">About</a>
                        <a href="{{ route('services') }}" class="text-gray-700 hover:text-matrix-green transition font-medium">Services</a>
                        <a href="{{ route('contact') }}" class="text-gray-700 hover:text-matrix-green transition font-medium">Contact</a>
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-matrix-green transition font-medium">Login</a>
                        <a href="{{ route('register') }}" class="bg-gradient-to-r from-matrix-green to-matrix-blue text-white px-5 py-2 rounded-full font-semibold shadow-md hover:shadow-lg transition">Register</a>
                    </div>
                @else
                    <!-- Authenticated user dropdown (right aligned) -->
                    <div class="relative">
                        <button id="user-menu-button" class="flex items-center space-x-2 bg-gray-100 rounded-full px-4 py-1.5 hover:bg-gray-200 transition focus:outline-none">
                            <div class="w-7 h-7 bg-gradient-to-br from-matrix-green to-matrix-blue rounded-full flex items-center justify-center text-white text-sm font-bold">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                            <span class="text-gray-700 font-medium">{{ auth()->user()->name }}</span>
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div id="user-dropdown" class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-xl border border-gray-100 hidden z-50 overflow-hidden">
                            <div class="px-4 py-3 border-b border-gray-100">
                                <p class="text-sm font-semibold text-gray-800">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
                            </div>
                            <div class="py-2">
                                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-green-50 transition">
                                    <svg class="w-4 h-4 mr-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                                    Dashboard
                                </a>
                                <a href="{{ route('profile.settings') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-green-50 transition">
                                    <svg class="w-4 h-4 mr-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    Settings
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex items-center w-full text-left px-4 py-2 text-red-600 hover:bg-red-50 transition">
                                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endguest

                <!-- Mobile menu button (only for guests, or optional for auth) -->
                @guest
                    <div class="md:hidden ml-4">
                        <button id="mobile-menu-toggle" class="text-gray-600 focus:outline-none">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        </button>
                    </div>
                @endguest
            </div>
        </div>

        <!-- Mobile menu for guests -->
        @guest
            <div id="mobile-menu" class="md:hidden hidden py-4 border-t border-gray-100">
                <div class="flex flex-col space-y-3">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-matrix-green px-2 py-1">Home</a>
                    <a href="{{ route('about') }}" class="text-gray-700 hover:text-matrix-green px-2 py-1">About</a>
                    <a href="{{ route('services') }}" class="text-gray-700 hover:text-matrix-green px-2 py-1">Services</a>
                    <a href="{{ route('contact') }}" class="text-gray-700 hover:text-matrix-green px-2 py-1">Contact</a>
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-matrix-green px-2 py-1">Login</a>
                    <a href="{{ route('register') }}" class="bg-matrix-green text-white text-center px-4 py-2 rounded-full">Register</a>
                </div>
            </div>
        @endguest
    </div>
</nav>

<script>
    // User dropdown toggle (click)
    const userBtn = document.getElementById('user-menu-button');
    const userDropdown = document.getElementById('user-dropdown');
    if (userBtn && userDropdown) {
        userBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            userDropdown.classList.toggle('hidden');
        });
        document.addEventListener('click', (e) => {
            if (!userBtn.contains(e.target) && !userDropdown.contains(e.target)) {
                userDropdown.classList.add('hidden');
            }
        });
    }
    // Mobile menu toggle (guests)
    document.getElementById('mobile-menu-toggle')?.addEventListener('click', () => {
        document.getElementById('mobile-menu').classList.toggle('hidden');
    });
</script>
