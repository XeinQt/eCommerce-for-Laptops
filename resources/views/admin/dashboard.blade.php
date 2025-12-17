@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Welcome Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white mb-2">Good {{ now()->format('H') < 12 ? 'Morning' : (now()->format('H') < 18 ? 'Afternoon' : 'Evening') }}, {{ auth()->user()->name }}</h1>
        <p class="text-gray-400">Your performance summary this week</p>
    </div>
    
    <!-- KPI Cards Row -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 mb-8">
         <!-- Total Revenue (Bigger) -->
         <div class="xl:col-span-1 bg-gradient-to-br from-gray-800 to-gray-800/80 rounded-xl shadow-lg border border-cyan-500/30 p-6 hover:shadow-xl hover:border-cyan-400 transition-all duration-300 group">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-gradient-to-br from-cyan-500/20 to-blue-500/20 p-3 rounded-lg group-hover:scale-110 transition-transform duration-300">
                    <svg class="h-8 w-8 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <h3 class="text-gray-400 text-sm font-medium mb-2 uppercase tracking-wide">Total Revenue</h3>
            <p class="text-4xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-400 mb-2">₱{{ number_format($stats['total_revenue'], 2) }}</p>
            <div class="flex items-center mt-3">
                @if($stats['revenue_change'] >= 0)
                    <svg class="h-5 w-5 text-green-400 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                    <span class="text-sm text-green-400 font-semibold">+{{ abs($stats['revenue_change']) }}%</span>
                @else
                    <svg class="h-5 w-5 text-red-400 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6" />
                    </svg>
                    <span class="text-sm text-red-400 font-semibold">{{ $stats['revenue_change'] }}%</span>
                @endif
                <span class="text-sm text-gray-400 ml-2">vs last month</span>
            </div>
        </div>


        <!-- Total Products (Combined) -->
        <div class="bg-gradient-to-br from-gray-800 to-gray-800/80 rounded-xl shadow-lg border border-cyan-500/30 p-6 hover:shadow-xl hover:border-cyan-400 transition-all duration-300 group">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-gradient-to-br from-cyan-500/20 to-blue-500/20 p-3 rounded-lg group-hover:scale-110 transition-transform duration-300">
                    <svg class="h-6 w-6 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
            </div>
            <h3 class="text-gray-400 text-xs font-medium mb-1 uppercase tracking-wide">Total Products</h3>
            <p class="text-3xl font-bold text-white mb-1">{{ $stats['total_products'] }}</p>
            <div class="flex items-center justify-between mt-2">
                <p class="text-xs text-gray-500">Available: <span class="text-cyan-400 font-semibold">{{ $stats['available_laptops'] }}</span></p>
            </div>
        </div>
        
        <!-- Total Orders (Combined) -->
        <div class="bg-gradient-to-br from-gray-800 to-gray-800/80 rounded-xl shadow-lg border border-cyan-500/30 p-6 hover:shadow-xl hover:border-cyan-400 transition-all duration-300 group">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-gradient-to-br from-cyan-500/20 to-blue-500/20 p-3 rounded-lg group-hover:scale-110 transition-transform duration-300">
                    <svg class="h-6 w-6 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                </div>
            </div>
            <h3 class="text-gray-400 text-xs font-medium mb-1 uppercase tracking-wide">Total Orders</h3>
            <p class="text-3xl font-bold text-white mb-1">{{ $stats['total_orders'] }}</p>
            <div class="flex items-center justify-between mt-2">
                <p class="text-xs text-gray-500">Pending: <span class="text-yellow-400 font-semibold">{{ $stats['pending_orders'] }}</span></p>
                <div class="flex items-center">
                    @if($stats['order_change'] >= 0)
                        <span class="text-xs text-green-400 font-semibold">+{{ abs($stats['order_change']) }}%</span>
                    @else
                        <span class="text-xs text-red-400 font-semibold">{{ $stats['order_change'] }}%</span>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Total Users -->
        <div class="bg-gradient-to-br from-gray-800 to-gray-800/80 rounded-xl shadow-lg border border-cyan-500/30 p-6 hover:shadow-xl hover:border-cyan-400 transition-all duration-300 group">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-gradient-to-br from-cyan-500/20 to-blue-500/20 p-3 rounded-lg group-hover:scale-110 transition-transform duration-300">
                    <svg class="h-6 w-6 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
            </div>
            <h3 class="text-gray-400 text-xs font-medium mb-1 uppercase tracking-wide">Total Users</h3>
            <p class="text-3xl font-bold text-white mb-1">{{ $stats['total_users'] }}</p>
            <div class="flex items-center mt-2">
                @if($stats['user_change'] >= 0)
                    <span class="text-xs text-green-400 font-semibold">+{{ abs($stats['user_change']) }}%</span>
                @else
                    <span class="text-xs text-red-400 font-semibold">{{ $stats['user_change'] }}%</span>
                @endif
                <span class="text-xs text-gray-500 ml-1">vs last month</span>
            </div>
        </div>
        
       
    </div>
    
    <!-- Charts and Stats Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Sales Performance Chart -->
        <div class="lg:col-span-2 bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-700">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-xl font-bold text-white mb-1">Sales Performance</h2>
                    <p class="text-sm text-gray-400">Last 7 days revenue overview</p>
                </div>
            </div>
            <div class="relative h-64">
                <svg class="w-full h-full" viewBox="0 0 400 200" preserveAspectRatio="none">
                    <!-- Grid lines -->
                    @php
                        $maxAmount = max(array_column($stats['sales_data'], 'amount')) ?: 1000;
                        $maxAmount = $maxAmount > 0 ? $maxAmount : 1000;
                    @endphp
                    @for($i = 0; $i <= 4; $i++)
                        <line x1="40" y1="{{ 20 + ($i * 40) }}" x2="380" y2="{{ 20 + ($i * 40) }}" stroke="rgba(148, 163, 184, 0.1)" stroke-width="1"/>
                    @endfor
                    
                    <!-- Gradient definition -->
                    <defs>
                        <linearGradient id="gradient" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" style="stop-color:#06b6d4;stop-opacity:1" />
                            <stop offset="100%" style="stop-color:#3b82f6;stop-opacity:1" />
                        </linearGradient>
                    </defs>
                    
                    <!-- Chart line -->
                    @php
                        $polylinePoints = '';
                        $polygonPoints = '40,180 ';
                        $salesDataCount = count($stats['sales_data']);
                        foreach($stats['sales_data'] as $index => $data) {
                            $x = 40 + ($index * 56);
                            $y = 180 - (($data['amount'] / $maxAmount) * 160);
                            $polylinePoints .= $x . ',' . $y;
                            $polygonPoints .= $x . ',' . $y . ' ';
                            if($index < $salesDataCount - 1) {
                                $polylinePoints .= ' ';
                            }
                        }
                        $polygonPoints .= '380,180';
                    @endphp
                    <polyline
                        points="{{ $polylinePoints }}"
                        fill="none"
                        stroke="url(#gradient)"
                        stroke-width="3"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    />
                    
                    <!-- Area fill -->
                    <polygon
                        points="{{ $polygonPoints }}"
                        fill="url(#gradient)"
                        opacity="0.2"
                    />
                    
                    <!-- Data points -->
                    @foreach($stats['sales_data'] as $index => $data)
                        <circle
                            cx="{{ 40 + ($index * 56) }}"
                            cy="{{ 180 - (($data['amount'] / $maxAmount) * 160) }}"
                            r="4"
                            fill="#06b6d4"
                            class="hover:r-6 transition-all"
                        />
                    @endforeach
                    
                    <!-- X-axis labels -->
                    @foreach($stats['sales_data'] as $index => $data)
                        <text x="{{ 40 + ($index * 56) }}" y="195" text-anchor="middle" class="text-xs fill-gray-400">{{ $data['date'] }}</text>
                    @endforeach
                </svg>
            </div>
            <div class="mt-4 flex items-center justify-center space-x-6">
                <div class="flex items-center">
                    <div class="w-3 h-3 rounded-full bg-cyan-400 mr-2"></div>
                    <span class="text-sm text-gray-400">This Week</span>
                </div>
            </div>
        </div>
        
        <!-- Status Summary -->
        <div class="bg-gradient-to-br from-cyan-600 to-blue-600 rounded-xl shadow-lg p-6 border border-cyan-400/30 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-16 -mt-16"></div>
            <div class="relative z-10">
                <h2 class="text-xl font-bold text-white mb-6">Status Summary</h2>
                <div class="space-y-4">
                    <div>
                        <p class="text-cyan-100 text-sm mb-1">Order Completion Rate</p>
                        <p class="text-4xl font-bold text-white">{{ $stats['order_completion_rate'] }}%</p>
                    </div>
                    <div class="pt-4 border-t border-cyan-400/30">
                        <p class="text-cyan-100 text-sm mb-1">Completed Orders</p>
                        <p class="text-2xl font-bold text-white">{{ $stats['completed_orders'] }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Additional Stats Row -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Conversion Rate -->
        <div class="bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-700">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-medium text-gray-400 uppercase">Conversion Rate</h3>
                <svg class="h-5 w-5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                </svg>
            </div>
            <div class="relative w-full h-24 mb-2">
                <svg class="w-full h-full transform -rotate-90">
                    <circle cx="50%" cy="50%" r="40" stroke="rgba(148, 163, 184, 0.2)" stroke-width="8" fill="none"/>
                    <circle cx="50%" cy="50%" r="40" stroke="url(#conversionGradient)" stroke-width="8" fill="none"
                            stroke-dasharray="{{ 2 * M_PI * 40 }}"
                            stroke-dashoffset="{{ 2 * M_PI * 40 * (1 - ($stats['order_completion_rate'] / 100)) }}"
                            stroke-linecap="round"/>
                    <defs>
                        <linearGradient id="conversionGradient" x1="0%" y1="0%" x2="100%" y2="0%">
                            <stop offset="0%" style="stop-color:#06b6d4;stop-opacity:1" />
                            <stop offset="100%" style="stop-color:#3b82f6;stop-opacity:1" />
                        </linearGradient>
                    </defs>
                </svg>
                <div class="absolute inset-0 flex items-center justify-center">
                    <span class="text-2xl font-bold text-white">{{ $stats['order_completion_rate'] }}%</span>
                </div>
            </div>
            <p class="text-xs text-gray-400 text-center">Orders completed</p>
        </div>
        
        <!-- This Month Revenue -->
        <div class="bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-700">
            <h3 class="text-sm font-medium text-gray-400 uppercase mb-2">This Month Revenue</h3>
            <p class="text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-400 mb-1">₱{{ number_format($stats['this_month_revenue'], 2) }}</p>
            <div class="flex items-center mt-2">
                @if($stats['revenue_change'] >= 0)
                    <svg class="h-4 w-4 text-green-400 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                    <span class="text-xs text-green-400 font-semibold">+{{ abs($stats['revenue_change']) }}%</span>
                @else
                    <svg class="h-4 w-4 text-red-400 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6" />
                    </svg>
                    <span class="text-xs text-red-400 font-semibold">{{ $stats['revenue_change'] }}%</span>
                @endif
                <span class="text-xs text-gray-500 ml-1">from last month</span>
            </div>
        </div>
        
        <!-- Total Visitors (Orders) -->
        <div class="bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-700">
            <h3 class="text-sm font-medium text-gray-400 uppercase mb-4">Total Orders</h3>
            <div class="relative w-full h-24 mb-2">
                <svg class="w-full h-full transform -rotate-90">
                    <circle cx="50%" cy="50%" r="40" stroke="rgba(148, 163, 184, 0.2)" stroke-width="8" fill="none"/>
                    <circle cx="50%" cy="50%" r="40" stroke="#10b981" stroke-width="8" fill="none"
                            stroke-dasharray="{{ 2 * M_PI * 40 }}"
                            stroke-dashoffset="{{ 2 * M_PI * 40 * (1 - min(($stats['total_orders'] / 100), 1)) }}"
                            stroke-linecap="round"/>
                </svg>
                <div class="absolute inset-0 flex items-center justify-center">
                    <span class="text-2xl font-bold text-white">{{ $stats['total_orders'] }}</span>
        </div>
        </div>
            <div class="flex items-center justify-center mt-2">
                <svg class="h-4 w-4 text-green-400 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                </svg>
                <span class="text-xs text-gray-400">All time</span>
        </div>
        </div>
        
        <!-- Active Products -->
        <div class="bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-700">
            <h3 class="text-sm font-medium text-gray-400 uppercase mb-2">Active Products</h3>
            <p class="text-3xl font-bold text-white mb-1">{{ $stats['available_laptops'] }}</p>
            <p class="text-xs text-gray-400">Out of {{ $stats['total_products'] }} total</p>
            <div class="mt-4 w-full bg-gray-700 rounded-full h-2">
                <div class="bg-gradient-to-r from-cyan-400 to-blue-400 h-2 rounded-full" style="width: {{ ($stats['available_laptops'] / max($stats['total_products'], 1)) * 100 }}%"></div>
        </div>
        </div>
    </div>
    
    <!-- Recent Orders and Products -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Orders -->
        <div class="bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-700">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold text-white">Recent Orders</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-sm text-cyan-400 hover:text-cyan-300 transition-colors duration-200">View All →</a>
            </div>
            <div class="space-y-4">
                @forelse($recent_orders->take(5) as $order)
                    <div class="border-b border-gray-700 pb-4 last:border-0 last:pb-0">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-center space-x-2 mb-1">
                                    <p class="font-semibold text-white">Order #{{ $order->order_number }}</p>
                                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold 
                                        @if($order->status === 'completed') bg-green-500/20 text-green-400 border border-green-500/30
                                        @elseif($order->status === 'pending') bg-yellow-500/20 text-yellow-400 border border-yellow-500/30
                                        @elseif($order->status === 'cancelled') bg-red-500/20 text-red-400 border border-red-500/30
                                        @else bg-gray-500/20 text-gray-400 border border-gray-500/30
                                @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                                <p class="text-sm text-gray-400">{{ $order->user->name }}</p>
                                <p class="text-xs text-gray-500">{{ $order->created_at->format('M d, Y h:i A') }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-lg font-bold text-cyan-400">₱{{ number_format($order->total_amount, 2) }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <svg class="h-12 w-12 text-gray-600 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <p class="text-gray-400">No recent orders</p>
                    </div>
                @endforelse
            </div>
        </div>
        
        <!-- Recent Products -->
        <div class="bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-700">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold text-white">Recent Products</h2>
                <a href="{{ route('admin.products.index') }}" class="text-sm text-cyan-400 hover:text-cyan-300 transition-colors duration-200">View All →</a>
            </div>
            <div class="space-y-4">
                @forelse($recent_products as $product)
                    <div class="border-b border-gray-700 pb-4 last:border-0 last:pb-0">
                        <div class="flex items-start space-x-4">
                            @if($product->images && count($product->images) > 0)
                                <img src="{{ asset('storage/' . $product->images[0]) }}" alt="{{ $product->title }}" class="w-16 h-16 rounded-lg object-cover border border-gray-700">
                            @else
                                <div class="w-16 h-16 rounded-lg bg-gray-700 flex items-center justify-center border border-gray-600">
                                    <svg class="h-8 w-8 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            @endif
                            <div class="flex-1 min-w-0">
                                <p class="font-semibold text-white truncate">{{ $product->title }}</p>
                                <p class="text-sm text-gray-400">{{ $product->brand }}</p>
                                <p class="text-lg font-bold text-cyan-400 mt-1">₱{{ number_format($product->price, 2) }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <svg class="h-12 w-12 text-gray-600 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        <p class="text-gray-400">No products yet</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    @keyframes pulse-slow {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.5;
        }
    }
    
    .animate-pulse-slow {
        animation: pulse-slow 3s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
</style>
@endpush

