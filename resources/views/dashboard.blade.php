@extends('layouts.app')

@section('content')
<div class="page-content">

    {{-- Fetch Currency Symbol --}}
    @php
        $currency = $setting->currency_symbol ?? '$';
    @endphp

    {{-- TOP KPIs --}}
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-5 g-3 mb-3">
        <div class="col">
            <div class="card radius-10 border-start border-3 border-info">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="mb-0 text-secondary">Monthly Net Revenue</p>
                        <h4 class="my-1 text-info">{{ $currency }}{{ number_format($financials['revenue'], 2) }}</h4>
                        <p class="mb-0 font-13">
                            <span class="{{ $financials['growth'] >= 0 ? 'text-success' : 'text-danger' }}">
                                <i class='bx {{ $financials['growth'] >= 0 ? 'bxs-up-arrow-alt' : 'bxs-down-arrow-alt' }}'></i>{{ $financials['growth'] }}%
                            </span> vs last month
                        </p>
                    </div>
                    <div class="widgets-icons-2 rounded-circle bg-gradient-scooter text-white ms-auto">
                        <i class='bx bxs-cart'></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card radius-10 border-start border-3 border-danger">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="mb-0 text-secondary">Monthly Burn Rate</p>
                        <h4 class="my-1 text-danger">{{ $currency }}{{ number_format($financials['burn_rate'], 2) }}</h4>
                        <p class="mb-0 font-13 text-secondary">Operating Expenses</p>
                    </div>
                    <div class="widgets-icons-2 rounded-circle bg-gradient-bloody text-white ms-auto">
                        <i class='bx bxs-wallet'></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card radius-10 border-start border-3 border-success">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="mb-0 text-secondary">Receivables</p>
                        <h4 class="my-1 text-success">{{ $currency }}{{ number_format($financials['receivables'], 2) }}</h4>
                        <p class="mb-0 font-13 text-secondary">Cash Flow Ratio: {{ $financials['cash_flow_ratio'] }}</p>
                    </div>
                    <div class="widgets-icons-2 rounded-circle bg-gradient-ohhappiness text-white ms-auto">
                        <i class='bx bxs-bar-chart-alt-2'></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card radius-10 border-start border-3 border-warning">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="mb-0 text-secondary">Security Status</p>
                        <h4 class="my-1 {{ $security['threat_level'] == 'High' ? 'text-danger' : 'text-warning' }}">
                            {{ $security['threat_level'] }} Risk
                        </h4>
                        <p class="mb-0 font-13 text-secondary">{{ $security['active_users'] }} Users Online</p>
                    </div>
                    <div class="widgets-icons-2 rounded-circle bg-gradient-blooker text-white ms-auto">
                        <i class='bx bxs-shield-quarter'></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card radius-10 border-start border-3 border-purple">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="mb-0 text-secondary">Total Staff</p>
                        <h4 class="my-1 text-purple">{{ $hr_summary['total_staff'] }}</h4>
                        <p class="mb-0 font-13 text-secondary">{{ $hr_summary['present_today'] }} Present Today</p>
                    </div>
                    <div class="widgets-icons-2 rounded-circle bg-gradient-purple text-white ms-auto">
                        <i class='bx bxs-group'></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- PERFORMANCE CHARTS --}}
    <div class="row g-3 mb-3">
        <div class="col-lg-8 col-12">
            <div class="card radius-10">
                <div class="card-header bg-transparent">
                    <div class="d-flex align-items-center">
                        <div><h6 class="mb-0">Performance Overview (Sales vs Purchases)</h6></div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart-container-1">
                        <canvas id="chart1"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-12">
            <div class="card radius-10">
                <div class="card-header bg-transparent">
                    <div class="d-flex align-items-center">
                        <div><h6 class="mb-0">Inventory Health</h6></div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart-container-2">
                        <canvas id="chart2"></canvas>
                    </div>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent">
                        Healthy <span class="badge bg-success rounded-pill">{{ $inventory['stock_status']['healthy'] }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent">
                        Low <span class="badge bg-warning text-dark rounded-pill">{{ $inventory['stock_status']['low'] }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent">
                        Out of Stock <span class="badge bg-danger rounded-pill">{{ $inventory['stock_status']['out'] }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    {{-- TOP PRODUCTS + AUDIT --}}
    <div class="row g-3 mb-3">
        <div class="col-lg-4 col-12">
            <div class="card radius-10">
                <div class="card-header bg-transparent">
                    <h6 class="mb-0">Top Performing Products</h6>
                </div>
                <div class="card-body">
                    @forelse($rankings['top_products'] as $item)
                        <div class="d-flex align-items-center mb-3">
                            <img src="{{ $item->product->image_url ?? asset('assets/images/default.png') }}" width="45" height="45" class="rounded me-2" alt="product">
                            <div class="flex-grow-1">
                                <h6 class="mb-0 font-14">{{ $item->product->name }}</h6>
                                <p class="mb-0 text-secondary font-13">{{ $item->qty }} Units Sold</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-secondary">No sales data found.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-8 col-12">
            <div class="card radius-10">
                <div class="card-header bg-transparent">
                    <div class="d-flex align-items-center justify-content-between">
                        <h6 class="mb-0">System Audit & Alerts</h6>
                    </div>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-hover align-middle mb-0" id="audit_table">
                        <thead class="table-light">
                            <tr>
                                <th>User</th>
                                <th>Activity</th>
                                <th>Time</th>
                                <th>Severity</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($security['recent_audits'] as $log)
                                <tr>
                                    <td>{{ $log->user->name ?? 'System' }}</td>
                                    <td>{{ $log->event }}</td>
                                    <td>{{ $log->created_at->diffForHumans() }}</td>
                                    <td>
                                        <span class="badge {{ $log->severity == 'High' ? 'bg-light-danger text-danger' : 'bg-light-info text-info' }} w-100">
                                            {{ $log->severity ?? 'Normal' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    {{-- LIVE ALERTS --}}
                    <div class="mt-4">
                        <h6 class="mb-3">Live Operational Alerts</h6>
                        <div class="list-group">
                            @foreach($operational_alerts['low_stock'] as $product)
                                <div class="list-group-item d-flex justify-content-between align-items-center border-0 bg-light mb-2 radius-10">
                                    <span><i class='bx bxs-error-circle text-danger me-2'></i>{{ $product->name }} is low on stock</span>
                                    <span class="badge bg-danger rounded-pill">{{ $product->stock }} left</span>
                                </div>
                            @endforeach
                            @if($operational_alerts['overdue_invoices'] > 0)
                                <div class="list-group-item d-flex justify-content-between align-items-center border-0 bg-light radius-10">
                                    <span><i class='bx bxs-alarm-exclamation text-warning me-2'></i>Overdue Invoices (>30 days)</span>
                                    <span class="badge bg-warning text-dark rounded-pill">{{ $operational_alerts['overdue_invoices'] }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
$(function() {
    "use strict";

    // SALES VS PURCHASE CHART (chart1)
    var ctx1 = document.getElementById('chart1').getContext('2d');
    new Chart(ctx1, {
        type: 'line',
        data: {
            labels: {!! json_encode($performance['labels']) !!},
            datasets: [{
                label: 'Revenue',
                data: {!! json_encode($performance['sales']) !!},
                borderColor: '#17c5ea',
                backgroundColor: 'rgba(23, 197, 234, 0.1)',
                fill: true,
                tension: 0.4,
                pointRadius: 3
            }, {
                label: 'Purchases',
                data: {!! json_encode($performance['purchases']) !!},
                borderColor: '#ffdf40',
                backgroundColor: 'rgba(255, 223, 64, 0.1)',
                fill: true,
                tension: 0.4,
                pointRadius: 3
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            },
            scales: {
                y: { beginAtZero: true, grid: { display: false } },
                x: { grid: { display: false } }
            }
        }
    });

    // INVENTORY DOUGHNUT (chart2)
    var ctx2 = document.getElementById('chart2').getContext('2d');
    new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: ['Healthy', 'Low Stock', 'Out of Stock'],
            datasets: [{
                data: [
                    {{ $inventory['stock_status']['healthy'] }},
                    {{ $inventory['stock_status']['low'] }},
                    {{ $inventory['stock_status']['out'] }}
                ],
                backgroundColor: ['#28a745', '#ffc107', '#dc3545'],
                borderWidth: 1
            }]
        },
        options: {
            maintainAspectRatio: false,
            cutout: '80%',
            plugins: {
                legend: { display: false }
            }
        }
    });
});
</script>
@endpush
