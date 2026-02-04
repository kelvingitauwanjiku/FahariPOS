@extends('layouts.app')

@section('title', 'Intelligence Profile: ' . $staff->first_name)

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    :root {
        --staff-primary: #6366f1;
        --staff-soft-bg: #f8fafc;
    }

    .kpi-card {
        border: none;
        border-radius: 20px;
        transition: transform 0.3s ease;
        background: #fff;
    }
    .kpi-card:hover { transform: translateY(-5px); }

    .section-card {
        border: none;
        border-radius: 24px;
        background: #fff;
        box-shadow: 0 10px 40px rgba(0,0,0,0.03);
    }

    .profile-header-card {
        background: linear-gradient(135deg, #ffffff 0%, #f1f5f9 100%);
        border-radius: 24px;
        border: 1px solid #e2e8f0;
    }

    .detail-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #94a3b8;
        font-weight: 800;
        margin-bottom: 2px;
    }

    .detail-value {
        font-size: 0.95rem;
        color: #1e293b;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .info-header {
        border-bottom: 2px solid #f1f5f9;
        padding-bottom: 10px;
        margin-bottom: 20px;
        color: var(--staff-primary);
        font-weight: 800;
        display: flex;
        align-items: center;
    }

    .info-header i { margin-right: 10px; font-size: 1.2rem; }

    .nav-pills .nav-link {
        border-radius: 12px;
        padding: 12px 20px;
        font-weight: 700;
        color: #64748b;
    }

    .nav-pills .nav-link.active {
        background-color: var(--staff-primary);
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
    }
</style>

<div class="page-content py-4">

    <div class="mb-4 d-flex justify-content-between align-items-center">
        <a href="{{ route('staffs.index') }}" class="btn btn-light rounded-pill px-4 shadow-sm text-secondary fw-bold">
            <i class="bx bx-arrow-back me-1"></i> Back
        </a>
        <div class="d-flex gap-2">
            <a href="{{ route('staffs.edit', $staff->id) }}" class="btn btn-light-warning rounded-pill px-3">
                <i class="bx bx-edit"></i> Edit Profile
            </a>
            <button class="btn btn-outline-primary rounded-pill px-3" onclick="printBusinessCard()">
                <i class="bx bx-id-card"></i> Card
            </button>
            <button class="btn btn-primary rounded-pill px-3 shadow-sm" onclick="printIDCard()">
                <i class="bx bx-printer"></i> ID Print
            </button>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card kpi-card border-start border-primary border-4 shadow-sm">
                <div class="card-body">
                    <p class="detail-label mb-1">Performance Score</p>
                    <h4 class="fw-bold text-dark">{{ $latestAppraisal->final_score ?? 'N/A' }} / 100</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card kpi-card border-start border-success border-4 shadow-sm">
                <div class="card-body">
                    <p class="detail-label mb-1">Monthly Attendance</p>
                    <h4 class="fw-bold text-success">{{ $attendanceRate ?? 0 }} / {{ $workingDays ?? 22 }} Days</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card kpi-card border-start border-info border-4 shadow-sm">
                <div class="card-body">
                    <p class="detail-label mb-1">Tenure</p>
                    <h4 class="fw-bold text-dark">{{ $staff->hire_date ? \Carbon\Carbon::parse($staff->hire_date)->diffInMonths(now()) : 0 }} Months</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card kpi-card border-start border-{{ $staff->status == 'active' ? 'success' : 'danger' }} border-4 shadow-sm">
                <div class="card-body">
                    <p class="detail-label mb-1">System Login</p>
                    <h4 class="fw-bold">{{ $staff->user ? 'Enabled' : 'Disabled' }}</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="card profile-header-card mb-4 shadow-sm">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-auto">
                    <div class="rounded-4 bg-primary d-flex align-items-center justify-content-center text-white shadow" style="width:120px; height:120px; font-size: 2.5rem; font-weight: 800;">
                        {{ substr($staff->first_name, 0, 1) }}{{ substr($staff->last_name, 0, 1) }}
                    </div>
                </div>
                <div class="col ms-3">
                    <h2 class="fw-bold text-dark mb-1">{{ $staff->first_name }} {{ $staff->last_name }}</h2>
                    <p class="text-primary fw-bold mb-2">{{ $staff->role?->name ?? 'Staff' }} | {{ $staff->staff_code }}</p>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge bg-white text-primary border border-primary px-3 rounded-pill">{{ $staff->department?->name }}</span>
                        <span class="badge bg-white text-secondary border border-secondary px-3 rounded-pill">Supervisor: {{ $staff->supervisor?->first_name ?? 'None' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-3">
            <div class="card section-card p-3 mb-4">
                <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist">
                    <button class="nav-link active mb-2 text-start" data-bs-toggle="pill" data-bs-target="#tab-dossier" type="button">
                        <i class="bx bx-user-circle me-2"></i> Personal Dossier
                    </button>
                    <button class="nav-link mb-2 text-start" data-bs-toggle="pill" data-bs-target="#tab-intelligence" type="button">
                        <i class="bx bx-brain me-2"></i> Competency Map
                    </button>
                    <button class="nav-link mb-2 text-start" data-bs-toggle="pill" data-bs-target="#tab-payroll" type="button">
                        <i class="bx bx-wallet me-2"></i> Payroll & Finance
                    </button>
                </div>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="tab-content">

                <div class="tab-pane fade show active" id="tab-dossier">
                    <div class="card section-card p-4">
                        <h6 class="info-header"><i class="bx bx-id-card"></i> Identity & Contact</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="detail-label">Email Address</p>
                                <p class="detail-value">{{ $staff->email }}</p>
                                <p class="detail-label">Phone Number</p>
                                <p class="detail-value">{{ $staff->phone ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-6">
                                <p class="detail-label">National ID</p>
                                <p class="detail-value">{{ $staff->national_id ?? 'Not Provided' }}</p>
                                <p class="detail-label">Residential Address</p>
                                <p class="detail-value">{{ $staff->address ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <hr class="my-4">
                        <h6 class="info-header"><i class="bx bx-shield-quarter"></i> Emergency Contact</h6>
                        <div class="alert alert-light border-0 rounded-4 d-flex align-items-center">
                            <i class="bx bxs-error-circle fs-3 text-danger me-3"></i>
                            <div>
                                <p class="mb-0 fw-bold">{{ $staff->emergency_contact_name }} ({{ $staff->emergency_contact_relationship }})</p>
                                <p class="mb-0 text-danger fw-bold">{{ $staff->emergency_contact_phone }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="tab-intelligence">
                    <div class="card section-card p-4">
                        <h6 class="info-header"><i class="bx bx-bar-chart-alt-2"></i> Competency Analysis</h6>
                        <div class="row align-items-center">
                            <div class="col-md-7">
                                <canvas id="staffRadarChart" style="max-height: 350px;"></canvas>
                            </div>
                            <div class="col-md-5">
                                <div class="p-3 bg-light rounded-4">
                                    <h6 class="fw-bold mb-3">Latest Review Notes</h6>
                                    <p class="small text-muted italic">
                                        "{{ $latestAppraisal->notes ?? 'No appraisal data recorded for current period.' }}"
                                    </p>
                                    @if($latestAppraisal)
                                        <div class="mt-3">
                                            <div class="small d-flex justify-content-between mb-1">
                                                <span>Overall Progress</span>
                                                <span>{{ $latestAppraisal->final_score }}%</span>
                                            </div>
                                            <div class="progress" style="height: 6px;">
                                                <div class="progress-bar" style="width: {{ $latestAppraisal->final_score }}%"></div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="tab-payroll">
                    <div class="card section-card p-4 text-center py-5">
                        <i class="bx bx-lock-alt fs-1 text-muted mb-3"></i>
                        <h5 class="fw-bold">Financial History Locked</h5>
                        <p class="text-muted">You can view pay-slips and salary increments in the Payroll Module.</p>
                        <a href="{{ route('payroll.index', ['staff_id' => $staff->id]) }}" class="btn btn-outline-primary rounded-pill px-4">Go to Payroll</a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // 1. Radar Chart for Competency
    const ctx = document.getElementById('staffRadarChart').getContext('2d');
    new Chart(ctx, {
        type: 'radar',
        data: {
            labels: ['Technical', 'Communication', 'Punctuality', 'Leadership', 'Teamwork', 'Reliability'],
            datasets: [{
                label: 'Current Competency Map',
                data: [
                    {{ $latestAppraisal->technical_skills ?? 60 }},
                    {{ $latestAppraisal->communication ?? 60 }},
                    {{ $latestAppraisal->punctuality ?? 60 }},
                    {{ $latestAppraisal->leadership ?? 60 }},
                    {{ $latestAppraisal->teamwork ?? 60 }},
                    {{ $latestAppraisal->reliability ?? 60 }}
                ],
                fill: true,
                backgroundColor: 'rgba(99, 102, 241, 0.2)',
                borderColor: 'rgb(99, 102, 241)',
                pointBackgroundColor: 'rgb(99, 102, 241)',
                pointBorderColor: '#fff',
                pointHoverBackgroundColor: '#fff',
                pointHoverBorderColor: 'rgb(99, 102, 241)'
            }]
        },
        options: {
            elements: { line: { borderWidth: 3 } },
            scales: { r: { angleLines: { display: false }, suggestMin: 0, suggestMax: 100 } }
        }
    });

    function printBusinessCard() { window.open("{{ route('staffs.print.card', $staff->id) }}", '_blank'); }
    function printIDCard() { window.open("{{ route('staffs.print.id', $staff->id) }}", '_blank'); }
</script>
@endsection
