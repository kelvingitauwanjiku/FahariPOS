@extends('layouts.app')

@section('title', 'Departments')

@section('content')

<style>
    /* Premium Root Variables - Matching Roles UI */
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

    .dept-avatar {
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
</style>

<div class="page-content">

    <div class="row align-items-center mb-5">
        <div class="col">
            <h2 class="fw-bold text-dark mb-1">Organization Units</h2>
            <p class="text-muted mb-0">Departmental structure & resource allocation</p>
        </div>
        <div class="col-auto">
            @if(auth()->user()->role?->slug === 'super-admin' || auth()->user()->hasPermission('department.create'))
            <a href="{{ route('departments.create') }}" class="btn btn-primary btn-create text-white">
                <i class="bx bx-plus-circle me-1"></i> New Department
            </a>
            @endif
        </div>
    </div>

    <div class="row g-4 mb-5">
        @php
            $stats = [
                ['label' => 'Total Units', 'value' => $kpis['total_departments'], 'icon' => 'bx-buildings', 'color' => 'indigo'],
                ['label' => 'Total Workforce', 'value' => $kpis['total_staff'], 'icon' => 'bx-group', 'color' => 'emerald'],
                ['label' => 'Active Status', 'value' => $kpis['active_staff'], 'icon' => 'bx-user-check', 'color' => 'orange'],
                ['label' => 'Out of Office', 'value' => $kpis['inactive_staff'], 'icon' => 'bx-user-x', 'color' => 'danger']
            ];
        @endphp

        @foreach($stats as $stat)
        <div class="col-md-3">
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
                            <th class="ps-4">Department Info</th>
                            <th>Hierarchy & Leadership</th>
                            <th>Workforce</th>
                            <th>Financials</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Operations</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($departments as $dept)
                        <tr>
                            <td class="ps-4 py-4">
                                <div class="d-flex align-items-center">
                                    <div class="dept-avatar me-3">
                                        <span class="fw-bold">{{ substr($dept->name, 0, 1) }}</span>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark fs-6">{{ $dept->name }}</div>
                                        <div class="text-muted small">Code: {{ $dept->code ?? 'N/A' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="mb-1 fw-semibold text-dark small">
                                    <i class='bx bx-crown text-warning me-1'></i>{{ $dept->manager?->first_name ?? 'No Manager' }}
                                </div>
                                <div class="text-muted extra-small">
                                    <i class='bx bx-subdirectory-right me-1'></i>Parent: {{ $dept->parent?->name ?? 'Root' }}
                                </div>
                            </td>
                            <td>
                                <span class="badge rounded-pill bg-indigo-100 text-indigo-600 px-3">
                                    {{ $dept->staffs->count() }} Employees
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark small">Ksh {{ number_format($dept->budget ?? 0, 2) }}</div>
                                <div class="text-muted extra-small">Allocated Budget</div>
                            </td>
                            <td>
                                @if($dept->status === 'active')
                                    <span class="badge rounded-pill bg-light-success text-success px-3">Active</span>
                                @else
                                    <span class="badge rounded-pill bg-light-danger text-danger px-3">Inactive</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-2">
                                    @if(auth()->user()->role?->slug === 'super-admin' || auth()->user()->hasPermission('department.manage'))
                                    <a href="{{ route('departments.show', $dept->id) }}" class="btn btn-light btn-sm rounded-3 border">
                                        <i class='bx bx-show-alt'></i>
                                    </a>
                                    @endif

                                    @if(auth()->user()->role?->slug === 'super-admin' || auth()->user()->hasPermission('department.edit'))
                                    <a href="{{ route('departments.edit', $dept->id) }}" class="btn btn-light btn-sm rounded-3 border">
                                        <i class='bx bx-edit-alt'></i>
                                    </a>
                                    @endif

                                    @if(auth()->user()->role?->slug === 'super-admin' || auth()->user()->hasPermission('department.delete'))
                                    <form action="{{ route('departments.destroy', $dept->id) }}" method="POST" class="delete-form d-inline">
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
                            <td colspan="6" class="text-center py-5">
                                <p class="text-muted italic">No departments configured.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($departments->hasPages())
            <div class="p-4 border-top">
                {{ $departments->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

<style>
    /* Utility colors for matching the Roles Index */
    .bg-indigo-100 { background: #e0e7ff; } .text-indigo-600 { color: #4f46e5; }
    .bg-emerald-100 { background: #d1fae5; } .text-emerald-600 { color: #059669; }
    .bg-orange-100 { background: #ffedd5; } .text-orange-600 { color: #ea580c; }
    .bg-danger-100 { background: #fee2e2; } .text-danger-600 { color: #dc2626; }
    .bg-light-success { background: #ecfdf5; }
    .bg-light-danger { background: #fef2f2; color: #dc2626; }
    .extra-small { font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px; }
</style>

@endsection

@section('scripts')
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        @if (session('success'))
            Swal.fire({ icon: 'success', title: 'Success!', text: '{{ session('success') }}', timer: 2500, showConfirmButton: false });
        @endif

        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Delete Department?',
                    text: "All associated records may be affected.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    confirmButtonText: 'Yes, Delete'
                }).then((result) => {
                    if (result.isConfirmed) this.submit();
                });
            });
        });
    });
</script>
@endsection
