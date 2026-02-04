@extends('layouts.app')

@section('title', 'Logistics Intelligence | Warehouses')

@section('content')

<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.9);
        --logistic-gradient: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%);
    }

    .page-content { background: #f8fafc; min-height: 100vh; padding: 2rem; }

    .card-glass {
        border: none;
        border-radius: 20px;
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        box-shadow: 0 10px 40px rgba(0,0,0,0.03);
    }

    .kpi-card {
        transition: all 0.3s ease;
        border-left: 5px solid transparent;
    }

    .kpi-card:hover { transform: translateY(-5px); }

    .capacity-progress {
        height: 8px;
        border-radius: 10px;
        background: #e2e8f0;
        overflow: hidden;
    }

    .warehouse-badge {
        font-size: 0.7rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
        padding: 5px 12px;
        border-radius: 30px;
    }

    .table-modern tbody tr {
        transition: all 0.2s;
        cursor: pointer;
    }

    .table-modern tbody tr:hover {
        background: rgba(14, 165, 233, 0.02);
        transform: scale(1.002);
    }

    .location-icon {
        width: 35px;
        height: 35px;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        color: #64748b;
    }
</style>

<div class="page-content">
    <div class="container-fluid">

        {{-- Header Section --}}
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h3 class="fw-bold text-dark mb-1">Warehouse Registry</h3>
                <p class="text-muted mb-0">Manage global storage nodes and logistics capacity.</p>
            </div>
            @if(auth()->user()->hasPermission('warehouse.create'))
                <a href="{{ route('warehouses.create') }}" class="btn btn-primary px-4 py-2 rounded-pill fw-bold shadow-lg" style="background: var(--logistic-gradient); border: none;">
                    <i class='bx bx-plus-circle me-1'></i> Establish Warehouse
                </a>
            @endif
        </div>

        {{-- KPI Row --}}
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card card-glass kpi-card p-4 border-primary">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted small fw-bold mb-1">TOTAL NODES</p>
                            <h2 class="fw-bold mb-0">{{ $kpis['totalWarehouses'] }}</h2>
                        </div>
                        <div class="fs-1 text-primary opacity-25"><i class='bx bx-buildings'></i></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-glass kpi-card p-4 border-success">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted small fw-bold mb-1">OPERATIONAL</p>
                            <h2 class="fw-bold text-success mb-0">{{ $kpis['activeWarehouses'] }}</h2>
                        </div>
                        <div class="fs-1 text-success opacity-25"><i class='bx bx-check-shield'></i></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-glass kpi-card p-4 border-warning">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted small fw-bold mb-1">INACTIVE/FULL</p>
                            <h2 class="fw-bold text-warning mb-0">{{ $kpis['inactiveWarehouses'] }}</h2>
                        </div>
                        <div class="fs-1 text-warning opacity-25"><i class='bx bx-error-alt'></i></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Data Table --}}
        <div class="card card-glass p-4 border-0">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold text-dark mb-0">Storage Network</h5>
                <form action="{{ route('warehouses.index') }}" method="GET" class="d-flex gap-2">
                    <div class="input-group" style="width: 300px;">
                        <span class="input-group-text bg-white border-end-0 rounded-start-pill"><i class='bx bx-search text-muted'></i></span>
                        <input type="text" name="search" value="{{ $search }}" class="form-control border-start-0 rounded-end-pill shadow-none" placeholder="Search by name, code or location...">
                    </div>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-modern align-middle">
                    <thead class="text-muted small">
                        <tr>
                            <th>IDENTIFIER</th>
                            <th>LOCATION & CONTACT</th>
                            <th>CAPACITY UTILIZATION</th>
                            <th>STATUS</th>
                            <th class="text-end">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($warehouses as $warehouse)
                        <tr onclick="window.location='{{ route('warehouses.show', $warehouse->id) }}'">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="location-icon me-3">
                                        <i class='bx bx-map-pin fs-4'></i>
                                    </div>
                                    <div>
                                        <span class="fw-bold text-dark d-block">{{ $warehouse->name }}</span>
                                        <code class="extra-small text-primary">{{ $warehouse->code }}</code>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="small text-muted"><i class='bx bx-current-location me-1'></i> {{ $warehouse->location ?: 'Not specified' }}</span>
                            </td>
                            <td style="min-width: 200px;">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="text-muted">Volume</span>
                                    <span class="fw-bold text-dark">{{ $warehouse->capacity ?: '∞' }} units</span>
                                </div>
                                <div class="capacity-progress">
                                    <div class="progress-bar bg-primary" role="progressbar" style="width: 45%;"></div>
                                </div>
                            </td>
                            <td>
                                @if($warehouse->is_active)
                                    <span class="warehouse-badge bg-light-success text-success">Active</span>
                                @else
                                    <span class="warehouse-badge bg-light-danger text-danger">Inactive</span>
                                @endif
                            </td>
                            <td class="text-end" onclick="event.stopPropagation()">
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm rounded-circle" data-bs-toggle="dropdown">
                                        <i class='bx bx-dots-vertical-rounded'></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3">
                                        <li><a class="dropdown-item" href="{{ route('warehouses.show', $warehouse->id) }}"><i class='bx bx-show-alt me-2 text-info'></i> View Intelligence</a></li>
                                        <li><a class="dropdown-item" href="{{ route('warehouses.edit', $warehouse->id) }}"><i class='bx bx-edit-alt me-2 text-warning'></i> Modify</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('warehouses.destroy', $warehouse->id) }}" method="POST" onsubmit="return confirm('Archive this warehouse node?')">
                                                @csrf @method('DELETE')
                                                <button class="dropdown-item text-danger"><i class='bx bx-trash me-2'></i> Decommission</button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">No warehouse nodes found matching your criteria.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $warehouses->appends(['search' => $search])->links() }}
            </div>
        </div>
    </div>
</div>

@endsection
