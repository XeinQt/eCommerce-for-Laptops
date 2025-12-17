@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-white mb-2">Checkout</h1>
        <p class="text-gray-400">Complete your order and shipping information</p>
    </div>
    
    <div class="flex flex-col gap-8">
        <!-- Order Summary Card -->
        <div>
            <div class="flex items-center space-x-3 mb-4">
                <div class="bg-gradient-to-br from-cyan-500 to-blue-600 p-2.5 rounded-xl shadow-lg">
                    <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-white">Order Summary</h2>
            </div>
            <div class="bg-gradient-to-br from-gray-800 via-gray-800/95 to-gray-800 shadow-2xl rounded-2xl p-6 border border-cyan-500/30 backdrop-blur-sm">
                <div class="space-y-4 mb-4">
                    @foreach($cartItems as $item)
                        <div class="flex gap-4 items-center pb-4 border-b border-gray-700/50 last:border-0 last:pb-0">
                            <!-- Product Image -->
                            <div class="flex-shrink-0">
                                @if($item->product->images && count($item->product->images) > 0)
                                    <img src="{{ asset('storage/' . $item->product->images[0]) }}" 
                                         alt="{{ $item->product->title }}" 
                                         class="w-24 h-24 md:w-28 md:h-28 object-cover rounded-xl border-2 border-cyan-500/30 shadow-lg hover:border-cyan-400 transition-all duration-200">
                                @else
                                    <div class="w-24 h-24 md:w-28 md:h-28 bg-gradient-to-br from-gray-700 to-gray-800 rounded-xl flex items-center justify-center border-2 border-cyan-500/30 shadow-lg">
                                        <svg class="h-12 w-12 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <!-- Product Info -->
                            <div class="flex-1 min-w-0">
                                <h4 class="font-bold text-white mb-1.5 text-lg">{{ $item->product->title }}</h4>
                                <p class="text-sm text-gray-400 mb-2 flex items-center">
                                    <span class="mr-2">Quantity:</span>
                                    <span class="font-semibold text-cyan-400">{{ $item->quantity }} × ₱{{ number_format($item->product->price, 2) }}</span>
                                </p>
                                <div class="flex items-center justify-between">
                                    <span class="text-xs text-gray-500">Subtotal</span>
                                    <span class="text-xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 via-blue-400 to-cyan-500">₱{{ number_format($item->product->price * $item->quantity, 2) }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <div class="mt-6 pt-6 border-t-2 border-cyan-500/30">
                    <div class="space-y-3">
                        <div class="flex justify-between items-center py-2">
                            <span class="text-gray-300 font-medium flex items-center">
                                <svg class="h-4 w-4 mr-2 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                                Subtotal
                            </span>
                            <span class="font-bold text-white text-lg">₱{{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2" id="deliveryFeeDisplay">
                            <span class="text-gray-300 font-medium flex items-center">
                                <svg class="h-4 w-4 mr-2 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                </svg>
                                Delivery Fee
                            </span>
                            <span class="font-bold text-white text-lg" id="deliveryFeeAmount">₱{{ number_format($defaultDeliveryFee, 2) }}</span>
                        </div>
                    </div>
                    <div class="flex justify-between items-center pt-4 mt-4 border-t-2 border-cyan-500/50 bg-gradient-to-r from-cyan-500/10 via-blue-500/10 to-cyan-500/10 -mx-6 px-6 py-4 rounded-b-2xl">
                        <span class="text-xl font-bold text-white">Total Amount</span>
                        <span class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 via-blue-400 to-cyan-500" id="totalAmount">₱{{ number_format($subtotal + $defaultDeliveryFee, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Shipping Information Card -->
        <div>
            <div class="flex items-center space-x-3 mb-6">
                <div class="bg-gradient-to-br from-cyan-500 to-blue-600 p-2.5 rounded-xl shadow-lg">
                    <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-white">Shipping Information</h2>
            </div>
            
            <form action="{{ route('orders.store') }}" method="POST" class="bg-gradient-to-br from-gray-800 via-gray-800/95 to-gray-800 shadow-2xl rounded-2xl p-8 border border-cyan-500/30 backdrop-blur-sm">
                @csrf
                <div class="space-y-6">
                    <!-- Personal Information Section -->
                    <div class="pb-8 border-b border-gray-700/50">
                        <div class="flex items-center space-x-3 mb-6">
                            <div class="bg-gradient-to-br from-cyan-500/20 to-blue-500/20 p-2 rounded-lg border border-cyan-500/30">
                                <svg class="h-5 w-5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-white">Personal Information</h3>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="first_name" class="block text-sm font-semibold text-gray-300 mb-2 flex items-center">
                                    <svg class="h-4 w-4 mr-1.5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    First Name
                                </label>
                                @php
                                    $fullName = old('first_name', auth()->user()->name ?? '');
                                    $nameParts = explode(' ', $fullName, 2);
                                    $firstName = $nameParts[0] ?? '';
                                    $lastName = $nameParts[1] ?? '';
                                @endphp
                                <input type="text" name="first_name" id="first_name" required value="{{ old('first_name', $firstName) }}" 
                                       class="w-full rounded-xl border-2 border-gray-600 bg-gray-700 px-4 py-3 text-sm font-medium text-white placeholder-gray-400 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400" 
                                       placeholder="Enter your first name">
                                @error('first_name')
                                    <p class="mt-1.5 text-sm text-red-400 flex items-center">
                                        <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                            <div>
                                <label for="last_name" class="block text-sm font-semibold text-gray-300 mb-2 flex items-center">
                                    <svg class="h-4 w-4 mr-1.5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    Last Name
                                </label>
                                <input type="text" name="last_name" id="last_name" required value="{{ old('last_name', $lastName) }}" 
                                       class="w-full rounded-xl border-2 border-gray-600 bg-gray-700 px-4 py-3 text-sm font-medium text-white placeholder-gray-400 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400" 
                                       placeholder="Enter your last name">
                                @error('last_name')
                                    <p class="mt-1.5 text-sm text-red-400 flex items-center">
                                        <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>
                        <div class="mt-4">
                            <label for="email" class="block text-sm font-semibold text-gray-300 mb-2 flex items-center">
                                <svg class="h-4 w-4 mr-1.5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                Email Address
                            </label>
                            <input type="email" name="email" id="email" required value="{{ old('email', auth()->user()->email) }}" 
                                   class="w-full rounded-xl border-2 border-gray-600 bg-gray-700 px-4 py-3 text-sm font-medium text-white placeholder-gray-400 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400" 
                                   placeholder="your.email@example.com">
                            @error('email')
                                <p class="mt-1.5 text-sm text-red-400 flex items-center">
                                    <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                        <div class="mt-4">
                            <label for="phone" class="block text-sm font-semibold text-gray-300 mb-2 flex items-center">
                                <svg class="h-4 w-4 mr-1.5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                Phone Number
                            </label>
                            <input type="text" name="phone" id="phone" required value="{{ old('phone') }}" 
                                   class="w-full rounded-xl border-2 border-gray-600 bg-gray-700 px-4 py-3 text-sm font-medium text-white placeholder-gray-400 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400" 
                                   placeholder="+63 912 345 6789">
                            @error('phone')
                                <p class="mt-1.5 text-sm text-red-400 flex items-center">
                                    <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>

                    <!-- Address Information Section -->
                    <div class="pb-8 border-b border-gray-700/50">
                        <div class="flex items-center space-x-3 mb-6">
                            <div class="bg-gradient-to-br from-cyan-500/20 to-blue-500/20 p-2 rounded-lg border border-cyan-500/30">
                                <svg class="h-5 w-5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-white">Delivery Address</h3>
                        </div>
                        <div class="mb-4">
                            <label for="address" class="block text-sm font-semibold text-gray-300 mb-2 flex items-center">
                                <svg class="h-4 w-4 mr-1.5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                Street Address
                            </label>
                            <textarea name="address" id="address" required rows="3" 
                                      class="w-full rounded-xl border-2 border-gray-600 bg-gray-700 px-4 py-3 text-sm font-medium text-white placeholder-gray-400 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400 resize-none" 
                                      placeholder="Enter your complete street address">{{ old('address') }}</textarea>
                            @error('address')
                                <p class="mt-1.5 text-sm text-red-400 flex items-center">
                                    <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="city" class="block text-sm font-semibold text-gray-300 mb-2 flex items-center">
                                    <svg class="h-4 w-4 mr-1.5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                    City
                                </label>
                                <input type="text" name="city" id="city" required value="{{ old('city') }}" 
                                       class="w-full rounded-xl border-2 border-gray-600 bg-gray-700 px-4 py-3 text-sm font-medium text-white placeholder-gray-400 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400" 
                                       placeholder="Enter city">
                                @error('city')
                                    <p class="mt-1.5 text-sm text-red-400 flex items-center">
                                        <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                            <div>
                                <label for="zip_code" class="block text-sm font-semibold text-gray-300 mb-2 flex items-center">
                                    <svg class="h-4 w-4 mr-1.5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    Zip Code
                                </label>
                                <input type="text" name="zip_code" id="zip_code" required value="{{ old('zip_code') }}" 
                                       class="w-full rounded-xl border-2 border-gray-600 bg-gray-700 px-4 py-3 text-sm font-medium text-white placeholder-gray-400 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400" 
                                       placeholder="1234">
                                @error('zip_code')
                                    <p class="mt-1.5 text-sm text-red-400 flex items-center">
                                        <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>
                        <div class="mt-4">
                            <label for="state" class="block text-sm font-semibold text-gray-300 mb-2 flex items-center">
                                <svg class="h-4 w-4 mr-1.5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9" />
                                </svg>
                                State/Province
                            </label>
                            <input type="text" name="state" id="state" value="{{ old('state') }}" 
                                   class="w-full rounded-xl border-2 border-gray-600 bg-gray-700 px-4 py-3 text-sm font-medium text-white placeholder-gray-400 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400" 
                                   placeholder="Enter state or province (optional)">
                        </div>
                        <div class="mt-4">
                            <label for="country" class="block text-sm font-semibold text-gray-300 mb-2 flex items-center">
                                <svg class="h-4 w-4 mr-1.5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Country
                            </label>
                            <input type="text" name="country" id="country" value="{{ old('country', 'Philippines') }}" 
                                   class="w-full rounded-xl border-2 border-gray-600 bg-gray-700 px-4 py-3 text-sm font-medium text-white placeholder-gray-400 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400" 
                                   placeholder="Country">
                        </div>
                    </div>
                    <!-- Delivery & Payment Section -->
                    <div class="pb-8 border-b border-gray-700/50">
                        <div class="flex items-center space-x-3 mb-6">
                            <div class="bg-gradient-to-br from-cyan-500/20 to-blue-500/20 p-2 rounded-lg border border-cyan-500/30">
                                <svg class="h-5 w-5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-white">Payment & Delivery</h3>
                        </div>
                        
                        <!-- Delivery Fee -->
                        <div class="mb-6 p-4 bg-gradient-to-r from-cyan-500/10 via-blue-500/10 to-cyan-500/10 rounded-xl border border-cyan-500/20">
                            <label class="block text-sm font-semibold text-gray-300 mb-3 flex items-center">
                                <svg class="h-4 w-4 mr-1.5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                </svg>
                                Delivery Fee
                            </label>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <span class="text-cyan-400 font-bold text-xl mr-2">₱</span>
                                    <span class="text-white font-bold text-2xl">{{ number_format($defaultDeliveryFee, 2) }}</span>
                                </div>
                                <span class="px-3 py-1 bg-cyan-500/20 text-cyan-300 text-xs font-semibold rounded-full border border-cyan-500/30">Fixed Fee</span>
                            </div>
                            <input type="hidden" name="delivery_fee" value="{{ $defaultDeliveryFee }}">
                        </div>

                        <!-- Payment Method -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-300 mb-3 flex items-center">
                                <svg class="h-4 w-4 mr-1.5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                </svg>
                                Payment Method
                            </label>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <label class="relative flex items-center p-4 border-2 border-gray-600 bg-gray-700/50 rounded-xl cursor-pointer hover:border-cyan-400 transition-all duration-200 payment-method-option">
                                <input type="radio" 
                                       name="payment_method" 
                                       value="cod" 
                                       {{ old('payment_method', 'cod') == 'cod' ? 'checked' : '' }}
                                       class="sr-only peer">
                                <div class="flex items-center space-x-3 w-full">
                                    <div class="flex-shrink-0 w-5 h-5 border-2 border-gray-500 rounded-full peer-checked:border-cyan-500 peer-checked:bg-cyan-500 flex items-center justify-center transition-all duration-200">
                                        <div class="w-3 h-3 bg-white rounded-full hidden peer-checked:block"></div>
                                    </div>
                                    <div class="flex-1">
                                        <div class="font-semibold text-white">Cash on Delivery</div>
                                        <div class="text-xs text-gray-400">Pay when you receive</div>
                                    </div>
                                    <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                </div>
                            </label>
                            
                            <label class="relative flex items-center p-4 border-2 border-gray-600 bg-gray-700/50 rounded-xl cursor-pointer hover:border-cyan-400 transition-all duration-200 payment-method-option">
                                <input type="radio" 
                                       name="payment_method" 
                                       value="card" 
                                       {{ old('payment_method') == 'card' ? 'checked' : '' }}
                                       class="sr-only peer">
                                <div class="flex items-center space-x-3 w-full">
                                    <div class="flex-shrink-0 w-5 h-5 border-2 border-gray-500 rounded-full peer-checked:border-cyan-500 peer-checked:bg-cyan-500 flex items-center justify-center transition-all duration-200">
                                        <div class="w-3 h-3 bg-white rounded-full hidden peer-checked:block"></div>
                                    </div>
                                    <div class="flex-1">
                                        <div class="font-semibold text-white">Credit/Debit Card</div>
                                        <div class="text-xs text-gray-400">Pay online</div>
                                    </div>
                                    <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                    </svg>
                                </div>
                            </label>
                            
                            <label class="relative flex items-center p-4 border-2 border-gray-600 bg-gray-700/50 rounded-xl cursor-pointer hover:border-cyan-400 transition-all duration-200 payment-method-option">
                                <input type="radio" 
                                       name="payment_method" 
                                       value="ewallet" 
                                       {{ old('payment_method') == 'ewallet' ? 'checked' : '' }}
                                       class="sr-only peer">
                                <div class="flex items-center space-x-3 w-full">
                                    <div class="flex-shrink-0 w-5 h-5 border-2 border-gray-500 rounded-full peer-checked:border-cyan-500 peer-checked:bg-cyan-500 flex items-center justify-center transition-all duration-200">
                                        <div class="w-3 h-3 bg-white rounded-full hidden peer-checked:block"></div>
                                    </div>
                                    <div class="flex-1">
                                        <div class="font-semibold text-white">E-Wallet</div>
                                        <div class="text-xs text-gray-400">Pay via wallet</div>
                                    </div>
                                    <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                            </label>
                        </div>
                        @error('payment_method')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                        </div>
                    </div>

                    <!-- Additional Notes -->
                    <div class="pt-2">
                        <label for="notes" class="block text-sm font-semibold text-gray-300 mb-2 flex items-center">
                            <svg class="h-4 w-4 mr-1.5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Additional Notes (Optional)
                        </label>
                        <textarea name="notes" id="notes" rows="3" 
                                  class="w-full rounded-xl border-2 border-gray-600 bg-gray-700 px-4 py-3 text-sm font-medium text-white placeholder-gray-400 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400 resize-none" 
                                  placeholder="Any special instructions or notes for your order...">{{ old('notes') }}</textarea>
                    </div>
                    
                    <!-- Submit Button -->
                    <div class="pt-6 mt-6 border-t border-gray-700/50">
                        <button type="submit" class="w-full bg-gradient-to-r from-cyan-500 via-blue-500 to-cyan-600 text-white py-4 px-6 rounded-xl hover:from-cyan-600 hover:via-blue-600 hover:to-cyan-700 font-bold text-lg shadow-xl hover:shadow-2xl transition-all duration-200 flex items-center justify-center transform hover:-translate-y-0.5 group">
                            <svg class="h-6 w-6 mr-2 group-hover:scale-110 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Place Order</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('styles')
<style>
    .payment-method-option input:checked ~ div .w-5 {
        border-color: rgb(6 182 212);
        background-color: rgb(6 182 212);
    }
    .payment-method-option input:checked ~ div .w-3 {
        display: block;
    }
    .payment-method-option:has(input:checked) {
        border-color: rgb(6 182 212);
        background-color: rgb(6 182 212 / 0.1);
    }
</style>
@endpush

@push('scripts')
<script>
    // Delivery fee is static, no need for updateTotal function
    // Total is calculated server-side and displayed correctly
    
    // Update payment method visual state
    document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
        radio.addEventListener('change', function() {
            document.querySelectorAll('.payment-method-option').forEach(option => {
                if (option.querySelector('input').checked) {
                    option.classList.add('border-cyan-500', 'bg-cyan-500/10');
                    option.classList.remove('border-gray-600');
                } else {
                    option.classList.remove('border-cyan-500', 'bg-cyan-500/10');
                    option.classList.add('border-gray-600');
                }
            });
        });
    });
    
    // Initialize payment method visual state
    document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
        if (radio.checked) {
            radio.dispatchEvent(new Event('change'));
        }
    });
</script>
@endpush
@endsection

