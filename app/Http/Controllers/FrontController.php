<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();

        $products = Product::when($request->category_id && $request->category_id != 'all', function ($query) use ($request) {
            return $query->where('category_id', $request->category_id);
        })->get();

        return view('home.index', compact('products', 'categories'));
    }
}
