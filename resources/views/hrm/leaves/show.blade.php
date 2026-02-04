@extends('layouts.app')

@section('title', 'Leave Authorization View')

@section('content')

<style>
    :root {
        --primary-accent: #6366f1;
    }

    .page-content { background: #f4f7fa; min-height: 100vh; padding-bottom: 50px; }

    /* Authorization Certificate Styling */
    .auth-card {
        border: none;
        border-radius: 30px;
        background: white;
        box-shadow: 0 25px 50px -12px rgba(0,0,0,0.05);
        overflow: hidden;
        position: relative;
    }

    .auth-header {
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        padding: 40px;
        color: white;
    }

    .status-ribbon {
        position: absolute;
        top: 40px;
        right: -40px;
        transform: rotate(45deg);
        width: 150px;
        text-align: center;
        padding: 8px;
        font-weight: 800;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .ribbon-approved { background: #10b981; color: white; }
    .ribbon-pending { background: #f59e0b; color: white; }
    .ribbon-rejected { background: #ef4444; color: white; }

    /* Meta Details */
    .meta-label { font-size: 0.7rem; text-transform: uppercase; font-weight: 700; color: #94a3b8; margin-bottom: 5px; }
    .meta-value { font-size: 1rem; font-weight: 600; color: #1e293b; }

    /* Audit Timeline */
    .audit-timeline { border-left: 2px dashed #e2e8f0; padding-left: 25px; margin-left: 10px; }
    .timeline-item { position: relative; margin-bottom: 25px; }
    .timeline-item::before {
        content: ''; position: absolute; left: -32px; top: 5px; width: 12px; height: 12px;
        border-radius: 50%; background: var(--primary-accent); border: 2px solid white;
    }

    /* Signature Section (Hidden on Screen) */
    .signature-area { display: none; margin-top: 50px; border-top: 1px solid #e2e8f0; padding-top: 30px; }
    .sig-box { border-bottom: 1px solid #1e293b; width: 200px; height: 60px; margin-bottom: 10px; }

    /* =========================================
       CLEAN PDF / PRINT LOGIC
    ========================================= */
    @media print {
        nav, .sidebar, .btn, .footer, .no-print { display: none !important; }
        body, .page-content { background: white !important; margin: 0; padding: 20px; }
        .auth-card { box-shadow: none !important; border: 1px solid #eee !important; border-radius: 0; }
        .signature-area { display: flex !important; justify-content: space-between; }
        .col-lg-8 { width: 100% !important; }
        .auth-header { -webkit-print-color-adjust: exact; background: #1e293b !important; }
    }
</style>

<div class="page-content">
    <div class="row align-items-center mb-4 no-print">
        <div class="col">
            <h2 class="fw-bold text-dark mb-1">Leave Authorization</h2>
            <p class="text-muted mb-0 small">Reference ID: #LVE-{{ str_pad($leave->id, 5, '0', STR_PAD_LEFT) }}</p>
        </div>
        <div class="col-auto">
            <div class="d-flex gap-2">
                <button onclick="window.print()" class="btn btn-light rounded-pill px-4 border shadow-sm">
                    <i class='bx bx-printer me-1'></i> Download PDF
                </button>
                <a href="{{ route('leave.edit', $leave->id) }}" class="btn btn-primary rounded-pill px-4 shadow-sm">
                    <i class='bx bx-edit-alt me-1'></i> Adjust
                </a>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="auth-card">
                <div class="status-ribbon ribbon-{{ $leave->status }}">{{ $leave->status }}</div>

                <div class="auth-header">
                    <div class="d-flex align-items-center">
                        <div class="bg-white rounded-circle d-flex align-items-center justify-content-center me-4" style="width: 70px; height: 70px;">
                            <i class='bx bxs-user-check text-primary' style="font-size: 35px;"></i>
                        </div>
                        <div>
                            <h3 class="mb-1 fw-bold">{{ $leave->staff->first_name }} {{ $leave->staff->last_name }}</h3>
                            <p class="mb-0 opacity-75">{{ $leave->staff->designation ?? 'Company Associate' }} • {{ $leave->staff->staff_code }}</p>
                        </div>
                    </div>
                </div>

                <div class="card-body p-5">
                    <div class="row g-5">
                        <div class="col-6">
                            <div class="meta-label">Category</div>
                            <div class="meta-value">{{ ucfirst($leave->type) }}</div>
                        </div>
                        <div class="col-6">
                            <div class="meta-label">Duration</div>
                            <div class="meta-value">{{ $leave->total_days }} Days</div>
                        </div>
                        <div class="col-6">
                            <div class="meta-label">Start Date</div>
                            <div class="meta-value">{{ \Carbon\Carbon::parse($leave->start_date)->format('d M, Y') }}</div>
                        </div>
                        <div class="col-6">
                            <div class="meta-label">End Date</div>
                            <div class="meta-value">{{ \Carbon\Carbon::parse($leave->end_date)->format('d M, Y') }}</div>
                        </div>
                        <div class="col-12">
                            <div class="meta-label">Reason</div>
                            <p class="p-3 bg-light rounded-3">"{{ $leave->reason ?? 'N/A' }}"</p>
                        </div>
                    </div>

                    <div class="signature-area">
                        <div>
                            <div class="sig-box"></div>
                            <div class="small fw-bold text-uppercase">Employee Signature</div>
                        </div>
                        <div class="text-end">
                            <div class="sig-box ms-auto">
                                @if($leave->status == 'approved')
                                    <div class="text-center pt-3 text-primary fw-bold" style="font-family: 'Courier New', Courier, monospace; opacity: 0.6;">
                                        DIGITALLY SIGNED<br>
                                        ID: {{ strtoupper(substr(md5($leave->id), 0, 8)) }}
                                    </div>
                                @endif
                            </div>
                            <div class="small fw-bold text-uppercase">HR Authorization</div>
                            <div class="extra-small text-muted">{{ $leave->approvedByUser?->name }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 no-print">
            <h5 class="fw-bold mb-4">Audit Intelligence</h5>
            <div class="audit-timeline">
                <div class="timeline-item">
                    <div class="fw-bold small">Submitted: {{ $leave->created_at->format('d M Y') }}</div>
                </div>
                @if($leave->status !== 'pending')
                <div class="timeline-item">
                    <div class="fw-bold small">Status: {{ ucfirst($leave->status) }}</div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
