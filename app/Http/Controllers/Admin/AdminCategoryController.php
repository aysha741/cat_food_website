<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminCategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('name')->paginate(15);

        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        Category::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Category created.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name,' . $category->id],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $oldName = $category->name;

        $category->update([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
            'is_active' => $request->boolean('is_active'),
        ]);

        \App\Models\Product::where('category', $oldName)->update(['category' => $data['name']]);

        return redirect()->route('admin.categories.index')->with('success', 'Category updated.');
    }

    public function destroy(Category $category)
    {
        abort_if(\App\Models\Product::where('category', $category->name)->exists(), 422, 'Reassign products before deleting this category.');

        $category->delete();

        return back()->with('success', 'Category deleted.');
    }
}
