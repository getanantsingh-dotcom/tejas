@extends('layouts.app')

@section('content')



<div class="container mt-4">
    <h1 class="text-center mb-4">Admin Dashboard</h>

    <div class="card shadow-lg p-4">
        <table class="table table-bordered">
            <tr>
                <th>Form No</th>
                <td>{{ $admission->form_number ?? 'Not Generated' }}</td>
            </tr>
            <tr>
                <th>Course</th>
                <td>{{ $admission->course->name }} ({{ $admission->course_duration }})</td>
            </tr>
            <tr>
                <th>Name</th>
                <td>{{ $admission->student_name }}</td>
            </tr>
            <tr>
                <th>Father's Name</th>
                <td>{{ $admission->father_name }}</td>
            </tr>
            <tr>
                <th>Mother's Name</th>
                <td>{{ $admission->mother_name }}</td>
            </tr>
            <tr>
                <th>Date of Birth</th>
                <td>{{ \Carbon\Carbon::parse($admission->dob)->format('d-m-Y') }}</td>
            </tr>
            <tr>
                <th>Gender</th>
                <td>{{ $admission->gender }}</td>
            </tr>
            <tr>
                <th>Contact</th>
                <td>{{ $admission->contact }}</td>
            </tr>
            <tr>
                <th>Aadhar No</th>
                <td>{{ $admission->aadhar_no }}</td>
            </tr>
            <tr>
                <th>Apaar ID</th>
                <td>{{ $admission->apaar_id }}</td>
            </tr>
            <tr>
                <th>Email ID</th>
                <td>{{ $admission->email }}</td>
            </tr>
            <tr>
                <th>Qualification</th>
                <td>{{ $admission->qualification }} ({{ $admission->passing_year }})</td>
            </tr>
            <tr>
                <th>Address</th>
                <td>
                    {{ $admission->address }},
                    {{ $admission->locality }},
                    {{ $admission->district }},
                    {{ $admission->state }} - {{ $admission->pincode }}
                </td>
            </tr>

            {{-- Admin Only Extra Info --}}
            @if(isset($additionalData))
            <tr>
                <th>Reviewed By</th>
                <td>{{ $additionalData['reviewed_by'] }}</td>
            </tr>
            <tr>
                <th>Notes</th>
                <td>{{ $additionalData['notes'] }}</td>
            </tr>
            <tr>
                  
                <th>Login Id</th>
                <td>{{$admission->email}}</td>
            </tr>
            <tr>
                <th>Password</th>
                <td>{{ session('additionalData')['login_password'] ?? 'N/A' }}</td>
            </tr>
            @endif
        </table>

        {{-- Uploaded Files --}}
        <div class="row my-3">
            @if($admission->photo)
                <div class="col-md-4 text-center">
                    <p><strong>Photo</strong></p>
                    <img src="{{ asset('storage/'.$admission->photo) }}" class="img-thumbnail" style="max-width:150px;">
                </div>
            @endif
            @if($admission->signature)
                <div class="col-md-4 text-center">
                    <p><strong>Signature</strong></p>
                    <img src="{{ asset('storage/'.$admission->signature) }}" class="img-thumbnail" style="max-width:150px;">
                </div>
            @endif
            @if($admission->thumb)
                <div class="col-md-4 text-center">
                    <p><strong>Thumb</strong></p>
                    <img src="{{ asset('storage/'.$admission->thumb) }}" class="img-thumbnail" style="max-width:150px;">
                </div>
            @endif
        </div>

        {{-- Action Buttons --}}
        <div class="d-flex gap-2 justify-content-center mt-4">
            {{-- Admin-only Submit Button --}}
            @if(isset($additionalData))
            <form action="{{ route('admin.admission.submit', $admission->id) }}" method="POST">
                @csrf
                <a href="{{ route('admin.admission.dashboard',$admission->id) }}" class="btn btn-secondary">Dashboard</a>
                <a href="{{ route('admin.admission.admin.edit',$admission->id) }}" class="btn btn-secondary">Edit</a>
           
            </form>
            @endif

            
        </div>
    </div>
</div>
@endsection
