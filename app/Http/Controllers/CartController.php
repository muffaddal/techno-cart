<?php

namespace App\Http\Controllers;

use App\Models\CartActivity;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CartController extends Controller
{
    public function index(Request $request): Response
    {
        $cartItems = $request->user()
            ->cartItems()
            ->with('product')
            ->get();

        $total = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        return Inertia::render('Cart/Index', [
            'cartItems' => $cartItems,
            'total' => number_format($total, 2),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        // Check stock availability
        if ($product->stock_quantity < $validated['quantity']) {
            return back()->with('error', 'Not enough stock available.');
        }

        // Check if item already exists in cart
        $cartItem = CartItem::where('user_id', $request->user()->id)
            ->where('product_id', $validated['product_id'])
            ->first();

        if ($cartItem) {
            // Update quantity if already in cart
            $newQuantity = $cartItem->quantity + $validated['quantity'];
            
            if ($product->stock_quantity < $newQuantity) {
                return back()->with('error', 'Not enough stock available.');
            }

            $previousQuantity = $cartItem->quantity;
            $cartItem->update(['quantity' => $newQuantity]);
            
            // Log activity
            CartActivity::create([
                'user_id' => $request->user()->id,
                'product_id' => $validated['product_id'],
                'product_name' => $product->name,
                'action' => 'updated',
                'quantity' => $newQuantity,
                'previous_quantity' => $previousQuantity,
            ]);
            
            return back()->with('success', 'Cart updated successfully!');
        }

        // Create new cart item
        CartItem::create([
            'user_id' => $request->user()->id,
            'product_id' => $validated['product_id'],
            'quantity' => $validated['quantity'],
        ]);

        // Log activity
        CartActivity::create([
            'user_id' => $request->user()->id,
            'product_id' => $validated['product_id'],
            'product_name' => $product->name,
            'action' => 'added',
            'quantity' => $validated['quantity'],
        ]);

        return back()->with('success', 'Product added to cart!');
    }

    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        // Ensure the cart item belongs to the authenticated user
        if ($cartItem->user_id !== $request->user()->id) {
            abort(403);
        }

        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        // Check stock availability
        if ($cartItem->product->stock_quantity < $validated['quantity']) {
            return back()->with('error', 'Not enough stock available.');
        }

        $previousQuantity = $cartItem->quantity;
        $cartItem->update(['quantity' => $validated['quantity']]);

        // Log activity
        CartActivity::create([
            'user_id' => $request->user()->id,
            'product_id' => $cartItem->product_id,
            'product_name' => $cartItem->product->name,
            'action' => 'updated',
            'quantity' => $validated['quantity'],
            'previous_quantity' => $previousQuantity,
        ]);

        return back()->with('success', 'Cart updated successfully!');
    }

    public function destroy(Request $request, CartItem $cartItem): RedirectResponse
    {
        // Ensure the cart item belongs to the authenticated user
        if ($cartItem->user_id !== $request->user()->id) {
            abort(403);
        }

        // Log activity before deleting
        CartActivity::create([
            'user_id' => $request->user()->id,
            'product_id' => $cartItem->product_id,
            'product_name' => $cartItem->product->name,
            'action' => 'removed',
            'quantity' => 0,
            'previous_quantity' => $cartItem->quantity,
        ]);

        $cartItem->delete();

        return back()->with('success', 'Item removed from cart!');
    }

    public function getCartCount(Request $request)
    {
        $count = $request->user()->cartItems()->sum('quantity');
        
        return response()->json(['count' => $count]);
    }
}
