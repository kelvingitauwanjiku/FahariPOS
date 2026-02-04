@extends('layouts.app')

@section('title', 'Edit Expense Category')

@section('content')

<style>
    /* Modern card shadow */
    .card-modern {
        border: none;
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.06);
        transition: 0.25s ease-in-out;
    }

    .card-modern:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 26px rgba(0, 0, 0, 0.10);
    }

    .form-label span.required {
        color: #e3342f;
        font-weight: bold;
    }
</style>

<div class="page-content">

    <div class="card card-modern">
        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold"><i class="bx bx-edit-alt"></i> Edit Expense Category</h5>
            <a href="{{ route('expense-categories.index') }}" class="btn btn-secondary btn-modern">
                <i class="bx bx-arrow-back"></i> Back
            </a>
        </div>

        <div class="card-body">
            <form action="{{ route('expense-categories.update', $expenseCategory->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <!-- Category Name -->
                    <div class="col-md-6">
                        <label for="name" class="form-label">Name <span class="required">*</span></label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" placeholder="Enter category name" value="{{ old('name', $expenseCategory->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="col-md-6">
                        <label for="status" class="form-label">Status <span class="required">*</span></label>
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="">Select Status</option>
                            <option value="active" {{ old('status', $expenseCategory->status) == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $expenseCategory->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="col-md-12">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="3" placeholder="Optional description">{{ old('description', $expenseCategory->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="mt-4 d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary btn-modern">
                        <i class="bx bx-save"></i> Update Category
                    </button>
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

    @if (session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '{{ session('success') }}',
            timer: 2600,
            timerProgressBar: true,
            showConfirmButton: false
        });
    @endif

});
</script>
@endsection
