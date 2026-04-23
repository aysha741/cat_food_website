@extends('layouts.app')

@section('content')
<section class="cart-page">
    <div class="page-heading">
        <span class="eyebrow">Admin</span>
        <h1>Order Control</h1>
    </div>

    <div class="cart-table-wrap">
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Status</th>
                    <th>Total</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr>
                        <td>{{ $order->order_number }}</td>
                        <td>{{ $order->customer_name ?? $order->user?->name ?? 'N/A' }}</td>
                        <td>{{ ucfirst($order->status) }}</td>
                        <td>${{ number_format($order->total_amount, 2) }}</td>
                        <td><a href="{{ route('admin.orders.show', $order) }}" class="nav-pill">View</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination-wrap">
            {{ $orders->links() }}
        </div>
    </div>
</section>
@endsection
