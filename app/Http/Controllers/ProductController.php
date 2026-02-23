<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Setting;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->where('status', true);

        // AJAX Filtering Logic
        if ($request->ajax()) {
            if ($request->has('categories')) {
                $query->whereIn('category_id', $request->categories);
            }

            if ($request->has('min_price')) {
                $query->where('price', '>=', $request->min_price);
            }

            if ($request->has('max_price')) {
                $query->where('price', '<=', $request->max_price);
            }

            if ($request->has('search')) {
                $query->where('name', 'like', '%' . $request->search . '%');
            }

            if ($request->has('sort')) {
                switch ($request->sort) {
                    case 'price_low': $query->orderBy('price', 'asc'); break;
                    case 'price_high': $query->orderBy('price', 'desc'); break;
                    case 'newest': $query->latest(); break;
                    default: $query->orderBy('rating', 'desc'); break;
                }
            }

            $products = $query->paginate(12);
            return view('products.partials.list', compact('products'))->render();
        }

        $products = $query->paginate(12);
        $categories = Category::withCount(['products' => function($q) {
            $q->where('status', true);
        }])->get();
        $settings = Setting::all()->pluck('value', 'key');

        return view('products.index', compact('products', 'categories', 'settings'));
    }

    public function show(Product $product)
    {
        $product->load('category');
        $settings = Setting::all()->pluck('value', 'key');
        
        // Related products
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', true)
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'settings', 'relatedProducts'));
    }
}
