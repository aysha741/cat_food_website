@extends('layouts.app')

@section('content')
<section class="checkout-page">
    <div class="page-heading">
        <span class="eyebrow">Admin</span>
        <h1>Edit Category</h1>
    </div>

    <div class="checkout-form-card" style="max-width:700px; margin:0 auto;">
        <form method="POST" action="{{ route('admin.categories.update', $category) }}">
            @csrf
            @method('PUT')
            <div class="checkout-grid">
                <label class="full-width">
                    <span>Name</span>
                    <input type="text" name="name" value="{{ old('name', $category->name) }}" required>
                </label>
                <label class="full-width">
                    <span><input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }}> Active</span>
                </label>
            </div>
            <button type="submit" class="btn btn-primary checkout-submit">Save Category</button>
        </form>
    </div>
</section>
@endsection
