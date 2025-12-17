@extends('layouts.admin')

@section('title', 'Edit Product')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Edit Product</h1>
    
    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="bg-white shadow-md rounded-lg p-6">
        @csrf
        @method('PUT')
        <div class="space-y-6">
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
                <input type="text" name="title" id="title" required value="{{ old('title', $product->title) }}" class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2">
                @error('title')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                <textarea name="description" id="description" required rows="4" class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="price" class="block text-sm font-medium text-gray-700">Price</label>
                    <input type="number" name="price" id="price" required step="0.01" value="{{ old('price', $product->price) }}" class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2">
                    @error('price')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="brand" class="block text-sm font-medium text-gray-700">Brand</label>
                    <input type="text" name="brand" id="brand" required value="{{ old('brand', $product->brand) }}" class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2">
                    @error('brand')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label for="processor" class="block text-sm font-medium text-gray-700">Processor</label>
                    <input type="text" name="processor" id="processor" value="{{ old('processor', $product->processor) }}" placeholder="e.g., Intel i7, AMD Ryzen 7" class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2">
                </div>
                <div>
                    <label for="ram" class="block text-sm font-medium text-gray-700">RAM</label>
                    <input type="text" name="ram" id="ram" value="{{ old('ram', $product->ram) }}" placeholder="e.g., 8GB, 16GB" class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2">
                </div>
                <div>
                    <label for="storage" class="block text-sm font-medium text-gray-700">Storage</label>
                    <input type="text" name="storage" id="storage" value="{{ old('storage', $product->storage) }}" placeholder="e.g., 256GB SSD, 1TB HDD" class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2">
                </div>
            </div>
            
            <div>
                <label for="type" class="block text-sm font-medium text-gray-700">Type</label>
                <input type="text" name="type" id="type" value="{{ old('type', $product->type) }}" placeholder="e.g., Gaming, Business, Ultrabook" class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2">
            </div>
            
            <div>
                <label for="images" class="block text-sm font-medium text-gray-700">Add More Images</label>
                <input type="file" name="images[]" id="images" multiple accept="image/*" class="mt-1 block w-full">
                <p class="text-sm text-gray-500 mt-1">Current images will be kept. Add more images if needed.</p>
            </div>
            
            <div>
                <label class="flex items-center">
                    <input type="checkbox" name="is_available" value="1" {{ old('is_available', $product->is_available) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                    <span class="ml-2 text-sm text-gray-700">Available for sale</span>
                </label>
            </div>
            
            <div class="flex space-x-4">
                <button type="submit" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-3 rounded-xl hover:from-indigo-700 hover:to-purple-700 font-semibold shadow-lg hover:shadow-xl transition-all duration-200">
                    Update Product
                </button>
                <a href="{{ route('admin.products.index') }}" class="bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 px-6 py-3 rounded-xl hover:from-gray-200 hover:to-gray-300 font-semibold border border-gray-300 transition-all duration-200">
                    Cancel
                </a>
            </div>
        </div>
    </form>
</div>
@endsection

