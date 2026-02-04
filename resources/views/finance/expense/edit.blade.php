@extends('layouts.app')

@section('title', 'Edit Expense')

@section('styles')
<style>
    .card-modern {
        border: none;
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(0,0,0,0.06);
        transition: 0.25s ease-in-out;
    }
    .card-modern:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 26px rgba(0,0,0,0.10);
    }
    .btn-modern {
        border-radius: 30px;
        padding: 6px 14px;
        transition: 0.3s;
    }
    .btn-modern:hover {
        transform: translateY(-2px);
    }
    .form-label {
        font-weight: 600;
    }
</style>
@endsection

@section('content')
<div class="page-content">
    <div class="card card-modern">
        <div class="card-header bg-white border-0">
            <h5 class="mb-0 fw-bold"><i class="bx bx-edit-alt"></i> Edit Expense</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('expenses.update', $expense->id) }}" method="POST" id="expenseForm">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <!-- Title -->
                    <div class="col-md-6">
                        <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $expense->title) }}" placeholder="Enter expense title">
                        @error('title')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Category -->
                    <div class="col-md-6">
                        <label for="expense_category_id" class="form-label">Category <span class="text-danger">*</span></label>
                        <select name="expense_category_id" id="expense_category_id"
                                class="form-select @error('expense_category_id') is-invalid @enderror">
                            <option value="">-- Select Category --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('expense_category_id', $expense->expense_category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('expense_category_id')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Amount -->
                    <div class="col-md-4">
                        <label for="amount" class="form-label">Amount <span class="text-danger">*</span></label>
                        <input type="number" name="amount" id="amount" step="0.01"
                               class="form-control @error('amount') is-invalid @enderror"
                               value="{{ old('amount', $expense->amount) }}" placeholder="Enter total amount">
                        @error('amount')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Paid Amount -->
                    <div class="col-md-4">
                        <label for="paid_amount" class="form-label">Paid Amount</label>
                        <input type="number" name="paid_amount" id="paid_amount" step="0.01"
                               class="form-control @error('paid_amount') is-invalid @enderror"
                               value="{{ old('paid_amount', $expense->paid_amount ?? 0) }}" placeholder="Enter paid amount">
                        @error('paid_amount')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Payment Method -->
                    <div class="col-md-4">
                        <label for="payment_method" class="form-label">Payment Method</label>
                        <input type="text" name="payment_method" id="payment_method"
                               class="form-control @error('payment_method') is-invalid @enderror"
                               value="{{ old('payment_method', $expense->payment_method) }}" placeholder="Cash, Bank, Mpesa etc.">
                        @error('payment_method')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Notes -->
                    <div class="col-12">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea name="notes" id="notes" rows="3"
                                  class="form-control @error('notes') is-invalid @enderror"
                                  placeholder="Any additional notes">{{ old('notes', $expense->notes) }}</textarea>
                        @error('notes')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <!-- Submit Buttons -->
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-modern">
                        <i class="bx bx-check-lg"></i> Update Expense
                    </button>
                    <a href="{{ route('expenses.index') }}" class="btn btn-secondary btn-modern" id="cancelBtn">
                        <i class="bx bx-x-lg"></i> Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {

    // Success Alert
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Updated!',
            text: '{{ session('success') }}',
            timer: 2600,
            timerProgressBar: true,
            showConfirmButton: false
        });
    @endif

    // Cancel Confirmation
    const cancelBtn = document.getElementById('cancelBtn');
    cancelBtn.addEventListener('click', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Are you sure?',
            text: "Your changes will not be saved!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, cancel',
            cancelButtonText: 'Stay'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = cancelBtn.getAttribute('href');
            }
        });
    });
});
</script>
@endsection
