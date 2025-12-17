@extends('layouts.app')

@section('title', 'Laptops')

@section('content')
<!-- Hero Section -->
<div class="relative overflow-hidden bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900">
    <!-- Animated Background Elements -->
        <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-cyan-500 rounded-full mix-blend-multiply filter blur-xl opacity-10 animate-blob"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-blue-500 rounded-full mix-blend-multiply filter blur-xl opacity-10 animate-blob animation-delay-2000"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-cyan-400 rounded-full mix-blend-multiply filter blur-xl opacity-10 animate-blob animation-delay-4000"></div>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 sm:py-32">
        <div class="text-center">
            <!-- Main Heading -->
            <h1 class="text-5xl sm:text-6xl lg:text-7xl font-extrabold text-white mb-6 animate-fade-in">
                <span class="block">Find Your</span>
                <span class="block bg-gradient-to-r from-cyan-400 via-blue-400 to-cyan-500 bg-clip-text text-transparent">
                    Perfect Laptop
                </span>
            </h1>
            
            <!-- Subtitle -->
            <p class="mt-6 max-w-3xl mx-auto text-xl sm:text-2xl text-gray-300 leading-relaxed animate-fade-in-delay">
                Discover premium laptops that match your needs. From gaming powerhouses to sleek ultrabooks, we have the perfect laptop for you.
            </p>
            
            <!-- Stats Section -->
            <div class="mt-12 grid grid-cols-1 sm:grid-cols-3 gap-8 max-w-3xl mx-auto">
                <div class="bg-gray-800/50 backdrop-blur-md rounded-2xl p-6 border border-cyan-500/30 transform hover:scale-105 transition-all duration-300 hover:border-cyan-400">
                    <div class="text-4xl font-bold text-white mb-2">{{ $products->total() }}+</div>
                    <div class="text-cyan-300 text-sm font-medium">Laptops Available</div>
                </div>
                <div class="bg-gray-800/50 backdrop-blur-md rounded-2xl p-6 border border-cyan-500/30 transform hover:scale-105 transition-all duration-300 hover:border-cyan-400">
                    <div class="text-4xl font-bold text-white mb-2">100%</div>
                    <div class="text-cyan-300 text-sm font-medium">Verified Listings</div>
                </div>
                <div class="bg-gray-800/50 backdrop-blur-md rounded-2xl p-6 border border-cyan-500/30 transform hover:scale-105 transition-all duration-300 hover:border-cyan-400">
                    <div class="text-4xl font-bold text-white mb-2">24/7</div>
                    <div class="text-cyan-300 text-sm font-medium">Support Available</div>
                </div>
            </div>
            
            <!-- CTA Buttons -->
            <div class="mt-12 flex flex-col sm:flex-row gap-4 justify-center items-center animate-fade-in-delay-2">
                <a href="#properties" class="group relative inline-flex items-center px-8 py-4 bg-gradient-to-r from-cyan-500 via-blue-500 to-cyan-600 text-white font-bold text-lg rounded-xl shadow-2xl hover:shadow-cyan-500/50 transform hover:-translate-y-1 transition-all duration-300 overflow-hidden">
                    <span class="absolute inset-0 w-3 bg-white opacity-0 group-hover:opacity-20 group-hover:w-full transition-all duration-500"></span>
                    <svg class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <span class="relative">Explore Laptops</span>
                </a>
                <a href="#filters" class="group inline-flex items-center px-8 py-4 bg-gray-800/50 backdrop-blur-md text-white font-semibold text-lg rounded-xl border-2 border-cyan-500/30 hover:bg-gray-800/70 hover:border-cyan-400/50 transition-all duration-300">
                    <svg class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    <span>Filter & Search</span>
                </a>
            </div>
        </div>
    </div>
    
    <!-- Wave Separator -->
    <div class="absolute bottom-0 left-0 right-0">
        <svg class="w-full h-16 text-white" fill="currentColor" viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" opacity=".25"></path>
            <path d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z" opacity=".5"></path>
            <path d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z"></path>
        </svg>
    </div>
</div>

<!-- Company Introduction Section -->
<div class="bg-gray-800 py-16 sm:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-cyan-500 to-blue-600 rounded-2xl shadow-lg mb-6 transform hover:scale-110 transition-transform duration-300">
                <svg class="h-12 w-12 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
            </div>
            <h2 class="text-4xl sm:text-5xl font-extrabold text-white mb-4">
                Welcome to <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-400">TechLap</span>
            </h2>
            <p class="mt-4 text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
                Your trusted partner in finding the perfect laptop. We specialize in connecting you with premium laptops that match your needs, budget, and performance requirements.
            </p>
        </div>

        <!-- Features Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-16">
            <!-- Feature 1 -->
            <div class="group relative bg-gradient-to-br from-gray-700/50 to-gray-800/50 rounded-2xl p-8 border border-cyan-500/30 hover:shadow-2xl hover:border-cyan-400 transition-all duration-300 transform hover:-translate-y-2">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-cyan-500/20 to-blue-500/20 rounded-full blur-2xl -z-0"></div>
                <div class="relative z-10">
                    <div class="bg-gradient-to-br from-cyan-500 to-blue-600 w-16 h-16 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">Verified Products</h3>
                    <p class="text-gray-300 leading-relaxed">
                        Every laptop in our inventory is thoroughly tested and verified to ensure quality and authenticity. Your satisfaction is our priority.
                    </p>
                </div>
            </div>

            <!-- Feature 2 -->
            <div class="group relative bg-gradient-to-br from-gray-700/50 to-gray-800/50 rounded-2xl p-8 border border-cyan-500/30 hover:shadow-2xl hover:border-cyan-400 transition-all duration-300 transform hover:-translate-y-2">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-cyan-500/20 to-blue-500/20 rounded-full blur-2xl -z-0"></div>
                <div class="relative z-10">
                    <div class="bg-gradient-to-br from-cyan-500 to-blue-600 w-16 h-16 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">Expert Support</h3>
                    <p class="text-gray-300 leading-relaxed">
                        Our experienced tech professionals are dedicated to helping you find the perfect laptop. We're here to guide you every step of the way.
                    </p>
                </div>
            </div>

            <!-- Feature 3 -->
            <div class="group relative bg-gradient-to-br from-gray-700/50 to-gray-800/50 rounded-2xl p-8 border border-cyan-500/30 hover:shadow-2xl hover:border-cyan-400 transition-all duration-300 transform hover:-translate-y-2">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-cyan-500/20 to-blue-500/20 rounded-full blur-2xl -z-0"></div>
                <div class="relative z-10">
                    <div class="bg-gradient-to-br from-cyan-500 to-blue-600 w-16 h-16 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3">Best Prices</h3>
                    <p class="text-gray-300 leading-relaxed">
                        We offer competitive pricing and transparent transactions. No hidden fees, no surprises—just honest, fair deals that work for you.
                    </p>
                </div>
            </div>
        </div>

        <!-- Mission Statement -->
        <div class="mt-20 bg-gradient-to-r from-cyan-600 to-blue-600 rounded-3xl p-12 text-center shadow-2xl border border-cyan-400/30">
            <div class="max-w-4xl mx-auto">
                <svg class="h-16 w-16 text-white/80 mx-auto mb-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                </svg>
                <h3 class="text-3xl sm:text-4xl font-bold text-white mb-6">Our Mission</h3>
                <p class="text-xl text-cyan-100 leading-relaxed">
                    To revolutionize the laptop shopping experience by making product discovery seamless, transparent, and enjoyable. We believe everyone deserves to find their perfect laptop, and we're committed to making that journey as smooth as possible.
                </p>
            </div>
        </div>

        <!-- Why Choose Us -->
        <div class="mt-20">
            <h3 class="text-3xl font-bold text-center text-white mb-12">Why Choose TechLap?</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="text-center p-6 bg-gray-700/50 rounded-xl border border-cyan-500/30">
                    <div class="text-4xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-400 mb-2">100%</div>
                    <div class="text-gray-300 font-medium">Satisfaction Rate</div>
                </div>
                <div class="text-center p-6 bg-gray-700/50 rounded-xl border border-cyan-500/30">
                    <div class="text-4xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-400 mb-2">500+</div>
                    <div class="text-gray-300 font-medium">Happy Clients</div>
                </div>
                <div class="text-center p-6 bg-gray-700/50 rounded-xl border border-cyan-500/30">
                    <div class="text-4xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-400 mb-2">10+</div>
                    <div class="text-gray-300 font-medium">Years Experience</div>
                </div>
                <div class="text-center p-6 bg-gray-700/50 rounded-xl border border-cyan-500/30">
                    <div class="text-4xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-400 mb-2">24/7</div>
                    <div class="text-gray-300 font-medium">Customer Support</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 bg-gray-900" id="properties">
    <div class="mb-8 text-center" id="filters">
        <h2 class="text-4xl font-bold text-white mb-3">Available Laptops</h2>
        <p class="text-lg text-gray-300">Browse through our curated collection of premium laptops</p>
    </div>

    <!-- Filter Section -->
    <div class="bg-gradient-to-br from-gray-800 via-gray-800/90 to-gray-800 rounded-2xl shadow-xl border border-cyan-500/30 p-8 mb-8 backdrop-blur-sm">
        <form method="GET" action="{{ route('products.index') }}" id="filterForm" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Sort By -->
                <div class="group">
                    <label for="sort" class="block text-sm font-semibold text-gray-200 mb-2 flex items-center">
                        <svg class="h-4 w-4 mr-1.5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12" />
                        </svg>
                        Sort By
                    </label>
                    <div class="relative">
                        <select name="sort" id="sort" class="w-full rounded-xl border-2 border-gray-600 bg-gray-700 px-4 py-3 pr-10 text-sm font-medium text-gray-200 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400 appearance-none cursor-pointer">
                            <option value="">Default</option>
                            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest</option>
                            <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest</option>
                            <option value="a-z" {{ request('sort') == 'a-z' ? 'selected' : '' }}>A to Z</option>
                            <option value="z-a" {{ request('sort') == 'z-a' ? 'selected' : '' }}>Z to A</option>
                            <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Category Filter -->
                <div class="group">
                    <label for="category" class="block text-sm font-semibold text-gray-200 mb-2 flex items-center">
                        <svg class="h-4 w-4 mr-1.5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        Category
                    </label>
                    <div class="relative">
                        <select name="category" id="category" class="w-full rounded-xl border-2 border-gray-600 bg-gray-700 px-4 py-3 pr-10 text-sm font-medium text-gray-200 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400 appearance-none cursor-pointer">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                                    {{ ucfirst($category) }}
                                </option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Results Counter and Clear Filter -->
            <div class="flex items-center justify-between pt-6 border-t border-cyan-500/30">
                <div class="flex items-center space-x-2">
                    <div class="bg-gradient-to-br from-cyan-500/20 to-blue-500/20 p-2 rounded-lg">
                        <svg class="h-5 w-5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-200">
                            @if(request()->hasAny(['sort', 'category']))
                                <span class="text-2xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-400">{{ $products->total() }}</span>
                                <span class="text-gray-300">laptops found</span>
                            @else
                                <span class="text-2xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-400">{{ $products->total() }}</span>
                                <span class="text-gray-300">total laptops</span>
                            @endif
                        </p>
                    </div>
                </div>
                @if(request()->hasAny(['sort', 'category']))
                    <a href="{{ route('products.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-700 hover:bg-gray-600 text-cyan-400 hover:text-cyan-300 rounded-xl font-semibold text-sm border border-cyan-500/30 hover:border-cyan-400 transition-all duration-200">
                        <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        Clear Filters
                    </a>
                @endif
            </div>
        </form>
    </div>
    
    <!-- Products Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($products as $product)
            <div class="group bg-gray-800 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden border border-cyan-500/30 transform hover:-translate-y-2 hover:border-cyan-400">
                <!-- Image Section -->
                <div class="relative h-48 overflow-hidden bg-gradient-to-br from-gray-700 to-gray-800">
                    @if($product->images && count($product->images) > 0)
                        <img src="{{ asset('storage/' . $product->images[0]) }}" 
                             alt="{{ $product->title }}" 
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <div class="text-center">
                                <svg class="h-16 w-16 text-gray-600 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span class="text-gray-400 text-sm font-medium">No Image</span>
                            </div>
                        </div>
                    @endif
                    
                    <!-- Status Badge -->
                    <div class="absolute top-4 right-4">
                        <span class="px-3 py-1.5 inline-flex text-xs font-semibold rounded-full shadow-lg
                            {{ $product->is_available && ($product->quantity ?? 0) > 0 ? 'bg-gradient-to-r from-cyan-500/20 to-blue-500/20 text-cyan-300 border border-cyan-500/30' : 'bg-gradient-to-r from-gray-700 to-gray-600 text-gray-300 border border-gray-600' }}">
                            {{ $product->is_available && ($product->quantity ?? 0) > 0 ? 'Available' : 'Out of Stock' }}
                        </span>
                    </div>
                </div>

                <!-- Content Section -->
                <div class="p-6">
                    <!-- Title -->
                    <h3 class="text-xl font-bold text-white mb-2 line-clamp-1 group-hover:text-cyan-400 transition-colors duration-200">
                        {{ $product->title }}
                    </h3>

                    <!-- Brand -->
                    <div class="flex items-center text-gray-300 mb-4">
                        <svg class="h-4 w-4 mr-1.5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                        <span class="text-sm">{{ $product->brand }}</span>
                    </div>

                    <!-- Price -->
                    <div class="mb-4">
                        <span class="text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-400">
                            ₱{{ number_format($product->price, 2) }}
                        </span>
                    </div>

                    <!-- Quantity -->
                    <div class="mb-4">
                        <div class="flex items-center text-sm">
                            <svg class="h-4 w-4 mr-1.5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            <span class="text-gray-400 mr-2">Stock:</span>
                            <span class="font-semibold {{ ($product->quantity ?? 0) > 0 ? 'text-cyan-400' : 'text-red-400' }}">
                                {{ $product->quantity ?? 0 }} units
                            </span>
                        </div>
                    </div>

                    <!-- Laptop Specifications -->
                    <div class="flex flex-wrap items-center gap-3 mb-6 text-sm text-gray-300">
                        @if($product->processor)
                            <div class="flex items-center bg-gray-700/50 px-3 py-1.5 rounded-lg border border-cyan-500/20">
                                <svg class="h-4 w-4 mr-1.5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
                                </svg>
                                <span class="font-medium">{{ $product->processor }}</span>
                            </div>
                        @endif
                        @if($product->ram)
                            <div class="flex items-center bg-gray-700/50 px-3 py-1.5 rounded-lg border border-cyan-500/20">
                                <svg class="h-4 w-4 mr-1.5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" />
                                </svg>
                                <span class="font-medium">{{ $product->ram }}</span>
                            </div>
                        @endif
                        @if($product->storage)
                            <div class="flex items-center bg-gray-700/50 px-3 py-1.5 rounded-lg border border-cyan-500/20">
                                <svg class="h-4 w-4 mr-1.5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" />
                                </svg>
                                <span class="font-medium">{{ $product->storage }}</span>
                            </div>
                        @endif
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex space-x-2 pt-4 border-t border-gray-700">
                        <a href="{{ route('products.show', $product) }}" 
                           class="flex-1 inline-flex items-center justify-center px-4 py-2.5 bg-gradient-to-r from-cyan-500 via-blue-500 to-cyan-600 text-white rounded-lg hover:from-cyan-600 hover:to-blue-600 font-medium text-sm shadow-md hover:shadow-lg transition-all duration-200">
                            View Details
                        </a>
                        @auth
                            @if(auth()->user()->role !== 'admin')
                                @php
                                    $isOutOfStock = !$product->is_available || ($product->quantity ?? 0) <= 0;
                                @endphp
                                <form action="{{ route('cart.store', $product) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" 
                                            @if($isOutOfStock) disabled @endif
                                            class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-200 @if($isOutOfStock) bg-gray-600 text-gray-400 cursor-not-allowed opacity-50 @else bg-gradient-to-r from-cyan-500 via-blue-500 to-cyan-600 text-white hover:from-cyan-600 hover:to-blue-600 shadow-md hover:shadow-lg @endif"
                                            title="{{ $isOutOfStock ? 'Out of Stock' : 'Add to Cart' }}">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                    </button>
                                </form>
                                <form action="{{ route('wishlist.store', $product) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" 
                                            @if($isOutOfStock) disabled @endif
                                            class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg font-medium text-sm transition-all duration-200 @if($isOutOfStock) bg-gray-700/50 text-gray-500 cursor-not-allowed opacity-50 border border-gray-600/30 @else bg-gray-700 text-cyan-400 hover:bg-gray-600 border border-cyan-500/30 hover:border-cyan-400 @endif"
                                            title="{{ $isOutOfStock ? 'Out of Stock' : 'Add to Wishlist' }}">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                        </svg>
                                    </button>
                                </form>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-white">No laptops found</h3>
                <p class="mt-1 text-sm text-gray-400">
                    @if(request()->hasAny(['sort', 'category']))
                        Try adjusting your filters to see more results.
                    @else
                        No laptops available at the moment.
                    @endif
                </p>
                @if(request()->hasAny(['sort', 'category']))
                    <div class="mt-6">
                        <a href="{{ route('products.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-gradient-to-r from-cyan-500 to-blue-500 hover:from-cyan-600 hover:to-blue-600">
                            Clear all filters
                        </a>
                    </div>
                @endif
            </div>
        @endforelse
    </div>
    
    <div class="mt-8">
        {{ $products->links() }}
    </div>
</div>

@push('styles')
<style>
    @keyframes blob {
        0% {
            transform: translate(0px, 0px) scale(1);
        }
        33% {
            transform: translate(30px, -50px) scale(1.1);
        }
        66% {
            transform: translate(-20px, 20px) scale(0.9);
        }
        100% {
            transform: translate(0px, 0px) scale(1);
        }
    }
    
    .animate-blob {
        animation: blob 7s infinite;
    }
    
    .animation-delay-2000 {
        animation-delay: 2s;
    }
    
    .animation-delay-4000 {
        animation-delay: 4s;
    }
    
    @keyframes fade-in {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .animate-fade-in {
        animation: fade-in 0.8s ease-out;
    }
    
    .animate-fade-in-delay {
        animation: fade-in 0.8s ease-out 0.2s both;
    }
    
    .animate-fade-in-delay-2 {
        animation: fade-in 0.8s ease-out 0.4s both;
    }
</style>
@endpush

@push('scripts')
<script>
    // Smooth scroll to properties section
    document.querySelectorAll('a[href="#properties"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Smooth scroll to filters section
    document.querySelectorAll('a[href="#filters"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Auto-submit form when sort or category changes
    document.getElementById('sort')?.addEventListener('change', function() {
        document.getElementById('filterForm').submit();
    });
    
    document.getElementById('category')?.addEventListener('change', function() {
        document.getElementById('filterForm').submit();
    });
</script>
@endpush
@endsection

