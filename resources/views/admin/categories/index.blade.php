@extends('layouts.app')

@section('content')
<section class="cart-page">
    <div class="page-heading">
        <span class="eyebrow">Admin</span>
        <h1>Manage Categories</h1>
    </div>

    <div class="checkout-layout">
        <div class="cart-table-wrap">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td>{{ $category->name }}</td>
                            <td>{{ $category->is_active ? 'Active' : 'Hidden' }}</td>
                            <td>
                                <a href="{{ route('admin.categories.edit', $category) }}" class="nav-ghost">Edit</a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="cart-action danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="pagination-wrap">
                {{ $categories->links() }}
            </div>
        </div>

        <aside class="checkout-form-card">
            <h2>Add Category</h2>
            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf
                <div class="checkout-grid">
                    <label class="full-width">
                        <span>Name</span>
                        <input type="text" name="name" required>
                    </label>
                    <label class="full-width">
                        <span><input type="checkbox" name="is_active" value="1" checked> Active</span>
                    </label>
                </div>
                <button type="submit" class="btn btn-primary checkout-submit">Create Category</button>
            </form>
        </aside>
    </div>
</section>
@endsection
