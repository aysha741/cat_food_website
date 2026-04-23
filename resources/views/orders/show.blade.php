@extends('layouts.app')

@section('content')
    <h1>Order {{ $order->order_number }}</h1>
    <p>Status: {{ $order->status }}</p>
    <p>Total: ${{ number_format($order->total_amount, 2) }}</p>

    <h3>Items</h3>
    <ul>
        @foreach ($order->items as $item)
            <li>
                {{ $item->product_name }} x {{ $item->quantity }}
                - ${{ number_format($item->line_total, 2) }}
            </li>
        @endforeach
    </ul>
@endsection
