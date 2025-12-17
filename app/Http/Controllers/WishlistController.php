<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    /**
     * Check if user is admin and block access
     */
    private function checkAdminAccess()
    {
        if (auth()->check() && auth()->user()->role === 'admin') {
            abort(403, 'Admins cannot access wishlist features.');
        }
    }

    public function index()
    {
        $this->checkAdminAccess();
        
        $wishlistItems = Wishlist::where('user_id', auth()->id())
            ->with('product')
            ->get();

        return view('wishlist.index', compact('wishlistItems'));
    }

    public function store(Product $product)
    {
        $this->checkAdminAccess();
        
        Wishlist::firstOrCreate([
            'user_id' => auth()->id(),
            'product_id' => $product->id,
        ]);

        return back()->with('success', 'Product added to wishlist.');
    }

    public function destroy(Wishlist $wishlist)
    {
        $this->checkAdminAccess();
        
        if ($wishlist->user_id !== auth()->id()) {
            abort(403);
        }

        $wishlist->delete();

        return back()->with('success', 'Item removed from wishlist.');
    }
}

