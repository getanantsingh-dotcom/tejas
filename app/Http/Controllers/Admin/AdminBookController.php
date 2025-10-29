<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Course;
use Illuminate\Support\Facades\Storage;

class AdminBookController extends Controller
{
    public function __construct()
    {
        // ensure admin auth middleware is applied from routes or here
        $this->middleware('auth');
        // optionally add admin role check if you have middleware
    }

    public function index()
    {
        $books = Book::with('course')->latest()->paginate(20);
        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        $courses = Course::orderBy('name')->get();
        return view('admin.books.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id'   => 'required|exists:courses,id',
            'title'       => 'required|string|max:255',
            'author'      => 'nullable|string|max:255',
            'file_path'   => 'required|mimes:pdf|max:51200', // 50MB limit, adjust as needed
            'cover_image' => 'nullable|image|max:5120', // 5MB
            'status'      => 'required|in:draft,published',
        ]);

        $pdfPath = $request->file('file_path')->store('books', 'public');

        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')->store('books/covers', 'public');
        }

        Book::create([
            'course_id'   => $request->course_id,
            'title'       => $request->title,
            'author'      => $request->author,
            'file_path'   => $pdfPath,
            'cover_image' => $coverPath,
            'status'      => $request->status,
        ]);

        return redirect()->route('admin.books.index')->with('success', 'Book uploaded successfully.');
    }

    public function destroy(Book $book)
    {
        // delete files from storage
        Storage::disk('public')->delete([$book->file_path, $book->cover_image]);

        $book->delete();

        return redirect()->route('admin.books.index')->with('success', 'Book deleted.');
    }

    // optional: toggle publish/draft
    public function toggleStatus(Book $book)
    {
        $book->status = $book->status === 'published' ? 'draft' : 'published';
        $book->save();

        return redirect()->route('admin.books.index')->with('success', 'Book status updated.');
    }
    public function show(Book $book)
{
    return view('books.show', compact('book'));
}

}
