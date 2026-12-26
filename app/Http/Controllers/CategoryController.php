<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category as CategoryModel;

class CategoryController extends Controller
{
    public function index(){
        $categories = CategoryModel::with('books')->get();

        return view('category.index', compact('categories'));
    }

    public function process(Request $request){
        $request->validate([
            'category_name' => 'required|string|max:100|unique:categories,name',
        ]);

        CategoryModel::create([
            'name' => $request->category_name,
        ]);

        return redirect()->route('category.index')->with('success', __('messages.category_created'));
    }

    public function update(Request $request, $id){
        $category = CategoryModel::findOrFail($id);

        $request->validate([
            'category_name' => 'required|string|max:100|unique:categories,name,' . $id,
        ]);

        $category->update([
            'name' => $request->category_name,
        ]);

        return redirect()->route('category.index')->with('success', __('messages.category_updated'));
    }

    public function delete($id){
        $category = CategoryModel::findOrFail($id);

        if ($category->books()->count() > 0) {
            return back()->with('error', __('messages.category_has_books'));
        }

        $category->delete();

        return redirect()->route('category.index')->with('success', __('messages.category_deleted'));
    }
}
