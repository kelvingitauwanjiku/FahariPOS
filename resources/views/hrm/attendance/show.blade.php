@extends('layouts.app')

@section('title', 'Attendance Audit Report')

@section('content')

<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.9);
        --primary-gradient: linear-gradient(135deg, #6366f1 0%, #4338ca 100%);
    }

    .page-content { background: #f8fafc; min-height: 100vh; }

    .report-card {
        border: none;
        border-radius: 30px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.04);
        background: var(--glass-bg);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255,255,255,0.6);
    }

    .timeline-track {
        position: relative;
        padding-left: 30px;
        border-left: 2px dashed #e2e8f0;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 30px;
    }

    .timeline-dot {
        position: absolute;
        left: -39px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: #fff;
        border: 4px solid #6366f1;
    }

    .data-label {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 800;
        color: #94a3b8;
    }

    .shift-duration-box {
        background: #f1f5f9;
        border-radius: 20px;
        padding: 25px;
        text-align: center;
    }

    @media print {
        .no-print { display: none; }
        .report-card { box-shadow: none; border: 1px solid #000; }
    }
</style>

<div class="page-content">

    <div class="row align-items-center mb-5 no-print">
        <div class="col">
            <h2 class="fw-bold text-dark mb-1">Intelligence Audit</h2>
            <p class="text-muted mb-0">Detailed verification of attendance lifecycle</p>
        </div>
        <div class="col-auto d-flex gap-2">
            <button onclick="window.print()" class="btn btn-white rounded-pill px-4 shadow-sm border">
                <i class="bx bx-printer me-1"></i> Print Report
            </button>
            <a href="{{ route('attendance.edit', $attendance->id) }}" class="btn btn-dark rounded-pill px-4 shadow-sm">
                <i class="bx bx-edit-alt me-1"></i> Correct Log
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card report-card">
                <div class="card-body p-5">
                    <div class="row align-items-center mb-5">
                        <div class="col-md-7">
                            <div class="d-flex align-items-center">
                                <div class="staff-avatar-mini me-4" style="width: 70px; height: 70px; font-size: 1.5rem;">
                                    {{ substr($attendance->staff->first_name, 0, 1) }}{{ substr($attendance->staff->last_name, 0, 1) }}
                                </div>
                                <div>
                                    <h3 class="fw-bold mb-0">{{ $attendance->staff->first_name }} {{ $attendance->staff->last_name }}</h3>
                                    <p class="text-primary fw-semibold mb-0">{{ $attendance->staff->designation ?? 'Department Personnel' }}</p>
                                    <span class="badge bg-light-primary text-primary mt-1">ID: {{ $attendance->staff->staff_code }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-5 text-md-end mt-4 mt-md-0">
                            <div class="data-label">Audit Date</div>
                            <h4 class="fw-bold text-dark">{{ \Carbon\Carbon::parse($attendance->date)->format('F d, Y') }}</h4>
                            <div class="badge rounded-pill bg-{{ $attendance->status == 'present' ? 'success' : 'warning' }} px-3 py-2">
                                <i class='bx bxs-circle me-1 small'></i> {{ strtoupper($attendance->status) }}
                            </div>
                        </div>
                    </div>

                    <div class="row g-5">
                        <div class="col-md-6">
                            <h6 class="fw-bold mb-4 text-dark"><i class='bx bx-git-commit me-2 text-primary'></i>Time Activity</h6>

                            <div class="timeline-track">
                                <div class="timeline-item">
                                    <div class="timeline-dot" style="border-color: #10b981;"></div>
                                    <div class="data-label">Clock In (Shift Start)</div>
                                    <h4 class="fw-bold mt-1">{{ $attendance->clock_in_time ? \Carbon\Carbon::parse($attendance->clock_in_time)->format('h:i A') : 'DID NOT CLOCK IN' }}</h4>
                                    <p class="text-muted small"><i class='bx bx-map-pin'></i> IP: {{ $attendance->clock_in_ip ?? 'N/A (Manual Entry)' }}</p>
                                </div>

                                <div class="timeline-item mb-0">
                                    <div class="timeline-dot" style="border-color: #ef4444;"></div>
                                    <div class="data-label">Clock Out (Shift End)</div>
                                    <h4 class="fw-bold mt-1">{{ $attendance->clock_out_time ? \Carbon\Carbon::parse($attendance->clock_out_time)->format('h:i A') : 'PENDING CLOCK OUT' }}</h4>
                                    <p class="text-muted small"><i class='bx bx-map-pin'></i> IP: {{ $attendance->clock_out_ip ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <h6 class="fw-bold mb-4 text-dark"><i class='bx bx-analyse me-2 text-primary'></i>Log Analytics</h6>

                            <div class="shift-duration-box mb-4">
                                <div class="data-label mb-2">Total Effective Hours</div>
                                @php
                                    $hours = '00:00';
                                    if($attendance->clock_in_time && $attendance->clock_out_time) {
                                        $in = \Carbon\Carbon::parse($attendance->clock_in_time);
                                        $out = \Carbon\Carbon::parse($attendance->clock_out_time);
                                        $hours = $out->diff($in)->format('%Hh %Im');
                                    }
                                @endphp
                                <h2 class="fw-bold text-primary mb-0">{{ $hours }}</h2>
                            </div>

                            <div class="p-3 border rounded-4 bg-light">
                                <div class="data-label mb-2">Administrative Remarks</div>
                                <p class="small text-dark mb-0 italic">
                                    {{ $attendance->notes ?? 'No internal remarks provided for this record.' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-top">
                        <div class="row text-center text-md-start">
                            <div class="col-md-4">
                                <div class="data-label">Captured By</div>
                                <p class="fw-bold small">{{ $attendance->creator->name ?? 'System Scanner' }}</p>
                            </div>
                            <div class="col-md-4">
                                <div class="data-label">System Integrity</div>
                                <p class="text-success fw-bold small"><i class='bx bx-shield-quarter'></i> Verified Record</p>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <div class="data-label">Last Modified</div>
                                <p class="fw-bold small">{{ $attendance->updated_at->format('M d, Y - H:i') }}</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection
