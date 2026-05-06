<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function __invoke()
    {
        return view('home', [
            'categories' => Category::where('is_active', true)->withCount('products')->limit(6)->get(),
            'products' => Product::with('images', 'category')->where('is_active', true)->latest()->limit(6)->get(),
        ]);
    }
}
