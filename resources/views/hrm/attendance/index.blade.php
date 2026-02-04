@extends('layouts.app')

@section('title', 'Attendance Tracking')

@section('content')

<style>
    /* Premium Root Variables - Synced with Staff/Dept UI */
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
    .table-modern tbody tr:hover { background-color: #f8fafc; }

    .staff-avatar-mini {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: var(--primary-gradient);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        box-shadow: 0 4px 10px rgba(99, 102, 241, 0.2);
    }

    .btn-action-primary {
        background: var(--primary-gradient);
        border: none;
        border-radius: 12px;
        padding: 12px 24px;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
        transition: 0.3s;
        color: white;
    }

    .status-indicator {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 6px;
    }
</style>

<div class="page-content">

    <div class="row align-items-center mb-5">
        <div class="col">
            <h2 class="fw-bold text-dark mb-1">Attendance Intelligence</h2>
            <p class="text-muted mb-0">Real-time workforce presence & clock-in security</p>
        </div>
        <div class="col-auto d-flex gap-3">
            <a href="{{ route('attendance.scan') }}" class="btn btn-dark rounded-pill px-4 shadow-sm d-flex align-items-center">
                <i class="bx bx-qr-scan me-2"></i> Launch Scanner
            </a>
            @if(auth()->user()->hasPermission('attendance.create'))
            <a href="{{ route('attendance.create') }}" class="btn btn-primary btn-action-primary text-white">
                <i class="bx bx-plus-circle me-1"></i> Manual Log
            </a>
            @endif
        </div>
    </div>

    <div class="row g-4 mb-5">
        @php
            $stats = [
                ['label' => 'Total Logs', 'value' => $kpis['total_attendance'], 'icon' => 'bx-history', 'color' => 'indigo'],
                ['label' => 'Present Today', 'value' => $kpis['present'], 'icon' => 'bx-user-check', 'color' => 'emerald'],
                ['label' => 'Late Arrivals', 'value' => $kpis['late'], 'icon' => 'bx-timer', 'color' => 'orange'],
                ['label' => 'Absences', 'value' => $kpis['absent'], 'icon' => 'bx-user-x', 'color' => 'danger']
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
                        <h3 class="mb-0 fw-bold">{{ number_format($stat['value']) }}</h3>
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
                            <th class="ps-4">Employee</th>
                            <th>Date & Schedule</th>
                            <th>Clock In</th>
                            <th>Clock Out</th>
                            <th>Presence Status</th>
                            <th class="text-end pe-4">Operations</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendances as $attendance)
                        <tr>
                            <td class="ps-4 py-4">
                                <div class="d-flex align-items-center">
                                    <div class="staff-avatar-mini me-3">
                                        {{ substr($attendance->staff->first_name, 0, 1) }}{{ substr($attendance->staff->last_name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark fs-6">{{ $attendance->staff->first_name }} {{ $attendance->staff->last_name }}</div>
                                        <div class="text-muted small">ID: {{ $attendance->staff->staff_code }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ \Carbon\Carbon::parse($attendance->date)->format('M d, Y') }}</div>
                                <div class="text-muted extra-small">Weekday: {{ \Carbon\Carbon::parse($attendance->date)->format('l') }}</div>
                            </td>
                            <td>
                                <div class="fw-bold text-indigo-600">{{ $attendance->clock_in_time ?? '--:--' }}</div>
                                <div class="text-muted extra-small"><i class='bx bx-map-pin'></i> {{ $attendance->clock_in_ip ?? 'Unknown' }}</div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $attendance->clock_out_time ?? '--:--' }}</div>
                            </td>
                            <td>
                                @php
                                    $statusMap = [
                                        'present' => ['color' => 'success', 'label' => 'On-Time'],
                                        'late' => ['color' => 'warning', 'label' => 'Late'],
                                        'absent' => ['color' => 'danger', 'label' => 'Absent'],
                                        'leave' => ['color' => 'info', 'label' => 'On Leave'],
                                    ];
                                    $current = $statusMap[$attendance->status] ?? ['color' => 'secondary', 'label' => $attendance->status];
                                @endphp
                                <span class="badge rounded-pill bg-light-{{ $current['color'] }} text-{{ $current['color'] }} px-3 py-2">
                                    <span class="status-indicator bg-{{ $current['color'] }}"></span>
                                    {{ strtoupper($current['label']) }}
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('attendance.show', $attendance->id) }}" class="btn btn-light btn-sm rounded-3 border">
                                        <i class='bx bx-show-alt'></i>
                                    </a>
                                    @if(auth()->user()->hasPermission('attendance.edit'))
                                    <a href="{{ route('attendance.edit', $attendance->id) }}" class="btn btn-light btn-sm rounded-3 border">
                                        <i class='bx bx-edit-alt'></i>
                                    </a>
                                    @endif
                                    @if(auth()->user()->hasPermission('attendance.delete'))
                                    <form action="{{ route('attendance.destroy', $attendance->id) }}" method="POST" class="delete-form d-inline">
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
                                <i class='bx bx-calendar-x fs-1 text-muted mb-2'></i>
                                <p class="text-muted">No attendance activity recorded for this period.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if($attendances->hasPages())
    <div class="mt-4 px-2">
        {{ $attendances->links() }}
    </div>
    @endif
</div>

<style>
    /* Utility colors matching your system */
    .bg-indigo-100 { background: #e0e7ff; } .text-indigo-600 { color: #4f46e5; }
    .bg-emerald-100 { background: #d1fae5; } .text-emerald-600 { color: #059669; }
    .bg-orange-100 { background: #ffedd5; } .text-orange-600 { color: #ea580c; }
    .bg-danger-100 { background: #fee2e2; } .text-danger-600 { color: #dc2626; }
    .bg-light-success { background: #ecfdf5; color: #059669; }
    .bg-light-warning { background: #fffbeb; color: #d97706; }
    .bg-light-danger { background: #fef2f2; color: #dc2626; }
    .bg-light-info { background: #eff6ff; color: #2563eb; }
    .extra-small { font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px; }
</style>

@endsection

@section('scripts')
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Delete Log?',
                    text: "This will remove the specific time-clock record.",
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
