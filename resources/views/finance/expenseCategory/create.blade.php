@extends('layouts.app')

@section('title', 'Create New Expense Category')

@section('content')

{{-- 💰 Custom Styles for Modern Look --}}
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
        color: #e3342f; /* A typical Laravel red */
        font-weight: bold;
    }
</style>

<div class="page-content">

    <div class="card card-modern">
        {{-- Card Header: Title and Back Button --}}
        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold"><i class="bx bx-plus-circle"></i> Create New Expense Category</h5>
            <a href="{{ route('expense-categories.index') }}" class="btn btn-secondary btn-modern">
                <i class="bx bx-arrow-back"></i> Back to List
            </a>
        </div>

        {{-- Card Body: Form --}}
        <div class="card-body">
            {{-- Form for creating a new category --}}
            <form action="{{ route('expense-categories.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label for="name" class="form-label">Name <span class="required">*</span></label>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="Enter category name, e.g., Utilities, Groceries"
                            value="{{ old('name') }}"
                            required
                        >
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="status" class="form-label">Status <span class="required">*</span></label>
                        <select
                            name="status"
                            id="status"
                            class="form-select @error('status') is-invalid @enderror"
                            required
                        >
                            <option value="">Select Status</option>
                            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12">
                        <label for="description" class="form-label">Description</label>
                        <textarea
                            name="description"
                            id="description"
                            class="form-control @error('description') is-invalid @enderror"
                            rows="3"
                            placeholder="Optional description of this expense category"
                        >{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                {{-- Form Submission Button --}}
                <div class="mt-4 d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary btn-modern">
                        <i class="bx bx-plus"></i> Create Category
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>

@endsection

@section('scripts')
{{-- SweetAlert2 for notifications --}}
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {

    // Display success message if available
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
