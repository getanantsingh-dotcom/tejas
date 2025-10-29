@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Inquiries Record Master</h2>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Responsive Table --}}
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Course Name</th>
                    <th>Student Name</th>
                    <th>Father Name</th>
                    <th>Contact</th>
                    <th>Gender</th>
                    <th>Qualification</th>
                    <th>Address</th>
                    <th>Created At</th>
                    <th>Updated At</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($inquiries as $inquiry)
                <tr>
                    <td>{{ $inquiry->id }}</td>
                    {{-- 👇 Course ka Name dikhana --}}
                    <td>{{ $inquiry->course ? $inquiry->course->name : 'N/A' }}</td>
                    
                    <td>{{ $inquiry->student_name }}</td>
                    <td>{{ $inquiry->father_name }}</td>
                    <td>{{ $inquiry->contact }}</td>
                    <td>{{ $inquiry->gender }}</td>
                    <td>{{ $inquiry->qualification }}</td>
                    <td>{{ $inquiry->address }}</td>
                    <td>{{ $inquiry->created_at->format('d-m-Y H:i') }}</td>
                    <td>{{ $inquiry->updated_at->format('d-m-Y H:i') }}</td>
                    <td class="text-center">
                        <div class="btn-group" role="group" aria-label="Actions">
                            {{-- ✏️ Edit Button --}}
                            <a href="{{ route('dashboard.inquiries.edit', $inquiry->id) }}" 
                               class="btn btn-sm btn-primary" title="Edit">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>

                            {{-- 🗑️ Delete Button --}}
                            <a href="{{ route('dashboard.inquiries.delete', $inquiry->id) }}" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirm('Are you sure you want to delete this inquiry?')" 
                               title="Delete">
                                <i class="fa-solid fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
