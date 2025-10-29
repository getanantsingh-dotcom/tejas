<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    // Show all books (Admin dashboard)
    public function index()
    {
        $books = Book::all();
        return view('admin.books.index', compact('books'));
    }

    // Show form for upload
    public function create()
    {
        return view('admin.books.create');
    }

    // Store uploaded book
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'file'  => 'required|mimes:pdf|max:20480',
        ]);

        $path = $request->file('file')->store('books', 'public');

        Book::create([
            'title' => $request->title,
            'author' => $request->author,
            'file_path' => $path,
            'status' => 'published'
        ]);

        return redirect()->route('admin.books.index')->with('success', 'Book uploaded successfully');
    }

    // Show book (Student + Admin preview)
    public function show($id)
    {
        $book = Book::findOrFail($id);
        return view('books.show', compact('book'));
    }
}
