@extends('layouts.app')

@section('content')
<div class="container" style="max-width:900px; margin: 0 auto; padding: 16px;">

    <div class="no-print">
        <a href="{{ route('admin.idcards.index') }}" class="btn btn-sm" style="padding:8px 12px; border:1px solid #e5e7eb; border-radius:8px; text-decoration:none;">← Back to List</a>
        <button onclick="window.print()" class="btn btn-sm" style="padding:8px 12px; border:1px solid #e5e7eb; border-radius:8px;">🖨️ Print Card</button>
    </div>

    <x-idcard :student="$student" />
</div>
@endsection
