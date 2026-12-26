<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Book as BookModel;
use App\Models\Category as CategoryModel;

class BookController extends Controller
{
    public function index(Request $request){
        $query = BookModel::with(['category', 'seller'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('language')) {
            $query->where('book_language', $request->language);
        }

        $books = $query->paginate(8)->withQueryString();

        if ($request->ajax()) {
            return view('book._grid', compact('books'))->render();
        }

        $categories = CategoryModel::all();
        return view('book.index', compact('books', 'categories'));
    }

    public function show($id){
        $book = BookModel::with(['category', 'seller'])->findOrFail($id);

        return view('book.show', compact('book'));
    }

    public function manage(){
        if (auth()->user()->role == 'admin') {
            $books = BookModel::with(['category', 'seller'])->latest()->get();
        } else {
            $books = BookModel::with('category')->where('user_id', auth()->id())->latest()->get();
        }

        return view('book.manage', compact('books'));
    }

    public function create(){
        $categories = CategoryModel::all();

        return view('book.create', compact('categories'));
    }

    public function process(Request $request){
        $request->validate([
            'book_title' => 'required|string|max:255',
            'book_author' => 'required|string|max:255',
            'book_category' => 'required|exists:categories,id',
            'book_condition' => 'required|string',
            'book_language' => 'required|string',
            'book_price' => 'required|integer|min:1000',
            'book_stock' => 'required|integer|min:1',
            'book_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'book_description' => 'required|string',
        ]);

        $imagePath = null;
        if ($request->hasFile('book_image')) {
            $imagePath = $request->file('book_image')->store('books', 'public');
        }

        BookModel::create([
            'user_id' => auth()->id(),
            'category_id' => $request->book_category,
            'title' => $request->book_title,
            'author' => $request->book_author,
            'condition' => $request->book_condition,
            'book_language' => $request->book_language,
            'price' => $request->book_price,
            'stock' => $request->book_stock,
            'image' => $imagePath,
            'description' => $request->book_description,
        ]);

        return redirect()->route('book.manage')->with('success', __('messages.book_created'));
    }

    public function edit($id){
        $book = BookModel::findOrFail($id);

        if (auth()->user()->role != 'admin' && $book->user_id != auth()->id()) {
            abort(403);
        }

        $categories = CategoryModel::all();

        return view('book.edit', compact('book', 'categories'));
    }

    public function update(Request $request, $id){
        $book = BookModel::findOrFail($id);

        if (auth()->user()->role != 'admin' && $book->user_id != auth()->id()) {
            abort(403);
        }

        $request->validate([
            'book_title' => 'required|string|max:255',
            'book_author' => 'required|string|max:255',
            'book_category' => 'required|exists:categories,id',
            'book_condition' => 'required|string',
            'book_language' => 'required|string',
            'book_price' => 'required|integer|min:1000',
            'book_stock' => 'required|integer|min:0',
            'book_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'book_description' => 'required|string',
        ]);

        if ($request->hasFile('book_image')) {
            if ($book->image) {
                Storage::disk('public')->delete($book->image);
            }
            $book->image = $request->file('book_image')->store('books', 'public');
        }

        $book->update([
            'category_id' => $request->book_category,
            'title' => $request->book_title,
            'author' => $request->book_author,
            'condition' => $request->book_condition,
            'book_language' => $request->book_language,
            'price' => $request->book_price,
            'stock' => $request->book_stock,
            'image' => $book->image,
            'description' => $request->book_description,
        ]);

        return redirect()->route('book.manage')->with('success', __('messages.book_updated'));
    }

    public function delete($id){
        $book = BookModel::findOrFail($id);

        if (auth()->user()->role != 'admin' && $book->user_id != auth()->id()) {
            abort(403);
        }

        if ($book->image) {
            Storage::disk('public')->delete($book->image);
        }

        $book->delete();

        return redirect()->route('book.manage')->with('success', __('messages.book_deleted'));
    }
}
