@extends('layouts.app')

@section('title', 'Staff Management')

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

    .staff-avatar {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        object-fit: cover;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    .avatar-placeholder {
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
        color: white;
    }
    .btn-create:hover {
        box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4);
        transform: scale(1.02);
        color: white;
    }

    .filter-input {
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        padding: 10px 15px;
        background: white;
    }
</style>

<div class="page-content">

    <div class="row align-items-center mb-5">
        <div class="col">
            <h2 class="fw-bold text-dark mb-1">Personnel Directory</h2>
            <p class="text-muted mb-0">Manage organization members and system access</p>
        </div>
        <div class="col-auto">
            @if(auth()->user()->hasPermission('staff.manage'))
                <a href="{{ route('staffs.create') }}" class="btn btn-primary btn-create">
                    <i class="bx bx-plus-circle me-1"></i> Add New Staff
                </a>
            @endif
        </div>
    </div>

    <div class="row g-4 mb-5">
        @php
            $stats = [
                ['label' => 'Total Staff', 'value' => $staffs->total(), 'icon' => 'bx-group', 'color' => 'indigo'],
                ['label' => 'Active Members', 'value' => $staffs->where('status', 'active')->count(), 'icon' => 'bx-check-shield', 'color' => 'emerald'],
                ['label' => 'On Leave/Suspended', 'value' => $staffs->where('status', '!=', 'active')->count(), 'icon' => 'bx-timer', 'color' => 'orange']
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

    <div class="mb-4">
        <form action="{{ route('staffs.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="search" class="form-control filter-input w-25" placeholder="Search by name or code..." value="{{ request('search') }}">
            <select name="status" class="form-select filter-input w-auto">
                <option value="">All Statuses</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
            </select>
            <button type="submit" class="btn btn-dark rounded-3 px-4">Apply Filters</button>
        </form>
    </div>

    <div class="card main-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Member Profile</th>
                            <th>Department & Role</th>
                            <th>Status</th>
                            <th>Identity</th>
                            <th class="text-end pe-4">Operations</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($staffs as $staff)
                        <tr>
                            <td class="ps-4 py-4">
                                <div class="d-flex align-items-center">
                                    @if($staff->profile_picture)
                                        <img src="{{ asset('storage/' . $staff->profile_picture) }}" class="staff-avatar me-3">
                                    @else
                                        <div class="avatar-placeholder me-3">
                                            <span class="fw-bold">{{ substr($staff->first_name, 0, 1) }}{{ substr($staff->last_name, 0, 1) }}</span>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-bold text-dark fs-6">{{ $staff->first_name }} {{ $staff->last_name }}</div>
                                        <div class="text-muted small">{{ $staff->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark small">{{ $staff->department->name ?? 'N/A' }}</div>
                                <div class="text-muted extra-small">{{ $staff->role->name ?? 'No Role' }}</div>
                            </td>
                            <td>
                                <span class="badge rounded-pill {{ $staff->status == 'active' ? 'bg-light-success text-success' : 'bg-light-danger text-danger' }} px-3">
                                    {{ ucfirst($staff->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="text-dark small fw-bold">{{ $staff->staff_code }}</div>
                                <div class="text-muted extra-small">Added {{ $staff->created_at->format('M d, Y') }}</div>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-2">
                                    {{-- SHOW: Generally permitted to see details --}}
                                    <a href="{{ route('staffs.show', $staff->id) }}" class="btn btn-light btn-sm rounded-3 border" title="View Details">
                                        <i class='bx bx-show-alt'></i>
                                    </a>

                                    {{-- SECURITY: Manage Permission Gate --}}
                                    @if(auth()->user()->hasPermission('staff.manage'))
                                        <a href="{{ route('staffs.edit', $staff->id) }}" class="btn btn-light btn-sm rounded-3 border" title="Edit Staff">
                                            <i class='bx bx-edit-alt'></i>
                                        </a>

                                        <form action="{{ route('staffs.destroy', $staff->id) }}" method="POST" class="delete-form d-inline">
                                            @csrf @method('DELETE')
                                            <button type="button" class="btn btn-light-danger btn-sm rounded-3 confirm-delete">
                                                <i class='bx bx-trash'></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <p class="text-muted italic">No staff members found matching your criteria.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($staffs->hasPages())
            <div class="card-footer bg-transparent border-0 p-4">
                {{ $staffs->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</div>

<style>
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
    document.querySelectorAll('.confirm-delete').forEach(button => {
        button.addEventListener('click', function() {
            Swal.fire({
                title: 'Archive Staff Record?',
                text: "This user will lose system access immediately.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#4338ca',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Yes, Archive'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.closest('form').submit();
                }
            });
        });
    });
</script>
@endsection
