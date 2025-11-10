<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->get(); 
        return view('products.index', compact('products'));
    }

    public function show($code)
    {
        $product = Product::with('category')->where('product_code', $code)->firstOrFail();
        return view('products.show', compact('product'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'product_code' => 'required|string|max:6|unique:products',
                'product_name' => 'required|string|max:100|unique:products',
                'category' => 'required|exists:categories,category_id',
                'stock' => 'required|integer|min:0',
                'price' => 'required|integer|min:0',
                'image' => 'nullable|image|max:2048',
            ]);

            $product = new Product();
            $product->product_code = $request->input('product_code');
            $product->product_name = $request->input('product_name');
            $product->product_category = $request->input('category');
            $product->stock = $request->input('stock');
            $product->price = $request->input('price');

            $product->save();

            return redirect()->route('products.index')->with('success', 'Product created successfully.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while creating the product.')->withInput();
        }
    }

    public function edit($code)
    {
        $product = Product::where('product_code', $code)->firstOrFail();
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $code)
    {
        try {
            $product = Product::where('product_code', $code)->firstOrFail();
            $request->validate([
                'product_code' => 'required|string|max:6|unique:products,product_code,' . $product->product_id . ',product_id',
                'product_name' => 'required|string|max:100|unique:products,product_name,' . $product->product_id . ',product_id',
                'category' => 'required|exists:categories,category_id',
                'stock' => 'required|integer|min:0',
                'price' => 'required|integer|min:0',
                'image' => 'nullable|image|max:2048',
            ]);

            $product->product_code = $request->input('product_code');
            $product->product_name = $request->input('product_name');
            $product->product_category = $request->input('category');
            $product->stock = $request->input('stock');
            $product->price = $request->input('price');
            $product->save();
            return redirect()->route('products.index')->with('success', 'Product updated successfully.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while updating the product.')->withInput();
        }
    }
    
    public function destroy($code)
    {
        try {
            $product = Product::where('product_code', $code)->firstOrFail();
            $product->delete();
            return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while deleting the product.');
        }
    }
}
