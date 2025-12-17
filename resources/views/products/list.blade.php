@extends('layouts.app')

@section('title', 'Products')

@section('content')
<!-- Main Content -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 bg-gray-900">
    <div class="mb-8 text-center">
        <h2 class="text-4xl font-bold text-white mb-3">All Products</h2>
        <p class="text-lg text-gray-300">Browse through our curated collection of premium laptops</p>
    </div>

    <!-- Filter Section -->
    <div class="bg-gradient-to-br from-gray-800 via-gray-800/90 to-gray-800 rounded-2xl shadow-xl border border-cyan-500/30 p-8 mb-8 backdrop-blur-sm">
        <form method="GET" action="{{ route('products.list') }}" id="filterForm" class="space-y-6">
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
            <div class="flex items-center justify-between pt-6 border-t border-gray-700">
                <div class="flex items-center space-x-2">
                    <div class="bg-gradient-to-br from-gray-700 to-gray-800 p-2 rounded-lg">
                        <svg class="h-5 w-5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-200">
                            @if(request()->hasAny(['sort', 'category']))
                                <span class="text-2xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-400">{{ $products->total() }}</span>
                                <span class="text-gray-300">products found</span>
                            @else
                                <span class="text-2xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-400">{{ $products->total() }}</span>
                                <span class="text-gray-300">total products</span>
                            @endif
                        </p>
                    </div>
                </div>
                @if(request()->hasAny(['sort', 'category']))
                    <a href="{{ route('products.list') }}" class="inline-flex items-center px-4 py-2 bg-gray-700 hover:bg-gray-600 text-cyan-400 hover:text-cyan-300 rounded-xl font-semibold text-sm border border-cyan-500/30 hover:border-cyan-400 transition-all duration-200">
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
                                <form action="{{ route('cart.store', $product) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" 
                                            class="inline-flex items-center justify-center px-4 py-2.5 bg-gradient-to-r from-cyan-500 via-blue-500 to-cyan-600 text-white rounded-lg hover:from-cyan-600 hover:to-blue-600 font-medium text-sm shadow-md hover:shadow-lg transition-all duration-200"
                                            title="Add to Cart">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                    </button>
                                </form>
                                <form action="{{ route('wishlist.store', $product) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" 
                                            class="inline-flex items-center justify-center px-4 py-2.5 bg-gray-700 text-cyan-400 rounded-lg hover:bg-gray-600 border border-cyan-500/30 hover:border-cyan-400 transition-all duration-200"
                                            title="Add to Wishlist">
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
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-white">No products found</h3>
                <p class="mt-1 text-sm text-gray-400">
                    @if(request()->hasAny(['sort', 'category']))
                        Try adjusting your filters to see more results.
                    @else
                        No products available at the moment.
                    @endif
                </p>
                @if(request()->hasAny(['sort', 'category']))
                    <div class="mt-6">
                        <a href="{{ route('products.list') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-gradient-to-r from-cyan-500 to-blue-500 hover:from-cyan-600 hover:to-blue-600">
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

@push('scripts')
<script>
    // Auto-submit form when filters change
    document.getElementById('filterForm').addEventListener('change', function() {
        this.submit();
    });
</script>
@endpush
@endsection

