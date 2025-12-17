<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalUsers = User::where('role', 'user')->count();
        $totalRevenue = Order::where('status', 'completed')->sum('total_amount');
        $pendingOrders = Order::where('status', 'pending')->count();
        $availableLaptops = Product::where('is_available', true)->count();
        
        // Calculate percentage changes (comparing this month vs last month)
        $thisMonthOrders = Order::whereMonth('created_at', now()->month)->count();
        $lastMonthOrders = Order::whereMonth('created_at', now()->subMonth()->month)->count();
        $orderChange = $lastMonthOrders > 0 ? (($thisMonthOrders - $lastMonthOrders) / $lastMonthOrders) * 100 : 0;
        
        $thisMonthRevenue = Order::where('status', 'completed')
            ->whereMonth('created_at', now()->month)
            ->sum('total_amount');
        $lastMonthRevenue = Order::where('status', 'completed')
            ->whereMonth('created_at', now()->subMonth()->month)
            ->sum('total_amount');
        $revenueChange = $lastMonthRevenue > 0 ? (($thisMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100 : 0;
        
        $thisMonthUsers = User::where('role', 'user')
            ->whereMonth('created_at', now()->month)
            ->count();
        $lastMonthUsers = User::where('role', 'user')
            ->whereMonth('created_at', now()->subMonth()->month)
            ->count();
        $userChange = $lastMonthUsers > 0 ? (($thisMonthUsers - $lastMonthUsers) / $lastMonthUsers) * 100 : 0;
        
        // Order status breakdown
        $completedOrders = Order::where('status', 'completed')->count();
        $cancelledOrders = Order::where('status', 'cancelled')->count();
        $orderCompletionRate = $totalOrders > 0 ? ($completedOrders / $totalOrders) * 100 : 0;
        
        // Sales data for chart (last 7 days)
        $salesData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $salesData[] = [
                'date' => $date->format('D'),
                'amount' => Order::where('status', 'completed')
                    ->whereDate('created_at', $date)
                    ->sum('total_amount')
            ];
        }
        
        $stats = [
            'total_products' => $totalProducts,
            'total_orders' => $totalOrders,
            'total_users' => $totalUsers,
            'total_revenue' => $totalRevenue,
            'pending_orders' => $pendingOrders,
            'available_laptops' => $availableLaptops,
            'available_houses' => $availableLaptops, // Keep for backward compatibility
            'order_change' => round($orderChange, 1),
            'revenue_change' => round($revenueChange, 1),
            'user_change' => round($userChange, 1),
            'completed_orders' => $completedOrders,
            'cancelled_orders' => $cancelledOrders,
            'order_completion_rate' => round($orderCompletionRate, 1),
            'this_month_revenue' => $thisMonthRevenue,
            'sales_data' => $salesData,
        ];

        $recent_orders = Order::with('user')->latest()->take(10)->get();
        $recent_products = Product::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_orders', 'recent_products'));
    }

    // User Management
    public function usersIndex()
    {
        $users = User::where('role', 'user')->latest()->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function usersEdit(User $user)
    {
        if ($user->role === 'admin') {
            return redirect()->route('admin.users.index')->with('error', 'Cannot edit admin users.');
        }
        return view('admin.users.edit', compact('user'));
    }

    public function usersUpdate(Request $request, User $user)
    {
        if ($user->role === 'admin') {
            return redirect()->route('admin.users.index')->with('error', 'Cannot edit admin users.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:user,admin',
        ]);

        $user->update($validated);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function usersDestroy(User $user)
    {
        if ($user->role === 'admin') {
            return redirect()->route('admin.users.index')->with('error', 'Cannot delete admin users.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }

    // Profile Management
    public function profile()
    {
        return view('admin.profile.edit');
    }

    public function profileUpdate(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'current_password' => 'nullable|required_with:password',
            'password' => 'nullable|min:8|confirmed',
        ]);

        // Validate current password if trying to change password
        if ($request->filled('password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'The current password is incorrect.'])->withInput();
            }
            $validated['password'] = Hash::make($request->password);
        } else {
            unset($validated['password']);
        }

        // Remove current_password from validated array as it's not a database field
        unset($validated['current_password']);

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            // Delete old profile picture if exists
            if ($user->profile_picture) {
                $oldPath = storage_path('app/public/' . $user->profile_picture);
                if (file_exists($oldPath)) {
                    @unlink($oldPath);
                }
            }

            // Store new profile picture
            $path = $request->file('profile_picture')->store('profile-pictures', 'public');
            $validated['profile_picture'] = $path;
        } else {
            // Keep existing profile picture if not uploading new one
            unset($validated['profile_picture']);
        }

        $user->update($validated);

        $message = 'Profile updated successfully.';
        if ($request->filled('password')) {
            $message = 'Profile and password updated successfully.';
        }

        return redirect()->route('admin.profile')->with('success', $message);
    }

    // Reports
    public function reports(Request $request)
    {
        // Get date range from request or use defaults
        $startDate = $request->input('start_date', now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));
        
        // Sales Report
        $totalSales = Order::where('status', 'completed')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->sum('total_amount');
        
        $totalOrders = Order::whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->count();
        
        $completedOrders = Order::where('status', 'completed')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->count();
        
        $pendingOrders = Order::where('status', 'pending')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->count();
        
        $processingOrders = Order::where('status', 'processing')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->count();
        
        $cancelledOrders = Order::where('status', 'cancelled')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->count();
        
        // User Report
        $newUsers = User::where('role', 'user')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->count();
        
        $totalUsers = User::where('role', 'user')->count();
        $verifiedUsers = User::where('role', 'user')
            ->whereNotNull('email_verified_at')
            ->count();
        
        // Product Report
        $totalProducts = Product::count();
        $availableProducts = Product::where('is_available', true)->count();
        $outOfStockProducts = Product::where('quantity', '<=', 0)->count();
        
        // Top Selling Products
        $topProducts = \DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', 'completed')
            ->whereBetween('orders.created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->select('products.title', 'products.brand', \DB::raw('SUM(order_items.quantity) as total_sold'), \DB::raw('SUM(order_items.quantity * order_items.price) as total_revenue'))
            ->groupBy('products.id', 'products.title', 'products.brand')
            ->orderBy('total_sold', 'desc')
            ->take(10)
            ->get();
        
        // Daily Sales Data
        $dailySales = [];
        $start = \Carbon\Carbon::parse($startDate);
        $end = \Carbon\Carbon::parse($endDate);
        
        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            $dailySales[] = [
                'date' => $date->format('M d'),
                'sales' => Order::where('status', 'completed')
                    ->whereDate('created_at', $date->format('Y-m-d'))
                    ->sum('total_amount'),
                'orders' => Order::whereDate('created_at', $date->format('Y-m-d'))
                    ->count()
            ];
        }
        
        // Payment Method Breakdown
        $codOrders = Order::where('payment_method', 'cod')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->count();
        
        $cardOrders = Order::where('payment_method', '!=', 'cod')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->count();
        
        return view('admin.reports', compact(
            'startDate',
            'endDate',
            'totalSales',
            'totalOrders',
            'completedOrders',
            'pendingOrders',
            'processingOrders',
            'cancelledOrders',
            'newUsers',
            'totalUsers',
            'verifiedUsers',
            'totalProducts',
            'availableProducts',
            'outOfStockProducts',
            'topProducts',
            'dailySales',
            'codOrders',
            'cardOrders'
        ));
    }
}

