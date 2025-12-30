<?php

namespace App\Http\Controllers;

use App\Jobs\SendLowStockNotification;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class CheckoutController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $cartItems = $user->cartItems()->with('product')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty!');
        }

        // Use database transaction to ensure data integrity
        DB::beginTransaction();

        try {
            // Calculate total
            $total = $cartItems->sum(function ($item) {
                return $item->product->price * $item->quantity;
            });

            // Create order
            $order = Order::create([
                'user_id' => $user->id,
                'total_amount' => $total,
                'status' => 'completed',
            ]);

            // Create order items and update stock
            foreach ($cartItems as $cartItem) {
                $product = $cartItem->product;

                // Check stock availability
                if ($product->stock_quantity < $cartItem->quantity) {
                    DB::rollBack();
                    return redirect()->route('cart.index')
                        ->with('error', "Not enough stock for {$product->name}. Please update your cart.");
                }

                // Create order item with snapshot data
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $cartItem->quantity,
                    'price_at_purchase' => $product->price,
                ]);

                // Reduce stock quantity
                $product->decrement('stock_quantity', $cartItem->quantity);

                // Check if stock is now at low stock threshold (1 or less)
                $updatedProduct = $product->fresh();
                if ($updatedProduct->stock_quantity <= 1) {
                    // Dispatch low stock notification job
                    SendLowStockNotification::dispatch($updatedProduct);
                }
            }

            // Clear the cart
            $user->cartItems()->delete();

            DB::commit();

            return redirect()->route('checkout.success', $order)
                ->with('success', 'Order placed successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->route('cart.index')
                ->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function success(Request $request, Order $order): Response
    {
        // Ensure the order belongs to the authenticated user
        if ($order->user_id !== $request->user()->id) {
            abort(403);
        }

        $order->load('orderItems.product');

        return Inertia::render('Checkout/Success', [
            'order' => $order,
        ]);
    }
}
