@extends('layouts.app')

@section('title', 'Refine Performance Intelligence')

@section('content')

<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.95);
        --edit-accent: #f59e0b; /* Amber for editing/adjusting */
    }

    .page-content { background: #f4f7fa; min-height: 100vh; padding-bottom: 50px; }

    .intelligence-card {
        border: none;
        border-radius: 24px;
        background: var(--glass-bg);
        box-shadow: 0 20px 40px rgba(0,0,0,0.03);
    }

    .score-value {
        width: 40px; height: 40px;
        background: #fff7ed; color: #ea580c;
        display: flex; align-items: center; justify-content: center;
        border-radius: 10px; font-weight: 800;
    }

    .analysis-sidebar {
        background: #1e293b; border-radius: 24px;
        color: white; padding: 30px; position: sticky; top: 20px;
    }

    .final-score-display {
        font-size: 3.5rem; font-weight: 800; color: #fbbf24; line-height: 1;
    }
</style>

<div class="page-content">
    <div class="row align-items-center mb-4">
        <div class="col">
            <h2 class="fw-bold text-dark mb-1">Adjust Appraisal</h2>
            <p class="text-muted mb-0 small text-uppercase">Modifying Ledger Entry: #APR-{{ $appraisal->id }}</p>
        </div>
        <div class="col-auto">
            <a href="{{ route('appraisal.index') }}" class="btn btn-light rounded-pill px-4 border shadow-sm">
                Cancel
            </a>
        </div>
    </div>

    <form action="{{ route('appraisal.update', $appraisal->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card intelligence-card p-4 p-md-5">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-circle me-3">
                            <i class='bx bx-edit-alt fs-3'></i>
                        </div>
                        <div>
                            <h5 class="fw-bold text-dark mb-0">{{ $appraisal->staff->first_name }} {{ $appraisal->staff->last_name }}</h5>
                            <span class="badge bg-light text-dark border">{{ $appraisal->staff->staff_code }}</span>
                        </div>
                    </div>

                    <div class="row g-4 mb-5">
                        <div class="col-md-12">
                            <label class="form-label fw-bold small text-uppercase">Review Period</label>
                            <input type="text" name="period" class="form-control" value="{{ $appraisal->period }}" required>
                        </div>
                    </div>

                    <h5 class="fw-bold text-dark mb-4">Competency Calibration</h5>

                    @php
                        $metrics = [
                            'technical_skill' => ['label' => 'Technical Proficiency', 'val' => $appraisal->technical_skill],
                            'communication'   => ['label' => 'Communication Clarity', 'val' => $appraisal->communication],
                            'teamwork'        => ['label' => 'Team Collaboration', 'val' => $appraisal->teamwork],
                            'reliability'     => ['label' => 'Reliability & Ownership', 'val' => $appraisal->reliability]
                        ];
                    @endphp

                    @foreach($metrics as $name => $data)
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="fw-bold text-secondary">{{ $data['label'] }}</label>
                            <div class="score-value" id="val_{{ $name }}">{{ $data['val'] }}</div>
                        </div>
                        <input type="range" name="{{ $name }}" class="form-range metric-slider"
                               min="1" max="10" step="1" value="{{ $data['val'] }}"
                               data-target="val_{{ $name }}">
                    </div>
                    @endforeach

                    <div class="row mt-4">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-uppercase text-success">Achievements</label>
                            <textarea name="achievements" class="form-control" rows="4">{{ $appraisal->achievements }}</textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-uppercase text-danger">Growth Areas</label>
                            <textarea name="areas_for_improvement" class="form-control" rows="4">{{ $appraisal->areas_for_improvement }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="analysis-sidebar shadow-lg">
                    <div class="text-center mb-4">
                        <div class="small text-white-50 text-uppercase fw-bold mb-3">Performance Footprint</div>
                        <div style="height: 300px;">
                            <canvas id="radarChart"></canvas>
                        </div>
                    </div>

                    <div class="p-4 rounded-4 mb-4" style="background: rgba(255,255,255,0.05); border-left: 4px solid #fbbf24;">
                        <div class="small text-white-50 text-uppercase fw-bold mb-1">Recalculated Score</div>
                        <div class="d-flex align-items-baseline">
                            <div class="final-score-display" id="avg_display">{{ number_format($appraisal->final_score, 1) }}</div>
                            <div class="ms-2 text-white-50">/ 10.0</div>
                        </div>
                        <div class="mt-2 badge bg-warning text-dark fw-bold" id="rating_label_display">{{ strtoupper($appraisal->rating_label) }}</div>
                    </div>

                    <button type="submit" class="btn btn-warning w-100 btn-lg rounded-pill fw-bold py-3 shadow border-0">
                        Update Intelligence Record
                    </button>

                    <p class="text-center text-white-50 extra-small mt-3">
                        <i class='bx bx-info-circle'></i> Last updated: {{ $appraisal->updated_at->format('d M, Y H:i') }}
                    </p>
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

        const chart = new Chart(ctx, {
            type: 'radar',
            data: {
                labels: ['Technical', 'Communication', 'Teamwork', 'Reliability'],
                datasets: [{
                    data: [{{ $appraisal->technical_skill }}, {{ $appraisal->communication }}, {{ $appraisal->teamwork }}, {{ $appraisal->reliability }}],
                    fill: true,
                    backgroundColor: 'rgba(251, 191, 36, 0.2)',
                    borderColor: '#fbbf24',
                    pointBackgroundColor: '#fff',
                }]
            },
            options: {
                scales: {
                    r: {
                        beginAtZero: true, min: 0, max: 10,
                        ticks: { display: false },
                        grid: { color: 'rgba(255,255,255,0.1)' },
                        pointLabels: { color: '#fff' }
                    }
                },
                plugins: { legend: { display: false } }
            }
        });

        function updateAnalysis() {
            let total = 0;
            let values = [];
            sliders.forEach(slider => {
                const val = parseInt(slider.value);
                total += val;
                values.push(val);
                document.getElementById(slider.dataset.target).innerText = val;
            });

            const avg = (total / 4).toFixed(1);
            document.getElementById('avg_display').innerText = avg;

            const labelEl = document.getElementById('rating_label_display');
            if(avg >= 9) { labelEl.innerText = 'OUTSTANDING'; labelEl.className = 'badge bg-success'; }
            else if(avg >= 7.5) { labelEl.innerText = 'EXCEEDS EXPECTATIONS'; labelEl.className = 'badge bg-info text-dark'; }
            else if(avg >= 5) { labelEl.innerText = 'MEETS EXPECTATIONS'; labelEl.className = 'badge bg-primary'; }
            else { labelEl.innerText = 'NEEDS IMPROVEMENT'; labelEl.className = 'badge bg-danger'; }

            chart.data.datasets[0].data = values;
            chart.update();
        }

        sliders.forEach(slider => slider.addEventListener('input', updateAnalysis));
    });
</script>
@endsection
