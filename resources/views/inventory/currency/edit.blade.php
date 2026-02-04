@extends('layouts.app')

@section('title', 'Edit Currency')

@section('content')

<style>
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

    .btn-modern {
        border-radius: 30px;
        padding: 6px 14px;
    }

    .form-control-modern {
        border-radius: 12px;
        padding: 10px 14px;
    }

    .form-label {
        font-weight: 500;
    }
</style>

<div class="page-content">
    <div class="card card-modern">
        <div class="card-header bg-white border-0">
            <h5 class="mb-0 fw-bold">Edit Currency</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('currencies.update', $currency->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Currency Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="name" class="form-control form-control-modern @error('name') is-invalid @enderror" value="{{ old('name', $currency->name) }}" placeholder="Enter currency name" required>
                    @error('name')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="code" class="form-label">Currency Code <span class="text-danger">*</span></label>
                    <input type="text" name="code" id="code" class="form-control form-control-modern @error('code') is-invalid @enderror" value="{{ old('code', $currency->code) }}" placeholder="Enter currency code, e.g., USD, KES" required>
                    @error('code')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="symbol" class="form-label">Currency Symbol</label>
                    <input type="text" name="symbol" id="symbol" class="form-control form-control-modern @error('symbol') is-invalid @enderror" value="{{ old('symbol', $currency->symbol) }}" placeholder="Enter currency symbol, e.g., $, KSh">
                    @error('symbol')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" id="description" rows="3" class="form-control form-control-modern @error('description') is-invalid @enderror" placeholder="Enter currency description">{{ old('description', $currency->description) }}</textarea>
                    @error('description')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ $currency->is_active ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Active</label>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('currencies.index') }}" class="btn btn-secondary btn-modern me-2">Cancel</a>
                    <button type="submit" class="btn btn-primary btn-modern">Update Currency</button>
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
    @if(session('success'))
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
