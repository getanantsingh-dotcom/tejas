@extends('layouts.app')

@section('content')
<div class="container my-5">
    <!-- Header and Main Action Button -->
    <div class="d-flex justify-content-between align-items-center mb-4 p-4 bg-light rounded-4 shadow-sm border-start border-5 border-primary">
        <h1 class="display-6 fw-bold text-dark mb-0">
            <i class="bi bi-book-half me-2 text-primary"></i> E-Book Management
        </h1>
        <a href="{{ route('admin.books.create') }}" class="btn btn-success btn-lg rounded-pill px-4 shadow-lg">
            <i class="bi bi-cloud-arrow-up-fill me-2"></i> Upload New Book
        </a>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Books List Table Card -->
    <div class="card shadow-xl border-0 rounded-4">
        <div class="card-header bg-dark text-white p-4 rounded-top-4">
            <h4 class="mb-0 fw-bold">All Uploaded Books <span class="badge bg-secondary ms-2">{{ $books->total() }} Total</span></h4>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col" style="min-width: 250px;">Title & Author</th>
                            <th scope="col">Course</th>
                            <th scope="col" class="text-center">Status</th>
                            <th scope="col" class="text-center">Preview</th>
                            <th scope="col" style="min-width: 150px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($books as $book)
                        <tr>
                            <td>{{ $book->id }}</td>
                            <td>
                                <div class="fw-semibold text-primary">{{ $book->title }}</div>
                                <small class="text-muted fst-italic">by {{ $book->author }}</small>
                            </td>
                            <td>
                                <span class="badge bg-info-subtle text-info">{{ $book->course->name ?? 'N/A' }}</span>
                            </td>
                            <td class="text-center">
                                <form action="{{ route('admin.books.toggle', $book) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm rounded-pill px-3 shadow-sm 
                                        {{ $book->status === 'published' ? 'btn-success' : 'btn-warning' }}">
                                        {{ ucfirst($book->status) }}
                                    </button>
                                </form>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.books.show', $book->id) }}" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill">
                                    <i class="bi bi-eye-fill me-1"></i> View
                                </a>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('admin.books.edit', $book->id) }}" class="btn btn-sm btn-warning rounded-pill">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.books.destroy', $book) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete the book: {{ $book->title }}?');" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger rounded-pill">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted fst-italic">No books uploaded yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination Links -->
        @if($books->hasPages())
        <div class="card-footer bg-light p-3 d-flex justify-content-center rounded-bottom-4">
            {{ $books->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>
@endsection
