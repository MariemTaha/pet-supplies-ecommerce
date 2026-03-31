<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $featured = Product::query()
            ->where('is_featured', true)
            ->orderByDesc('created_at')
            ->limit(8)
            ->get();

        return view('store.home', [
            'featuredProducts' => $featured,
        ]);
    }
}

