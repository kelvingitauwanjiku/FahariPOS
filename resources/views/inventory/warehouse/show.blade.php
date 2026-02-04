@extends('layouts.app')

@section('title', 'Warehouse Intelligence | ' . $warehouse->name)

@section('content')

<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.9);
        --logistic-gradient: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%);
    }

    .page-content { background: #f8fafc; min-height: 100vh; padding: 2rem; }

    .card-glass {
        border: none;
        border-radius: 24px;
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        box-shadow: 0 10px 40px rgba(0,0,0,0.03);
    }

    /* Advanced Capacity Gauge Logic */
    @php
        $productCount = $warehouse->products()->count();
        $capacity = $warehouse->capacity ?: 1; // Prevent division by zero
        $percentUsed = min(round(($productCount / $capacity) * 100), 100);
        $degree = ($percentUsed / 100) * 360;
    @endphp

    .capacity-gauge {
        width: 160px; height: 160px;
        border-radius: 50%;
        background: conic-gradient(#0ea5e9 {{ $degree }}deg, #e2e8f0 0deg);
        display: flex; align-items: center; justify-content: center;
        position: relative; margin: 0 auto;
        transition: all 1s ease-out;
    }
    .capacity-gauge::after {
        content: ""; position: absolute;
        width: 130px; height: 130px;
        background: white; border-radius: 50%;
    }
    .gauge-value { position: relative; z-index: 10; text-align: center; }

    /* Modern Tabs */
    .nav-pills .nav-link {
        color: #64748b;
        font-weight: 700;
        border-radius: 12px;
        padding: 12px 25px;
        transition: 0.3s;
    }
    .nav-pills .nav-link.active {
        background: var(--logistic-gradient);
        box-shadow: 0 10px 20px rgba(14, 165, 233, 0.2);
    }

    .table-modern thead { background: #f1f5f9; }
    .table-modern th {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        border: none;
        padding: 15px;
    }

    .detail-label { font-size: 0.7rem; font-weight: 800; text-transform: uppercase; color: #94a3b8; }
    .detail-value { font-weight: 700; color: #1e293b; font-size: 1rem; }

    .timeline-item { position: relative; padding-left: 30px; border-left: 2px solid #e2e8f0; margin-bottom: 25px; }
    .timeline-item::before {
        content: ""; position: absolute; left: -7px; top: 0;
        width: 12px; height: 12px; border-radius: 50%; background: #0ea5e9;
    }
</style>

<div class="page-content">
    <div class="container-fluid">

        {{-- Header & Global Actions --}}
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div class="d-flex align-items-center">
                <a href="{{ route('warehouses.index') }}" class="btn btn-white btn-sm rounded-circle me-3 shadow-sm" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; background: white;">
                    <i class='bx bx-left-arrow-alt fs-3 text-dark'></i>
                </a>
                <div>
                    <h3 class="fw-bold text-dark mb-0">{{ $warehouse->name }}</h3>
                    <code class="text-primary fw-bold">{{ $warehouse->code }}</code>
                </div>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('warehouses.edit', $warehouse->id) }}" class="btn btn-white px-4 rounded-pill fw-bold shadow-sm border">
                    <i class='bx bx-edit-alt me-1'></i> Modify Node
                </a>
                <button class="btn btn-primary px-4 rounded-pill fw-bold shadow-lg" style="background: var(--logistic-gradient); border: none;">
                    <i class='bx bx-plus me-1'></i><a href="{{ route('products.index') }}">  Add Stock</a>
                </button>
            </div>
        </div>

        <div class="row g-4 mb-5">
            {{-- Left Side: Identity & Capacity --}}
            <div class="col-xl-4">
                <div class="card card-glass p-4 text-center mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="badge {{ $warehouse->is_active ? 'bg-light-success text-success' : 'bg-light-danger text-danger' }} rounded-pill px-3">
                            {{ $warehouse->is_active ? 'Online' : 'Offline' }}
                        </span>
                        <i class='bx bx-info-circle text-muted' title="Capacity calculated by unique product entries vs max slots"></i>
                    </div>

                    <div class="capacity-gauge mb-4">
                        <div class="gauge-value">
                            <h2 class="fw-bold mb-0 text-dark">{{ $percentUsed }}%</h2>
                            <small class="text-muted fw-bold">CAPACITY</small>
                        </div>
                    </div>

                    <div class="row text-start g-3 border-top pt-4">
                        <div class="col-6 border-end">
                            <div class="detail-label">Products</div>
                            <div class="detail-value">{{ number_format($productCount) }} SKUs</div>
                        </div>
                        <div class="col-6 ps-3">
                            <div class="detail-label">Total Slots</div>
                            <div class="detail-value">{{ number_format($warehouse->capacity) ?: '∞' }}</div>
                        </div>
                    </div>
                </div>

                <div class="card card-glass p-4">
                    <h6 class="fw-bold text-dark mb-4">Registry Audit</h6>
                    <div class="timeline-item">
                        <p class="detail-label mb-0">Commissioned</p>
                        <p class="small text-dark fw-bold mb-0">{{ $warehouse->created_at->format('d M, Y') }}</p>
                        <small class="text-muted">Managed by {{ $warehouse->creator?->name ?? 'System' }}</small>
                    </div>
                    <div class="timeline-item mb-0" style="border: none;">
                        <p class="detail-label mb-0">Last Integrity Sync</p>
                        <p class="small text-dark fw-bold mb-0">{{ $warehouse->updated_at->diffForHumans() }}</p>
                        <small class="text-muted">Configuration was updated</small>
                    </div>
                </div>
            </div>

            {{-- Right Side: Tabbed Intelligence --}}
            <div class="col-xl-8">
                <ul class="nav nav-pills mb-4 gap-2" id="warehouseTabs" role="tablist">
                    <li class="nav-item shadow-sm rounded-3">
                        <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#inventory-pane">
                            <i class='bx bx-package me-2'></i>Current Inventory
                        </button>
                    </li>
                    <li class="nav-item shadow-sm rounded-3">
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#details-pane">
                            <i class='bx bx-list-ul me-2'></i>Node Specifications
                        </button>
                    </li>
                    <li class="nav-item shadow-sm rounded-3">
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#activity-pane">
                            <i class='bx bx-history me-2'></i>Movement Logs
                        </button>
                    </li>
                </ul>

                <div class="tab-content">
                    {{-- Inventory Tab --}}
                    <div class="tab-pane fade show active" id="inventory-pane">
                        <div class="card card-glass p-0 overflow-hidden">
                            <div class="p-4 border-bottom d-flex justify-content-between align-items-center bg-white">
                                <h6 class="fw-bold mb-0">Stock Registry</h6>
                                <button class="btn btn-light btn-sm rounded-pill px-3">Export CSV</button>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-modern align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Product Info</th>
                                            <th>Category/Brand</th>
                                            <th>Stock Level</th>
                                            <th class="text-end">Valuation</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($warehouse->products as $product)
                                        <tr>
                                            <td>
                                                <div class="fw-bold text-dark">{{ $product->name }}</div>
                                                <code class="extra-small text-muted">{{ $product->sku }}</code>
                                            </td>
                                            <td>
                                                <span class="d-block small fw-bold">{{ $product->brand?->name ?? 'N/A' }}</span>
                                                <span class="extra-small text-muted">{{ $product->unit?->name ?? 'Units' }}</span>
                                            </td>
                                            <td>
                                                <div class="fw-bold {{ $product->stock < 10 ? 'text-danger' : 'text-dark' }}">
                                                    {{ number_format($product->stock) }}
                                                </div>
                                                <div class="progress" style="height: 4px; width: 60px;">
                                                    <div class="progress-bar bg-primary" style="width: 70%"></div>
                                                </div>
                                            </td>
                                            <td class="text-end fw-bold text-primary">
                                                {{ $setting->currency_symbol ?? 'Ksh' }} {{ number_format($product->selling_price, 2) }}
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-5 text-muted">No stock items found in this node.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- Details Tab --}}
                    <div class="tab-pane fade" id="details-pane">
                        <div class="card card-glass p-5">
                            <div class="row g-5">
                                <div class="col-md-6">
                                    <label class="detail-label d-block mb-1">Geo-Location</label>
                                    <div class="d-flex align-items-center">
                                        <i class='bx bx-map text-primary me-2 fs-4'></i>
                                        <span class="fw-bold">{{ $warehouse->location ?? 'Not Mapped' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="detail-label d-block mb-1">Operational Description</label>
                                    <p class="text-muted small mb-0">{{ $warehouse->description ?: 'No specific handling instructions recorded for this facility.' }}</p>
                                </div>
                                <div class="col-12 border-top pt-4">
                                    <div class="alert bg-light border-0 rounded-4 d-flex align-items-center">
                                        <i class='bx bxs-shield-quarter fs-3 text-primary me-3'></i>
                                        <div class="small">
                                            <strong>Facility Security:</strong> This node is restricted. Only users with <code>warehouse.manage</code> permissions can adjust these parameters.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Activity Tab --}}
                    <div class="tab-pane fade" id="activity-pane">
                        <div class="card card-glass p-5 text-center">
                            <i class='bx bx-radar fs-1 text-muted mb-3'></i>
                            <h6 class="fw-bold">Real-time Logs</h6>
                            <p class="text-muted small">Automatic logging is active. Stock movement history will appear here once transactions begin.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        @if(session('success'))
            Swal.fire({toast:true, position:'top-end', icon:'success', title:'{{ session('success') }}', showConfirmButton:false, timer:2500});
        @endif
    });
</script>
@endsection
