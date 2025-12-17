<header class="bg-gradient-to-r from-gray-900 via-gray-800 to-gray-900 shadow-2xl sticky top-0 z-50 backdrop-blur-md border-b border-gray-700">
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="text-2xl font-bold text-white hover:text-cyan-400 transition-colors duration-200">
                    💻 <span class="bg-gradient-to-r from-cyan-400 via-blue-400 to-cyan-500 bg-clip-text text-transparent">TechLap</span>
                </a>
            </div>
            
            <!-- Navigation Links -->
            <div class="hidden md:flex items-center space-x-2">
                @auth
                    @if(auth()->user()->role !== 'admin')
                        <a href="{{ route('home') }}" class="px-4 py-2.5 rounded-lg text-sm font-semibold text-white/90 hover:text-white hover:bg-white/10 transition-all duration-200">
                            Home
                        </a>
                        <a href="{{ route('products.list') }}" class="px-4 py-2.5 rounded-lg text-sm font-semibold text-white/90 hover:text-white hover:bg-white/10 transition-all duration-200">
                            Products
                        </a>
                        <a href="{{ route('cart.index') }}" class="px-4 py-2.5 rounded-lg text-sm font-semibold text-white/90 hover:text-white hover:bg-white/10 transition-all duration-200 relative">
                            <span class="flex items-center">
                                <svg class="h-5 w-5 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                Cart
                                @if(auth()->user()->carts()->count() > 0)
                                    <span class="ml-2 bg-white text-indigo-600 text-xs rounded-full h-5 w-5 flex items-center justify-center font-bold shadow-lg">
                                        {{ auth()->user()->carts()->count() }}
                                    </span>
                                @endif
                            </span>
                        </a>
                        <a href="{{ route('wishlist.index') }}" class="px-4 py-2.5 rounded-lg text-sm font-semibold text-white/90 hover:text-white hover:bg-white/10 transition-all duration-200 relative">
                            <span class="flex items-center">
                                <svg class="h-5 w-5 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                </svg>
                                Wishlist
                                @if(auth()->user()->wishlists()->count() > 0)
                                    <span class="ml-2 bg-white text-indigo-600 text-xs rounded-full h-5 w-5 flex items-center justify-center font-bold shadow-lg">
                                        {{ auth()->user()->wishlists()->count() }}
                                    </span>
                                @endif
                            </span>
                        </a>
                        <a href="{{ route('orders.index') }}" class="px-4 py-2.5 rounded-lg text-sm font-semibold text-white/90 hover:text-white hover:bg-white/10 transition-all duration-200">
                            <span class="flex items-center">
                                <svg class="h-5 w-5 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Orders
                            </span>
                        </a>
                    @endif
                    
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="px-4 py-2.5 rounded-lg text-sm font-semibold text-white/90 hover:text-white hover:bg-white/10 transition-all duration-200">
                            Admin Dashboard
                        </a>
                    @endif
                    
                    <!-- User Profile Dropdown -->
                    <div class="relative group ml-2">
                        <button class="flex items-center space-x-2 px-3 py-2 rounded-lg hover:bg-white/10 transition-all duration-200">
                            <div class="h-8 w-8 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center text-white font-bold text-sm overflow-hidden border-2 border-white/30">
                                @if(auth()->user()->profile_picture)
                                    <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" alt="Profile" class="h-full w-full object-cover">
                                @else
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                @endif
                            </div>
                            <svg class="h-4 w-4 text-white/90" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div class="absolute right-0 mt-2 w-56 bg-gray-800/95 backdrop-blur-sm rounded-xl shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 border border-gray-700/50">
                            <div class="py-2">
                                <a href="{{ route('profile.show') }}" class="block px-4 py-3 border-b border-gray-700/50 hover:bg-gray-700/50 transition-colors duration-200 cursor-pointer">
                                    <p class="text-sm font-semibold text-white hover:text-cyan-400 transition-colors duration-200">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-gray-400 hover:text-cyan-400 transition-colors duration-200 mt-1">{{ auth()->user()->email }}</p>
                                </a>
                                <form method="POST" action="{{ route('logout') }}" class="block">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-400 hover:bg-red-500/20 transition-colors duration-200 flex items-center mt-1">
                                        <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                        </svg>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2.5 rounded-lg text-sm font-semibold text-white/90 hover:text-white hover:bg-white/10 transition-all duration-200">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="px-5 py-2.5 bg-gradient-to-r from-cyan-500 to-blue-500 text-white rounded-lg text-sm font-semibold hover:from-cyan-600 hover:to-blue-600 shadow-lg hover:shadow-xl transition-all duration-200">
                        Register
                    </a>
                @endauth
            </div>
            
            <!-- Mobile Menu Button -->
            <div class="md:hidden">
                <button type="button" class="mobile-menu-button text-white hover:bg-white/10 p-2 rounded-lg transition-all duration-200">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </nav>
</header>

