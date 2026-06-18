<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductApiController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->get('q', '');
        $products = Product::with('category')
            ->where('name', 'like', "%{$query}%")
            ->orWhere('generic_name', 'like', "%{$query}%")
            ->orWhere('batch_number', 'like', "%{$query}%")
            ->where('quantity', '>', 0)
            ->limit(50)
            ->get(['id', 'name', 'generic_name', 'price', 'quantity', 'batch_number']);

        return response()->json($products);
    }

    public function show(Product $product)
    {
        return response()->json($product);
    }
}
