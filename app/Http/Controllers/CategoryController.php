<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    function index()
    {
        $categories = Category::all(); 
        return view('categories.index', compact('categories'));
    }

    function create()
    {
        return view('categories.create');
    }
    function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:50',
            ]);
    
            $category = new Category();
            $category->category_name = $request->input('name');
            $category->save();
    
            return redirect()->route('categories.index')->with('success', 'Category created successfully.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            dd($e);
            return redirect()->back()->with('error', 'Failed to create category: ' . $e->getMessage());
        }
    }

    function edit($category)
    {
        $category = Category::find($category);
        return view('categories.edit', compact('category'));
    }

    function update(Request $request, $category)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:50',
            ]);
    
            $category = Category::find($category);
            $category->category_name = $request->input('name');
            $category->save();
    
            return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to update category: ' . $e->getMessage());
        }
    }

    function destroy($category)
    {
        try {
            $category = Category::find($category);
            $category->delete();
    
            return redirect()->route('categories.index')->with('success', 'Category deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete category: ' . $e->getMessage());
        }
    }
}
