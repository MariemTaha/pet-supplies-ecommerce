<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;

class AboutController extends Controller
{
    public function index()
    {
        return view('store.about.index');
    }
}

