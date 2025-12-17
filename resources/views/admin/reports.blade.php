@extends('layouts.admin')

@section('title', 'Reports')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
    <div class="py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold bg-gradient-to-r from-cyan-400 via-blue-400 to-cyan-500 bg-clip-text text-transparent mb-2">
                Reports & Analytics
            </h1>
            <p class="text-gray-400">Comprehensive sales, orders, and user analytics</p>
        </div>

        <!-- Date Range Filter -->
        <div class="bg-gray-800/50 backdrop-blur-sm shadow-2xl rounded-2xl p-6 mb-6 border border-gray-700/50">
            <form method="GET" action="{{ route('admin.reports') }}" class="flex flex-wrap items-end gap-4">
                <div class="flex-1 min-w-[200px]">
                    <label for="start_date" class="block text-sm font-semibold text-gray-300 mb-2">Start Date</label>
                    <input type="date" 
                           name="start_date" 
                           id="start_date" 
                           value="{{ $startDate }}"
                           class="w-full rounded-xl border-2 border-gray-600/50 bg-gray-700/30 px-4 py-3 text-sm font-medium text-white shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400/50">
                </div>
                <div class="flex-1 min-w-[200px]">
                    <label for="end_date" class="block text-sm font-semibold text-gray-300 mb-2">End Date</label>
                    <input type="date" 
                           name="end_date" 
                           id="end_date" 
                           value="{{ $endDate }}"
                           class="w-full rounded-xl border-2 border-gray-600/50 bg-gray-700/30 px-4 py-3 text-sm font-medium text-white shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400/50">
                </div>
                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-cyan-500 via-blue-500 to-cyan-600 text-white rounded-xl hover:from-cyan-600 hover:via-blue-600 hover:to-cyan-700 font-semibold shadow-lg hover:shadow-xl transition-all duration-200">
                    Generate Report
                </button>
            </form>
        </div>

        <!-- Sales Overview Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
            <!-- Total Sales -->
            <div class="bg-gray-800/50 backdrop-blur-sm shadow-2xl rounded-2xl p-6 border border-gray-700/50 hover:border-cyan-500/30 transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-gradient-to-br from-cyan-500/20 to-blue-500/20 rounded-xl border border-cyan-500/30">
                        <svg class="h-6 w-6 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <h3 class="text-sm font-medium text-gray-400 mb-1">Total Sales</h3>
                <p class="text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 via-blue-400 to-cyan-500">
                    ₱{{ number_format($totalSales, 2) }}
                </p>
            </div>

            <!-- Total Orders -->
            <div class="bg-gray-800/50 backdrop-blur-sm shadow-2xl rounded-2xl p-6 border border-gray-700/50 hover:border-cyan-500/30 transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-gradient-to-br from-cyan-500/20 to-blue-500/20 rounded-xl border border-cyan-500/30">
                        <svg class="h-6 w-6 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                </div>
                <h3 class="text-sm font-medium text-gray-400 mb-1">Total Orders</h3>
                <p class="text-3xl font-bold text-white">{{ number_format($totalOrders) }}</p>
            </div>

            <!-- Completed Orders -->
            <div class="bg-gray-800/50 backdrop-blur-sm shadow-2xl rounded-2xl p-6 border border-gray-700/50 hover:border-green-500/30 transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-gradient-to-br from-green-500/20 to-emerald-500/20 rounded-xl border border-green-500/30">
                        <svg class="h-6 w-6 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <h3 class="text-sm font-medium text-gray-400 mb-1">Completed</h3>
                <p class="text-3xl font-bold text-green-400">{{ number_format($completedOrders) }}</p>
            </div>

            <!-- New Users -->
            <div class="bg-gray-800/50 backdrop-blur-sm shadow-2xl rounded-2xl p-6 border border-gray-700/50 hover:border-cyan-500/30 transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-gradient-to-br from-cyan-500/20 to-blue-500/20 rounded-xl border border-cyan-500/30">
                        <svg class="h-6 w-6 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                </div>
                <h3 class="text-sm font-medium text-gray-400 mb-1">New Users</h3>
                <p class="text-3xl font-bold text-white">{{ number_format($newUsers) }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- Order Status Breakdown -->
            <div class="bg-gray-800/50 backdrop-blur-sm shadow-2xl rounded-2xl overflow-hidden border border-gray-700/50">
                <div class="bg-gradient-to-r from-cyan-500 via-blue-500 to-cyan-600 px-6 py-4">
                    <h2 class="text-xl font-bold text-white flex items-center">
                        <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        Order Status Breakdown
                    </h2>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex items-center justify-between p-4 bg-gray-700/30 rounded-xl border border-gray-600/30">
                        <div class="flex items-center">
                            <div class="w-3 h-3 rounded-full bg-yellow-500 mr-3"></div>
                            <span class="text-white font-medium">Pending</span>
                        </div>
                        <span class="text-yellow-400 font-bold">{{ number_format($pendingOrders) }}</span>
                    </div>
                    <div class="flex items-center justify-between p-4 bg-gray-700/30 rounded-xl border border-gray-600/30">
                        <div class="flex items-center">
                            <div class="w-3 h-3 rounded-full bg-cyan-500 mr-3"></div>
                            <span class="text-white font-medium">Processing</span>
                        </div>
                        <span class="text-cyan-400 font-bold">{{ number_format($processingOrders) }}</span>
                    </div>
                    <div class="flex items-center justify-between p-4 bg-gray-700/30 rounded-xl border border-gray-600/30">
                        <div class="flex items-center">
                            <div class="w-3 h-3 rounded-full bg-green-500 mr-3"></div>
                            <span class="text-white font-medium">Completed</span>
                        </div>
                        <span class="text-green-400 font-bold">{{ number_format($completedOrders) }}</span>
                    </div>
                    <div class="flex items-center justify-between p-4 bg-gray-700/30 rounded-xl border border-gray-600/30">
                        <div class="flex items-center">
                            <div class="w-3 h-3 rounded-full bg-red-500 mr-3"></div>
                            <span class="text-white font-medium">Cancelled</span>
                        </div>
                        <span class="text-red-400 font-bold">{{ number_format($cancelledOrders) }}</span>
                    </div>
                </div>
            </div>

            <!-- Payment Method Breakdown -->
            <div class="bg-gray-800/50 backdrop-blur-sm shadow-2xl rounded-2xl overflow-hidden border border-gray-700/50">
                <div class="bg-gradient-to-r from-cyan-500 via-blue-500 to-cyan-600 px-6 py-4">
                    <h2 class="text-xl font-bold text-white flex items-center">
                        <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                        Payment Methods
                    </h2>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex items-center justify-between p-4 bg-gray-700/30 rounded-xl border border-gray-600/30">
                        <div class="flex items-center">
                            <div class="w-3 h-3 rounded-full bg-cyan-500 mr-3"></div>
                            <span class="text-white font-medium">Cash on Delivery</span>
                        </div>
                        <span class="text-cyan-400 font-bold">{{ number_format($codOrders) }}</span>
                    </div>
                    <div class="flex items-center justify-between p-4 bg-gray-700/30 rounded-xl border border-gray-600/30">
                        <div class="flex items-center">
                            <div class="w-3 h-3 rounded-full bg-blue-500 mr-3"></div>
                            <span class="text-white font-medium">Credit/Debit Card</span>
                        </div>
                        <span class="text-blue-400 font-bold">{{ number_format($cardOrders) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- User & Product Statistics -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- User Statistics -->
            <div class="bg-gray-800/50 backdrop-blur-sm shadow-2xl rounded-2xl overflow-hidden border border-gray-700/50">
                <div class="bg-gradient-to-r from-cyan-500 via-blue-500 to-cyan-600 px-6 py-4">
                    <h2 class="text-xl font-bold text-white flex items-center">
                        <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        User Statistics
                    </h2>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex items-center justify-between p-4 bg-gray-700/30 rounded-xl border border-gray-600/30">
                        <span class="text-gray-300 font-medium">Total Users</span>
                        <span class="text-white font-bold text-lg">{{ number_format($totalUsers) }}</span>
                    </div>
                    <div class="flex items-center justify-between p-4 bg-gray-700/30 rounded-xl border border-gray-600/30">
                        <span class="text-gray-300 font-medium">New Users (Period)</span>
                        <span class="text-cyan-400 font-bold text-lg">{{ number_format($newUsers) }}</span>
                    </div>
                    <div class="flex items-center justify-between p-4 bg-gray-700/30 rounded-xl border border-gray-600/30">
                        <span class="text-gray-300 font-medium">Verified Users</span>
                        <span class="text-green-400 font-bold text-lg">{{ number_format($verifiedUsers) }}</span>
                    </div>
                </div>
            </div>

            <!-- Product Statistics -->
            <div class="bg-gray-800/50 backdrop-blur-sm shadow-2xl rounded-2xl overflow-hidden border border-gray-700/50">
                <div class="bg-gradient-to-r from-cyan-500 via-blue-500 to-cyan-600 px-6 py-4">
                    <h2 class="text-xl font-bold text-white flex items-center">
                        <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        Product Statistics
                    </h2>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex items-center justify-between p-4 bg-gray-700/30 rounded-xl border border-gray-600/30">
                        <span class="text-gray-300 font-medium">Total Products</span>
                        <span class="text-white font-bold text-lg">{{ number_format($totalProducts) }}</span>
                    </div>
                    <div class="flex items-center justify-between p-4 bg-gray-700/30 rounded-xl border border-gray-600/30">
                        <span class="text-gray-300 font-medium">Available</span>
                        <span class="text-green-400 font-bold text-lg">{{ number_format($availableProducts) }}</span>
                    </div>
                    <div class="flex items-center justify-between p-4 bg-gray-700/30 rounded-xl border border-gray-600/30">
                        <span class="text-gray-300 font-medium">Out of Stock</span>
                        <span class="text-red-400 font-bold text-lg">{{ number_format($outOfStockProducts) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Selling Products -->
        <div class="bg-gray-800/50 backdrop-blur-sm shadow-2xl rounded-2xl overflow-hidden border border-gray-700/50 mb-6">
            <div class="bg-gradient-to-r from-cyan-500 via-blue-500 to-cyan-600 px-6 py-4">
                <h2 class="text-xl font-bold text-white flex items-center">
                    <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                    Top Selling Products
                </h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-700/50">
                    <thead class="bg-gray-700/30">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300 uppercase tracking-wider">Product</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300 uppercase tracking-wider">Brand</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300 uppercase tracking-wider">Quantity Sold</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300 uppercase tracking-wider">Revenue</th>
                        </tr>
                    </thead>
                    <tbody class="bg-gray-800/30 divide-y divide-gray-700/50">
                        @forelse($topProducts as $product)
                            <tr class="hover:bg-gray-700/30 transition-colors duration-200">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-semibold text-white">{{ $product->title }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-400">{{ $product->brand }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-bold text-cyan-400">{{ number_format($product->total_sold) }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 via-blue-400 to-cyan-500">
                                        ₱{{ number_format($product->total_revenue, 2) }}
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-gray-400">No sales data available</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

