@extends('layouts.app')

@section('content')
<div class="container">
    <div class="payment-card">
        <header class="card-header">
            <h2 class="card-title">➕ Add Payment</h2>
            <p class="card-sub">Fill payment details below. Cancel returns to the student fee page.</p>
        </header>

        {{-- Validation errors --}}
        @if ($errors->any())
            <div class="alert-box error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.fees.transactions.store', $installment->id) }}" method="POST" class="form-grid">
            @csrf

            <div class="field">
                <label class="label">Amount Paid</label>
                <input type="number" name="amount_paid" class="input" required>
            </div>

            <div class="field">
                <label class="label">Payment Mode</label>
                <select name="payment_mode" class="select" required>
                    <option value="cash">Cash</option>
                    <option value="upi">UPI</option>
                    <option value="bank">Bank Transfer</option>
                    <option value="card">Card</option>
                </select>
            </div>

            <div class="field">
                <label class="label">Payment Date</label>
                <input type="date" name="payment_date" class="input" required>
            </div>

            <div class="field field-full">
                <label class="label">Remarks</label>
                <textarea name="remarks" class="textarea" rows="3"></textarea>
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-primary glossy">
                    Save
                </button>

                <a href="{{ route('admin.fees.student', $installment->studentFee->id) }}" 
                   class="btn btn-secondary glossy-outline">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<style>
    :root {
        --primary-grad: linear-gradient(135deg, #570bdaff, #06b6d4, #f97316);
        --secondary-grad: linear-gradient(135deg, #06b6d4, #34d399);
        --input-bg: rgba(255, 255, 255, 0.08);
        --input-border: rgba(255, 255, 255, 0.2);
        --input-focus: #7c3aed;
        --text-light: #e6eef6;
    }

    body {
        background: #0f172a;
        font-family: 'Inter', sans-serif;
        color: var(--text-light);
    }

    .container {
        max-width: 900px;
        margin: 32px auto;
        padding: 0 16px;
    }

    .payment-card {
        background: rgba(255,255,255,0.02);
        padding: 24px;
        border-radius: 16px;
        box-shadow: 0 12px 40px rgba(0,0,0,0.6);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255,255,255,0.06);
        transition: transform .3s ease, box-shadow .3s ease;
    }

    .payment-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 60px rgba(0,0,0,0.7);
    }

    .card-title { font-size: 25px; margin: 0; color: #01050dff; }
    .card-sub { font-size: 20px; color: #01050dff; margin: 4px 0 16px; }

    .alert-box.error {
        background: rgba(229, 249, 2, 1);
        border: 1px solid rgba(237, 0, 0, 0.99);
        color: #f60707ff;
        padding: 10px 14px;
        border-radius: 10px;
        margin-bottom: 16px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .field { display: flex; flex-direction: column; gap: 6px; }
    .field-full { grid-column: 1 / -1; }

    .label { font-size: 14px; color: #9ca3af; }

    .input, .select, .textarea {
        background: var(--input-bg);
        border: 1px solid var(--input-border);
        padding: 10px 14px;
        border-radius: 12px;
        color: #370202ff;
        font-size: 15px;
        transition: border .2s, box-shadow .2s, transform .2s;
    }

    .input:focus, .select:focus, .textarea:focus {
        border: 1px solid var(--input-focus);
        box-shadow: 0 0 10px rgba(124,58,237,0.6);
        transform: translateY(-1px);
        outline: none;
    }

    .textarea { resize: vertical; min-height: 70px; }

    .actions {
        grid-column: 1 / -1;
        display: flex;
        gap: 12px;
        margin-top: 8px;
    }

    /* Glossy Buttons */
    .btn {
        padding: 12px 22px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 15px;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: transform .2s, box-shadow .3s, background .4s;
    }

    .btn-primary.glossy {
        background: var(--primary-grad);
        color: #fff;
        box-shadow: 0 4px 15px rgba(124,58,237,0.5);
        position: relative;
        overflow: hidden;
    }

    .btn-primary.glossy::after {
        content: "";
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(45deg, rgba(0, 0, 0, 1), transparent 60%);
        transform: rotate(25deg);
        transition: opacity .3s;
        opacity: 0;
    }

    .btn-primary.glossy:hover::after {
        opacity: 1;
        animation: shine 1s linear;
    }

    @keyframes shine {
        from { transform: translateX(-100%) rotate(25deg); }
        to   { transform: translateX(100%) rotate(25deg); }
    }

    .btn-primary.glossy:hover {
        transform: translateY(-2px) scale(1.02);
        box-shadow: 0 8px 25px rgba(124,58,237,0.7);
    }

    .btn-secondary.glossy-outline {
        background: transparent;
        color: #0633e8ff;
        border: 2px solid transparent;
        background-image: var(--secondary-grad);
        background-origin: border-box;
        background-clip: padding-box, border-box;
        position: relative;
    }

    .btn-secondary.glossy-outline:hover {
        background: var(--secondary-grad);
        color: #0f172a;
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(6,182,212,0.5);
    }

    @media (max-width: 768px) {
        .form-grid { grid-template-columns: 1fr; }
        .actions { flex-direction: column; align-items: stretch; }
    }
</style>
@endsection
