<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    // عرض جميع المنتجات
  public function index()
{
    $products = Product::all();
    $categories = Category::pluck('name', 'id');
    return view('admin.products.index', compact('products', 'categories'));
}
    // عرض صفحة إضافة منتج
    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    // حفظ المنتج الجديد
    public function store(Request $request)
    {
        $product = new Product();
        $product->name = $request->name;
        $product->quantity = $request->quantity;
        $product->price = $request->price;
        $product->description = $request->description;
        $product->category = $request->category;
        $product->save();

        return redirect('/admin/products');
    }

    // عرض صفحة تعديل منتج
    public function edit($id)
    {
        $product = Product::find($id);
        $categories = Category::all();
        $category_name = Category::find($product->category);

        return view('admin.products.edit', compact('product', 'categories', 'category_name'));
    }

    // حفظ تعديلات المنتج
    public function update(Request $request, $id)
    {
        $product = Product::find($id);
        $product->name = $request->name;
        $product->quantity = $request->quantity;
        $product->price = $request->price;
        $product->description = $request->description;
        $product->category = $request->category;
        $product->save();

        return redirect('/admin/products');
    }

    // حذف منتج
    public function destroy($id)
    {
        Product::find($id)->delete();
        return redirect()->back();
    }
}