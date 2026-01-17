<?php

namespace Modules\Product\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Modules\Product\Models\Product;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     * Hanya untuk melihat, tidak bisa edit (role: user)
     */
    public function index()
    {
        $products = Product::latest()->paginate(10);
        return view('product::public.index', compact('products'));
    }

    /**
     * Show the specified resource.
     * Hanya untuk melihat, tidak bisa edit (role: user)
     */
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('product::public.show', compact('product'));
    }
}
