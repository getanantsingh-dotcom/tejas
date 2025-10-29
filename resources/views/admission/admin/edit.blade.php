@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow-lg border-0 rounded-4" style="background: linear-gradient(135deg, #f3e5f5, #e8f5e9);">
        <div class="card-body p-4">
            <h2 class="text-center mb-4 fw-bold text-success">Edit Admission</h2>

            {{-- Success/Error Messages --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Edit Form --}}
            <form id="admissionForm" action="{{ route('admin.admission.update', $admission->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Course --}}
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="course_id" class="fw-bold">Selected Course</label>
                        <select name="course_id" id="course_id" class="form-control" required>
                            <option value="">-- Select Course --</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}" {{ $admission->course_id == $course->id ? 'selected' : '' }}>
                                    {{ $course->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-bold">Course Duration</label>
                        <input type="text" id="course_duration" name="course_duration"
                               class="form-control"
                               value="{{ old('course_duration', $admission->course_duration) }}" readonly>
                    </div>
                </div>

                {{-- Student Info --}}
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="fw-bold">Student Name</label>
                        <input type="text" name="student_name" class="form-control"
                               value="{{ old('student_name', $admission->student_name) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="fw-bold">Father Name</label>
                        <input type="text" name="father_name" class="form-control"
                               value="{{ old('father_name', $admission->father_name) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="fw-bold">Mother Name</label>
                        <input type="text" name="mother_name" class="form-control"
                               value="{{ old('mother_name', $admission->mother_name) }}">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="fw-bold">Date of Birth</label>
                        <input type="text" id="dob" name="dob" class="form-control"
                               value="{{ old('dob', $admission->dob) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="fw-bold">Gender</label>
                        <select name="gender" class="form-control" required>
                            <option value="">-- Select Gender --</option>
                            <option {{ $admission->gender == 'Male' ? 'selected' : '' }}>Male</option>
                            <option {{ $admission->gender == 'Female' ? 'selected' : '' }}>Female</option>
                            <option {{ $admission->gender == 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="fw-bold">Contact Number</label>
                        <input type="text" name="contact" class="form-control"
                               value="{{ old('contact', $admission->contact) }}" required>
                    </div>
                </div>

                {{-- IDs --}}
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="fw-bold">Aadhar Number</label>
                        <input type="text" name="aadhar_no" class="form-control"
                               value="{{ old('aadhar_no', $admission->aadhar_no) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-bold">Apaar ID</label>
                        <input type="text" name="apaar_id" class="form-control"
                               value="{{ old('apaar_id', $admission->apaar_id) }}">
                    </div>
                </div>

                {{-- Education --}}
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="fw-bold">Qualification</label>
                        <input type="text" name="qualification" class="form-control"
                               value="{{ old('qualification', $admission->qualification) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-bold">Passing Year</label>
                        <input type="text" name="passing_year" class="form-control"
                               value="{{ old('passing_year', $admission->passing_year) }}">
                    </div>
                </div>

                {{-- Address --}}
                <div class="mb-3">
                    <label class="fw-bold">Full Address</label>
                    <textarea name="address" class="form-control" required>{{ old('address', $admission->address) }}</textarea>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="fw-bold">Locality</label>
                        <input type="text" name="locality" class="form-control"
                               value="{{ old('locality', $admission->locality) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="fw-bold">State</label>
                        <select name="state" class="form-control" required>
                            <option value="">-- Select State --</option>
                            @foreach($states as $state)
                                <option value="{{ $state }}" {{ $admission->state == $state ? 'selected' : '' }}>
                                    {{ $state }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="fw-bold">District</label>
                        <input type="text" name="district" class="form-control"
                               value="{{ old('district', $admission->district) }}">
                    </div>
                </div>

                <div class="mb-3" style="max-width: 200px;">
                    <label class="fw-bold">Pin Code</label>
                    <input type="text" name="pincode" class="form-control"
                           value="{{ old('pincode', $admission->pincode) }}" required>
                </div>

                {{-- Uploads --}}
                <div class="mb-3">
                    <label class="fw-bold">Upload Documents</label>
                    <div class="d-flex gap-3 p-3 border rounded bg-light justify-content-around">
                        <div class="text-center">
                            <label><b>Photo:</b></label><br>
                            @if($admission->photo)
                                <img src="{{ asset('storage/'.$admission->photo) }}" width="100" class="img-thumbnail mb-2">
                            @endif
                            <input type="file" name="photo" class="form-control">
                        </div>
                        <div class="text-center">
                            <label><b>Signature:</b></label><br>
                            @if($admission->signature)
                                <img src="{{ asset('storage/'.$admission->signature) }}" width="100" class="img-thumbnail mb-2">
                            @endif
                            <input type="file" name="signature" class="form-control">
                        </div>
                        <div class="text-center">
                            <label><b>Thumb:</b></label><br>
                            @if($admission->thumb ?? false)
                                <img src="{{ asset('storage/'.$admission->thumb) }}" width="100" class="img-thumbnail mb-2">
                            @endif
                            <input type="file" name="thumb" class="form-control">
                        </div>
                    </div>
                </div>

                {{-- Buttons --}}
                <div class="d-flex justify-content-center gap-3">
                    <button type="submit" class="btn btn-primary px-4">Update</button>
                    <a href="{{ route('admin.admission.index') }}" class="btn btn-secondary px-4">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Scripts --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    flatpickr("#dob", {
        altInput: true,
        altFormat: "d-m-Y",
        dateFormat: "Y-m-d",
        maxDate: "today"
    });
</script>
@endsection
