@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-white mb-8">Shopping Cart</h1>
    
    @if($cartItems->count() > 0)
        <div class="bg-gray-800 shadow-xl rounded-2xl overflow-hidden border border-cyan-500/30">
            <div class="divide-y divide-gray-700">
                @foreach($cartItems as $item)
                    <div class="p-6 hover:bg-gray-700/50 transition-colors duration-200">
                        <div class="flex flex-col md:flex-row gap-6 items-start md:items-center">
                            <!-- Product Image & Info -->
                            <div class="flex items-center space-x-4 flex-1 min-w-0">
                                @if($item->product->images && count($item->product->images) > 0)
                                    <img src="{{ asset('storage/' . $item->product->images[0]) }}" alt="{{ $item->product->title }}" class="w-24 h-24 md:w-28 md:h-28 object-cover rounded-xl shadow-md flex-shrink-0">
                                @else
                                    <div class="w-24 h-24 md:w-28 md:h-28 bg-gradient-to-br from-gray-700 to-gray-800 rounded-xl flex items-center justify-center flex-shrink-0 border border-cyan-500/30">
                                        <svg class="h-12 w-12 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                @endif
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-lg md:text-xl font-bold text-white mb-1 truncate">{{ $item->product->title }}</h3>
                                    <p class="text-sm text-gray-400 mb-2">{{ $item->product->brand }}</p>
                                    <div class="flex items-center space-x-4 text-sm text-gray-300 mb-2">
                                        <span class="font-semibold text-cyan-400">Unit: ₱{{ number_format($item->product->price, 2) }}</span>
                                    </div>
                                    <a href="{{ route('products.show', ['product' => $item->product, 'from' => 'cart']) }}" class="inline-flex items-center px-4 py-1.5 bg-gradient-to-r from-cyan-500 via-blue-500 to-cyan-600 text-white rounded-lg hover:from-cyan-600 hover:to-blue-600 font-medium text-xs shadow-md hover:shadow-lg transition-all duration-200">
                                        <svg class="h-3.5 w-3.5 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        View Details
                                    </a>
                                </div>
                            </div>
                            
                            <!-- Quantity Control -->
                            <div class="flex items-center space-x-4">
                                <div class="flex flex-col items-center">
                                    <label class="text-xs text-gray-400 mb-1 font-medium">Quantity</label>
                                    <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center space-x-2">
                                        @csrf
                                        @method('PUT')
                                        <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="w-20 px-3 py-2 border-2 border-cyan-500/30 bg-gray-700 text-white rounded-lg text-center font-semibold focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 transition-all duration-200">
                                        <button type="submit" class="px-4 py-2 bg-gradient-to-r from-cyan-500 via-blue-500 to-cyan-600 text-white rounded-lg hover:from-cyan-600 hover:to-blue-600 font-medium shadow-md hover:shadow-lg transition-all duration-200 text-sm">
                                            Update
                                        </button>
                                    </form>
                                </div>
                                
                                <!-- Subtotal -->
                                <div class="flex flex-col items-end min-w-[120px]">
                                    <label class="text-xs text-gray-400 mb-1 font-medium">Subtotal</label>
                                    <span class="text-xl md:text-2xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-400">
                                        ₱{{ number_format($item->product->price * $item->quantity, 2) }}
                                    </span>
                                </div>
                                
                                <!-- Remove Button -->
                                <div class="flex flex-col items-center">
                                    <label class="text-xs text-gray-400 mb-1 font-medium invisible">Action</label>
                                    <form action="{{ route('cart.destroy', $item) }}" method="POST" class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-red-400 hover:bg-red-500/20 rounded-lg transition-all duration-200" title="Remove from cart">
                                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <!-- Total Section -->
            <div class="p-6 bg-gradient-to-br from-gray-800/90 via-gray-800/80 to-gray-800/90 border-t-2 border-cyan-500/30">
                <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-6">
                    <div class="text-center md:text-left">
                        <p class="text-sm text-gray-300 mb-1">Total Items: <span class="font-semibold text-white">{{ $cartItems->sum('quantity') }}</span></p>
                        <p class="text-sm text-gray-300">Items Count: <span class="font-semibold text-white">{{ $cartItems->count() }}</span></p>
                    </div>
                    <div class="text-center md:text-right">
                        <p class="text-sm text-gray-300 mb-2">Grand Total</p>
                        <span class="text-3xl md:text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 via-blue-400 to-cyan-500">
                            ₱{{ number_format($total, 2) }}
                        </span>
                    </div>
                </div>
                <a href="{{ route('orders.create') }}" class="block w-full bg-gradient-to-r from-cyan-500 via-blue-500 to-cyan-600 text-white text-center py-4 px-6 rounded-xl hover:from-cyan-600 hover:via-blue-600 hover:to-cyan-700 font-bold text-lg shadow-xl hover:shadow-2xl transition-all duration-200 transform hover:-translate-y-0.5">
                    <span class="flex items-center justify-center">
                        <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Proceed to Checkout
                    </span>
                </a>
            </div>
        </div>
    @else
        <div class="text-center py-12 bg-gray-800 rounded-2xl border border-cyan-500/30 p-12">
            <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <p class="text-gray-300 text-lg mb-4">Your cart is empty.</p>
            <a href="{{ route('products.index') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-cyan-500 via-blue-500 to-cyan-600 text-white rounded-xl hover:from-cyan-600 hover:to-blue-600 font-semibold shadow-md hover:shadow-lg transition-all duration-200">
                Continue Shopping
            </a>
        </div>
    @endif
</div>
@endsection

