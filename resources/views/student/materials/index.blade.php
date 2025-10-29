@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h1 class="text-2xl font-bold mb-4">📘 Learning</h1>

    @if($materials->isEmpty())
        <p>No materials available for your course yet.</p>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($materials as $material)
                <div class="border rounded-lg p-4 shadow">
                    <h3 class="font-semibold text-lg mb-2">{{ $material->title }}</h3>
                    <p class="text-sm text-gray-600 mb-3">{{ $material->description }}</p>
                    <a href="{{ route('student.materials.show', $material->id) }}" 
                       class="px-4 py-2 bg-blue-600 text-white rounded">View Material</a>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
