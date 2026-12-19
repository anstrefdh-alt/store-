<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class FrontController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();

        // يعرض جميع المنتجات (أو حسب الصنف المختار في الفلتر)
        if ($request->filled('category') && $request->category !== 'all') {
            $products = Product::where('category', $request->category)->get();
        } else {
            $products = Product::all();
        }

        return view('home.index', compact('products', 'categories'));
    }
}