@extends('layouts.app')

@section('title', 'Leave Intelligence')

@section('content')

<style>
    :root {
        --primary-accent: #6366f1;
        --glass: rgba(255, 255, 255, 0.95);
    }

    .page-content { background: #f4f7fa; min-height: 100vh; padding-bottom: 40px; }

    /* Glass KPI Cards */
    .kpi-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        padding: 1.5rem;
        border-radius: 24px;
        border: 1px solid rgba(0,0,0,0.03);
        box-shadow: 0 10px 20px rgba(0,0,0,0.02);
        transition: all 0.3s ease;
    }

    .stat-card:hover { transform: translateY(-5px); }

    .icon-box {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 15px;
    }

    /* Ledger Table Styling */
    .ledger-wrapper {
        background: var(--glass);
        backdrop-filter: blur(12px);
        border-radius: 28px;
        border: 1px solid white;
        box-shadow: 0 25px 50px -12px rgba(0,0,0,0.04);
        overflow: hidden;
    }

    .table-intel thead th {
        background: #fcfdfe;
        padding: 20px;
        font-size: 0.65rem;
        font-weight: 800;
        letter-spacing: 1px;
        color: #94a3b8;
        border-bottom: 1px solid #f1f5f9;
        text-transform: uppercase;
    }

    .table-intel tbody td {
        padding: 18px 20px;
        vertical-align: middle;
        color: #1e293b;
        font-size: 0.85rem;
    }

    /* Status Badges */
    .badge-soft {
        padding: 6px 12px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.7rem;
        display: inline-flex;
        align-items: center;
        text-transform: uppercase;
    }
    .badge-soft-success { background: #ecfdf5; color: #065f46; }
    .badge-soft-warning { background: #fffbeb; color: #92400e; }
    .badge-soft-danger { background: #fef2f2; color: #991b1b; }

    .staff-avatar-mini {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: linear-gradient(135deg, #6366f1 0%, #4338ca 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 0.8rem;
    }

    .btn-circle {
        width: 35px;
        height: 35px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: 0.2s;
        border: 1px solid #e2e8f0;
        background: white;
        color: #64748b;
    }
    .btn-circle:hover { background: var(--primary-accent); color: white; border-color: var(--primary-accent); }
</style>

<div class="page-content">

    <div class="row align-items-center mb-4">
        <div class="col">
            <h1 class="h3 fw-bold text-slate-900 mb-1">Leave Intelligence</h1>
            <p class="text-muted small mb-0">Track employee absence, sick leave, and vacation cycles</p>
        </div>
        <div class="col-auto">
            @if(auth()->user()->hasPermission('leave.create'))
            <a href="{{ route('leave.create') }}" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                <i class="bx bx-plus me-1"></i> Request Leave
            </a>
            @endif
        </div>
    </div>

    <div class="kpi-container">
        @php
            $stats = [
                ['label' => 'Total Requests', 'value' => $kpis['total_leaves'], 'icon' => 'bx-calendar', 'bg' => '#e0e7ff', 'text' => '#4f46e5'],
                ['label' => 'Pending Review', 'value' => $kpis['pending'], 'icon' => 'bx-time-five', 'bg' => '#fef9c3', 'text' => '#854d0e'],
                ['label' => 'Approved', 'value' => $kpis['approved'], 'icon' => 'bx-check-double', 'bg' => '#d1fae5', 'text' => '#059669'],
                ['label' => 'Rejected', 'value' => $kpis['rejected'], 'icon' => 'bx-x-circle', 'bg' => '#fee2e2', 'text' => '#dc2626']
            ];
        @endphp

        @foreach($stats as $stat)
        <div class="stat-card">
            <div class="icon-box" style="background: {{ $stat['bg'] }}; color: {{ $stat['text'] }};">
                <i class='bx {{ $stat['icon'] }}'></i>
            </div>
            <h6 class="text-muted small fw-bold text-uppercase mb-1">{{ $stat['label'] }}</h6>
            <h2 class="fw-900 mb-0">{{ number_format($stat['value']) }}</h2>
        </div>
        @endforeach
    </div>

    <div class="ledger-wrapper">
        <div class="table-responsive">
            <table class="table table-intel mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Employee</th>
                        <th>Type</th>
                        <th>Leave Period</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th>Approver</th>
                        <th class="text-end pe-4">Operations</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leaves as $leave)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <div class="staff-avatar-mini me-3">
                                    {{ substr($leave->staff->first_name, 0, 1) }}{{ substr($leave->staff->last_name, 0, 1) }}
                                </div>
                                <div>
                                    <div class="fw-bold">{{ $leave->staff->first_name }} {{ $leave->staff->last_name }}</div>
                                    <div class="text-muted extra-small">{{ $leave->staff->staff_code }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ ucfirst($leave->type) }}</div>
                            <span class="text-muted extra-small">Paid Leave</span>
                        </td>
                        <td>
                            <div class="small fw-600">
                                {{ \Carbon\Carbon::parse($leave->start_date)->format('d M') }} -
                                {{ \Carbon\Carbon::parse($leave->end_date)->format('d M, Y') }}
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold text-primary">{{ $leave->total_days }} Days</div>
                        </td>
                        <td>
                            @php
                                $statusMap = [
                                    'approved' => 'success',
                                    'pending'  => 'warning',
                                    'rejected' => 'danger'
                                ];
                                $s = $statusMap[$leave->status] ?? 'secondary';
                            @endphp
                            <span class="badge-soft badge-soft-{{ $s }}">
                                {{ $leave->status }}
                            </span>
                        </td>
                        <td>
                            <div class="small fw-500 text-dark">{{ $leave->approvedByUser?->name ?? '—' }}</div>
                        </td>
                        <td class="pe-4 text-end">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('leave.show', $leave->id) }}" class="btn-circle" title="View Details">
                                    <i class='bx bx-show-alt'></i>
                                </a>
                                @if(auth()->user()->hasPermission('leave.edit'))
                                <a href="{{ route('leave.edit', $leave->id) }}" class="btn-circle text-warning" title="Edit">
                                    <i class='bx bx-edit-alt'></i>
                                </a>
                                @endif
                                @if(auth()->user()->hasPermission('leave.delete'))
                                <form action="{{ route('leave.destroy', $leave->id) }}" method="POST" class="delete-form d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-circle text-danger" title="Delete">
                                        <i class='bx bx-trash-alt'></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="py-4">
                                <i class='bx bx-calendar-x display-1 text-light'></i>
                                <h5 class="text-muted mt-3">No leave applications found in history.</h5>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4 px-2">
        {{ $leaves->links('vendor.pagination.bootstrap-5') }}
    </div>
</div>

@endsection

@section('scripts')
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Cancel Leave Request?',
                text: "This record will be permanently removed from the absence ledger.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#4338ca',
                confirmButtonText: 'Yes, Delete It',
                cancelButtonText: 'No, Keep It'
            }).then((result) => {
                if (result.isConfirmed) this.submit();
            });
        });
    });
</script>
@endsection
