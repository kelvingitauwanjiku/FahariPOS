@extends('layouts.app')

@section('title', 'Create Department')

@section('content')

<style>
    .card-modern {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }
    .form-label {
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #555;
    }
    .form-control, .form-select {
        border-radius: 8px;
        padding: 10px 15px;
        border: 1px solid #e0e0e0;
    }
    .form-control:focus, .form-select:focus {
        box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
        border-color: #0d6efd;
    }
    .input-group-text {
        background-color: #f8f9fa;
        border-radius: 8px 0 0 8px;
        color: #6c757d;
    }
    .btn-modern {
        border-radius: 30px;
        padding: 10px 25px;
        font-weight: 600;
        transition: 0.3s;
    }
</style>

<div class="page-content">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card card-modern">
                <div class="card-header bg-white border-0 py-3 mt-2">
                    <div class="d-flex align-items-center">
                        <div class="widgets-icons-2 rounded-circle bg-light-primary text-primary me-3">
                            <i class='bx bxs-category'></i>
                        </div>
                        <h5 class="mb-0 fw-bold">Create New Department</h5>
                    </div>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('departments.store') }}" method="POST">
                        @csrf

                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-bold">Department Name <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class='bx bx-buildings'></i></span>
                                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                                           value="{{ old('name') }}" placeholder="e.g. Information Technology">
                                </div>
                                @error('name')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="code" class="form-label fw-bold">Department Code <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class='bx bx-hash'></i></span>
                                    <input type="text" name="code" id="code" class="form-control @error('code') is-invalid @enderror"
                                           value="{{ old('code') }}" placeholder="e.g. DEPT-IT-001">
                                </div>
                                @error('code')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="parent_id" class="form-label fw-bold">Parent Department</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class='bx bx-git-repo-forked'></i></span>
                                    <select name="parent_id" id="parent_id" class="form-select @error('parent_id') is-invalid @enderror">
                                        <option value="">-- No Parent (Top Level) --</option>
                                        @foreach ($departments as $parent)
                                            <option value="{{ $parent->id }}" {{ old('parent_id') == $parent->id ? 'selected' : '' }}>
                                                {{ $parent->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('parent_id')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="manager_id" class="form-label fw-bold">Department Manager</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class='bx bx-user-pin'></i></span>
                                    <select name="manager_id" id="manager_id" class="form-select @error('manager_id') is-invalid @enderror">
                                        <option value="">-- Assign Manager --</option>
                                        @foreach ($staff as $s)
                                            <option value="{{ $s->id }}" {{ old('manager_id') == $s->id ? 'selected' : '' }}>
                                                {{ $s->first_name }} {{ $s->last_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('manager_id')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="status" class="form-label fw-bold">Status <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    <option value="archived" {{ old('status') == 'archived' ? 'selected' : '' }}>Archived</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label for="location" class="form-label fw-bold">Location</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class='bx bx-map'></i></span>
                                    <input type="text" name="location" id="location" class="form-control"
                                           value="{{ old('location') }}" placeholder="e.g. Floor 2, HQ">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="budget" class="form-label fw-bold">Annual Budget</label>
                                <div class="input-group">
                                    <span class="input-group-text">Ksh</span>
                                    <input type="number" step="0.01" name="budget" id="budget" class="form-control"
                                           value="{{ old('budget') }}" placeholder="0.00">
                                </div>
                            </div>

                            <div class="col-12">
                                <label for="description" class="form-label fw-bold">Description</label>
                                <textarea name="description" id="description" class="form-control" rows="3"
                                          placeholder="Describe the department functions...">{{ old('description') }}</textarea>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-end gap-3">
                            <a href="{{ route('departments.index') }}" class="btn btn-light btn-modern px-5">
                                <i class='bx bx-arrow-back'></i> Back to List
                            </a>

                            {{-- Button visibility check based on your security pattern --}}
                            @if(auth()->user()->role?->slug === 'super-admin' || auth()->user()->hasPermission('department.create'))
                                <button type="submit" class="btn btn-primary btn-modern px-5">
                                    <i class='bx bx-save'></i> Save Department
                                </button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
