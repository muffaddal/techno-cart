<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function index(): Response
    {
        // Check if user is admin
        if (!Auth::user()->is_admin) {
            abort(403, 'Unauthorized action.');
        }
        
        $users = User::withCount(['cartItems', 'orders'])
            ->where('is_admin', false)
            ->orderBy('created_at', 'desc')
            ->get();
        
        return Inertia::render('Admin/Users/Index', [
            'users' => $users,
        ]);
    }
    
    public function show(User $user): Response
    {
        // Check if user is admin
        if (!Auth::user()->is_admin) {
            abort(403, 'Unauthorized action.');
        }
        
        // Load user with all their activity
        $user->load([
            'cartItems.product',
            'orders.orderItems'
        ]);
        
        // Get user's cart items
        $cartItems = $user->cartItems()->with('product')->get();
        
        // Get user's orders
        $orders = $user->orders()
            ->with('orderItems')
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Get user's cart activity log
        $cartActivities = $user->cartActivities()
            ->with('product')
            ->orderBy('created_at', 'desc')
            ->take(50)
            ->get();
        
        // Calculate total spent
        $totalSpent = $orders->sum('total_amount');
        
        // Get current cart total
        $cartTotal = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });
        
        return Inertia::render('Admin/Users/Show', [
            'user' => $user,
            'cartItems' => $cartItems,
            'orders' => $orders,
            'cartActivities' => $cartActivities,
            'stats' => [
                'totalOrders' => $orders->count(),
                'totalSpent' => number_format($totalSpent, 2),
                'cartItemsCount' => $cartItems->count(),
                'cartTotal' => number_format($cartTotal, 2),
            ]
        ]);
    }
}
