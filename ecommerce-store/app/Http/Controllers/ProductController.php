<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = \App\Models\Product::all();
        return view('products.index', ['products' => $products]);
    }

    public function show($id)
    {
        $product = \App\Models\Product::findOrFail($id);
        return view('products.show', ['product' => $product]);
    }
}
