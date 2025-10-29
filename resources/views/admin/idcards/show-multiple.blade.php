@extends('layouts.app')

@section('content')
{{-- Hide Navbar --}}
<style>
    nav, header, .navbar, .topbar, .sidebar { display:none !important; }
</style>

<div class="container" style="max-width:1100px; margin:0 auto; padding:16px;">
    
    <div class="no-print" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
        <a href="{{ route('admin.idcards.index') }}"
           style="padding:8px 14px; border:1px solid #e5e7eb; border-radius:8px; text-decoration:none;">
           ← Back to List
        </a>
        <div style="display:flex; gap:8px;">
            <form action="{{ route('admin.idcards.downloadPdf') }}" method="POST" target="_blank">
                @csrf
                @foreach($students as $student)
                    <input type="hidden" name="selected_ids[]" value="{{ $student->id }}">
                @endforeach
                <button type="submit"
                        style="padding:8px 14px; border-radius:8px; border:1px solid #e5e7eb;
                               background:#ef4444; color:white;">⬇️ Download PDF</button>
            </form>

            <button onclick="window.print()"
                    style="padding:8px 14px; border-radius:8px; border:1px solid #e5e7eb;
                           background:#16a34a; color:white;">🖨️ Print All</button>
        </div>
    </div>

    <h3 style="font-weight:700; margin-bottom:16px;">Selected ID Cards</h3>

    <div style="display:flex; flex-wrap:wrap; gap:20px; justify-content:flex-start;">
        @foreach($students as $student)
            <x-idcard :student="$student" />
        @endforeach
    </div>
</div>

<style>
@media print {
    body { -webkit-print-color-adjust:exact; print-color-adjust:exact; }
    .no-print { display:none !important; }
    @page { size:A4; margin:20px; }
}
</style>
@endsection
