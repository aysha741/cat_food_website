@extends('layouts.app')

@section('content')
<section class="single-product">
    <div class="sp-image-container">
        @if($product->badge)
            <span class="product-badge detail-badge">{{ $product->badge }}</span>
        @endif
        <img src="{{ asset('images/' . ($product->image_url ?? 'dry_kibble.png')) }}" alt="{{ $product->name }}" class="sp-image">
    </div>

    <div class="sp-details">
        <div class="detail-kicker">{{ $product->category }} • {{ $product->life_stage }}</div>
        <h1 class="sp-title">{{ $product->name }}</h1>
        <div class="sp-price">${{ number_format($product->price, 2) }}</div>

        <div class="detail-specs">
            <span>Protein: {{ $product->protein_source ?? 'Balanced blend' }}</span>
            <span>Pack size: {{ $product->package_size ?? 'Standard pack' }}</span>
            <span>Delivery: City-wide</span>
        </div>

        <p class="sp-description">{{ $product->description }}</p>

        <div class="sp-stock {{ $product->stock > 0 ? 'in-stock' : 'out-of-stock' }}">
            {{ $product->stock > 0 ? 'In stock (' . $product->stock . ' available)' : 'Out of stock' }}
        </div>

        @auth
            @if($product->stock > 0)
                <form method="POST" action="{{ route('cart.store', $product) }}" class="sp-form">
                    @csrf
                    <input type="number" min="1" max="{{ $product->stock }}" name="quantity" value="1" class="qty-input">
                    <button type="submit" class="btn-add">Add to Cart</button>
                </form>
            @endif
        @else
            <a href="{{ route('login') }}" class="btn-add btn-login detail-login">Login to Buy</a>
        @endauth
    </div>
</section>

@if($relatedProducts->isNotEmpty())
    <section class="products-section related-products">
        <div class="section-heading">
            <div>
                <span class="eyebrow">Related picks</span>
                <h2 class="section-title">Similar products you may like</h2>
            </div>
        </div>
        <div class="product-grid">
            @foreach ($relatedProducts as $relatedProduct)
                <div class="product-card">
                    <a href="{{ route('products.show', $relatedProduct) }}">
                        <img src="{{ asset('images/' . ($relatedProduct->image_url ?? 'dry_kibble.png')) }}" alt="{{ $relatedProduct->name }}" class="product-image">
                    </a>
                    <div class="product-info">
                        <span class="product-category">{{ $relatedProduct->category }}</span>
                        <h3 class="product-title">{{ $relatedProduct->name }}</h3>
                        <p class="product-meta">{{ $relatedProduct->life_stage }} • {{ $relatedProduct->package_size }}</p>
                        <div class="product-price">${{ number_format($relatedProduct->price, 2) }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endif
@endsection
