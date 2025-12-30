<?php

namespace App\Http\Controllers;

use App\Jobs\SendDailySalesReport;
use App\Jobs\SendLowStockNotification;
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
    
    public function sendDailySalesReport()
    {
        // Check if user is admin
        if (!Auth::user()->is_admin) {
            abort(403, 'Unauthorized action.');
        }
        
        // Dispatch the job
        SendDailySalesReport::dispatch();
        
        return redirect()->back()->with('success', 'Daily sales report has been queued and will be sent shortly!');
    }
    
    public function sendLowStockNotification()
    {
        // Check if user is admin
        if (!Auth::user()->is_admin) {
            abort(403, 'Unauthorized action.');
        }
        
        // Get low stock products
        $lowStockProducts = Product::where('stock_quantity', '<=', 1)->get();
        
        if ($lowStockProducts->isEmpty()) {
            return redirect()->back()->with('success', 'No low stock products found. No notification sent.');
        }
        
        // Dispatch the job for each low stock product
        foreach ($lowStockProducts as $product) {
            SendLowStockNotification::dispatch($product);
        }
        
        return redirect()->back()->with('success', 'Low stock notifications have been queued for ' . $lowStockProducts->count() . ' product(s)!');
    }
}
