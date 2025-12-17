@extends('layouts.app')

@section('title', 'Wishlist')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-4xl font-extrabold text-white mb-8">
        <span class="bg-gradient-to-r from-cyan-400 via-blue-400 to-cyan-500 bg-clip-text text-transparent">My Wishlist</span>
    </h1>
    
    @if($wishlistItems->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($wishlistItems as $item)
                <div class="group bg-gray-800 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden border border-cyan-500/30 transform hover:-translate-y-2 hover:border-cyan-400">
                    <!-- Image Section -->
                    <div class="relative h-48 overflow-hidden bg-gradient-to-br from-gray-700 to-gray-800">
                        @if($item->product->images && count($item->product->images) > 0)
                            <img src="{{ asset('storage/' . $item->product->images[0]) }}" 
                                 alt="{{ $item->product->title }}" 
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
                                {{ $item->product->is_available && ($item->product->quantity ?? 0) > 0 ? 'bg-gradient-to-r from-cyan-500/20 to-blue-500/20 text-cyan-300 border border-cyan-500/30' : 'bg-gradient-to-r from-gray-700 to-gray-600 text-gray-300 border border-gray-600' }}">
                                {{ $item->product->is_available && ($item->product->quantity ?? 0) > 0 ? 'Available' : 'Out of Stock' }}
                            </span>
                        </div>
                    </div>

                    <!-- Content Section -->
                    <div class="p-6">
                        <!-- Title -->
                        <h3 class="text-xl font-bold text-white mb-2 line-clamp-1 group-hover:text-cyan-400 transition-colors duration-200">
                            {{ $item->product->title }}
                        </h3>

                        <!-- Brand -->
                        <div class="flex items-center text-gray-300 mb-4">
                            <svg class="h-4 w-4 mr-1.5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                            <span class="text-sm">{{ $item->product->brand }}</span>
                        </div>

                        <!-- Price -->
                        <div class="mb-4">
                            <span class="text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-400">
                                ₱{{ number_format($item->product->price, 2) }}
                            </span>
                        </div>

                        <!-- Stock -->
                        <div class="mb-4">
                            <div class="flex items-center text-sm">
                                <svg class="h-4 w-4 mr-1.5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                                <span class="text-gray-400 mr-2">Stock:</span>
                                <span class="font-semibold {{ ($item->product->quantity ?? 0) > 0 ? 'text-cyan-400' : 'text-red-400' }}">
                                    {{ $item->product->quantity ?? 0 }} units
                                </span>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex space-x-2 pt-4 border-t border-gray-700">
                            <a href="{{ route('products.show', $item->product) }}" 
                               class="flex-1 inline-flex items-center justify-center px-4 py-2.5 bg-gradient-to-r from-cyan-500 via-blue-500 to-cyan-600 text-white rounded-lg hover:from-cyan-600 hover:to-blue-600 font-medium text-sm shadow-md hover:shadow-lg transition-all duration-200">
                                View Details
                            </a>
                            @php
                                $isOutOfStock = !$item->product->is_available || ($item->product->quantity ?? 0) <= 0;
                            @endphp
                            <form action="{{ route('cart.store', $item->product) }}" method="POST" class="inline">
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
                            <form action="{{ route('wishlist.destroy', $item) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="inline-flex items-center justify-center px-4 py-2.5 bg-gray-700 text-red-400 rounded-lg hover:bg-red-500/20 border border-red-500/30 hover:border-red-400 transition-all duration-200"
                                        title="Remove from Wishlist">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-16">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-cyan-500/20 to-blue-500/20 rounded-2xl mb-6 border border-cyan-500/30">
                <svg class="h-12 w-12 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                </svg>
            </div>
            <p class="text-gray-400 text-lg mb-6">Your wishlist is empty.</p>
            <a href="{{ route('products.index') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-cyan-500 to-blue-500 text-white rounded-xl hover:from-cyan-600 hover:to-blue-600 font-semibold shadow-lg hover:shadow-xl transition-all duration-200">
                Browse Laptops
                <svg class="ml-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
            </a>
        </div>
    @endif
</div>
@endsection

