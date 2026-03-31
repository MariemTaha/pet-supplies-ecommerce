<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = (string) $request->query('search', '');

        $products = Product::query()
            ->when($search !== '', fn ($q) => $q->where('name', 'like', '%' . $search . '%'))
            ->orderByDesc('created_at')
            ->paginate(12)
            ->withQueryString();

        return view('store.products.index', [
            'products' => $products,
            'search' => $search,
        ]);
    }

    public function show(Product $product)
    {
        return view('store.products.show', [
            'product' => $product,
        ]);
    }
}

