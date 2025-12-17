@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-4xl font-extrabold text-white mb-8">
        <span class="bg-gradient-to-r from-cyan-400 via-blue-400 to-cyan-500 bg-clip-text text-transparent">My Orders</span>
    </h1>
    
    @if($orders->count() > 0)
        <div class="space-y-4">
            @foreach($orders as $order)
                <div class="bg-gray-800/50 backdrop-blur-sm shadow-2xl rounded-2xl overflow-hidden border border-gray-700/50 hover:border-cyan-500/30 transition-all duration-300">
                    <div class="p-6">
                        <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-4 mb-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <h3 class="text-lg font-bold text-white">Order #{{ $order->order_number }}</h3>
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold border backdrop-blur-sm
                                        @if($order->status === 'completed') bg-gradient-to-r from-green-500/20 to-emerald-500/20 text-green-400 border-green-500/30
                                        @elseif($order->status === 'pending') bg-gradient-to-r from-yellow-500/20 to-orange-500/20 text-yellow-400 border-yellow-500/30
                                        @elseif($order->status === 'processing') bg-gradient-to-r from-cyan-500/20 to-blue-500/20 text-cyan-400 border-cyan-500/30
                                        @else bg-gradient-to-r from-gray-500/20 to-gray-500/20 text-gray-400 border-gray-500/30
                                        @endif">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </div>
                                <p class="text-sm text-gray-400">{{ $order->created_at->format('M d, Y h:i A') }}</p>
                            </div>
                        </div>
                        <div class="mb-4 space-y-2">
                            <p class="text-gray-300">
                                <span class="font-semibold text-gray-400">Total:</span> 
                                <span class="text-xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 via-blue-400 to-cyan-500 ml-2">
                                    ₱{{ number_format($order->total_amount, 2) }}
                                </span>
                            </p>
                            <p class="text-gray-300">
                                <span class="font-semibold text-gray-400">Items:</span> 
                                <span class="text-white ml-2">{{ $order->items->count() }}</span>
                            </p>
                        </div>
                        <a href="{{ route('orders.show', $order) }}" class="inline-flex items-center text-cyan-400 hover:text-cyan-300 font-semibold transition-colors duration-200 group">
                            View Details
                            <svg class="ml-2 h-4 w-4 transform group-hover:translate-x-1 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="mt-8">
            {{ $orders->links() }}
        </div>
    @else
        <div class="text-center py-16">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-cyan-500/20 to-blue-500/20 rounded-2xl mb-6 border border-cyan-500/30">
                <svg class="h-12 w-12 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
            </div>
            <p class="text-gray-400 text-lg mb-6">You have no orders yet.</p>
            <a href="{{ route('products.index') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-cyan-500 to-blue-500 text-white rounded-xl hover:from-cyan-600 hover:to-blue-600 font-semibold shadow-lg hover:shadow-xl transition-all duration-200">
                Start Shopping
                <svg class="ml-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
            </a>
        </div>
    @endif
</div>
@endsection

