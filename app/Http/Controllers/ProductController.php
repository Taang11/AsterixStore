<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Product;
use App\Category;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->get();
        $categories = Category::all();

        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->all();

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path;
        }

        Product::create($data);
        return redirect('/products');
    }

    public function show($id)
    {
        $data = Product::with('category')->findOrFail($id);
        return view('products.show', compact('data'));
    }

    public function edit($id)
    {
        $data = Product::findOrFail($id);
        $categories = Category::all();

        return view('products.edit', compact('data', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $data = Product::findOrFail($id);
        $updateData = $request->all();

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $updateData['image'] = $path;
        }

        $data->update($updateData);

        return redirect('/products');
    }

    public function destroy($id)
    {
        Product::findOrFail($id)->delete();
        return redirect('/products');
    }
}