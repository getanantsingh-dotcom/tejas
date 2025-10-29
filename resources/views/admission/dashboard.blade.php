@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Admission Dashboard</h3>

    {{-- Success / Info Messages --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @elseif(session('info'))
        <div class="alert alert-info">{{ session('info') }}</div>
    @endif

    <div class="table-responsive card p-3">
        <table class="table table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Form No</th>
                    <th>Name</th>
                    <th>Course</th>
                    <th>Admission Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($admissions as $a)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $a->form_number }}</td>
                    <td>{{ $a->student_name }}</td>
                    <td>{{ $a->course->name ?? '-' }} ({{ $a->course_duration }})</td>
                    <td>{{ \Carbon\Carbon::parse($a->created_at)->timezone('Asia/Kolkata')->format('d-m-Y h:i A') }}</td>
                    <td>
                        @if($a->status === 'success') 
                            <span class="badge bg-success">Success</span>
                        @else 
                            <span class="badge bg-warning text-dark">Pending</span>
                        @endif
                    </td>
                    <td>
                        {{-- View Button --}}
                        <a href="{{ route('admin.admission.admin.adm', $a->id) }}" class="btn btn-sm btn-info">
                            <i class="bi bi-eye"></i> 
                        </a>

                        {{-- PDF Button --}}
                        <a href="{{ route('admission.download.pdf', $a->id) }}" class="btn btn-sm btn-danger">
                            <i class="bi bi-file-earmark-pdf"></i>
                        </a>

                        {{-- Submit Button only if pending --}}
                        @if($a->status === 'pending')
                            <form action="{{ route('admin.admission.submit', $a->id) }}" method="POST" class="d-inline-block">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success">
                                    <i class="bi bi-check-circle"></i> Submit
                                </button>
                            </form>
                        @endif

                        {{-- Delete Button --}}
                        <form action="{{ route('admin.admission.destroy', $a->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Are you sure you want to delete this admission?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i> 
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center">No records found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
