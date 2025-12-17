@extends('layouts.admin')

@section('title', 'Manage Products')

@php
    use Illuminate\Support\Facades\Storage;
@endphp

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-bold text-white">Manage Products</h1>
            <p class="mt-1 text-gray-300">View and manage all your laptop listings</p>
        </div>
        <button onclick="openCreateModal()" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-cyan-500 via-blue-500 to-cyan-600 text-white rounded-xl hover:from-cyan-600 hover:to-blue-600 font-semibold shadow-lg hover:shadow-xl transition-all duration-200">
            <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Add New Product
        </button>
    </div>

    <!-- Filter Section -->
    <div class="bg-gradient-to-br from-gray-800 via-gray-800/90 to-gray-800 rounded-2xl shadow-xl border border-cyan-500/30 p-6 mb-8 backdrop-blur-sm">
        <form method="GET" action="{{ route('admin.products.index') }}" id="filterForm" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Status Filter -->
                <div class="group">
                    <label for="status" class="block text-sm font-semibold text-gray-200 mb-2 flex items-center">
                        <svg class="h-4 w-4 mr-1.5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Status
                    </label>
                    <div class="relative">
                        <select name="status" id="status" class="w-full rounded-xl border-2 border-gray-600 bg-gray-700 px-4 py-3 pr-10 text-sm font-medium text-gray-200 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400 appearance-none cursor-pointer">
                            <option value="">All Products</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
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
                                    {{ $category }}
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
                            <option value="newest" {{ request('sort') == 'newest' || !request('sort') ? 'selected' : '' }}>Newest First</option>
                            <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest First</option>
                            <option value="a-z" {{ request('sort') == 'a-z' ? 'selected' : '' }}>Name: A to Z</option>
                            <option value="z-a" {{ request('sort') == 'z-a' ? 'selected' : '' }}>Name: Z to A</option>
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

                <!-- Clear Filters Button -->
                <div class="group flex items-end">
                    @if((request()->has('status') && request('status') !== '') || (request()->has('category') && request('category') !== '') || (request()->has('sort') && request('sort') !== 'newest'))
                        <a href="{{ route('admin.products.index') }}" class="w-full inline-flex items-center justify-center px-4 py-3 bg-gradient-to-r from-gray-700 to-gray-600 text-gray-200 rounded-xl hover:from-gray-600 hover:to-gray-500 font-semibold border border-gray-600 transition-all duration-200">
                            <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Clear Filters
                        </a>
                    @else
                        <div class="w-full text-center py-3 text-sm text-gray-400">
                            {{ $products->total() }} total products
                        </div>
                    @endif
                </div>
            </div>
        </form>
    </div>
    
    @if($products->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($products as $product)
                <div class="group bg-gray-800 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden border border-cyan-500/30 transform hover:-translate-y-2 hover:border-cyan-400">
                    <!-- Image Section -->
                    <div class="relative h-48 overflow-hidden bg-gradient-to-br from-gray-700 to-gray-800">
                        @if($product->images && count($product->images) > 0 && !empty($product->images[0]))
                            @php
                                $imagePath = $product->images[0];
                                $imageUrl = Storage::disk('public')->exists($imagePath) ? Storage::url($imagePath) : asset('storage/' . $imagePath);
                            @endphp
                            <img src="{{ $imageUrl }}" 
                                 alt="{{ $product->title }}" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                 onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'w-full h-full flex items-center justify-center\'><div class=\'text-center\'><svg class=\'h-16 w-16 text-gray-600 mx-auto mb-2\' fill=\'none\' viewBox=\'0 0 24 24\' stroke=\'currentColor\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z\' /></svg><span class=\'text-gray-400 text-sm font-medium\'>No Image</span></div></div>'">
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
                                {{ $product->is_available ? 'bg-gradient-to-r from-cyan-500/20 to-blue-500/20 text-cyan-300 border border-cyan-500/30' : 'bg-gradient-to-r from-gray-700 to-gray-600 text-gray-300 border border-gray-600' }}">
                                {{ $product->is_available ? 'Available' : 'Unavailable' }}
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
                                <span class="text-gray-400 mr-2">Stock:</span>
                                <span class="font-semibold {{ $product->quantity > 0 ? 'text-cyan-400' : 'text-red-400' }}">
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
                            <button onclick="openEditModal({{ $product->id }})" 
                               class="flex-1 inline-flex items-center justify-center px-4 py-2.5 bg-gradient-to-r from-cyan-500 via-blue-500 to-cyan-600 text-white rounded-lg hover:from-cyan-600 hover:to-blue-600 font-medium text-sm shadow-md hover:shadow-lg transition-all duration-200">
                                <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                Edit
                            </button>
                            @if($product->is_available)
                                <form action="{{ route('admin.products.deactivate', $product) }}" method="POST" class="deactivate-form flex-1">
                                    @csrf
                                    <button type="submit" 
                                            class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-gradient-to-r from-yellow-500 to-orange-500 text-white rounded-lg hover:from-yellow-600 hover:to-orange-600 font-medium text-sm shadow-md hover:shadow-lg transition-all duration-200">
                                        <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                        </svg>
                                        Deactivate
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('admin.products.reactivate', $product) }}" method="POST" class="reactivate-form flex-1">
                                    @csrf
                                    <button type="submit" 
                                            class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-gradient-to-r from-green-500 to-emerald-500 text-white rounded-lg hover:from-green-600 hover:to-emerald-600 font-medium text-sm shadow-md hover:shadow-lg transition-all duration-200">
                                        <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Reactivate
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-gray-800 rounded-2xl shadow-lg p-12 text-center border border-cyan-500/30">
            <div class="max-w-md mx-auto">
                <svg class="h-24 w-24 text-gray-600 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
                <h3 class="text-2xl font-bold text-white mb-2">No Products Yet</h3>
                <p class="text-gray-300 mb-6">Get started by creating your first product listing.</p>
                <button onclick="openCreateModal()" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-cyan-500 via-blue-500 to-cyan-600 text-white rounded-xl hover:from-cyan-600 hover:to-blue-600 font-semibold shadow-lg hover:shadow-xl transition-all duration-200">
                    <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Create Your First Product
                </button>
            </div>
        </div>
    @endif
    
    <!-- Pagination -->
    @if($products->hasPages())
        <div class="mt-8">
            {{ $products->links() }}
        </div>
    @endif
</div>

<!-- Create Product Modal -->
<div id="createModal" class="fixed inset-0 z-50 hidden overflow-y-auto" style="display: none;">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <!-- Background overlay with blur -->
        <div class="fixed inset-0 transition-opacity bg-gray-900/80 backdrop-blur-md" onclick="closeCreateModal()"></div>

        <!-- Modal panel -->
        <div class="relative inline-block align-bottom bg-gray-800 rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full z-10 border border-cyan-500/30">
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" id="createForm">
                @csrf
                <div class="bg-gray-800 px-6 pt-6 pb-4">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-2xl font-bold text-white">Create New Product</h3>
                        <button type="button" onclick="closeCreateModal()" class="text-gray-400 hover:text-cyan-400 transition-colors duration-200">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="space-y-6 max-h-[70vh] overflow-y-auto px-1">
                        <!-- Images Section - Moved to Top -->
                        <div>
                            <label for="create_images" class="block text-sm font-medium text-gray-300 mb-2">Images (Maximum 4 images)</label>
                            <input type="file" name="images[]" id="create_images" multiple accept="image/*" max="4"
                                   class="block w-full text-sm text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-gradient-to-r file:from-cyan-600 file:to-blue-600 file:text-white hover:file:from-cyan-700 hover:file:to-blue-700 file:cursor-pointer file:transition-all duration-200"
                                   onchange="validateImageCount(this)">
                            @error('images.*')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-xs text-gray-400">Select up to 4 images for this product</p>
                        </div>
                        
                        <div>
                            <label for="create_title" class="block text-sm font-medium text-gray-300 mb-2">Title</label>
                            <input type="text" name="title" id="create_title" required value="{{ old('title') }}" 
                                   class="w-full rounded-xl border-2 border-gray-600 bg-gray-700 px-4 py-3 text-sm font-medium text-white placeholder-gray-400 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400">
                            @error('title')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="create_description" class="block text-sm font-medium text-gray-300 mb-2">Description</label>
                            <textarea name="description" id="create_description" required rows="4" 
                                      class="w-full rounded-xl border-2 border-gray-600 bg-gray-700 px-4 py-3 text-sm font-medium text-white placeholder-gray-400 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="create_price" class="block text-sm font-medium text-gray-300 mb-2">Price</label>
                                <input type="number" name="price" id="create_price" required step="0.01" value="{{ old('price') }}" 
                                       class="w-full rounded-xl border-2 border-gray-600 bg-gray-700 px-4 py-3 text-sm font-medium text-white placeholder-gray-400 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400">
                                @error('price')
                                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="create_brand" class="block text-sm font-medium text-gray-300 mb-2">Brand</label>
                                <input type="text" name="brand" id="create_brand" required value="{{ old('brand') }}" 
                                       class="w-full rounded-xl border-2 border-gray-600 bg-gray-700 px-4 py-3 text-sm font-medium text-white placeholder-gray-400 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400">
                                @error('brand')
                                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <label for="create_processor" class="block text-sm font-medium text-gray-300 mb-2">Processor</label>
                                <input type="text" name="processor" id="create_processor" value="{{ old('processor') }}" placeholder="e.g., Intel i7, AMD Ryzen 7" 
                                       class="w-full rounded-xl border-2 border-gray-600 bg-gray-700 px-4 py-3 text-sm font-medium text-white placeholder-gray-400 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400">
                            </div>
                            <div>
                                <label for="create_ram" class="block text-sm font-medium text-gray-300 mb-2">RAM</label>
                                <input type="text" name="ram" id="create_ram" value="{{ old('ram') }}" placeholder="e.g., 8GB, 16GB" 
                                       class="w-full rounded-xl border-2 border-gray-600 bg-gray-700 px-4 py-3 text-sm font-medium text-white placeholder-gray-400 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400">
                            </div>
                            <div>
                                <label for="create_storage" class="block text-sm font-medium text-gray-300 mb-2">Storage</label>
                                <input type="text" name="storage" id="create_storage" value="{{ old('storage') }}" placeholder="e.g., 256GB SSD, 1TB HDD" 
                                       class="w-full rounded-xl border-2 border-gray-600 bg-gray-700 px-4 py-3 text-sm font-medium text-white placeholder-gray-400 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400">
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="create_type" class="block text-sm font-medium text-gray-300 mb-2">Type</label>
                                <input type="text" name="type" id="create_type" value="{{ old('type') }}" placeholder="e.g., Gaming, Business, Ultrabook" 
                                       class="w-full rounded-xl border-2 border-gray-600 bg-gray-700 px-4 py-3 text-sm font-medium text-white placeholder-gray-400 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400">
                            </div>
                            <div>
                                <label for="create_category" class="block text-sm font-medium text-gray-300 mb-2">Category</label>
                                <input type="text" name="category" id="create_category" value="{{ old('category') }}" placeholder="e.g., Laptops, Accessories, Peripherals" 
                                       class="w-full rounded-xl border-2 border-gray-600 bg-gray-700 px-4 py-3 text-sm font-medium text-white placeholder-gray-400 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400">
                            </div>
                        </div>
                        
                        <div>
                            <label for="create_quantity" class="block text-sm font-medium text-gray-300 mb-2">Quantity</label>
                            <input type="number" name="quantity" id="create_quantity" required min="0" value="{{ old('quantity', 0) }}" 
                                   class="w-full rounded-xl border-2 border-gray-600 bg-gray-700 px-4 py-3 text-sm font-medium text-white placeholder-gray-400 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400">
                            @error('quantity')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-xs text-gray-400">Number of units available in stock</p>
                        </div>
                        
                        <div>
                            <label class="flex items-center">
                                <input type="checkbox" name="is_available" value="1" {{ old('is_available', true) ? 'checked' : '' }} 
                                       class="rounded border-gray-600 bg-gray-700 text-cyan-600 focus:ring-cyan-500">
                                <span class="ml-2 text-sm text-gray-300">Available for sale</span>
                            </label>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gray-700/50 px-6 py-4 flex justify-end space-x-3 border-t border-gray-700">
                    <button type="button" onclick="closeCreateModal()" 
                            class="px-6 py-2.5 bg-gradient-to-r from-gray-700 to-gray-600 text-gray-300 rounded-xl hover:from-gray-600 hover:to-gray-500 font-semibold border border-gray-600 transition-all duration-200">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="px-6 py-2.5 bg-gradient-to-r from-cyan-500 via-blue-500 to-cyan-600 text-white rounded-xl hover:from-cyan-600 hover:to-blue-600 font-semibold shadow-lg hover:shadow-xl transition-all duration-200">
                        Create Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Product Modal -->
<div id="editModal" class="fixed inset-0 z-50 hidden overflow-y-auto" style="display: none;">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <!-- Background overlay with blur -->
        <div class="fixed inset-0 transition-opacity bg-gray-900/80 backdrop-blur-md" onclick="closeEditModal()"></div>

        <!-- Modal panel -->
        <div class="relative inline-block align-bottom bg-gray-800 rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full z-10 border border-cyan-500/30">
            <form method="POST" enctype="multipart/form-data" id="editForm">
                @csrf
                @method('PUT')
                <div class="bg-gray-800 px-6 pt-6 pb-4">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-2xl font-bold text-white">Edit Product</h3>
                        <button type="button" onclick="closeEditModal()" class="text-gray-400 hover:text-cyan-400 transition-colors duration-200">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="space-y-6 max-h-[70vh] overflow-y-auto px-1" id="editFormContent">
                        <!-- Content will be loaded via AJAX -->
                        <div class="text-center py-8">
                            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-cyan-500 mx-auto"></div>
                            <p class="mt-2 text-gray-300">Loading...</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gray-700/50 px-6 py-4 flex justify-end space-x-3 border-t border-gray-700">
                    <button type="button" onclick="closeEditModal()" 
                            class="px-6 py-2.5 bg-gradient-to-r from-gray-700 to-gray-600 text-gray-300 rounded-xl hover:from-gray-600 hover:to-gray-500 font-semibold border border-gray-600 transition-all duration-200">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="px-6 py-2.5 bg-gradient-to-r from-cyan-500 via-blue-500 to-cyan-600 text-white rounded-xl hover:from-cyan-600 hover:to-blue-600 font-semibold shadow-lg hover:shadow-xl transition-all duration-200">
                        Update Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Auto-submit form when filters change
    document.getElementById('filterForm').addEventListener('change', function(e) {
        // Only auto-submit if the changed element is a select
        if (e.target.tagName === 'SELECT') {
            this.submit();
        }
    });

    // SweetAlert for Deactivate Confirmation
    document.querySelectorAll('.deactivate-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const form = this;
            
            Swal.fire({
                title: 'Deactivate Product?',
                text: "This product will be hidden from customers but won't be deleted.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#f59e0b',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, deactivate it!',
                cancelButtonText: 'Cancel',
                background: '#1f2937',
                color: '#ffffff',
                customClass: {
                    popup: 'border border-yellow-500/30',
                    confirmButton: 'bg-gradient-to-r from-yellow-500 to-orange-500 hover:from-yellow-600 hover:to-orange-600',
                    cancelButton: 'bg-gray-600 hover:bg-gray-700'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    // SweetAlert for Reactivate Confirmation
    document.querySelectorAll('.reactivate-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const form = this;
            
            Swal.fire({
                title: 'Reactivate Product?',
                text: "This product will be made available again.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, reactivate it!',
                cancelButtonText: 'Cancel',
                background: '#1f2937',
                color: '#ffffff',
                customClass: {
                    popup: 'border border-green-500/30',
                    confirmButton: 'bg-gradient-to-r from-green-500 to-emerald-500 hover:from-green-600 hover:to-emerald-600',
                    cancelButton: 'bg-gray-600 hover:bg-gray-700'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    // Create Modal Functions
    function openCreateModal() {
        const modal = document.getElementById('createModal');
        modal.classList.remove('hidden');
        modal.style.display = 'block';
        document.body.style.overflow = 'hidden';
    }

    function closeCreateModal() {
        const modal = document.getElementById('createModal');
        modal.classList.add('hidden');
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
        const form = document.getElementById('createForm');
        if (form) {
            form.reset();
        }
    }

    // Edit Modal Functions
    function openEditModal(productId) {
        const modal = document.getElementById('editModal');
        modal.classList.remove('hidden');
        modal.style.display = 'block';
        document.body.style.overflow = 'hidden';
        
        // Show loading state
        document.getElementById('editFormContent').innerHTML = `
            <div class="text-center py-8">
                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-cyan-500 mx-auto"></div>
                <p class="mt-2 text-gray-300">Loading...</p>
            </div>
        `;
        
        // Load product data via AJAX
        fetch(`/admin/products/${productId}/edit`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html'
            }
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.text();
            })
            .then(html => {
                document.getElementById('editFormContent').innerHTML = html;
                const form = document.getElementById('editForm');
                if (form) {
                    form.action = `/admin/products/${productId}`;
                }
                // Initialize image removal after content loads
                initializeImageRemoval();
            })
            .catch(error => {
                console.error('Error loading product:', error);
                document.getElementById('editFormContent').innerHTML = '<p class="text-red-400 text-center py-4">Error loading product data. Please try again.</p>';
            });
    }

    function closeEditModal() {
        const modal = document.getElementById('editModal');
        modal.classList.add('hidden');
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }

    // Close modals on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeCreateModal();
            closeEditModal();
        }
    });

    // Prevent form submission from navigating away (optional - for better UX)
    document.getElementById('createForm')?.addEventListener('submit', function(e) {
        // Let the form submit normally - it will redirect after success
    });

    document.getElementById('editForm')?.addEventListener('submit', function(e) {
        // Let the form submit normally - it will redirect after success
    });

    // Validate image count
    function validateImageCount(input) {
        if (input.files.length > 4) {
            alert('You can only upload a maximum of 4 images.');
            input.value = '';
            return false;
        }
        return true;
    }

    // Validate edit image count
    function validateEditImageCount(input, existingCount) {
        const newImages = input.files.length;
        const total = existingCount + newImages;
        if (total > 4) {
            alert('Total images cannot exceed 4. You currently have ' + existingCount + ' image(s). You can add ' + (4 - existingCount) + ' more image(s).');
            input.value = '';
            return false;
        }
        return true;
    }

    // Image removal function for edit modal
    function removeImage(index, button) {
        const imageInput = document.getElementById('existing_image_' + index);
        if (imageInput) {
            imageInput.remove();
        }
        // Also remove the visual element with animation
        const imageContainer = button.closest('.relative');
        if (imageContainer) {
            imageContainer.style.transition = 'opacity 0.3s, transform 0.3s';
            imageContainer.style.opacity = '0';
            imageContainer.style.transform = 'scale(0.9)';
            setTimeout(() => {
                imageContainer.remove();
            }, 300);
        }
    }

    function initializeImageRemoval() {
        // This function is called after the edit form content is loaded
        // The onclick handlers in the HTML will work directly
    }
</script>
@endpush
@endsection

