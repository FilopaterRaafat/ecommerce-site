<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('Search');

        $products = product::select('id', 'image', 'price', 'description', 'title', 'slug', 'created_at')
            ->when($search, function ($query) use ($search) {
                $query->where('title', 'like', "%$search%")
                    ->orWhere('description', 'like', "%$search%");
            })
            ->active(true)
            ->latest()
            ->paginate(9)
            ->withQueryString();
        return  ProductResource::collection($products);
    }
}
