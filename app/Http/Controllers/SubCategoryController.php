<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;

class SubCategoryController extends Controller
{
    public function index()
    {
        $subCategories = SubCategory::with('category')->latest()->paginate(5);
        return view('sub_categories.index', compact('subCategories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('sub_categories.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required',
            'name' => 'required',
            'description' => 'nullable',
        ]);

        SubCategory::create($request->all());

        return redirect()->route('sub-categories.index')
            ->with('success', 'Sub-category added successfully.');
    }

    public function edit(SubCategory $sub_category)
    {
        $categories = Category::all();
        return view('sub_categories.edit', compact('sub_category', 'categories'));
    }

    public function update(Request $request, SubCategory $sub_category)
    {
        $request->validate([
            'category_id' => 'required',
            'name' => 'required',
            'description' => 'nullable',
        ]);

        $sub_category->update($request->all());

        return redirect()->route('sub-categories.index')
            ->with('success', 'Sub-category updated successfully.');
    }

    public function destroy(SubCategory $sub_category)
    {
        $sub_category->delete();

        return redirect()->route('sub-categories.index')
            ->with('success', 'Sub-category deleted successfully.');
    }
}