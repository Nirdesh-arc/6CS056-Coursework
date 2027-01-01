<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    public function index()
    {
        $books = Auth::user()->books()->with('category')->latest()->get();

        return view('books.index', compact('books'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publication_year' => 'nullable|integer|min:1|max:2155',
            'category_id' => 'nullable|exists:categories,id',
            'reading_status' => 'required|in:want_to_read,currently_reading,completed',
            'notes' => 'nullable|string',
        ]);

        Auth::user()->books()->create($validated);

        return redirect()->route('books.index')->with('success', 'Book added successfully!');
    }

    public function show(Book $book)
    {
        abort_unless($book->user_id === Auth::id(), 403);

        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        abort_unless($book->user_id === Auth::id(), 403);

        $categories = Category::all();

        return view('books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        abort_unless($book->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publication_year' => 'nullable|integer|min:1|max:2155',
            'category_id' => 'nullable|exists:categories,id',
            'reading_status' => 'required|in:want_to_read,currently_reading,completed',
            'notes' => 'nullable|string',
        ]);

        $book->update($validated);

        return redirect()->route('books.index')->with('success', 'Book updated successfully!');
    }

    public function destroy(Book $book)
    {
        abort_unless($book->user_id === Auth::id(), 403);

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Book deleted successfully!');
    }
}
