@extends('layouts.app')

@section('title', 'New Performance Intelligence Record')

@section('content')

<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.95);
        --primary-gradient: linear-gradient(135deg, #6366f1 0%, #4338ca 100%);
    }

    .page-content { background: #f4f7fa; min-height: 100vh; padding-bottom: 50px; }

    .intelligence-card {
        border: none;
        border-radius: 24px;
        background: var(--glass-bg);
        box-shadow: 0 20px 40px rgba(0,0,0,0.03);
    }

    /* Slider Styling */
    .form-range::-webkit-slider-thumb { background: #6366f1; }
    .score-value {
        width: 40px;
        height: 40px;
        background: #eef2ff;
        color: #6366f1;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-weight: 800;
        font-size: 1.1rem;
    }

    /* Visual Sidebar */
    .analysis-sidebar {
        background: #1e293b;
        border-radius: 24px;
        color: white;
        padding: 30px;
        position: sticky;
        top: 20px;
    }

    .final-score-display {
        font-size: 3.5rem;
        font-weight: 800;
        color: #38bdf8;
        line-height: 1;
    }
</style>

<div class="page-content">
    <div class="row align-items-center mb-4">
        <div class="col">
            <h2 class="fw-bold text-dark mb-1">Performance Entry</h2>
            <p class="text-muted mb-0 small">Map employee competencies to the organizational ledger.</p>
        </div>
        <div class="col-auto">
            <a href="{{ route('appraisal.index') }}" class="btn btn-light rounded-pill px-4 border shadow-sm">
                Cancel
            </a>
        </div>
    </div>

    <form action="{{ route('appraisal.store') }}" method="POST" id="appraisalForm">
        @csrf
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card intelligence-card p-4 p-md-5">
                    <h5 class="fw-bold text-dark mb-4"><i class='bx bx-user-pin me-2 text-primary'></i>General Information</h5>

                    <div class="row g-4 mb-5">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-uppercase">Employee</label>
                            <select name="staff_id" class="form-select @error('staff_id') is-invalid @enderror">
                                <option value="">Select Staff Member...</option>
                                @foreach($staffs as $staff)
                                    <option value="{{ $staff->id }}">{{ $staff->first_name }} {{ $staff->last_name }} ({{ $staff->staff_code }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-uppercase">Review Period</label>
                            <input type="text" name="period" class="form-control" placeholder="e.g. Q3 - 2025" required>
                        </div>
                    </div>

                    <h5 class="fw-bold text-dark mb-4"><i class='bx bx-bar-chart-alt-2 me-2 text-primary'></i>Competency Mapping</h5>

                    @php
                        $metrics = [
                            'technical_skill' => 'Technical Proficiency',
                            'communication'   => 'Communication Clarity',
                            'teamwork'        => 'Team Collaboration',
                            'reliability'     => 'Reliability & Ownership'
                        ];
                    @endphp

                    @foreach($metrics as $name => $label)
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="fw-bold text-secondary">{{ $label }}</label>
                            <div class="score-value" id="val_{{ $name }}">5</div>
                        </div>
                        <input type="range" name="{{ $name }}" class="form-range metric-slider"
                               min="1" max="10" step="1" value="5"
                               data-target="val_{{ $name }}" data-label="{{ $label }}">
                    </div>
                    @endforeach

                    <div class="mt-5">
                        <label class="form-label fw-bold small text-uppercase">Key Achievements</label>
                        <textarea name="achievements" class="form-control" rows="3" placeholder="What were the standout moments?"></textarea>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="analysis-sidebar shadow-lg">
                    <div class="text-center mb-4">
                        <div class="small text-white-50 text-uppercase fw-bold mb-3">Competency Visualization</div>
                        <div style="height: 300px; position: relative;">
                            <canvas id="radarChart"></canvas>
                        </div>
                    </div>

                    <div class="p-4 rounded-4 mb-4" style="background: rgba(255,255,255,0.05); border-left: 4px solid #38bdf8;">
                        <div class="small text-white-50 text-uppercase fw-bold mb-1">Intelligence Score</div>
                        <div class="d-flex align-items-baseline">
                            <div class="final-score-display" id="avg_display">5.0</div>
                            <div class="ms-2 text-white-50">/ 10.0</div>
                        </div>
                        <div class="mt-2 badge bg-info text-dark fw-bold" id="rating_label_display">MEETS EXPECTATIONS</div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold py-3 shadow">
                            Finalize & Commit Appraisal
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('radarChart').getContext('2d');
        const sliders = document.querySelectorAll('.metric-slider');

        // Initial Chart Data
        const chart = new Chart(ctx, {
            type: 'radar',
            data: {
                labels: ['Technical', 'Communication', 'Teamwork', 'Reliability'],
                datasets: [{
                    data: [5, 5, 5, 5],
                    fill: true,
                    backgroundColor: 'rgba(56, 189, 248, 0.2)',
                    borderColor: '#38bdf8',
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#38bdf8',
                }]
            },
            options: {
                scales: {
                    r: {
                        beginAtZero: true,
                        min: 0,
                        max: 10,
                        ticks: { display: false },
                        grid: { color: 'rgba(255,255,255,0.1)' },
                        angleLines: { color: 'rgba(255,255,255,0.1)' },
                        pointLabels: { color: '#fff', font: { size: 10 } }
                    }
                },
                plugins: { legend: { display: false } }
            }
        });

        // Update Logic
        function updateAnalysis() {
            let total = 0;
            let values = [];

            sliders.forEach((slider, index) => {
                const val = parseInt(slider.value);
                total += val;
                values.push(val);
                document.getElementById(slider.dataset.target).innerText = val;
            });

            const avg = (total / 4).toFixed(1);
            document.getElementById('avg_display').innerText = avg;

            // Update Label
            const labelEl = document.getElementById('rating_label_display');
            if(avg >= 9) { labelEl.innerText = 'OUTSTANDING'; labelEl.className = 'badge bg-success text-white'; }
            else if(avg >= 7.5) { labelEl.innerText = 'EXCEEDS EXPECTATIONS'; labelEl.className = 'badge bg-info text-dark'; }
            else if(avg >= 5) { labelEl.innerText = 'MEETS EXPECTATIONS'; labelEl.className = 'badge bg-primary text-white'; }
            else { labelEl.innerText = 'NEEDS IMPROVEMENT'; labelEl.className = 'badge bg-danger text-white'; }

            // Update Chart
            chart.data.datasets[0].data = values;
            chart.update();
        }

        sliders.forEach(slider => slider.addEventListener('input', updateAnalysis));
        updateAnalysis(); // Initial run
    });
</script>
@endsection
