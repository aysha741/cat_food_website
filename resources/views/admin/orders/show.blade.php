@extends('layouts.app')

@section('content')
<section class="checkout-page">
    <div class="page-heading">
        <span class="eyebrow">Admin</span>
        <h1>Order {{ $order->order_number }}</h1>
    </div>

    <div class="checkout-layout">
        <div class="cart-table-wrap">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Qty</th>
                        <th>Unit</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>${{ number_format($item->unit_price, 2) }}</td>
                            <td>${{ number_format($item->line_total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <aside class="summary-card">
            <h3>Customer & Status</h3>
            <div class="summary-row"><span>Name</span><strong>{{ $order->customer_name ?? $order->user?->name ?? 'N/A' }}</strong></div>
            <div class="summary-row"><span>Email</span><strong>{{ $order->email ?? $order->user?->email ?? 'N/A' }}</strong></div>
            <div class="summary-row"><span>Phone</span><strong>{{ $order->phone ?? 'N/A' }}</strong></div>
            <div class="summary-row"><span>City</span><strong>{{ $order->city ?? 'N/A' }}</strong></div>
            <div class="summary-row total"><span>Total</span><strong>${{ number_format($order->total_amount, 2) }}</strong></div>

            <form method="POST" action="{{ route('admin.orders.update', $order) }}" style="margin-top:1rem;">
                @csrf
                @method('PATCH')
                <select name="status" style="width:100%; padding:1rem; border-radius:12px; border:1px solid var(--border-color);">
                    @foreach (['pending', 'placed', 'processing', 'shipped', 'completed', 'cancelled'] as $status)
                        <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary checkout-submit">Update Status</button>
            </form>
        </aside>
    </div>
</section>
@endsection
