@extends('layouts.student')

@section('content')
<div class="container mx-auto py-6 px-4">
    <h1 class="text-2xl font-bold mb-4">📚 My Course Books</h1>

    @if($books->isEmpty())
        <p class="text-gray-600">No books available for your course yet.</p>
    @else
        <!-- Responsive grid: 1 col mobile, 2 col tablet, 3 col desktop -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($books as $book)
                <div class="border rounded-lg shadow hover:shadow-lg transition bg-white flex flex-col">
                    
                    @if($book->cover_image)
                        <div class="w-full aspect-[3/4] overflow-hidden rounded-t-lg bg-gray-100">
                            <img src="{{ asset('storage/'.$book->cover_image) }}" 
                                 alt="{{ $book->title }}" 
                                 class="w-full h-full object-contain rounded-t-lg transition-transform duration-300 hover:scale-105">
                        </div>
                    @else
                        <div class="w-full aspect-[3/4] bg-gray-200 flex items-center justify-center rounded-t-lg">
                            <span class="text-gray-500">No Cover</span>
                        </div>
                    @endif

                    <div class="p-4 flex-1 flex flex-col">
                        <h3 class="font-bold text-lg mb-1 truncate">{{ $book->title }}</h3>
                        <p class="text-sm text-gray-600 mb-3">{{ $book->author }}</p>

                        <div class="mt-auto">
                            <a href="{{ route('student.books.show', $book->id) }}" 
                               class="block w-full text-center px-4 py-2 bg-indigo-600 text-white font-medium rounded hover:bg-indigo-700 transition">
                                Read Book
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
