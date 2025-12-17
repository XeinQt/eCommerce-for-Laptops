<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        // Filter by category/type
        if ($request->filled('category')) {
            $query->where('type', $request->category);
        }

        // Filter by price range
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Sort options
        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'a-z':
                    $query->orderBy('title', 'asc');
                    break;
                case 'z-a':
                    $query->orderBy('title', 'desc');
                    break;
                case 'price_low':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_high':
                    $query->orderBy('price', 'desc');
                    break;
                default:
                    $query->latest();
            }
        } else {
            $query->latest();
        }

        $products = $query->paginate(12)->withQueryString();
        
        // Get unique categories/types for filter dropdown
        $categories = Product::whereNotNull('type')
            ->distinct()
            ->pluck('type')
            ->filter()
            ->sort()
            ->values();

        // Get price range for filter
        $minPrice = Product::min('price') ?? 0;
        $maxPrice = Product::max('price') ?? 1000000;

        return view('products.index', compact('products', 'categories', 'minPrice', 'maxPrice'));
    }

    public function list(Request $request)
    {
        $query = Product::query();

        // Filter by category/type
        if ($request->filled('category')) {
            $query->where('type', $request->category);
        }

        // Filter by price range
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Sort options
        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'newest':
                    $query->latest();
                    break;
                case 'oldest':
                    $query->oldest();
                    break;
                case 'a-z':
                    $query->orderBy('title', 'asc');
                    break;
                case 'z-a':
                    $query->orderBy('title', 'desc');
                    break;
                case 'price_low':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_high':
                    $query->orderBy('price', 'desc');
                    break;
                default:
                    $query->latest();
            }
        } else {
            $query->latest();
        }

        $products = $query->paginate(12)->withQueryString();
        
        // Get unique categories/types for filter dropdown
        $categories = Product::whereNotNull('type')
            ->distinct()
            ->pluck('type')
            ->filter()
            ->sort()
            ->values();

        // Get price range for filter
        $minPrice = Product::min('price') ?? 0;
        $maxPrice = Product::max('price') ?? 1000000;

        return view('products.list', compact('products', 'categories', 'minPrice', 'maxPrice'));
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    // Admin methods
    public function adminIndex(Request $request)
    {
        $query = Product::query();

        // Filter by status (active/inactive)
        $status = $request->input('status');
        if (!empty($status)) {
            if ($status === 'active') {
                $query->where('is_available', true);
            } elseif ($status === 'inactive') {
                $query->where('is_available', false);
            }
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Sort options
        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'a-z':
                    $query->orderBy('title', 'asc');
                    break;
                case 'z-a':
                    $query->orderBy('title', 'desc');
                    break;
                case 'price_low':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_high':
                    $query->orderBy('price', 'desc');
                    break;
                case 'newest':
                    $query->latest();
                    break;
                case 'oldest':
                    $query->oldest();
                    break;
                default:
                    $query->latest();
            }
        } else {
            $query->latest();
        }

        $products = $query->paginate(15)->withQueryString();

        // Get unique categories for filter dropdown - from ALL products (active and inactive)
        $categories = Product::whereNotNull('category')
            ->distinct()
            ->pluck('category')
            ->filter()
            ->sort()
            ->values();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'brand' => 'required|string|max:255',
            'processor' => 'nullable|string|max:255',
            'ram' => 'nullable|string|max:255',
            'storage' => 'nullable|string|max:255',
            'type' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'images' => 'nullable|array|max:4',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_available' => 'boolean',
            'quantity' => 'required|integer|min:0',
        ]);

        $images = [];
        if ($request->hasFile('images')) {
            if (count($request->file('images')) > 4) {
                return redirect()->back()->withErrors(['images' => 'You can only upload a maximum of 4 images.'])->withInput();
            }
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                $images[] = $path;
            }
        }

        $validated['images'] = $images;
        $validated['is_available'] = $request->has('is_available');

        Product::create($validated);

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        // If it's an AJAX request, return just the form content
        if (request()->ajax()) {
            return view('admin.products._edit_form', compact('product'))->render();
        }
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'brand' => 'required|string|max:255',
            'processor' => 'nullable|string|max:255',
            'ram' => 'nullable|string|max:255',
            'storage' => 'nullable|string|max:255',
            'type' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'images' => 'nullable|array|max:4',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_available' => 'boolean',
            'quantity' => 'required|integer|min:0',
        ]);

        // Get existing images from the form
        $images = $request->input('existing_images', []);
        
        // Add new images if uploaded
        if ($request->hasFile('images')) {
            $totalImages = count($images) + count($request->file('images'));
            if ($totalImages > 4) {
                return redirect()->back()->withErrors(['images' => 'Total images cannot exceed 4. You currently have ' . count($images) . ' image(s).'])->withInput();
            }
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                $images[] = $path;
            }
        }

        $validated['images'] = $images;
        $validated['is_available'] = $request->has('is_available');

        $product->update($validated);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    public function reactivate(Product $product)
    {
        $product->update([
            'is_available' => true
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Product reactivated successfully.');
    }

    public function deactivate(Product $product)
    {
        $product->update([
            'is_available' => false
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Product deactivated successfully.');
    }

    public function destroy(Product $product)
    {
        if ($product->images) {
            foreach ($product->images as $image) {
                Storage::disk('public')->delete($image);
            }
        }
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully.');
    }
}

