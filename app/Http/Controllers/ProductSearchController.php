<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductSearchController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::query()
            ->search($request->search)
            ->priceBetween($request->min_price, $request->max_price)
            ->active($request->is_active)
            ->hasVariations($request->has_variations)
            ->orderByFilter($request->sort)
            ->paginate(12)
            ->appends($request->query());

        return view('search.products', compact('products'));
    }
}
