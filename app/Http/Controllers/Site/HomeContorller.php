<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\product;

class HomeContorller extends Controller
{
    public function index()
    {
        $about = About::first();
        $products = product::select('id', 'image', 'price', 'description', 'title', 'slug')
            ->active(true)
            ->latest()
            ->take(6)
            ->get();
        return view('site.home', compact('products', 'about'));
    }
}
