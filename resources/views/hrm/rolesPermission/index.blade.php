@extends('layouts.app')

@section('title', 'Roles & Permissions')

@section('content')

<style>
    /* Premium Root Variables */
    :root {
        --glass-bg: rgba(255, 255, 255, 0.9);
        --primary-gradient: linear-gradient(135deg, #6366f1 0%, #4338ca 100%);
    }

    .page-content { background: #f8fafc; min-height: 100vh; }

    /* Modern KPI Cards */
    .kpi-card {
        border: none;
        border-radius: 20px;
        background: #fff;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
    }
    .kpi-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.08);
    }
    .kpi-icon-box {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
    }

    /* Table Glassmorphism */
    .main-card {
        border: none;
        border-radius: 24px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
    }

    .table-modern thead th {
        background-color: #f1f5f9;
        text-transform: uppercase;
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 1.2px;
        color: #64748b;
        padding: 20px 15px;
        border: none;
    }

    .table-modern tbody tr {
        transition: all 0.2s;
        border-bottom: 1px solid #f1f5f9;
    }
    .table-modern tbody tr:hover {
        background-color: #f8fafc;
    }

    /* Permission Pills */
    .permission-pill {
        background: #fff;
        border: 1px solid #e2e8f0;
        padding: 5px 12px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 600;
        color: #475569;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }

    .role-avatar {
        width: 45px;
        height: 45px;
        background: var(--primary-gradient);
        color: white;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
    }

    .btn-create {
        background: var(--primary-gradient);
        border: none;
        border-radius: 12px;
        padding: 12px 24px;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
        transition: 0.3s;
    }
    .btn-create:hover {
        box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4);
        transform: scale(1.02);
    }
</style>

<div class="page-content">

    <div class="row align-items-center mb-5">
        <div class="col">
            <h2 class="fw-bold text-dark mb-1">Access Control</h2>
            <p class="text-muted mb-0">Security management & permission architecture</p>
        </div>
        <div class="col-auto">
            <a href="{{ route('role-permissions.create') }}" class="btn btn-primary btn-create">
                <i class="bx bx-plus-circle me-1"></i> New Security Role
            </a>
        </div>
    </div>

    <div class="row g-4 mb-5">
        @php
            $stats = [
                ['label' => 'Total Roles', 'value' => $kpis['total_roles'], 'icon' => 'bx-shield-quarter', 'color' => 'indigo'],
                ['label' => 'Capabilities', 'value' => $kpis['total_permissions'], 'icon' => 'bx-key', 'color' => 'emerald'],
                ['label' => 'Unassigned', 'value' => $kpis['roles_without_permissions'], 'icon' => 'bx-lock-open-alt', 'color' => 'orange']
            ];
        @endphp

        @foreach($stats as $stat)
        <div class="col-md-4">
            <div class="kpi-card p-4">
                <div class="d-flex align-items-center">
                    <div class="kpi-icon-box bg-{{ $stat['color'] }}-100 text-{{ $stat['color'] }}-600 me-3">
                        <i class='bx {{ $stat['icon'] }}'></i>
                    </div>
                    <div>
                        <h6 class="text-muted fw-bold small mb-1">{{ $stat['label'] }}</h6>
                        <h3 class="mb-0 fw-bold">{{ $stat['value'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="card main-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Role Profile</th>
                            <th>Permission Blueprint</th>
                            <th>Status & Timeline</th>
                            <th class="text-end pe-4">Operations</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($roles as $role)
                        <tr>
                            <td class="ps-4 py-4">
                                <div class="d-flex align-items-center">
                                    <div class="role-avatar me-3">
                                        <span class="fw-bold">{{ substr($role->name, 0, 1) }}</span>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark fs-6">{{ $role->name }}</div>
                                        <div class="text-muted small">ID: #00{{ $role->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-2" style="max-width: 350px;">
                                    @foreach($role->permissions->take(2) as $p)
                                        <span class="permission-pill">{{ $p->name }}</span>
                                    @endforeach
                                    @if($role->permissions->count() > 2)
                                        <span class="permission-pill bg-light text-muted border-0">
                                            +{{ $role->permissions->count() - 2 }} more
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="mb-1">
                                    <span class="badge rounded-pill bg-light-success text-success px-3">Active</span>
                                </div>
                                <div class="text-muted extra-small">Added {{ $role->created_at->format('M d, Y') }}</div>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('role-permissions.show', $role->id) }}" class="btn btn-light btn-sm rounded-3 border">
                                        <i class='bx bx-show-alt'></i>
                                    </a>
                                    <a href="{{ route('role-permissions.edit', $role->id) }}" class="btn btn-light btn-sm rounded-3 border">
                                        <i class='bx bx-edit-alt'></i>
                                    </a>
                                    @if($role->slug !== 'super-admin')
                                    <form action="{{ route('role-permissions.destroy', $role->id) }}" method="POST" class="delete-form d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-light-danger btn-sm rounded-3">
                                            <i class='bx bx-trash'></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <p class="text-muted italic">No records found.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    /* Utility colors for the JS loop */
    .bg-indigo-100 { background: #e0e7ff; } .text-indigo-600 { color: #4f46e5; }
    .bg-emerald-100 { background: #d1fae5; } .text-emerald-600 { color: #059669; }
    .bg-orange-100 { background: #ffedd5; } .text-orange-600 { color: #ea580c; }
    .bg-light-success { background: #ecfdf5; }
    .bg-light-danger { background: #fef2f2; color: #dc2626; }
    .extra-small { font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px; }
</style>

@endsection

@section('scripts')
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Include the same SweetAlert logic as before here...
</script>
@endsection
