@extends('layouts.app')

@section('title', 'Performance Intelligence Ledger')

@section('content')
<style>
    :root {
        --kpi-blue: #0ea5e9;
        --kpi-green: #10b981;
        --kpi-purple: #8b5cf6;
        --kpi-amber: #f59e0b;
    }

    .page-content { background: #f8fafc; min-height: 100vh; padding-bottom: 40px; }

    /* KPI Card Styling */
    .kpi-card {
        border: none;
        border-radius: 20px;
        transition: transform 0.2s;
        background: #fff;
    }
    .kpi-card:hover { transform: translateY(-5px); }
    .kpi-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 15px;
    }

    /* Table Styling */
    .table-container {
        background: white;
        border-radius: 24px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.02);
        overflow: hidden;
    }
    .table thead th {
        background: #f1f5f9;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        font-weight: 700;
        color: #64748b;
        padding: 15px 20px;
        border: none;
    }
    .table tbody td {
        padding: 18px 20px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
    }

    /* Progress Bar */
    .score-progress {
        height: 6px;
        border-radius: 10px;
        background: #e2e8f0;
        width: 100px;
    }

    .rating-badge {
        font-size: 0.7rem;
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 50px;
        text-transform: uppercase;
    }
</style>

<div class="page-content">
    <div class="row align-items-center mb-4">
        <div class="col">
            <h2 class="fw-bold text-dark mb-1">Performance Intelligence</h2>
            <p class="text-muted mb-0 small">Workforce competency audit and growth tracking.</p>
        </div>
        <div class="col-auto">
            <a href="{{ route('appraisal.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm">
                <i class='bx bx-plus-circle me-1'></i> New Appraisal
            </a>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card kpi-card shadow-sm p-3">
                <div class="kpi-icon bg-light-primary text-primary"><i class='bx bx-line-chart'></i></div>
                <div class="small text-muted fw-bold text-uppercase">Avg Org Score</div>
                <div class="h3 fw-bold mb-0 text-dark">{{ number_format($kpis['avg_org_score'], 1) }} <small class="fs-6 text-muted">/ 10</small></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card kpi-card shadow-sm p-3">
                <div class="kpi-icon bg-light-success text-success"><i class='bx bx-award'></i></div>
                <div class="small text-muted fw-bold text-uppercase">Top Performers</div>
                <div class="h3 fw-bold mb-0 text-dark">{{ $kpis['top_performers'] }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card kpi-card shadow-sm p-3">
                <div class="kpi-icon bg-light-info text-info"><i class='bx bx-user-check'></i></div>
                <div class="small text-muted fw-bold text-uppercase">Total Reviews</div>
                <div class="h3 fw-bold mb-0 text-dark">{{ $kpis['total_reviews'] }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card kpi-card shadow-sm p-3">
                <div class="kpi-icon bg-light-danger text-danger"><i class='bx bx-trending-down'></i></div>
                <div class="small text-muted fw-bold text-uppercase">Needs Growth</div>
                <div class="h3 fw-bold mb-0 text-dark">{{ $kpis['needs_growth'] }}</div>
            </div>
        </div>
    </div>

    <div class="table-container border">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Review Period</th>
                        <th>Competency Score</th>
                        <th>Rating Status</th>
                        <th>Reviewer</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($appraisals as $appraisal)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="bg-light-primary text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: 700;">
                                    {{ substr($appraisal->staff->first_name, 0, 1) }}
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">{{ $appraisal->staff->first_name }} {{ $appraisal->staff->last_name }}</div>
                                    <div class="extra-small text-muted">{{ $appraisal->staff->staff_code }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold">{{ $appraisal->period }}</div>
                            <div class="extra-small text-muted">{{ \Carbon\Carbon::parse($appraisal->review_date)->format('d M Y') }}</div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <span class="fw-bold me-2">{{ number_format($appraisal->final_score, 1) }}</span>
                                <div class="progress score-progress">
                                    <div class="progress-bar bg-primary" style="width: {{ $appraisal->final_score * 10 }}%"></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            @php
                                $color = match($appraisal->rating_label) {
                                    'Outstanding' => 'success',
                                    'Exceeds Expectations' => 'info',
                                    'Meets Expectations' => 'primary',
                                    default => 'warning'
                                };
                            @endphp
                            <span class="rating-badge bg-{{ $color }} bg-opacity-10 text-{{ $color }}">
                                {{ $appraisal->rating_label }}
                            </span>
                        </td>
                        <td>
                            <div class="small fw-500">{{ $appraisal->reviewer->name }}</div>
                        </td>
                        <td class="text-end">
                            <div class="dropdown">
                                <button class="btn btn-light btn-sm rounded-pill border shadow-sm" data-bs-toggle="dropdown">
                                    <i class='bx bx-dots-vertical-rounded'></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4">
                                    <li><a class="dropdown-item py-2" href="{{ route('appraisal.show', $appraisal->id) }}"><i class='bx bx-show-alt me-2 text-primary'></i> View Analysis</a></li>
                                    <li><a class="dropdown-item py-2" href="{{ route('appraisal.edit', $appraisal->id) }}"><i class='bx bx-edit-alt me-2 text-warning'></i> Adjust Score</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('appraisal.destroy', $appraisal->id) }}" method="POST" onsubmit="return confirm('Purge this record from the ledger?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="dropdown-item py-2 text-danger"><i class='bx bx-trash me-2'></i> Delete Record</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="text-muted">No performance records found in the ledger.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($appraisals->hasPages())
        <div class="p-4 border-top">
            {{ $appraisals->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
