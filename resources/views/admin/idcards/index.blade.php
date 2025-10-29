@extends('layouts.app')

@section('content')
<div class="container" style="max-width:1100px; margin: 0 auto; padding: 16px;">

    <h2 style="font-size:22px; font-weight:800; margin-bottom:20px;">🪪 ID Cards – Students</h2>

    <!-- ==================== FILTER FORM ==================== -->
    <form method="GET" action="{{ route('admin.idcards.index') }}" 
          style="display:grid; grid-template-columns: 1fr 1fr auto; gap: 10px; align-items:end; margin-bottom:20px;">
        <div>
            <label style="font-size:13px; font-weight:700; display:block; margin-bottom:4px;">By Course</label>
            <select name="course_id" 
                    style="width:100%; padding:9px; border:1px solid #d1d5db; border-radius:8px;">
                <option value="">All Courses</option>
                @foreach($courses as $c)
                    <option value="{{ $c->id }}" @selected(request('course_id')==$c->id)>
                        {{ $c->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label style="font-size:13px; font-weight:700; display:block; margin-bottom:4px;">By Student Name</label>
            <input type="text" name="student_name" value="{{ request('student_name') }}" 
                   placeholder="Enter student name" 
                   style="width:100%; padding:9px; border:1px solid #d1d5db; border-radius:8px;">
        </div>

        <div style="display:flex; gap:8px;">
            <button type="submit" 
                    style="padding:10px 16px; border-radius:8px; border:1px solid #e5e7eb; background:#111827; color:#fff;">
                🔍 Search
            </button>
            <a href="{{ route('admin.idcards.index') }}" 
               style="padding:10px 16px; border-radius:8px; border:1px solid #e5e7eb; text-decoration:none;">
               Reset
            </a>
        </div>
    </form>

    <!-- ==================== BULK FORM ==================== -->
    <form id="bulkForm" action="{{ route('admin.idcards.showMultiple') }}" method="POST">
        @csrf

        <!-- Bulk action bar -->
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
            <div>
                <label style="font-weight:600;">
                    <input type="checkbox" id="selectAll" style="transform:scale(1.2); margin-right:5px;"> 
                    Select All
                </label>
            </div>

            <button type="submit" 
                    style="padding:8px 14px; border-radius:8px; border:1px solid #e5e7eb; 
                           background:#2563eb; color:white; font-weight:600;">
                👁️ Show Selected
            </button>
        </div>

        <!-- ==================== STUDENT GRID ==================== -->
        <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 14px;">
            @forelse($students as $s)
                <div class="student-card" 
                     style="border:1px solid #e5e7eb; border-radius:12px; padding:14px; background:#fff; position:relative;">
                    <!-- Checkbox -->
                    <input type="checkbox" name="selected_ids[]" value="{{ $s->id }}" 
                           class="selectStudent" 
                           style="position:absolute; top:10px; left:10px; transform:scale(1.2);">

                    <!-- Card Body -->
                    <div style="display:flex; gap:12px; align-items:center; margin-top:10px;">
                        <img src="{{ asset('storage/'.$s->photo) }}" alt="Photo" 
                             style="width:58px; height:58px; border-radius:10px; object-fit:cover; border:1px solid #e5e7eb;">
                        <div>
                            <div style="font-weight:800;">{{ $s->student_name }}</div>
                            <div style="font-size:12px; color:#6b7280;">{{ optional($s->course)->name ?? '—' }}</div>
                            <div style="font-size:12px; color:#6b7280;">Adm No: {{ $s->form_number }}</div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div style="display:flex; gap:8px; margin-top:12px;">
                        <a href="{{ route('admin.idcards.show', $s->id) }}" 
                           style="flex:1; text-align:center; padding:8px; border-radius:8px; border:1px solid #e5e7eb; 
                                  text-decoration:none; background:#f9fafb;">
                            View ID Card
                        </a>
                    </div>
                </div>
            @empty
                <p>No students found.</p>
            @endforelse
        </div>

        <!-- Pagination -->
        <div style="margin-top:16px;">
            {{ $students->links() }}
        </div>
    </form>
</div>

<!-- ==================== SCRIPT ==================== -->
<script>
// Select All Checkbox Logic
document.getElementById('selectAll').addEventListener('change', function() {
    const checked = this.checked;
    document.querySelectorAll('.selectStudent').forEach(cb => cb.checked = checked);
});
</script>
@endsection
