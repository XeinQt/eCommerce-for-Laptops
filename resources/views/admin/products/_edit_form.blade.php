<!-- Current Images Display - Moved to Top -->
@if($product->images && count($product->images) > 0)
    <div class="mb-6">
        <label class="block text-sm font-semibold text-gray-300 mb-3">Current Images</label>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            @foreach($product->images as $index => $image)
                <div class="relative group">
                    <div class="aspect-square rounded-xl overflow-hidden border-2 border-gray-600 bg-gray-700">
                        <img src="{{ asset('storage/' . $image) }}" 
                             alt="Product Image {{ $index + 1 }}" 
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                    </div>
                    <div class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                        <button type="button" 
                                onclick="removeImage({{ $index }}, this)" 
                                class="bg-red-500 text-white p-1.5 rounded-full shadow-lg hover:bg-red-600 transition-colors duration-200"
                                title="Remove this image">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <input type="hidden" name="existing_images[]" value="{{ $image }}" id="existing_image_{{ $index }}">
                </div>
            @endforeach
        </div>
        <p class="text-xs text-gray-400 mt-2">Hover over images to remove them</p>
    </div>
@else
    <div class="mb-6 p-4 bg-gray-700/50 rounded-xl border-2 border-dashed border-gray-600 text-center">
        <svg class="h-12 w-12 text-gray-500 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
        <p class="text-sm text-gray-400">No images uploaded yet</p>
    </div>
@endif

<div>
    <label for="edit_images" class="block text-sm font-semibold text-gray-300 mb-2">Add More Images (Maximum 4 total)</label>
    <input type="file" name="images[]" id="edit_images" multiple accept="image/*" 
           class="block w-full text-sm text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-gradient-to-r file:from-cyan-600 file:to-blue-600 file:text-white hover:file:from-cyan-700 hover:file:to-blue-700 file:cursor-pointer file:transition-all duration-200"
           onchange="validateEditImageCount(this, {{ count($product->images ?? []) }})">
    <p class="text-xs text-gray-400 mt-2">You can add up to 4 images total ({{ count($product->images ?? []) }} currently uploaded)</p>
</div>

<div>
    <label for="edit_title" class="block text-sm font-medium text-gray-300 mb-2">Title</label>
    <input type="text" name="title" id="edit_title" required value="{{ old('title', $product->title) }}" 
           class="w-full rounded-xl border-2 border-gray-600 bg-gray-700 px-4 py-3 text-sm font-medium text-white placeholder-gray-400 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400">
    @error('title')
        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="edit_description" class="block text-sm font-medium text-gray-300 mb-2">Description</label>
    <textarea name="description" id="edit_description" required rows="4" 
              class="w-full rounded-xl border-2 border-gray-600 bg-gray-700 px-4 py-3 text-sm font-medium text-white placeholder-gray-400 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400">{{ old('description', $product->description) }}</textarea>
    @error('description')
        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
    @enderror
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <label for="edit_price" class="block text-sm font-medium text-gray-300 mb-2">Price</label>
        <input type="number" name="price" id="edit_price" required step="0.01" value="{{ old('price', $product->price) }}" 
               class="w-full rounded-xl border-2 border-gray-600 bg-gray-700 px-4 py-3 text-sm font-medium text-white placeholder-gray-400 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400">
        @error('price')
            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label for="edit_brand" class="block text-sm font-medium text-gray-300 mb-2">Brand</label>
        <input type="text" name="brand" id="edit_brand" required value="{{ old('brand', $product->brand) }}" 
               class="w-full rounded-xl border-2 border-gray-600 bg-gray-700 px-4 py-3 text-sm font-medium text-white placeholder-gray-400 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400">
        @error('brand')
            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="grid grid-cols-3 gap-4">
    <div>
        <label for="edit_processor" class="block text-sm font-medium text-gray-300 mb-2">Processor</label>
        <input type="text" name="processor" id="edit_processor" value="{{ old('processor', $product->processor) }}" placeholder="e.g., Intel i7, AMD Ryzen 7"
               class="w-full rounded-xl border-2 border-gray-600 bg-gray-700 px-4 py-3 text-sm font-medium text-white placeholder-gray-400 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400">
    </div>
    <div>
        <label for="edit_ram" class="block text-sm font-medium text-gray-300 mb-2">RAM</label>
        <input type="text" name="ram" id="edit_ram" value="{{ old('ram', $product->ram) }}" placeholder="e.g., 8GB, 16GB"
               class="w-full rounded-xl border-2 border-gray-600 bg-gray-700 px-4 py-3 text-sm font-medium text-white placeholder-gray-400 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400">
    </div>
    <div>
        <label for="edit_storage" class="block text-sm font-medium text-gray-300 mb-2">Storage</label>
        <input type="text" name="storage" id="edit_storage" value="{{ old('storage', $product->storage) }}" placeholder="e.g., 256GB SSD, 1TB HDD"
               class="w-full rounded-xl border-2 border-gray-600 bg-gray-700 px-4 py-3 text-sm font-medium text-white placeholder-gray-400 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400">
    </div>
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <label for="edit_type" class="block text-sm font-medium text-gray-300 mb-2">Type</label>
        <input type="text" name="type" id="edit_type" value="{{ old('type', $product->type) }}" placeholder="e.g., Gaming, Business, Ultrabook" 
               class="w-full rounded-xl border-2 border-gray-600 bg-gray-700 px-4 py-3 text-sm font-medium text-white placeholder-gray-400 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400">
    </div>
    <div>
        <label for="edit_category" class="block text-sm font-medium text-gray-300 mb-2">Category</label>
        <input type="text" name="category" id="edit_category" value="{{ old('category', $product->category) }}" placeholder="e.g., Laptops, Accessories, Peripherals" 
               class="w-full rounded-xl border-2 border-gray-600 bg-gray-700 px-4 py-3 text-sm font-medium text-white placeholder-gray-400 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400">
    </div>
</div>

<div>
    <label for="edit_quantity" class="block text-sm font-medium text-gray-300 mb-2">Quantity</label>
    <input type="number" name="quantity" id="edit_quantity" required min="0" value="{{ old('quantity', $product->quantity ?? 0) }}" 
           class="w-full rounded-xl border-2 border-gray-600 bg-gray-700 px-4 py-3 text-sm font-medium text-white placeholder-gray-400 shadow-sm transition-all duration-200 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 focus:outline-none hover:border-cyan-400">
    @error('quantity')
        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
    @enderror
    <p class="mt-1 text-xs text-gray-400">Number of units available in stock</p>
</div>

<div>
    <label class="flex items-center">
        <input type="checkbox" name="is_available" value="1" {{ old('is_available', $product->is_available) ? 'checked' : '' }} 
               class="rounded border-gray-600 bg-gray-700 text-cyan-600 focus:ring-cyan-500">
        <span class="ml-2 text-sm text-gray-300">Available for sale</span>
    </label>
</div>

