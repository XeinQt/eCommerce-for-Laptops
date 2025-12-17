@extends('layouts.app')

@section('title', $product->title)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Back Button -->
    @if(request('from') === 'cart')
        <a href="{{ route('cart.index') }}" class="inline-flex items-center text-cyan-400 hover:text-cyan-300 mb-6 transition-colors duration-200 group">
            <svg class="h-5 w-5 mr-2 transform group-hover:-translate-x-1 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span class="font-medium">Back to Cart</span>
        </a>
    @else
        <a href="{{ route('products.index') }}" class="inline-flex items-center text-cyan-400 hover:text-cyan-300 mb-6 transition-colors duration-200 group">
            <svg class="h-5 w-5 mr-2 transform group-hover:-translate-x-1 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span class="font-medium">Back to Laptops</span>
        </a>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
        <!-- Image Section with Carousel -->
        <div class="space-y-4">
            <!-- Main Image Display -->
            <div class="relative group overflow-hidden rounded-2xl shadow-2xl bg-gradient-to-br from-gray-800 to-gray-900 border border-gray-700">
                <div id="mainImageContainer" class="w-full h-[500px] bg-gradient-to-br from-gray-800 to-gray-900 flex items-center justify-center">
                    @if($product->images && count($product->images) > 0)
                        <img id="mainImage" src="{{ asset('storage/' . $product->images[0]) }}" alt="{{ $product->title }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                    @else
                        <div class="text-center">
                            <svg class="h-24 w-24 text-gray-600 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span class="text-gray-400 font-medium">No Image Available</span>
                        </div>
                    @endif
                </div>
                
                <!-- Navigation Arrows -->
                @if($product->images && count($product->images) > 1)
                    <button onclick="previousImage()" class="absolute left-4 top-1/2 -translate-y-1/2 bg-gray-800/90 backdrop-blur-sm p-3 rounded-full text-white hover:bg-gray-700 transition-all duration-200 shadow-lg border border-cyan-500/30 hover:border-cyan-400 z-10">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>
                    <button onclick="nextImage()" class="absolute right-4 top-1/2 -translate-y-1/2 bg-gray-800/90 backdrop-blur-sm p-3 rounded-full text-white hover:bg-gray-700 transition-all duration-200 shadow-lg border border-cyan-500/30 hover:border-cyan-400 z-10">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                @endif
            </div>
            
            <!-- Thumbnail Images -->
            <div class="grid grid-cols-4 gap-3">
                @if($product->images && count($product->images) > 0)
                    @for($i = 0; $i < 4; $i++)
                        @if(isset($product->images[$i]))
                            <button onclick="changeMainImage({{ $i }})" class="thumbnail-btn relative overflow-hidden rounded-xl border-2 {{ $i === 0 ? 'border-cyan-500' : 'border-gray-700' }} hover:border-cyan-400 transition-all duration-200 aspect-square bg-gray-800 cursor-pointer">
                                <img src="{{ asset('storage/' . $product->images[$i]) }}" alt="Thumbnail {{ $i + 1 }}" class="w-full h-full object-cover">
                            </button>
                        @else
                            <div class="relative overflow-hidden rounded-xl border-2 border-gray-700 aspect-square bg-gray-800 flex items-center justify-center">
                                <svg class="h-8 w-8 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        @endif
                    @endfor
                @else
                    @for($i = 0; $i < 4; $i++)
                        <div class="relative overflow-hidden rounded-xl border-2 border-gray-700 aspect-square bg-gray-800 flex items-center justify-center">
                            <svg class="h-8 w-8 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    @endfor
                @endif
            </div>
        </div>

        <!-- Details Section -->
        <div class="space-y-6">
            <!-- Title & Price -->
            <div>
                <h1 class="text-4xl font-extrabold text-white mb-4 leading-tight">{{ $product->title }}</h1>
                <div class="flex items-baseline space-x-3">
                    <span class="text-5xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-400">₱{{ number_format($product->price, 2) }}</span>
                </div>
            </div>

            <!-- Laptop Specifications Grid -->
            <div class="grid grid-cols-2 gap-4">
                @if($product->processor)
                    <div class="bg-gradient-to-br from-gray-700/50 to-gray-800/50 rounded-xl p-4 border border-cyan-500/30 hover:shadow-lg hover:border-cyan-400 transition-all duration-300 transform hover:-translate-y-1">
                        <div class="flex items-center space-x-3">
                            <div class="bg-gradient-to-br from-cyan-500 to-blue-600 p-2.5 rounded-lg">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-300 font-medium">Processor</p>
                                <p class="text-lg font-bold text-white">{{ $product->processor }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                @if($product->ram)
                    <div class="bg-gradient-to-br from-gray-700/50 to-gray-800/50 rounded-xl p-4 border border-cyan-500/30 hover:shadow-lg hover:border-cyan-400 transition-all duration-300 transform hover:-translate-y-1">
                        <div class="flex items-center space-x-3">
                            <div class="bg-gradient-to-br from-cyan-500 to-blue-600 p-2.5 rounded-lg">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-300 font-medium">RAM</p>
                                <p class="text-lg font-bold text-white">{{ $product->ram }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                @if($product->storage)
                    <div class="bg-gradient-to-br from-gray-700/50 to-gray-800/50 rounded-xl p-4 border border-cyan-500/30 hover:shadow-lg hover:border-cyan-400 transition-all duration-300 transform hover:-translate-y-1">
                        <div class="flex items-center space-x-3">
                            <div class="bg-gradient-to-br from-cyan-500 to-blue-600 p-2.5 rounded-lg">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-300 font-medium">Storage</p>
                                <p class="text-lg font-bold text-white">{{ $product->storage }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                @if($product->type)
                    <div class="bg-gradient-to-br from-gray-700/50 to-gray-800/50 rounded-xl p-4 border border-cyan-500/30 hover:shadow-lg hover:border-cyan-400 transition-all duration-300 transform hover:-translate-y-1">
                        <div class="flex items-center space-x-3">
                            <div class="bg-gradient-to-br from-cyan-500 to-blue-600 p-2.5 rounded-lg">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-300 font-medium">Type</p>
                                <p class="text-lg font-bold text-white">{{ $product->type }}</p>
                            </div>
                        </div>
                    </div>
                @endif
                
                @if($product->category)
                    <div class="bg-gradient-to-br from-gray-700/50 to-gray-800/50 rounded-xl p-4 border border-cyan-500/30 hover:shadow-lg hover:border-cyan-400 transition-all duration-300 transform hover:-translate-y-1">
                        <div class="flex items-center space-x-3">
                            <div class="bg-gradient-to-br from-cyan-500 to-blue-600 p-2.5 rounded-lg">
                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-300 font-medium">Category</p>
                                <p class="text-lg font-bold text-white">{{ $product->category }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Quantity -->
                <div class="bg-gradient-to-br from-gray-700/50 to-gray-800/50 rounded-xl p-4 border border-cyan-500/30 hover:shadow-lg hover:border-cyan-400 transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex items-center space-x-3">
                        <div class="bg-gradient-to-br from-cyan-500 to-blue-600 p-2.5 rounded-lg">
                            <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-300 font-medium">Stock Quantity</p>
                            <p class="text-lg font-bold {{ ($product->quantity ?? 0) > 0 ? 'text-cyan-400' : 'text-red-400' }}">
                                {{ $product->quantity ?? 0 }} {{ ($product->quantity ?? 0) == 1 ? 'unit' : 'units' }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Brand -->
                <div class="bg-gradient-to-br from-gray-700/50 to-gray-800/50 rounded-xl p-4 border border-cyan-500/30 hover:shadow-lg hover:border-cyan-400 transition-all duration-300 transform hover:-translate-y-1">
                    <div class="flex items-center space-x-3">
                        <div class="bg-gradient-to-br from-cyan-500 to-blue-600 p-2.5 rounded-lg">
                            <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-300 font-medium">Brand</p>
                            <p class="text-lg font-bold text-white">{{ $product->brand }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="bg-gray-800 rounded-xl p-6 border border-gray-700 shadow-sm">
                <h3 class="text-xl font-bold text-white mb-4 flex items-center">
                    <span class="w-1 h-6 bg-gradient-to-b from-cyan-500 to-blue-500 rounded-full mr-3"></span>
                    About This Laptop
                </h3>
                <p class="text-gray-300 leading-relaxed">{{ $product->description }}</p>
            </div>

            <!-- Out of Stock Warning -->
            @php
                $isOutOfStock = !$product->is_available || ($product->quantity ?? 0) <= 0;
            @endphp
            @if($isOutOfStock)
                <div class="bg-gradient-to-r from-red-500/20 to-orange-500/20 border-l-4 border-red-500 rounded-lg p-5 shadow-sm mb-4">
                    <div class="flex items-start space-x-3">
                        <svg class="h-6 w-6 text-red-400 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <div>
                            <p class="text-red-300 font-semibold mb-1">Out of Stock</p>
                            <p class="text-gray-300 text-sm">This product is currently unavailable for purchase. Please check back later.</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Action Buttons -->
            @if(request('from') !== 'cart')
                @auth
                    @if(auth()->user()->role !== 'admin')
                        <div class="flex space-x-4 pt-2">
                            <form action="{{ route('cart.store', $product) }}" method="POST" class="flex-1">
                                @csrf
                                <button type="submit" 
                                        @if($isOutOfStock) disabled @endif
                                        class="w-full group relative py-4 px-6 rounded-xl font-semibold shadow-lg transition-all duration-200 overflow-hidden @if($isOutOfStock) bg-gray-600 text-gray-400 cursor-not-allowed opacity-50 @else bg-gradient-to-r from-cyan-500 to-blue-500 text-white hover:from-cyan-600 hover:to-blue-600 transform hover:-translate-y-0.5 @endif">
                                    <span class="relative z-10 flex items-center justify-center">
                                        <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                        {{ $isOutOfStock ? 'Out of Stock' : 'Add to Cart' }}
                                    </span>
                                    @if(!$isOutOfStock)
                                        <span class="absolute inset-0 w-3 bg-white opacity-0 group-hover:opacity-20 group-hover:w-full transition-all duration-500"></span>
                                    @endif
                                </button>
                            </form>
                            <form action="{{ route('wishlist.store', $product) }}" method="POST">
                                @csrf
                                <button type="submit" 
                                        @if($isOutOfStock) disabled @endif
                                        class="group py-4 px-6 rounded-xl font-semibold border-2 transition-all duration-200 @if($isOutOfStock) bg-gray-700/50 text-gray-500 cursor-not-allowed opacity-50 border-gray-600/30 @else bg-gray-700 text-cyan-400 hover:bg-gray-600 border-cyan-500/30 hover:border-cyan-400 transform hover:-translate-y-0.5 @endif">
                                    <svg class="h-5 w-5 inline-block @if(!$isOutOfStock) transform group-hover:scale-110 transition-transform duration-200 @endif" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    @else
                    <div class="bg-gray-800/50 border-l-4 border-cyan-500 rounded-lg p-5 shadow-sm">
                        <div class="flex items-start space-x-3">
                            <svg class="h-6 w-6 text-cyan-400 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="text-gray-200 font-medium">Admin accounts cannot add items to cart or wishlist. Switch to a user account to make purchases.</p>
                        </div>
                    </div>
                    @endif
                @else
                    <div class="bg-gray-800/50 border-l-4 border-cyan-500 rounded-lg p-5 shadow-sm">
                        <div class="flex items-start space-x-3">
                            <svg class="h-6 w-6 text-cyan-400 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            <div>
                                <p class="text-gray-200 font-medium mb-1">Please login to add items to cart or wishlist.</p>
                                <a href="{{ route('login') }}" class="text-cyan-400 hover:text-cyan-300 font-semibold underline inline-flex items-center mt-2">
                                    Login Now
                                    <svg class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @endauth
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
    let currentImageIndex = 0;
    const images = @json($product->images ?? []);
    
    function changeMainImage(index) {
        if (images.length === 0) return;
        
        currentImageIndex = index;
        const mainImage = document.getElementById('mainImage');
        if (mainImage) {
            mainImage.src = '{{ asset("storage/") }}/' + images[index];
        }
        
        // Update thumbnail borders
        document.querySelectorAll('.thumbnail-btn').forEach((btn, i) => {
            if (i === index) {
                btn.classList.remove('border-gray-700');
                btn.classList.add('border-cyan-500');
            } else {
                btn.classList.remove('border-cyan-500');
                btn.classList.add('border-gray-700');
            }
        });
    }
    
    function nextImage() {
        if (images.length === 0) return;
        currentImageIndex = (currentImageIndex + 1) % images.length;
        changeMainImage(currentImageIndex);
    }
    
    function previousImage() {
        if (images.length === 0) return;
        currentImageIndex = (currentImageIndex - 1 + images.length) % images.length;
        changeMainImage(currentImageIndex);
    }
    
    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowLeft') previousImage();
        if (e.key === 'ArrowRight') nextImage();
    });
</script>
@endpush
@endsection

