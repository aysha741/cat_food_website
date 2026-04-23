<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = $this->userCart();
        $total = $cart->items->sum(fn ($item) => $item->quantity * $item->unit_price);

        return view('cart.index', compact('cart', 'total'));
    }

    public function store(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:' . max(1, $product->stock)],
        ]);

        abort_if(! $product->is_active || $product->stock < 1, 422, 'This product is currently unavailable.');

        $cart = $this->userCart();
        $item = $cart->items()->firstOrNew(['product_id' => $product->id]);
        $item->quantity = min($product->stock, ($item->exists ? $item->quantity : 0) + (int) $request->quantity);
        $item->unit_price = $product->price;
        $item->save();

        return redirect()->route('cart.index')->with('success', 'Product added to cart.');
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:' . max(1, $product->stock)],
        ]);

        $cart = $this->userCart();
        $item = $cart->items()->where('product_id', $product->id)->firstOrFail();
        $item->update(['quantity' => (int) $request->quantity]);

        return back()->with('success', 'Cart updated.');
    }

    public function destroy(Product $product)
    {
        $cart = $this->userCart();
        $cart->items()->where('product_id', $product->id)->delete();

        return back()->with('success', 'Item removed from cart.');
    }

    private function userCart(): Cart
    {
        return Cart::firstOrCreate(['user_id' => auth()->id()], ['user_id' => auth()->id()])
            ->load('items.product');
    }
}
