<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Check if user is admin and block access
     */
    private function checkAdminAccess()
    {
        if (auth()->check() && auth()->user()->role === 'admin') {
            abort(403, 'Admins cannot access cart features.');
        }
    }

    public function index()
    {
        $this->checkAdminAccess();
        
        $cartItems = Cart::where('user_id', auth()->id())
            ->with('product')
            ->get();
        
        $total = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        return view('cart.index', compact('cartItems', 'total'));
    }

    public function store(Request $request, Product $product)
    {
        $this->checkAdminAccess();
        
        // Check if product is available and has quantity
        if (!$product->is_available || ($product->quantity ?? 0) <= 0) {
            return back()->with('error', 'This product is currently out of stock.');
        }

        $cart = Cart::firstOrCreate(
            [
                'user_id' => auth()->id(),
                'product_id' => $product->id,
            ],
            ['quantity' => 1]
        );

        if (!$cart->wasRecentlyCreated) {
            $newQuantity = $cart->quantity + 1;
            // Check if adding one more would exceed available quantity
            if ($newQuantity > ($product->quantity ?? 0)) {
                return back()->with('error', 'Cannot add more items. Only ' . ($product->quantity ?? 0) . ' units available in stock.');
            }
            $cart->increment('quantity');
        } else {
            // Check if product has at least 1 unit available
            if (($product->quantity ?? 0) < 1) {
                $cart->delete(); // Remove the cart item if no quantity available
                return back()->with('error', 'This product is currently out of stock.');
            }
        }

        return back()->with('success', 'Product added to cart.');
    }

    public function update(Request $request, Cart $cart)
    {
        $this->checkAdminAccess();
        
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        // Check if product has enough quantity
        $product = $cart->product;
        if ($request->quantity > ($product->quantity ?? 0)) {
            return back()->with('error', 'Insufficient quantity. Only ' . ($product->quantity ?? 0) . ' units available in stock.');
        }

        $cart->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Cart updated.');
    }

    public function destroy(Cart $cart)
    {
        $this->checkAdminAccess();
        
        if ($cart->user_id !== auth()->id()) {
            abort(403);
        }

        $cart->delete();

        return back()->with('success', 'Item removed from cart.');
    }
}

