<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Brand;
use Illuminate\Http\Request;

class WebsiteController extends Controller
{
    public function home()
    {
        $products = Product::with(['category', 'brand'])
            ->where('status', 'active')
            ->latest()
            ->take(8)
            ->get();

        $categories = Category::latest()->take(6)->get();
        $brands = Brand::latest()->take(6)->get();

        return view('website.home', compact('products', 'categories', 'brands'));
    }

    public function products(Request $request)
    {
        $products = Product::with(['category', 'brand'])
            ->where('status', 'active')
            ->when($request->search, function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                      ->orWhere('sku', 'like', '%' . $request->search . '%');
            })
            ->latest()
            ->paginate(9);

        return view('website.products', compact('products'));
    }

    public function productDetails(Product $product)
    {
        return view('website.product-details', compact('product'));
    }

    public function categories()
    {
        $categories = Category::withCount('products')->latest()->get();
        return view('website.categories', compact('categories'));
    }

    public function categoryProducts(Category $category)
    {
        $products = $category->products()->where('status', 'active')->paginate(9);
        return view('website.category-products', compact('category', 'products'));
    }

    public function subCategories()
    {
        $subCategories = SubCategory::with('category')->withCount('products')->latest()->get();
        return view('website.subcategories', compact('subCategories'));
    }

    public function brands()
    {
        $brands = Brand::withCount('products')->latest()->get();
        return view('website.brands', compact('brands'));
    }

    public function brandProducts(Brand $brand)
    {
        $products = $brand->products()->where('status', 'active')->paginate(9);
        return view('website.brand-products', compact('brand', 'products'));
    }

    public function about()
    {
        return view('website.about');
    }

    public function contact()
    {
        return view('website.contact');
    }
}