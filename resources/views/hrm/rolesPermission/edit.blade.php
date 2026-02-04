@extends('layouts.app')

@section('title', 'Edit Role: ' . $role->name)

@section('content')

<style>
    .card-modern { border: none; border-radius: 16px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05); }
    .permission-group-card {
        border: 1px solid #eef2f7;
        border-radius: 14px;
        background: #ffffff;
        height: 100%;
        transition: all 0.25s ease;
    }
    .permission-group-card:hover { border-color: #3b82f6; box-shadow: 0 8px 15px rgba(0,0,0,0.05); }
    .group-header {
        background-color: #f8fafc;
        padding: 12px 18px;
        border-bottom: 1px solid #eef2f7;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-radius: 14px 14px 0 0;
    }
    .form-check-input { width: 1.25em; height: 1.25em; cursor: pointer; border: 2px solid #cbd5e1; }
    .form-check-input:checked { background-color: #2563eb; border-color: #2563eb; }
    .btn-modern { border-radius: 50px; padding: 12px 28px; font-weight: 700; transition: 0.3s; }
    .sticky-actions {
        position: sticky;
        top: 80px;
        z-index: 100;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        margin: -20px -20px 20px -20px;
        padding: 15px 40px;
        border-bottom: 1px solid #e2e8f0;
    }
</style>

<div class="page-content">
    <form action="{{ route('role-permissions.update', $role->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="sticky-actions d-flex justify-content-between align-items-center">
            <div>
                <h3 class="fw-bold mb-0">Edit Role: <span class="text-primary">{{ $role->name }}</span></h3>
                <p class="text-muted small mb-0">Modify access levels and granular capabilities.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('role-permissions.index') }}" class="btn btn-light btn-modern border">Back</a>
                <button type="submit" class="btn btn-primary btn-modern shadow-lg">
                    <i class='bx bx-sync me-1'></i> Update Role Changes
                </button>
            </div>
        </div>

        <div class="row g-4 mt-2">
            <div class="col-xl-4">
                <div class="card card-modern">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4 text-primary"><i class='bx bxs-edit me-2'></i>Role Details</h5>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Role Name</label>
                            <input type="text" name="name" value="{{ old('name', $role->name) }}" class="form-control form-control-lg @error('name') is-invalid @enderror">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">System Slug</label>
                            <input type="text" name="slug" value="{{ old('slug', $role->slug) }}" class="form-control @error('slug') is-invalid @enderror">
                            <div class="form-text text-danger">Warning: Changing the slug may disconnect existing access logic.</div>
                            @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-8">
                <div class="d-flex align-items-center justify-content-between mb-3 px-2">
                    <h5 class="fw-bold mb-0">Permissions Matrix</h5>
                    <div class="form-check form-switch bg-dark text-white px-4 py-2 rounded-pill shadow-sm">
                        <input class="form-check-input me-2" type="checkbox" id="selectAllGlobal">
                        <label class="form-check-label fw-bold" for="selectAllGlobal">Select All</label>
                    </div>
                </div>

                <div class="row g-3">
                    @php
                        $groupedPermissions = $permissions->groupBy('group');
                        $rolePermissions = $role->permissions->pluck('id')->toArray();
                    @endphp

                    @foreach($groupedPermissions as $group => $items)
                        <div class="col-md-6">
                            <div class="permission-group-card">
                                <div class="group-header">
                                    <span class="fw-bold text-dark text-uppercase small">{{ $group }}</span>
                                    <input type="checkbox" class="form-check-input select-group">
                                </div>
                                <div class="p-4">
                                    @foreach($items as $permission)
                                        <div class="form-check mb-2">
                                            <input class="form-check-input permission-checkbox" type="checkbox"
                                                   name="permissions[]" value="{{ $permission->id }}"
                                                   id="perm_{{ $permission->id }}"
                                                   {{ in_array($permission->id, old('permissions', $rolePermissions)) ? 'checked' : '' }}>
                                            <label class="form-check-label ms-1" for="perm_{{ $permission->id }}">
                                                <span class="fw-semibold">{{ $permission->name }}</span>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </form>
</div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Select Group Logic
    document.querySelectorAll('.select-group').forEach(groupToggle => {
        groupToggle.addEventListener('change', function() {
            const checkboxes = this.closest('.permission-group-card').querySelectorAll('.permission-checkbox');
            checkboxes.forEach(cb => cb.checked = this.checked);
        });
    });

    // Global Toggle
    document.getElementById('selectAllGlobal').addEventListener('change', function() {
        document.querySelectorAll('.permission-checkbox, .select-group').forEach(cb => {
            cb.checked = this.checked;
        });
    });
});
</script>
@endsection
