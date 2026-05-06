<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('category', 'images')
            ->where('is_active', true)
            ->when($request->filled('category'), fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $request->category)))
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($query) => $query
                ->where('name', 'like', '%'.$request->q.'%')
                ->orWhere('botanical_name', 'like', '%'.$request->q.'%')
                ->orWhere('description', 'like', '%'.$request->q.'%')))
            ->when($request->filled('price_min'), fn ($q) => $q->where('price', '>=', $request->price_min))
            ->when($request->filled('price_max'), fn ($q) => $q->where('price', '<=', $request->price_max))
            ->when($request->filled('volume'), fn ($q) => $q->where('volume_ml', $request->volume))
            ->when($request->filled('country'), fn ($q) => $q->where('country_of_origin', $request->country))
            ->when($request->boolean('available'), fn ($q) => $q->where('stock_quantity', '>', 0));

        match ($request->get('sort')) {
            'price_asc' => $products->orderBy('price'),
            'price_desc' => $products->orderByDesc('price'),
            'name' => $products->orderBy('name'),
            default => $products->latest(),
        };

        return view('catalog.index', [
            'products' => $products->paginate(12)->withQueryString(),
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
            'countries' => Product::whereNotNull('country_of_origin')->distinct()->pluck('country_of_origin'),
            'volumes' => Product::select('volume_ml')->distinct()->orderBy('volume_ml')->pluck('volume_ml'),
        ]);
    }

    public function show(string $slug)
    {
        $product = Product::with('category', 'images', 'attributes')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $related = Product::with('images')
            ->where('category_id', $product->category_id)
            ->where('id', '<>', $product->id)
            ->where('is_active', true)
            ->limit(4)
            ->get();

        return view('catalog.show', compact('product', 'related'));
    }
}
