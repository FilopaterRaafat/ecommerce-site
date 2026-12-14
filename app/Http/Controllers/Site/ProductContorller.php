<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\product;
use Illuminate\Http\Request;
use Pest\Mutate\Mutators\Visibility\FunctionProtectedToPrivate;

class ProductContorller extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('Search');

        $products = product::select('id', 'image', 'price', 'description', 'title', 'slug')
            ->when($search, function ($query) use ($search) {
                $query->where('title', 'like', "%$search%")
                    ->orWhere('description', 'like', "%$search%");
            })
            ->active(true)
            ->latest()
            ->paginate(9)
            ->withQueryString();
        return view('site.products.index', compact('products'));
    }

    public function show(product $product)
    {
        return view('site.products.show', compact('product'));
    }
}
