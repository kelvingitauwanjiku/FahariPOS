@extends('layouts.app')

@section('title', 'Refine Security Role')

@section('content')

<style>
    :root {
        --security-primary: #2563eb;
        --security-danger: #ef4444;
        --security-warning: #f59e0b;
        --glass-bg: rgba(255, 255, 255, 0.95);
    }

    .card-modern { border: none; border-radius: 20px; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.04); background: var(--glass-bg); }
    .permission-group-card {
        border: 1px solid #eef2f7;
        border-radius: 18px;
        background: #ffffff;
        transition: all 0.3s ease;
        border-top: 4px solid #e2e8f0;
        height: 100%;
    }
    .permission-group-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.06);
        border-top-color: var(--security-primary);
    }
    .group-header {
        background-color: #f8fafc;
        padding: 12px 18px;
        border-bottom: 1px solid #eef2f7;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-radius: 14px 14px 0 0;
    }
    .perm-item { padding: 8px 12px; border-radius: 10px; transition: 0.2s; }
    .perm-item:hover { background: #f1f5f9; }
    .risk-high { color: var(--security-danger) !important; }
    .sticky-actions {
        position: sticky;
        top: 70px;
        z-index: 1000;
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(12px);
        margin: -25px -25px 25px -25px;
        padding: 15px 40px;
        border-bottom: 1px solid #e2e8f0;
    }
    .locked-field { background-color: #f8fafc !important; cursor: not-allowed; }
</style>

<div class="page-content">
    <form action="{{ route('role-permissions.update', $role->id) }}" method="POST" id="roleForm">
        @csrf
        @method('PUT')

        <div class="sticky-actions d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fw-bold mb-0 text-dark">Refine Security Role</h4>
                <p class="text-muted small mb-0">Updating: <span class="text-primary fw-bold">{{ $role->name }}</span></p>
            </div>
            <div class="d-flex gap-3">
                <a href="{{ route('role-permissions.index') }}" class="btn btn-light border px-4 rounded-pill">Cancel</a>
                <button type="submit" class="btn btn-primary shadow-lg px-4 rounded-pill">
                    <i class='bx bx-save me-1'></i> Update Capabilities
                </button>
            </div>
        </div>

        <div class="row g-4 mt-2">
            <div class="col-xl-4">
                <div class="card card-modern position-sticky" style="top: 160px;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4 text-primary">Role Identity</h5>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Display Name</label>
                            <input type="text" name="name" id="role_name"
                                   class="form-control form-control-lg @error('name') is-invalid @enderror"
                                   value="{{ old('name', $role->name) }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">System Slug</label>
                            <input type="text" name="slug" id="role_slug"
                                   class="form-control @error('slug') is-invalid @enderror {{ $role->slug == 'super-admin' ? 'locked-field' : '' }}"
                                   value="{{ old('slug', $role->slug) }}"
                                   {{ $role->slug == 'super-admin' ? 'readonly' : '' }} required>
                            @if($role->slug == 'super-admin')
                                <small class="text-danger fw-bold"><i class='bx bxs-lock-alt'></i> System protected slug cannot be changed.</small>
                            @else
                                <small class="text-muted">Slug is used for internal logical filtering.</small>
                            @endif
                        </div>

                        <div class="p-3 rounded-4 border bg-light">
                            <h6 class="fw-bold small text-uppercase text-muted mb-3">Active Role Audit</h6>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="small">Assigned Permissions:</span>
                                <span id="count-display" class="badge bg-dark rounded-pill">0</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="small">Risk Level:</span>
                                <span id="risk-display" class="badge bg-success rounded-pill">Calculating...</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-8">
                <div class="d-flex align-items-center justify-content-between mb-3 px-2">
                    <h5 class="fw-bold mb-0">Capability Matrix</h5>
                    <div class="form-check form-switch bg-white border px-4 py-2 rounded-pill shadow-sm">
                        <input class="form-check-input me-2" type="checkbox" id="selectAllGlobal">
                        <label class="form-check-label fw-bold small text-primary" for="selectAllGlobal">GRANT ALL ACCESS</label>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="input-group bg-white shadow-sm rounded-3 overflow-hidden border">
                        <span class="input-group-text bg-white border-0"><i class='bx bx-search text-muted'></i></span>
                        <input type="text" id="permSearch" class="form-control border-0 ps-0" placeholder="Search capabilities...">
                    </div>
                </div>

                <div class="row g-3" id="permissionGrid">
                    @php
                        $groupedPermissions = $permissions->groupBy('group');
                        // Get IDs of currently assigned permissions for this role
                        $assignedPermissionIds = $role->permissions->pluck('id')->toArray();
                    @endphp

                    @foreach($groupedPermissions as $groupName => $permissionList)
                        <div class="col-md-6 group-container">
                            <div class="permission-group-card">
                                <div class="group-header">
                                    <span class="fw-bold text-dark small text-uppercase">{{ $groupName }}</span>
                                    <input type="checkbox" class="form-check-input select-group-toggle">
                                </div>
                                <div class="p-3">
                                    @foreach($permissionList as $permission)
                                        <div class="perm-item mb-1">
                                            <div class="form-check">
                                                <input class="form-check-input permission-checkbox"
                                                       type="checkbox"
                                                       name="permissions[]"
                                                       value="{{ $permission->id }}"
                                                       id="perm_{{ $permission->id }}"
                                                       data-is-danger="{{ str_contains(strtolower($permission->slug), 'delete') ? 'true' : 'false' }}"
                                                       {{ in_array($permission->id, $assignedPermissionIds) ? 'checked' : '' }}>
                                                <label class="form-check-label ms-2" for="perm_{{ $permission->id }}">
                                                    <span class="d-block fw-semibold small {{ str_contains(strtolower($permission->slug), 'delete') ? 'risk-high' : 'text-dark' }}">
                                                        {{ str_replace($groupName.': ', '', $permission->name) }}
                                                    </span>
                                                    <code class="extra-small text-muted">{{ $permission->slug }}</code>
                                                </label>
                                            </div>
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
    const countDisplay = document.getElementById('count-display');
    const riskDisplay = document.getElementById('risk-display');
    const searchInput = document.getElementById('permSearch');

    // 1. Audit Function
    function updateSecurityAudit() {
        const checked = document.querySelectorAll('.permission-checkbox:checked');
        const count = checked.length;
        countDisplay.innerText = count;

        let highRisk = 0;
        checked.forEach(cb => {
            if (cb.dataset.isDanger === 'true') highRisk++;
        });

        if (highRisk > 3) {
            riskDisplay.innerText = "Critical Access";
            riskDisplay.className = "badge bg-danger rounded-pill";
        } else if (count > 0) {
            riskDisplay.innerText = "Standard Access";
            riskDisplay.className = "badge bg-primary rounded-pill";
        } else {
            riskDisplay.innerText = "Minimal";
            riskDisplay.className = "badge bg-success rounded-pill";
        }
    }

    // 2. Initial Run
    updateSecurityAudit();

    // 3. Search Filtering
    searchInput.addEventListener('input', function() {
        const term = this.value.toLowerCase();
        document.querySelectorAll('.group-container').forEach(group => {
            let hasVisible = false;
            group.querySelectorAll('.perm-item').forEach(item => {
                const text = item.textContent.toLowerCase();
                const match = text.includes(term);
                item.style.display = match ? 'block' : 'none';
                if (match) hasVisible = true;
            });
            group.style.display = hasVisible ? 'block' : 'none';
        });
    });

    // 4. Group Toggle
    document.querySelectorAll('.select-group-toggle').forEach(toggle => {
        toggle.addEventListener('change', function() {
            const container = this.closest('.permission-group-card');
            container.querySelectorAll('.permission-checkbox').forEach(cb => {
                if (cb.closest('.perm-item').style.display !== 'none') {
                    cb.checked = this.checked;
                }
            });
            updateSecurityAudit();
        });
    });

    // 5. Global Select All
    document.getElementById('selectAllGlobal').addEventListener('change', function() {
        document.querySelectorAll('.permission-checkbox, .select-group-toggle').forEach(cb => {
            cb.checked = this.checked;
        });
        updateSecurityAudit();
    });

    // 6. Listener for changes
    document.getElementById('permissionGrid').addEventListener('change', (e) => {
        if (e.target.classList.contains('permission-checkbox')) {
            updateSecurityAudit();
        }
    });
});
</script>
@endsection
