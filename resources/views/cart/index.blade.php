@extends('layouts.app')

@section('content')
<section class="cart-page">
    <div class="page-heading">
        <span class="eyebrow">Basket</span>
        <h1>Your cart</h1>
    </div>

    @if ($cart->items->isEmpty())
        <div class="empty-state">
            <p>Your cart is empty.</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary">Start Shopping</a>
        </div>
    @else
        <div class="cart-layout">
            <div class="cart-table-wrap">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cart->items as $item)
                            <tr>
                                <td>
                                    <div class="cart-product">
                                        <img src="{{ asset('images/' . ($item->product?->image_url ?? 'dry_kibble.png')) }}" alt="{{ $item->product?->name }}">
                                        <div>
                                            <strong>{{ $item->product?->name }}</strong>
                                            <span>{{ $item->product?->category }} • {{ $item->product?->package_size }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>${{ number_format($item->unit_price, 2) }}</td>
                                <td>
                                    <form method="POST" action="{{ route('cart.update', $item->product_id) }}" class="quantity-form">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" min="1" max="{{ $item->product?->stock ?? $item->quantity }}" name="quantity" value="{{ $item->quantity }}" class="qty-input">
                                        <button type="submit" class="cart-action secondary">Update</button>
                                    </form>
                                </td>
                                <td class="line-total">${{ number_format($item->quantity * $item->unit_price, 2) }}</td>
                                <td>
                                    <form method="POST" action="{{ route('cart.destroy', $item->product_id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="cart-action danger">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <aside class="summary-card">
                <h3>Order summary</h3>
                <div class="summary-row">
                    <span>Subtotal</span>
                    <strong>${{ number_format($total, 2) }}</strong>
                </div>
                <div class="summary-row">
                    <span>Shipping</span>
                    <strong>Calculated at checkout</strong>
                </div>
                <div class="summary-row total">
                    <span>Total</span>
                    <strong>${{ number_format($total, 2) }}</strong>
                </div>
                <a href="{{ route('checkout.index') }}" class="btn btn-primary summary-button">Proceed to Checkout</a>
            </aside>
        </div>
    @endif
</section>
@endsection
