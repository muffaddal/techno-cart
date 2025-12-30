<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $user = Auth::user();
        
        if ($user->is_admin) {
            // Admin Dashboard - Show stats and product list
            $totalOrders = Order::count();
            $totalRevenue = Order::sum('total_amount');
            $totalProducts = Product::count();
            $totalUsers = User::where('is_admin', false)->count();
            $lowStockProducts = Product::where('stock_quantity', '<=', 10)->count();
            
            $products = Product::withCount('orderItems')
                ->orderBy('created_at', 'desc')
                ->get();
            
            $recentOrders = Order::with('user')
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();
            
            return Inertia::render('Dashboard', [
                'isAdmin' => true,
                'stats' => [
                    'totalOrders' => $totalOrders,
                    'totalRevenue' => number_format($totalRevenue, 2),
                    'totalProducts' => $totalProducts,
                    'totalUsers' => $totalUsers,
                    'lowStockProducts' => $lowStockProducts,
                ],
                'products' => $products,
                'recentOrders' => $recentOrders,
            ]);
        } else {
            // User Dashboard - Show order history
            $orders = Order::where('user_id', $user->id)
                ->with('orderItems')
                ->orderBy('created_at', 'desc')
                ->get();
            
            return Inertia::render('Dashboard', [
                'isAdmin' => false,
                'orders' => $orders,
            ]);
        }
    }
}
