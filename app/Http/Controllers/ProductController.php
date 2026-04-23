<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $query = Product::query()
            ->where('is_active', true)
            ->when(request('category'), fn ($builder, $category) => $builder->where('category', $category))
            ->when(request('life_stage'), fn ($builder, $lifeStage) => $builder->where('life_stage', $lifeStage))
            ->when(request('q'), function ($builder, $search) {
                $builder->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', '%' . $search . '%')
                        ->orWhere('description', 'like', '%' . $search . '%')
                        ->orWhere('protein_source', 'like', '%' . $search . '%');
                });
            });

        $products = $query->orderByDesc('is_featured')->latest()->paginate(12)->withQueryString();
        $featuredProducts = Product::where('is_active', true)
            ->where('is_featured', true)
            ->latest()
            ->take(3)
            ->get();
        $categories = Category::where('is_active', true)->orderBy('name')->pluck('name');
        $lifeStages = Product::where('is_active', true)->select('life_stage')->distinct()->pluck('life_stage');

        return view('products.index', compact('products', 'featuredProducts', 'categories', 'lifeStages'));
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);

        $relatedProducts = Product::where('is_active', true)
            ->where('id', '!=', $product->id)
            ->where('category', $product->category)
            ->take(3)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }
}
