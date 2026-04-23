@extends('layouts.app')

@section('content')
    <h1>Manage Products</h1>
    <p><a href="{{ route('admin.products.create') }}">Create product</a></p>

    <table width="100%" cellpadding="8">
        <thead>
            <tr>
                <th align="left">Name</th>
                <th align="left">Price</th>
                <th align="left">Stock</th>
                <th align="left">Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>${{ number_format($product->price, 2) }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>{{ $product->is_active ? 'Active' : 'Inactive' }}</td>
                    <td>
                        <a href="{{ route('admin.products.edit', $product) }}">Edit</a>
                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $products->links() }}
@endsection
