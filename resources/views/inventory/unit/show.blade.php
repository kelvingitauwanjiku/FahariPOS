@extends('layouts.app')

@section('title', 'Unit Intelligence | ' . $unit->name)

@section('content')

<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.9);
        --brand-gradient: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
    }

    .page-content { background: #f8fafc; min-height: 100vh; padding: 2rem; }

    .card-glass {
        border: none;
        border-radius: 20px;
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        box-shadow: 0 10px 40px rgba(0,0,0,0.03);
        transition: transform 0.3s ease;
    }

    .kpi-card:hover { transform: translateY(-5px); }

    .unit-hero-symbol {
        width: 100px; height: 100px;
        background: var(--brand-gradient);
        color: white;
        display: flex; align-items: center; justify-content: center;
        border-radius: 24px; font-weight: 800; font-size: 2rem;
        box-shadow: 0 20px 40px rgba(99, 102, 241, 0.2);
    }

    .detail-label {
        font-size: 0.7rem; font-weight: 800;
        text-transform: uppercase; color: #94a3b8;
        letter-spacing: 1px; margin-bottom: 0.25rem;
    }

    .detail-value { font-weight: 600; color: #1e293b; }

    .table-modern { border-collapse: separate; border-spacing: 0 8px; }
    .table-modern thead th { border: none; color: #94a3b8; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; }
    .table-modern tbody tr { background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.02); border-radius: 10px; }
    .table-modern tbody td { border: none; padding: 1rem; }
    .table-modern tbody tr td:first-child { border-radius: 12px 0 0 12px; }
    .table-modern tbody tr td:last-child { border-radius: 0 12px 12px 0; }
</style>

<div class="page-content">
    <div class="container-fluid">

        {{-- Header & Actions --}}
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div class="d-flex align-items-center">
                <a href="{{ route('units.index') }}" class="btn btn-white btn-sm rounded-circle me-3 shadow-sm" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; background: white;">
                    <i class='bx bx-chevron-left fs-3 text-dark'></i>
                </a>
                <div>
                    <h4 class="fw-bold text-dark mb-0">Unit Intelligence</h4>
                    <p class="text-muted small mb-0">Registry ID: #{{ $unit->id }} &bull; Standardized Measurement</p>
                </div>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('units.edit', $unit->id) }}" class="btn btn-warning px-4 rounded-pill fw-bold text-white shadow-sm">
                    <i class='bx bx-edit-alt me-1'></i> Edit Configuration
                </a>
            </div>
        </div>

        {{-- ======= 1. High-Level KPIs (Restored from old version) ======= --}}
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card card-glass kpi-card p-4 border-start border-primary border-4">
                    <p class="detail-label mb-1">Global Instance</p>
                    <h4 class="fw-bold text-dark mb-0">ID: {{ $unit->id }}</h4>
                    <small class="text-muted">Unique System Key</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-glass kpi-card p-4 border-start border-success border-4">
                    <p class="detail-label mb-1">Operational State</p>
                    <h4 class="fw-bold {{ $unit->is_active ? 'text-success' : 'text-danger' }} mb-0">
                        {{ $unit->is_active ? 'Active' : 'Inactive' }}
                    </h4>
                    <small class="text-muted">Current Availability</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-glass kpi-card p-4 border-start border-warning border-4">
                    <p class="detail-label mb-1">Impact Radius</p>
                    <h4 class="fw-bold text-warning mb-0">{{ $unit->products->count() }} Products</h4>
                    <small class="text-muted">Active Associations</small>
                </div>
            </div>
        </div>

        <div class="row g-4">
            {{-- ======= 2. Identity Card ======= --}}
            <div class="col-xl-4">
                <div class="card card-glass p-4 text-center">
                    <div class="d-flex justify-content-center mb-4 mt-3">
                        <div class="unit-hero-symbol">
                            {{ strtoupper($unit->symbol ?? substr($unit->name, 0, 1)) }}
                        </div>
                    </div>
                    <h3 class="fw-bold text-dark mb-1">{{ $unit->name }}</h3>
                    <code class="text-primary mb-4 d-block">{{ $unit->slug }}</code>

                    <hr class="opacity-50">

                    <div class="row text-start g-4 p-2">
                        <div class="col-6">
                            <div class="detail-label">Symbol</div>
                            <div class="detail-value">{{ $unit->symbol ?? '-' }}</div>
                        </div>
                        <div class="col-6">
                            <div class="detail-label">Creator</div>
                            <div class="detail-value text-truncate">{{ $unit->creator?->name ?? 'System' }}</div>
                        </div>
                        <div class="col-6">
                            <div class="detail-label">Created At</div>
                            <div class="detail-value small">{{ $unit->created_at->format('d M Y') }}</div>
                        </div>
                        <div class="col-6">
                            <div class="detail-label">Updated By</div>
                            <div class="detail-value text-truncate">{{ $unit->updater?->name ?? 'N/A' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ======= 3. Usage & Context ======= --}}
            <div class="col-xl-8">
                <div class="card card-glass p-4 mb-4">
                    <h6 class="fw-bold text-dark mb-3"><i class='bx bx-align-left text-primary me-2'></i>Technical Description</h6>
                    <p class="text-secondary mb-0">
                        {{ $unit->description ?: 'No description provided.' }}
                    </p>
                </div>

                {{-- Product Usage Table (Restored & Modernized) --}}
                <div class="card card-glass p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h6 class="fw-bold text-dark mb-0"><i class='bx bx-package text-warning me-2'></i>Linked Inventory Items</h6>
                        <span class="badge bg-light-primary text-primary rounded-pill px-3">{{ $unit->products->count() }} Total</span>
                    </div>

                    @if($unit->products->count())
                        <div class="table-responsive">
                            <table class="table table-modern align-middle">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>SKU</th>
                                        <th>Stock Level</th>
                                        <th>Unit Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($unit->products as $product)
                                        <tr>
                                            <td>
                                                <span class="fw-bold text-dark">{{ $product->name }}</span><br>
                                                <small class="text-muted">{{ $product->category?->name ?? 'General' }}</small>
                                            </td>
                                            <td><span class="badge bg-light-secondary text-secondary">{{ $product->sku }}</span></td>
                                            <td>
                                                <span class="fw-bold">{{ $product->stock ?? 0 }}</span>
                                                <small class="text-muted">{{ $unit->symbol }}</small>
                                            </td>
                                            <td class="fw-bold text-dark">
                                                {{ $product->currency?->symbol ?? 'Ksh' }}{{ number_format($product->selling_price ?? 0, 2) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class='bx bx-layer-minus fs-1 text-muted opacity-25'></i>
                            <p class="text-muted mt-2">No products are currently utilizing this unit.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
