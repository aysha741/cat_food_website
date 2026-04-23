@extends('layouts.app')

@section('content')
<section class="checkout-page">
    <div class="page-heading centered">
        <span class="eyebrow">Checkout</span>
        <h1>Secure your order</h1>
    </div>

    @if (!$cart || $cart->items->isEmpty())
        <div class="empty-state narrow">
            <p>Your cart is empty.</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary">Continue Shopping</a>
        </div>
    @else
        <div class="checkout-layout">
            <form method="POST" action="{{ route('checkout.store') }}" class="checkout-form-card">
                @csrf
                <h2>Delivery details</h2>
                <div class="checkout-grid">
                    <label>
                        <span>Full name</span>
                        <input type="text" name="customer_name" value="{{ old('customer_name', auth()->user()->name) }}" required>
                    </label>
                    <label>
                        <span>Email</span>
                        <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required>
                    </label>
                    <label>
                        <span>Phone</span>
                        <input type="text" name="phone" value="{{ old('phone') }}" required>
                    </label>
                    <label>
                        <span>City</span>
                        <input type="text" name="city" value="{{ old('city', 'Dhaka') }}" required>
                    </label>
                    <label class="full-width">
                        <span>Address</span>
                        <input type="text" name="address_line" value="{{ old('address_line') }}" required>
                    </label>
                    <label>
                        <span>Postal code</span>
                        <input type="text" name="postal_code" value="{{ old('postal_code') }}">
                    </label>
                    <label>
                        <span>Payment</span>
                        <select name="payment_method" required>
                            <option value="cash_on_delivery" selected>Cash on delivery</option>
                        </select>
                    </label>
                    <label class="full-width">
                        <span>Delivery notes</span>
                        <textarea name="notes" rows="4">{{ old('notes') }}</textarea>
                    </label>
                </div>
                <button type="submit" class="btn btn-primary checkout-submit">Confirm & Place Order</button>
            </form>

            <aside class="summary-card checkout-summary">
                <h3>Order total</h3>
                @foreach ($cart->items as $item)
                    <div class="summary-row">
                        <span>{{ $item->product?->name }} x {{ $item->quantity }}</span>
                        <strong>${{ number_format($item->quantity * $item->unit_price, 2) }}</strong>
                    </div>
                @endforeach
                <div class="summary-row total">
                    <span>Total</span>
                    <strong>${{ number_format($total, 2) }}</strong>
                </div>
                <a href="{{ route('cart.index') }}" class="back-link">Back to Cart</a>
            </aside>
        </div>
    @endif
</section>
@endsection
