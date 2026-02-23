<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Testimonial;
use App\Models\Setting;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            if ($request->has('get_products')) {
                $featuredProducts = Product::with('category')
                    ->where('status', true)
                    ->latest()
                    ->take(12)
                    ->select('id', 'name', 'slug', 'category_id', 'price', 'image', 'rating', 'status', 'sku', 'created_at')
                    ->get();
                $settings = Setting::all()->pluck('value', 'key');
                return view('partials.product_slides', compact('featuredProducts', 'settings'))->render();
            }

            if ($request->has('get_categories')) {
                $categories = Category::withCount('products')->select('id', 'name', 'slug', 'image')->take(12)->get();
                return view('partials.category_slides', compact('categories'))->render();
            }

            if ($request->has('get_testimonials')) {
                $testimonials = Testimonial::latest()
                    ->select('id', 'name', 'role', 'message', 'rating', 'image')
                    ->take(6)
                    ->get();
                return view('partials.testimonial_slides', compact('testimonials'))->render();
            }
        }

        $settings = Setting::all()->pluck('value', 'key');
        $categories = Category::has('products')->take(6)->get();

        return view('welcome', compact('settings', 'categories'));
    }
}
