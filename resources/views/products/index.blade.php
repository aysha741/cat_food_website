@extends('layouts.app')

@section('content')

@if(request()->routeIs('home'))
    <section class="hero">
        <img src="{{ asset('images/hero.png') }}" alt="Happy cat eating premium food" class="hero-bg">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1>Gourmet Meals for the Feline You Love</h1>
            <p>100% natural, vet-approved recipes designed to keep your cat healthy, happy, and purring for more.</p>
            <a href="#shop" class="btn btn-primary">Shop Now</a>
        </div>
    </section>

    <section class="features">
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">100%</div>
                <h3>Natural</h3>
                <p>No artificial colors, flavors, or preservatives.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">HP</div>
                <h3>High Protein</h3>
                <p>Real meat is always our first ingredient.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">Vet</div>
                <h3>Vet Approved</h3>
                <p>Formulated to support complete and balanced feline nutrition.</p>
            </div>
        </div>
    </section>
@endif

<section class="products-section" id="shop">
    <div class="section-heading">
        <div>
            <span class="eyebrow">Storefront</span>
            <h2 class="section-title">Our premium selection</h2>
        </div>
        <p class="section-copy">Filter by meal type, life stage, or search terms to find the right formula for each cat.</p>
    </div>

    <form method="GET" action="{{ route('products.index') }}" class="catalog-toolbar">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search products or ingredients">
        <select name="category">
            <option value="">All categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
            @endforeach
        </select>
        <select name="life_stage">
            <option value="">All life stages</option>
            @foreach ($lifeStages as $lifeStage)
                <option value="{{ $lifeStage }}" @selected(request('life_stage') === $lifeStage)>{{ $lifeStage }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary">Apply Filters</button>
    </form>

    <div class="product-grid">
        @forelse ($products as $product)
            <div class="product-card">
                @if($product->badge)
                    <span class="product-badge">{{ $product->badge }}</span>
                @endif
                <a href="{{ route('products.show', $product) }}">
                    <img src="{{ asset('images/' . ($product->image_url ?? 'dry_kibble.png')) }}" alt="{{ $product->name }}" class="product-image">
                </a>
                <div class="product-info">
                    <span class="product-category">{{ $product->category }}</span>
                    <a href="{{ route('products.show', $product) }}">
                        <h3 class="product-title">{{ $product->name }}</h3>
                    </a>
                    <p class="product-meta">{{ $product->life_stage }} | {{ $product->protein_source ?? 'Balanced protein' }} | {{ $product->package_size ?? 'Standard pack' }}</p>
                    <p class="product-description">{{ \Illuminate\Support\Str::limit($product->description, 92) }}</p>
                    <div class="product-price">${{ number_format($product->price, 2) }}</div>

                    @auth
                        <form method="POST" action="{{ route('cart.store', $product) }}" class="add-to-cart-form">
                            @csrf
                            <input type="number" min="1" max="{{ $product->stock }}" name="quantity" value="1" class="qty-input" {{ $product->stock < 1 ? 'disabled' : '' }}>
                            <button type="submit" class="btn-add" {{ $product->stock < 1 ? 'disabled' : '' }}>
                                {{ $product->stock > 0 ? 'Add to Cart' : 'Out of Stock' }}
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn-add btn-login">Login to Buy</a>
                    @endauth
                </div>
            </div>
        @empty
            <p style="grid-column: 1/-1; text-align: center; color: var(--text-light);">No products found.</p>
        @endforelse
    </div>

    <div class="pagination-wrap">
        {{ $products->links() }}
    </div>
</section>

@endsection
