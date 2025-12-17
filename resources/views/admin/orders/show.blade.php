@extends('layouts.admin')

@section('title', 'Order Details')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center text-cyan-400 hover:text-cyan-300 mb-4 transition-colors duration-200 group">
            <svg class="h-5 w-5 mr-2 transform group-hover:-translate-x-1 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span class="font-medium">Back to Orders</span>
        </a>
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-4xl font-extrabold bg-gradient-to-r from-cyan-400 via-blue-400 to-cyan-500 bg-clip-text text-transparent mb-2">
                    Order Details
                </h1>
                <p class="text-gray-400">Order #{{ $order->order_number }}</p>
            </div>
            <div class="flex flex-col items-start md:items-end gap-2">
                <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" class="inline relative">
                    @csrf
                    @method('PUT')
                    <div class="relative">
                        <select name="status" onchange="this.form.submit()" 
                            id="status-select"
                            class="px-5 py-2.5 pr-10 rounded-xl border-2 font-semibold text-sm shadow-lg transition-all duration-200 focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-900 focus:outline-none cursor-pointer appearance-none backdrop-blur-sm
                            @if($order->status === 'completed') text-green-400 border-green-500/50 bg-green-500/20 hover:bg-green-500/30 focus:border-green-400 focus:ring-green-500/50
                            @elseif($order->status === 'processing') text-cyan-400 border-cyan-500/50 bg-cyan-500/20 hover:bg-cyan-500/30 focus:border-cyan-400 focus:ring-cyan-500/50
                            @elseif($order->status === 'cancelled') text-red-400 border-red-500/50 bg-red-500/20 hover:bg-red-500/30 focus:border-red-400 focus:ring-red-500/50
                            @else text-yellow-400 border-yellow-500/50 bg-yellow-500/20 hover:bg-yellow-500/30 focus:border-yellow-400 focus:ring-yellow-500/50
                            @endif">
                            <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <svg class="h-5 w-5 
                                @if($order->status === 'completed') text-green-400
                                @elseif($order->status === 'processing') text-cyan-400
                                @elseif($order->status === 'cancelled') text-red-400
                                @else text-yellow-400
                                @endif" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </div>
                </form>
                <p class="text-sm text-gray-400">{{ $order->created_at->format('M d, Y H:i') }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Order Items & Information -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Order Items -->
            <div class="bg-gray-800/50 backdrop-blur-sm shadow-2xl rounded-2xl overflow-hidden border border-gray-700/50 hover:border-cyan-500/30 transition-all duration-300">
                <div class="bg-gradient-to-r from-cyan-500 via-blue-500 to-cyan-600 px-6 py-4">
                    <h2 class="text-xl font-bold text-white flex items-center">
                        <svg class="h-5 w-5 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        Order Items
                    </h2>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @foreach($order->items as $item)
                            <div class="flex flex-col p-4 rounded-xl bg-gray-700/30 border border-gray-600/50 hover:border-cyan-500/50 hover:bg-gray-700/50 transition-all duration-200">
                                @if($item->product->images && count($item->product->images) > 0)
                                    <img src="{{ asset('storage/' . $item->product->images[0]) }}" 
                                         alt="{{ $item->product->title }}" 
                                         class="w-full h-48 object-cover rounded-xl mb-4 ring-2 ring-gray-600/50 hover:ring-cyan-500/50 transition-all duration-200">
                                @else
                                    <div class="w-full h-48 bg-gradient-to-br from-cyan-500/20 to-blue-500/20 rounded-xl flex items-center justify-center mb-4 border border-cyan-500/30">
                                        <svg class="h-16 w-16 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                @endif
                                <div class="flex-1 min-w-0 mb-4">
                                    <h3 class="text-lg font-bold text-white mb-1">{{ $item->product->title }}</h3>
                                    <p class="text-sm text-gray-400 mb-2">{{ $item->product->brand }}</p>
                                    <p class="text-sm text-gray-300">Quantity: <span class="font-semibold text-cyan-400">{{ $item->quantity }}</span> × <span class="font-semibold text-gray-200">₱{{ number_format($item->price, 2) }}</span></p>
                                </div>
                                <div class="text-left">
                                    <p class="text-xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 via-blue-400 to-cyan-500">
                                        ₱{{ number_format($item->price * $item->quantity, 2) }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Customer & Shipping Information -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-gray-800/50 backdrop-blur-sm shadow-2xl rounded-2xl overflow-hidden border border-gray-700/50 hover:border-cyan-500/30 transition-all duration-300">
                    <div class="bg-gradient-to-r from-cyan-500 via-blue-500 to-cyan-600 px-6 py-4">
                        <h2 class="text-xl font-bold text-white flex items-center">
                            <svg class="h-5 w-5 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Customer Information
                        </h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="bg-gray-700/30 p-4 rounded-xl border border-gray-600/30">
                            <label class="text-xs font-semibold text-gray-400 uppercase tracking-wide block mb-2">Name</label>
                            <p class="text-base font-semibold text-white">{{ $order->user->name }}</p>
                        </div>
                        <div class="bg-gray-700/30 p-4 rounded-xl border border-gray-600/30">
                            <label class="text-xs font-semibold text-gray-400 uppercase tracking-wide block mb-2">Email</label>
                            <p class="text-base text-white mt-1 flex items-center">
                                <svg class="h-4 w-4 mr-2 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                {{ $order->email }}
                            </p>
                        </div>
                        <div class="bg-gray-700/30 p-4 rounded-xl border border-gray-600/30">
                            <label class="text-xs font-semibold text-gray-400 uppercase tracking-wide block mb-2">Phone</label>
                            <p class="text-base text-white mt-1 flex items-center">
                                <svg class="h-4 w-4 mr-2 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                {{ $order->phone }}
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gray-800/50 backdrop-blur-sm shadow-2xl rounded-2xl overflow-hidden border border-gray-700/50 hover:border-cyan-500/30 transition-all duration-300">
                    <div class="bg-gradient-to-r from-cyan-500 via-blue-500 to-cyan-600 px-6 py-4">
                        <h2 class="text-xl font-bold text-white flex items-center">
                            <svg class="h-5 w-5 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            Shipping Information
                        </h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="bg-gray-700/30 p-4 rounded-xl border border-gray-600/30">
                            <label class="text-xs font-semibold text-gray-400 uppercase tracking-wide block mb-2">Name</label>
                            <p class="text-base font-semibold text-white">{{ $order->first_name }} {{ $order->last_name }}</p>
                        </div>
                        <div class="bg-gray-700/30 p-4 rounded-xl border border-gray-600/30">
                            <label class="text-xs font-semibold text-gray-400 uppercase tracking-wide block mb-2">Address</label>
                            <p class="text-base text-white mt-1">{{ $order->address }}</p>
                        </div>
                        <div class="bg-gray-700/30 p-4 rounded-xl border border-gray-600/30">
                            <label class="text-xs font-semibold text-gray-400 uppercase tracking-wide block mb-2">City, State, Zip</label>
                            <p class="text-base text-white mt-1">{{ $order->city }}, {{ $order->state }} {{ $order->zip_code }}</p>
                        </div>
                        <div class="bg-gray-700/30 p-4 rounded-xl border border-gray-600/30">
                            <label class="text-xs font-semibold text-gray-400 uppercase tracking-wide block mb-2">Country</label>
                            <p class="text-base text-white mt-1">{{ $order->country }}</p>
                        </div>
                        @if($order->notes)
                            <div class="pt-4 border-t border-gray-700">
                                <label class="text-xs font-semibold text-gray-400 uppercase tracking-wide block mb-2">Additional Notes</label>
                                <p class="text-base text-white mt-2 bg-gray-700/30 p-3 rounded-xl border border-gray-600/30">{{ $order->notes }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
            <div class="bg-gray-800/50 backdrop-blur-sm shadow-2xl rounded-2xl overflow-hidden border border-gray-700/50 hover:border-cyan-500/30 transition-all duration-300">
                <div class="bg-gradient-to-r from-cyan-500 via-blue-500 to-cyan-600 px-6 py-4">
                    <h2 class="text-xl font-bold text-white flex items-center">
                        <svg class="h-5 w-5 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                        Order Summary
                    </h2>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex justify-between items-center py-2">
                        <span class="text-gray-400 font-medium">Subtotal:</span>
                        <span class="text-lg font-bold text-white">₱{{ number_format($order->total_amount - ($order->delivery_fee ?? 0), 2) }}</span>
                    </div>
                    @if($order->delivery_fee > 0)
                        <div class="flex justify-between items-center py-2">
                            <span class="text-gray-400 font-medium">Delivery Fee:</span>
                            <span class="text-lg font-bold text-white">₱{{ number_format($order->delivery_fee, 2) }}</span>
                        </div>
                    @endif
                    <div class="pt-4 border-t-2 border-gray-700">
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-xl font-bold text-white">Total Amount:</span>
                            <span class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 via-blue-400 to-cyan-500">
                                ₱{{ number_format($order->total_amount, 2) }}
                            </span>
                        </div>
                    </div>
                    <div class="pt-4 border-t border-gray-700">
                        <label class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-3 block">Payment Method</label>
                        <div class="inline-flex items-center px-4 py-2.5 rounded-xl font-semibold text-sm backdrop-blur-sm
                            {{ $order->payment_method === 'cod' ? 'bg-gradient-to-r from-cyan-500/20 to-blue-500/20 text-cyan-400 border border-cyan-500/30' : 'bg-gradient-to-r from-green-500/20 to-emerald-500/20 text-green-400 border border-green-500/30' }}">
                            <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                @if($order->payment_method === 'cod')
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                @else
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                @endif
                            </svg>
                            {{ $order->payment_method === 'cod' ? 'Cash on Delivery' : 'Credit/Debit Card' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    /* Custom dropdown styling for dark theme */
    #status-select option {
        background-color: #1f2937;
        color: #ffffff;
        padding: 0.5rem;
    }
    
    #status-select option[value="pending"] {
        background-color: #78350f;
        color: #fbbf24;
    }
    
    #status-select option[value="processing"] {
        background-color: #164e63;
        color: #22d3ee;
    }
    
    #status-select option[value="completed"] {
        background-color: #14532d;
        color: #4ade80;
    }
    
    #status-select option[value="cancelled"] {
        background-color: #7f1d1d;
        color: #f87171;
    }
    
    #status-select option:checked {
        font-weight: 700;
    }
</style>
@endpush
@endsection

