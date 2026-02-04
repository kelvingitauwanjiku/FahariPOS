@extends('layouts.app')

@section('title', 'Performance Analysis Dashboard')

@section('content')
<style>
    :root {
        --deep-slate: #1e293b;
        --intel-blue: #38bdf8;
    }

    .page-content { background: #f8fafc; min-height: 100vh; padding-bottom: 60px; }

    /* Analysis Header */
    .analysis-header {
        background: var(--deep-slate);
        border-radius: 30px;
        padding: 40px;
        color: white;
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
    }

    .score-circle {
        width: 120px;
        height: 120px;
        border: 8px solid rgba(56, 189, 248, 0.2);
        border-top-color: var(--intel-blue);
        border-radius: 50%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: rgba(255,255,255,0.05);
    }

    /* Competency Grid */
    .metric-card {
        background: white;
        border-radius: 20px;
        padding: 25px;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }
    .metric-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }

    .trend-up { color: #10b981; font-size: 0.8rem; font-weight: 700; }
    .trend-down { color: #ef4444; font-size: 0.8rem; font-weight: 700; }

    /* Narrative Box */
    .narrative-box {
        border-radius: 24px;
        background: white;
        padding: 35px;
        border: 1px solid #e2e8f0;
        height: 100%;
    }

    @media print {
        .no-print { display: none !important; }
        .page-content { background: white !important; padding: 0; }
        .analysis-header { background: #1e293b !important; color: white !important; -webkit-print-color-adjust: exact; }
    }
</style>

<div class="page-content">
    <div class="row align-items-center mb-4 no-print">
        <div class="col">
            <h2 class="fw-bold text-dark mb-1">Performance Intelligence</h2>
            <p class="text-muted mb-0 small text-uppercase">Analysis Report: #{{ $appraisal->id }}</p>
        </div>
        <div class="col-auto">
            <button onclick="window.print()" class="btn btn-light rounded-pill px-4 border shadow-sm">
                <i class='bx bx-printer me-1'></i> Print Report
            </button>
            <a href="{{ route('appraisal.edit', $appraisal->id) }}" class="btn btn-primary rounded-pill px-4 shadow-sm ms-2">
                <i class='bx bx-edit-alt me-1'></i> Modify Analysis
            </a>
        </div>
    </div>

    <div class="analysis-header shadow-lg">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="d-flex align-items-center">
                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-4" style="width: 80px; height: 80px; font-size: 32px; font-weight: 800;">
                        {{ substr($appraisal->staff->first_name, 0, 1) }}
                    </div>
                    <div>
                        <h1 class="fw-bold mb-1">{{ $appraisal->staff->first_name }} {{ $appraisal->staff->last_name }}</h1>
                        <p class="opacity-75 mb-0 fs-5">{{ $appraisal->staff->designation ?? 'Team Associate' }} • {{ $appraisal->period }}</p>
                        <div class="mt-3 badge bg-info text-dark rounded-pill px-3 py-2 fw-bold text-uppercase">
                            Status: {{ $appraisal->rating_label }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-md-end mt-4 mt-md-0">
                <div class="d-inline-flex flex-column align-items-center">
                    <div class="score-circle">
                        <span class="h2 fw-bold mb-0 text-white">{{ number_format($appraisal->final_score, 1) }}</span>
                        <span class="extra-small opacity-50 fw-bold">RATING</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <h5 class="fw-bold mb-4 px-2">Competency Mapping</h5>
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4" style="background: #1e293b;">
                <canvas id="radarShowChart" style="max-height: 300px;"></canvas>
            </div>

            <div class="row g-3">
                @foreach(['technical_skill' => 'Technical', 'communication' => 'Communication', 'teamwork' => 'Teamwork', 'reliability' => 'Reliability'] as $key => $label)
                <div class="col-6">
                    <div class="metric-card shadow-sm text-center">
                        <div class="small text-muted fw-bold text-uppercase mb-2">{{ $label }}</div>
                        <div class="h4 fw-bold mb-1 text-primary">{{ $appraisal->$key }}<small class="text-muted fs-6">/10</small></div>
                        @if(isset($previousReview))
                            @php $diff = $appraisal->$key - $previousReview->$key; @endphp
                            <div class="{{ $diff >= 0 ? 'trend-up' : 'trend-down' }}">
                                <i class='bx bx-trending-{{ $diff >= 0 ? 'up' : 'down' }}'></i>
                                {{ $diff > 0 ? '+' : '' }}{{ $diff }}
                            </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="col-lg-8">
            <h5 class="fw-bold mb-4 px-2">Performance Narrative</h5>
            <div class="row g-4">
                <div class="col-12">
                    <div class="narrative-box shadow-sm">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-success bg-opacity-10 text-success p-2 rounded-3 me-3">
                                <i class='bx bx-trophy fs-4'></i>
                            </div>
                            <h6 class="fw-bold mb-0 text-uppercase letter-spacing-1">Key Achievements</h6>
                        </div>
                        <p class="text-secondary lh-lg mb-0" style="font-size: 1.05rem;">
                            {{ $appraisal->achievements ?? 'No specific achievements recorded for this period.' }}
                        </p>
                    </div>
                </div>
                <div class="col-12">
                    <div class="narrative-box shadow-sm" style="border-left: 5px solid #ef4444;">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-danger bg-opacity-10 text-danger p-2 rounded-3 me-3">
                                <i class='bx bx-target-lock fs-4'></i>
                            </div>
                            <h6 class="fw-bold mb-0 text-uppercase letter-spacing-1">Growth & Improvement Areas</h6>
                        </div>
                        <p class="text-secondary lh-lg mb-0" style="font-size: 1.05rem;">
                            {{ $appraisal->areas_for_improvement ?? 'No critical growth areas identified.' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-5 p-4 bg-white rounded-4 border shadow-sm">
                <div class="row text-center">
                    <div class="col-md-4 border-end">
                        <div class="extra-small text-muted text-uppercase fw-bold">Reviewer</div>
                        <div class="fw-bold text-dark">{{ $appraisal->reviewer->name }}</div>
                    </div>
                    <div class="col-md-4 border-end">
                        <div class="extra-small text-muted text-uppercase fw-bold">Review Date</div>
                        <div class="fw-bold text-dark">{{ \Carbon\Carbon::parse($appraisal->review_date)->format('d M, Y') }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="extra-small text-muted text-uppercase fw-bold">Ledger Checksum</div>
                        <div class="fw-bold text-primary">{{ strtoupper(substr(md5($appraisal->id), 0, 8)) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('radarShowChart').getContext('2d');
        new Chart(ctx, {
            type: 'radar',
            data: {
                labels: ['Technical', 'Communication', 'Teamwork', 'Reliability'],
                datasets: [
                    {
                        label: 'Current Period',
                        data: [{{ $appraisal->technical_skill }}, {{ $appraisal->communication }}, {{ $appraisal->teamwork }}, {{ $appraisal->reliability }}],
                        fill: true,
                        backgroundColor: 'rgba(56, 189, 248, 0.2)',
                        borderColor: '#38bdf8',
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#38bdf8',
                        borderWidth: 3
                    }
                    @if(isset($previousReview))
                    ,{
                        label: 'Previous Period',
                        data: [{{ $previousReview->technical_skill }}, {{ $previousReview->communication }}, {{ $previousReview->teamwork }}, {{ $previousReview->reliability }}],
                        fill: true,
                        backgroundColor: 'rgba(255, 255, 255, 0.05)',
                        borderColor: 'rgba(255, 255, 255, 0.2)',
                        borderDash: [5, 5],
                        pointRadius: 0
                    }
                    @endif
                ]
            },
            options: {
                scales: {
                    r: {
                        beginAtZero: true, min: 0, max: 10,
                        ticks: { display: false },
                        grid: { color: 'rgba(255,255,255,0.1)' },
                        angleLines: { color: 'rgba(255,255,255,0.1)' },
                        pointLabels: { color: '#fff', font: { weight: 'bold' } }
                    }
                },
                plugins: { legend: { display: false } }
            }
        });
    });
</script>
@endsection
