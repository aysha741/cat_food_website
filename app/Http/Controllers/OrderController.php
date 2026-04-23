<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function checkout()
    {
        $cart = Cart::where('user_id', auth()->id())->with('items.product')->first();
        $total = $cart?->items->sum(fn ($item) => $item->quantity * $item->unit_price) ?? 0;

        return view('checkout.index', compact('cart', 'total'));
    }

    public function store(Request $request)
    {
        $cart = Cart::where('user_id', auth()->id())->with('items.product')->firstOrFail();
        abort_if($cart->items->isEmpty(), 422, 'Cart is empty.');

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'address_line' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'payment_method' => ['required', 'in:cash_on_delivery'],
        ]);

        $order = DB::transaction(function () use ($cart, $data) {
            $total = $cart->items->sum(fn ($item) => $item->quantity * $item->unit_price);

            $order = Order::create([
                'user_id' => auth()->id(),
                'customer_name' => $data['customer_name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'address_line' => $data['address_line'],
                'city' => $data['city'],
                'postal_code' => $data['postal_code'] ?? null,
                'notes' => $data['notes'] ?? null,
                'payment_method' => $data['payment_method'],
                'order_number' => 'CAT-' . now()->format('YmdHis') . '-' . auth()->id(),
                'total_amount' => $total,
                'status' => 'placed',
            ]);

            foreach ($cart->items as $item) {
                abort_if(($item->product?->stock ?? 0) < $item->quantity, 422, 'One or more items no longer have enough stock.');

                $order->items()->create([
                    'product_id' => $item->product_id,
                    'product_name' => $item->product?->name ?? 'Unknown product',
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'line_total' => $item->quantity * $item->unit_price,
                ]);

                $item->product?->decrement('stock', $item->quantity);
            }

            $cart->items()->delete();

            return $order;
        });

        return redirect()->route('orders.show', $order)->with('success', 'Order placed successfully.');
    }

    public function show(Order $order)
    {
        abort_if($order->user_id !== auth()->id(), 403);

        $order->load('items');

        return view('orders.show', compact('order'));
    }
}
