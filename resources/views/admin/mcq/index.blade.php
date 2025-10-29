@extends('layouts.app')

@section('content')
<div class="container my-5">
    <!-- Header -->
    <div class="card shadow-lg border-0 rounded-4 mb-5 bg-gradient-light">
        <div class="card-body p-4 p-md-5">
            <h1 class="display-5 text-dark fw-bold mb-1">MCQ Management Dashboard</h1>
            <p class="lead text-muted">Quickly add, import, and manage multiple-choice questions for your courses.</p>
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Add & Import Forms -->
    <div class="row g-4 mb-5">
        {{-- Add Single MCQ --}}
        <div class="col-lg-7">
            <div class="card shadow-lg border-primary rounded-4 h-100">
                <div class="card-header bg-primary text-white rounded-top-4 p-3">
                    <h5 class="mb-0 fw-semibold"><i class="bi bi-plus-circle-fill me-2"></i> Add Single MCQ</h5>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('admin.mcq.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="course_id_single" class="form-label text-muted">Select Course</label>
                            <select name="course_id" id="course_id_single" class="form-select form-select-lg rounded-3" required>
                                <option value="">Select Course</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}">{{ $course->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <input type="text" name="question" placeholder="Question Text" class="form-control form-control-lg mb-3 rounded-3" required>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6"><input type="text" name="option_a" placeholder="Option A" class="form-control rounded-3" required></div>
                            <div class="col-md-6"><input type="text" name="option_b" placeholder="Option B" class="form-control rounded-3" required></div>
                            <div class="col-md-6"><input type="text" name="option_c" placeholder="Option C" class="form-control rounded-3" required></div>
                            <div class="col-md-6"><input type="text" name="option_d" placeholder="Option D" class="form-control rounded-3" required></div>
                        </div>

                        <div class="row g-3 align-items-center mb-4">
                            <div class="col-md-6">
                                <select name="correct_option" class="form-select rounded-3" required>
                                    <option value="" disabled selected>Select Correct Option</option>
                                    <option value="a">A</option>
                                    <option value="b">B</option>
                                    <option value="c">C</option>
                                    <option value="d">D</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <input type="number" name="set_number" placeholder="Set Number (e.g., 1)" class="form-control rounded-3" value="1" min="1">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100 shadow-sm rounded-3 fw-bold">
                            <i class="bi bi-floppy-fill me-2"></i> Save MCQ
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Import Excel --}}
        <div class="col-lg-5">
            <div class="card shadow-lg border-success rounded-4 h-100">
                <div class="card-header bg-success text-white rounded-top-4 p-3">
                    <h5 class="mb-0 fw-semibold"><i class="bi bi-cloud-arrow-up-fill me-2"></i> Import via Excel</h5>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('admin.mcq.import') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="course_id_import" class="form-label text-muted">Select Course</label>
                            <select name="course_id" id="course_id_import" class="form-select rounded-3" required>
                                <option value="">Select Course</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}">{{ $course->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="file_upload" class="form-label text-muted">Upload .xlsx/.csv File</label>
                            <input type="file" name="file" id="file_upload" class="form-control rounded-3" required accept=".xlsx, .xls, .csv">
                        </div>
                        <button type="submit" class="btn btn-success btn-lg w-100 shadow-sm rounded-3 fw-bold">
                            <i class="bi bi-box-arrow-in-up me-2"></i> Upload & Import
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- 🔍 Filter Section -->
    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-body p-4">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label text-muted">Select Course</label>
                    <select id="filterCourse" class="form-select rounded-3">
                        <option value="">All Courses</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted">Select Set Number</label>
                    <select id="filterSet" class="form-select rounded-3">
                        <option value="">All Sets</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted">Show MCQs</label>
                    <input type="number" id="viewCount" class="form-control rounded-3" placeholder="Enter number (e.g., 20)" min="1">
                </div>
                <div class="col-md-2 text-end">
                    <button id="filterBtn" class="btn btn-primary btn-lg w-100 rounded-3">
                        <i class="bi bi-search me-2"></i> View
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- 📋 MCQ Table -->
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-light rounded-top-4 p-4">
            <h4 class="mb-0 fw-bold text-dark">All MCQs List <span class="badge bg-primary-subtle text-primary ms-2">{{ $mcqs->count() }} Total</span></h4>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0" id="mcqTable">
                    <thead class="table-dark">
                        <tr>
                            <th><input type="checkbox" id="selectAll"></th>
                            <th>ID</th>
                            <th>Course</th>
                            <th>Question</th>
                            <th class="text-center">Set</th>
                            <th class="text-center">Correct</th>
                            <th style="min-width: 150px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mcqs as $mcq)
                        <tr data-course="{{ $mcq->course_id }}" data-set="{{ $mcq->set_number }}">
                            <td><input type="checkbox" class="mcq-checkbox"></td>
                            <td>{{ $mcq->id }}</td>
                            <td>{{ $mcq->course->name }}</td>
                            <td class="text-truncate" style="max-width: 300px;">{{ Str::limit($mcq->question, 80) }}</td>
                            <td class="text-center"><span class="badge bg-secondary">{{ $mcq->set_number ?? 1 }}</span></td>
                            <td class="text-center"><span class="badge bg-success">{{ strtoupper($mcq->correct_option) }}</span></td>
                            <td>
                                <a href="{{ route('admin.mcq.edit', $mcq->id) }}" class="btn btn-sm btn-warning rounded-pill px-3"><i class="bi bi-pencil"></i> Edit</a>
                                <form action="{{ route('admin.mcq.destroy', $mcq->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-outline-danger rounded-pill px-3"><i class="bi bi-trash"></i> Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination Controls -->
            <div class="d-flex justify-content-between align-items-center p-3 border-top bg-light">
                <button id="prevBtn" class="btn btn-outline-primary btn-sm rounded-pill px-4">Previous</button>
                <span id="pageInfo" class="fw-semibold text-muted"></span>
                <button id="nextBtn" class="btn btn-outline-primary btn-sm rounded-pill px-4">Next</button>
            </div>
        </div>
    </div>
</div>

<!-- 🔧 JS Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {

    const rows = Array.from(document.querySelectorAll('#mcqTable tbody tr'));
    const courseDropdown = document.getElementById('filterCourse');
    const setDropdown = document.getElementById('filterSet');
    const viewInput = document.getElementById('viewCount');
    const filterBtn = document.getElementById('filterBtn');
    const selectAll = document.getElementById('selectAll');
    const pageInfo = document.getElementById('pageInfo');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');

    let currentPage = 1;
    let rowsPerPage = 10;
    let filteredRows = [...rows];

    // Populate set numbers dynamically
    courseDropdown.addEventListener('change', function() {
        const courseId = this.value;
        const sets = new Set();

        setDropdown.innerHTML = '<option value="">All Sets</option>';
        rows.forEach(row => {
            if (row.dataset.course === courseId) sets.add(row.dataset.set);
        });

        sets.forEach(set => {
            const opt = document.createElement('option');
            opt.value = set;
            opt.textContent = "Set " + set;
            setDropdown.appendChild(opt);
        });
    });

    // Select All Checkbox
    selectAll.addEventListener('change', () => {
        document.querySelectorAll('.mcq-checkbox').forEach(cb => cb.checked = selectAll.checked);
    });

    // Filter button click
    filterBtn.addEventListener('click', function() {
        const course = courseDropdown.value;
        const set = setDropdown.value;
        rowsPerPage = parseInt(viewInput.value) || 10;

        filteredRows = rows.filter(row => {
            const matchCourse = !course || row.dataset.course === course;
            const matchSet = !set || row.dataset.set === set;
            return matchCourse && matchSet;
        });

        currentPage = 1;
        renderTable();
    });

    // Pagination Buttons
    prevBtn.addEventListener('click', () => {
        if (currentPage > 1) {
            currentPage--;
            renderTable();
        }
    });

    nextBtn.addEventListener('click', () => {
        if (currentPage * rowsPerPage < filteredRows.length) {
            currentPage++;
            renderTable();
        }
    });

    function renderTable() {
        rows.forEach(row => row.style.display = 'none');

        const start = (currentPage - 1) * rowsPerPage;
        const end = start + rowsPerPage;

        filteredRows.slice(start, end).forEach(row => row.style.display = '');
        pageInfo.textContent = `Showing ${start + 1}-${Math.min(end, filteredRows.length)} of ${filteredRows.length}`;
    }

    // Initial Load
    filteredRows = [...rows];
    renderTable();
});
</script>
@endsection
