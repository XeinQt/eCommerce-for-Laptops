<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function create()
    {
        if (auth()->user()->role === 'admin') {
            abort(403, 'Admins cannot place orders.');
        }

        $cartItems = Cart::where('user_id', auth()->id())
            ->with('product')
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        // Check for out of stock items
        $outOfStockItems = [];
        foreach ($cartItems as $cartItem) {
            if (!$cartItem->product->is_available || ($cartItem->product->quantity ?? 0) <= 0) {
                $outOfStockItems[] = $cartItem->product->title;
            } elseif ($cartItem->quantity > ($cartItem->product->quantity ?? 0)) {
                $outOfStockItems[] = $cartItem->product->title . ' (Requested: ' . $cartItem->quantity . ', Available: ' . ($cartItem->product->quantity ?? 0) . ')';
            }
        }

        if (!empty($outOfStockItems)) {
            return redirect()->route('cart.index')->with('error', 
                'Some items in your cart are out of stock: ' . implode(', ', $outOfStockItems) . '. Please remove them before proceeding.');
        }

        $subtotal = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        // Default delivery fee (can be configured)
        $defaultDeliveryFee = 500.00; // ₱500 default delivery fee

        return view('orders.create', compact('cartItems', 'subtotal', 'defaultDeliveryFee'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->role === 'admin') {
            abort(403, 'Admins cannot place orders.');
        }

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'city' => 'required|string|max:255',
            'state' => 'nullable|string|max:255',
            'zip_code' => 'required|string|max:20',
            'country' => 'required|string|max:255',
            'delivery_fee' => 'nullable|numeric|min:0',
            'payment_method' => 'required|in:cod,card,ewallet',
            'notes' => 'nullable|string',
        ]);

        $cartItems = Cart::where('user_id', auth()->id())
            ->with('product')
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $subtotal = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        // Static delivery fee
        $defaultDeliveryFee = 500.00;
        $deliveryFee = $request->delivery_fee ?? $defaultDeliveryFee;
        $totalAmount = $subtotal + $deliveryFee;

        $order = Order::create([
            'user_id' => auth()->id(),
            'order_number' => Order::generateOrderNumber(),
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'zip_code' => $request->zip_code,
            'country' => $request->country,
            'total_amount' => $totalAmount,
            'delivery_fee' => $deliveryFee,
            'payment_method' => $request->payment_method,
            'notes' => $request->notes,
            'status' => 'pending',
        ]);

        foreach ($cartItems as $cartItem) {
            // Check if product has enough quantity
            if ($cartItem->product->quantity < $cartItem->quantity) {
                return redirect()->route('cart.index')->with('error', 
                    'Insufficient quantity for ' . $cartItem->product->title . '. Available: ' . $cartItem->product->quantity);
            }

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $cartItem->product_id,
                'quantity' => $cartItem->quantity,
                'price' => $cartItem->product->price,
            ]);

            // Decrease product quantity
            $cartItem->product->decrement('quantity', $cartItem->quantity);
            
            // Update is_available if quantity reaches 0
            if ($cartItem->product->quantity <= 0) {
                $cartItem->product->update(['is_available' => false]);
            }
        }

        Cart::where('user_id', auth()->id())->delete();

        return redirect()->route('orders.show', $order)->with('success', 'Order placed successfully!');
    }

    public function show(Order $order)
    {
        if ($order->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
            abort(403);
        }

        $order->load('items.product');

        return view('orders.show', compact('order'));
    }

    public function index()
    {
        // Check if this is being called from admin route
        if (request()->routeIs('admin.orders.index')) {
            $query = Order::with('user');
            
            // Filter by status
            if (request()->filled('status')) {
                $query->where('status', request('status'));
            }
            
            $orders = $query->latest()->paginate(20)->withQueryString();
            return view('admin.orders.index', compact('orders'));
        }
        
        // Regular users only
        if (auth()->user()->role === 'admin') {
            abort(403, 'Admins cannot access user orders. Use the admin panel instead.');
        }
        
        $orders = Order::where('user_id', auth()->id())->latest()->paginate(20);
        return view('orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
        ]);

        $order->update(['status' => $request->status]);

        return redirect()->route('admin.orders.index')->with('success', 'Order status updated successfully.');
    }

    public function adminShow(Order $order)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $order->load('items.product', 'user');
        return view('admin.orders.show', compact('order'));
    }
}

