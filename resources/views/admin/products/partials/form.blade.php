<form method="POST" action="{{ $action }}">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <p>
        <label>Name</label><br>
        <input type="text" name="name" value="{{ old('name', $product?->name) }}" required>
    </p>
    <p>
        <label>Category</label><br>
        <select name="category" required>
            @foreach ($categories as $category)
                <option value="{{ $category->name }}" @selected(old('category', $product?->category ?? 'Dry Food') === $category->name)>{{ $category->name }}</option>
            @endforeach
        </select>
    </p>
    <p>
        <label>Life Stage</label><br>
        <input type="text" name="life_stage" value="{{ old('life_stage', $product?->life_stage ?? 'Adult') }}" required>
    </p>
    <p>
        <label>Protein Source</label><br>
        <input type="text" name="protein_source" value="{{ old('protein_source', $product?->protein_source) }}">
    </p>
    <p>
        <label>Package Size</label><br>
        <input type="text" name="package_size" value="{{ old('package_size', $product?->package_size) }}">
    </p>
    <p>
        <label>Badge</label><br>
        <input type="text" name="badge" value="{{ old('badge', $product?->badge) }}">
    </p>
    <p>
        <label>Description</label><br>
        <textarea name="description">{{ old('description', $product?->description) }}</textarea>
    </p>
    <p>
        <label>Price</label><br>
        <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $product?->price) }}" required>
    </p>
    <p>
        <label>Stock</label><br>
        <input type="number" min="0" name="stock" value="{{ old('stock', $product?->stock) }}" required>
    </p>
    <p>
        <label>Image Filename</label><br>
        <input type="text" name="image_url" value="{{ old('image_url', $product?->image_url) }}" placeholder="dry_kibble.png">
    </p>
    <p>
        <label>
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product?->is_active ?? true) ? 'checked' : '' }}>
            Active
        </label>
    </p>
    <p>
        <label>
            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product?->is_featured ?? false) ? 'checked' : '' }}>
            Featured
        </label>
    </p>
    <button type="submit">Save</button>
</form>
