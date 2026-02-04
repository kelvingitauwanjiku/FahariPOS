@extends('layouts.app')

@section('title', 'Edit Supplier')

@section('content')
    <div class="page-content">

        {{-- Breadcrumb --}}
        <div class="d-flex align-items-center mb-3">
            <h4 class="mb-0">Edit Supplier</h4>
            <div class="ms-auto">
                <a href="{{ route('suppliers.index') }}" class="btn btn-outline-primary btn-sm">
                    Back to Suppliers
                </a>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">

                        {{-- Personal / Company Info --}}
                        <div class="col-md-6">
                            <label for="first_name" class="form-label">First Name</label>
                            <input type="text" name="first_name" value="{{ old('first_name', $supplier->first_name) }}" class="form-control @error('first_name') is-invalid @enderror" maxlength="50">
                            @error('first_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="last_name" class="form-label">Last Name</label>
                            <input type="text" name="last_name" value="{{ old('last_name', $supplier->last_name) }}" class="form-control @error('last_name') is-invalid @enderror" maxlength="50">
                            @error('last_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-12">
                            <label for="company_name" class="form-label">Company Name</label>
                            <input type="text" name="company_name" value="{{ old('company_name', $supplier->company_name) }}" class="form-control @error('company_name') is-invalid @enderror" maxlength="100">
                            @error('company_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Contact Info --}}
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" value="{{ old('email', $supplier->email) }}" class="form-control @error('email') is-invalid @enderror">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone', $supplier->phone) }}" class="form-control @error('phone') is-invalid @enderror" maxlength="20">
                            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="alternate_phone" class="form-label">Alternate Phone</label>
                            <input type="text" name="alternate_phone" value="{{ old('alternate_phone', $supplier->alternate_phone) }}" class="form-control @error('alternate_phone') is-invalid @enderror" maxlength="20">
                            @error('alternate_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Address --}}
                        <div class="col-md-6">
                            <label for="address" class="form-label">Address</label>
                            <input type="text" name="address" value="{{ old('address', $supplier->address) }}" class="form-control @error('address') is-invalid @enderror" maxlength="255">
                            @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="city" class="form-label">City</label>
                            <input type="text" name="city" value="{{ old('city', $supplier->city) }}" class="form-control @error('city') is-invalid @enderror" maxlength="50">
                            @error('city') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="state" class="form-label">State</label>
                            <input type="text" name="state" value="{{ old('state', $supplier->state) }}" class="form-control @error('state') is-invalid @enderror" maxlength="50">
                            @error('state') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="postal_code" class="form-label">Postal Code</label>
                            <input type="text" name="postal_code" value="{{ old('postal_code', $supplier->postal_code) }}" class="form-control @error('postal_code') is-invalid @enderror" maxlength="20">
                            @error('postal_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="country" class="form-label">Country</label>
                            <input type="text" name="country" value="{{ old('country', $supplier->country) }}" class="form-control @error('country') is-invalid @enderror" maxlength="50">
                            @error('country') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Status --}}
                        <div class="col-md-6">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror">
                                <option value="active" {{ old('status', $supplier->status) == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $supplier->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Notes --}}
                        <div class="col-md-12">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" rows="3">{{ old('notes', $supplier->notes) }}</textarea>
                            @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Credit Fields --}}
                        <div class="col-md-4">
                            <label for="credit_limit" class="form-label">Credit Limit</label>
                            <input type="number" name="credit_limit" value="{{ old('credit_limit', $supplier->credit_limit) }}" class="form-control @error('credit_limit') is-invalid @enderror" step="0.01" min="0">
                            @error('credit_limit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="current_balance" class="form-label">Current Balance</label>
                            <input type="number" name="current_balance" value="{{ old('current_balance', $supplier->current_balance) }}" class="form-control @error('current_balance') is-invalid @enderror" step="0.01">
                            @error('current_balance') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-warning w-100">Update Supplier</button>
                        </div>

                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection
