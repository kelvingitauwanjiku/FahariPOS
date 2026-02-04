@extends('layouts.app')

@section('title', 'Staff Intelligence & Performance')

@section('content')

@php
    $currency = $setting->currency ?? 'USD';
    $safePercent = fn($a,$b) => $b > 0 ? ($a / $b) * 100 : 0;
@endphp

<style>
:root {
    --glass-bg: rgba(255, 255, 255, 0.9);
    --primary-gradient: linear-gradient(135deg, #6366f1, #4338ca);
    --realtime-pulse: #10b981;
}

.page-content { background: #f8fafc; min-height: 100vh; }

/* Dashboard Pulse Animation */
.pulse-indicator {
    width: 8px;
    height: 8px;
    background: var(--realtime-pulse);
    border-radius: 50%;
    display: inline-block;
    margin-right: 8px;
    box-shadow: 0 0 0 rgba(16, 185, 129, 0.4);
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
    70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(16, 185, 129, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
}

.kpi-card {
    background: #fff; border: none; border-radius: 20px;
    transition: .3s; overflow: hidden; border: 1px solid rgba(0,0,0,0.02);
}
.kpi-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,.08); }

.kpi-icon {
    width: 60px; height: 60px; border-radius: 16px;
    display: flex; align-items: center; justify-content: center;
    font-size: 28px;
}

.glass-card {
    background: var(--glass-bg);
    border-radius: 24px; border: none;
    box-shadow: 0 4px 20px rgba(0,0,0,0.03);
    backdrop-filter: blur(10px);
}

.staff-avatar {
    width: 45px; height: 45px; border-radius: 12px;
    background: var(--primary-gradient);
    color: #fff; font-weight: 800;
    display: flex; align-items: center; justify-content: center;
}

.performer {
    padding: 15px; border-radius: 16px;
    background: #f8fafc; border: 1px solid #f1f5f9;
    transition: .3s; margin-bottom: 12px;
}
.performer:hover { background: #fff; border-color: #6366f1; transform: scale(1.02); }

.extra-small { font-size: 10px; text-transform: uppercase; letter-spacing: .8px; font-weight: 700; }

/* KPI Color Utilities */
.bg-indigo-100 { background-color: #e0e7ff; } .text-indigo-600 { color: #4f46e5; }
.bg-emerald-100 { background-color: #d1fae5; } .text-emerald-600 { color: #059669; }
.bg-orange-100 { background-color: #ffedd5; } .text-orange-600 { color: #ea580c; }
.bg-danger-100 { background-color: #fee2e2; } .text-danger-600 { color: #dc2626; }
</style>

<div class="page-content">

    {{-- HEADER --}}
    <div class="row align-items-center mb-5">
        <div class="col">
            <h2 class="fw-bold mb-1">Human Capital Intelligence</h2>
            <p class="text-muted mb-0 d-flex align-items-center">
                <span class="pulse-indicator"></span> Real-time Analytics for {{ $selected_month }}
            </p>
        </div>

        <div class="col-auto d-flex gap-3">
            <a href="{{ request()->fullUrlWithQuery(['download_pdf' => 1]) }}" class="btn btn-danger rounded-pill px-4 shadow-sm d-flex align-items-center">
                <i class='bx bxs-file-pdf me-2'></i> Export PDF
            </a>

            <form method="GET" action="{{ route('reports.staff') }}" class="d-flex gap-2 bg-white p-2 rounded-pill shadow-sm border">
                <select name="month" class="form-select border-0 bg-transparent py-0" style="height:35px">
                    @foreach(range(1,12) as $m)
                        <option value="{{ sprintf('%02d',$m) }}" {{ request('month',date('m')) == sprintf('%02d',$m) ? 'selected' : '' }}>
                            {{ date('F', mktime(0,0,0,$m,1)) }}
                        </option>
                    @endforeach
                </select>

                <select name="year" class="form-select border-0 bg-transparent py-0" style="height:35px">
                    @foreach(range(date('Y')-2,date('Y')) as $y)
                        <option value="{{ $y }}" {{ request('year',date('Y')) == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>

                <button class="btn rounded-pill px-4 text-white btn-sm" style="background:var(--primary-gradient);border:none">
                    <i class='bx bx-refresh'></i>
                </button>
            </form>
        </div>
    </div>

    {{-- KPI GRID --}}
    <div class="row g-4 mb-5">
        @foreach([
            ['Workforce',$total_staff,'bx-group','indigo',$active_staff.' Active'],
            ['Attendance',number_format($attendance_rate,1).'%','bx-calendar-check','emerald','Presence Rate'],
            ['Payroll Burden',number_format($monthly_payroll,0),'bx-wallet','orange',$currency.' Monthly'],
            ['Avg Score',number_format($avg_performance,1),'bx-star','danger','Performance Index']
        ] as [$label,$value,$icon,$color,$sub])
        <div class="col-md-3">
            <div class="kpi-card p-4 shadow-sm">
                <div class="d-flex align-items-center">
                    <div class="kpi-icon bg-{{ $color }}-100 text-{{ $color }}-600 me-3">
                        <i class='bx {{ $icon }}'></i>
                    </div>
                    <div>
                        <h6 class="text-muted fw-bold small mb-1">{{ $label }}</h6>
                        <h3 class="fw-bold mb-0">{{ $value }}</h3>
                        <small class="extra-small text-muted">{{ $sub }}</small>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- CHART + TOP PERFORMERS --}}
    <div class="row g-4 mb-5">
        <div class="col-lg-8">
            <div class="glass-card p-4 h-100">
                <div class="d-flex align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Departmental Distribution</h5>
                    <div class="ms-auto d-flex align-items-center">
                        <small class="text-muted extra-small me-2">SYNCING...</small>
                        <span class="badge bg-light-info text-primary px-3">Live Feed</span>
                    </div>
                </div>
                <div style="height:350px">
                    <canvas id="deptChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="glass-card p-4 h-100">
                <h5 class="fw-bold mb-4">Elite Performers ({{ request('year',date('Y')) }})</h5>
                <div style="max-height: 400px; overflow-y: auto; padding-right: 5px;">
                    @forelse($top_performers as $p)
                    <div class="performer d-flex align-items-center">
                        <div class="staff-avatar me-3">
                            {{ strtoupper(substr($p->staff->first_name,0,1).substr($p->staff->last_name,0,1)) }}
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-bold small">{{ $p->staff->first_name }} {{ $p->staff->last_name }}</div>
                            <div class="extra-small text-muted">{{ optional($p->staff->department)->name ?? 'Staff' }}</div>
                        </div>
                        <div class="fw-bold text-indigo-600 fs-5">{{ number_format($p->final_score,1) }}</div>
                    </div>
                    @empty
                    <div class="text-center py-5 text-muted">
                        <i class='bx bx-medal fs-1 opacity-25'></i>
                        <p class="small mt-2">No appraisal data</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- DEPARTMENT LOAD TABLE --}}
    <div class="glass-card p-4 mb-4">
        <div class="d-flex align-items-center mb-4">
            <h5 class="fw-bold mb-0">Departmental Readiness & Workforce Load</h5>
            <span class="ms-auto badge bg-light-danger text-danger px-3 rounded-pill">
                <i class='bx bx-error-circle me-1'></i> {{ $on_leave_now }} Members on Leave
            </span>
        </div>

        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="bg-light">
                    <tr class="extra-small text-muted">
                        <th class="border-0">Department</th>
                        <th class="border-0">Headcount</th>
                        <th class="border-0">Operational Status</th>
                        <th class="border-0 text-end">Allocation Load</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($departments as $d)
                    @php $load = $safePercent($d->staffs_count,$total_staff); @endphp
                    <tr>
                        <td class="fw-bold py-3 text-dark">{{ $d->name }}</td>
                        <td>{{ $d->staffs_count }} Members</td>
                        <td>
                            <span class="badge bg-light-success text-success rounded-pill px-3">
                                <i class='bx bx-check-circle me-1'></i> Operational
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="d-flex align-items-center justify-content-end gap-3">
                                <div class="progress w-50" style="height:6px; background: #e2e8f0;">
                                    <div class="progress-bar" style="width:{{ $load }}%; background: var(--primary-gradient);"></div>
                                </div>
                                <span class="extra-small fw-bold">{{ round($load) }}%</span>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>



@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(function() {
    const el = document.getElementById('deptChart');
    if(!el) return;

    const ctx = el.getContext('2d');

    // Using the specific blue-cyan gradient from your branding
    const gradient = ctx.createLinearGradient(0, 0, 0, 350);
    gradient.addColorStop(0, '#6366f1');
    gradient.addColorStop(1, '#22d3ee');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($departments->pluck('name')),
            datasets: [{
                data: @json($departments->pluck('staffs_count')),
                backgroundColor: gradient,
                hoverBackgroundColor: '#4338ca',
                borderRadius: 12,
                barThickness: 40
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e293b',
                    padding: 12,
                    cornerRadius: 8
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f1f5f9', drawBorder: false },
                    ticks: { color: '#64748b', font: { size: 11 } }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#1e293b', font: { size: 12, weight: '600' } }
                }
            }
        }
    });
});
</script>
@endsection
