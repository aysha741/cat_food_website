@extends('layouts.app')

@section('content')
<section class="cart-page">
    <div class="page-heading">
        <span class="eyebrow">Admin</span>
        <h1>Website Control Panel</h1>
    </div>

    <div class="features-grid" style="margin-bottom:2rem;">
        <div class="feature-card">
            <div class="feature-icon">P</div>
            <h3>{{ $stats['products'] }} Products</h3>
            <p>Manage product inventory, pricing, stock, and merchandising.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">C</div>
            <h3>{{ $stats['categories'] }} Categories</h3>
            <p>Control category labels used across catalog browsing and admin forms.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">O</div>
            <h3>{{ $stats['orders'] }} Orders</h3>
            <p>Review checkout flow, update order status, and track recent activity.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">$</div>
            <h3>${{ number_format($stats['revenue'], 2) }}</h3>
            <p>Total revenue recorded through the current checkout pipeline.</p>
        </div>
    </div>

    <div class="hero-actions" style="margin-bottom:2rem;">
        <a href="{{ route('admin.products.index') }}" class="btn btn-primary">Manage Products</a>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary" style="color:var(--primary-deep); border-color:var(--border-color); background:rgba(255,255,255,0.8);">Manage Categories</a>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary" style="color:var(--primary-deep); border-color:var(--border-color); background:rgba(255,255,255,0.8);">Control Orders</a>
    </div>

    <div class="cart-table-wrap">
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Recent Order</th>
                    <th>Customer</th>
                    <th>Status</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentOrders as $order)
                    <tr>
                        <td>{{ $order->order_number }}</td>
                        <td>{{ $order->customer_name ?? 'N/A' }}</td>
                        <td>{{ ucfirst($order->status) }}</td>
                        <td>${{ number_format($order->total_amount, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">No orders yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
