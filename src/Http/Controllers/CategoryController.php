<?php

namespace Webprog\Shop\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Webprog\Shop\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::with('parent')->paginate(15);
        return view('shop::categories.index', compact('categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('shop::categories.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:shop_categories,slug',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:shop_categories,id',
        ]);

        Category::create($validated);
        return redirect()->route('shop.categories.index')->with('success', 'Category created successfully.');
    }

    public function show(Category $category)
    {
        $category->load('parent', 'children', 'products');
        return view('shop::categories.show', compact('category'));
    }

    public function edit(Category $category)
    {
        $categories = Category::where('id', '!=', $category->id)->get();
        return view('shop::categories.edit', compact('category', 'categories'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:shop_categories,slug,' . $category->id,
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:shop_categories,id',
        ]);

        $category->update($validated);
        return redirect()->route('shop.categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('shop.categories.index')->with('success', 'Category deleted successfully.');
    }
}
