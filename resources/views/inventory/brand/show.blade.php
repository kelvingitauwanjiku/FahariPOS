@extends('layouts.app')

@section('title', 'Brand Insights: ' . $brand->name)

@section('content')

<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.9);
        --brand-gradient: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
    }

    .page-content { background: #f8fafc; min-height: 100vh; padding: 2rem; }

    /* Profile Header */
    .brand-header-card {
        border: none;
        border-radius: 24px;
        background: var(--brand-gradient);
        color: white;
        padding: 3rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(99, 102, 241, 0.2);
    }

    .brand-header-card::after {
        content: '';
        position: absolute;
        top: -50px;
        right: -50px;
        width: 200px;
        height: 200px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
    }

    .brand-logo-main {
        width: 120px;
        height: 120px;
        background: white;
        border-radius: 20px;
        padding: 15px;
        object-fit: contain;
        box-shadow: 0 8px 15px rgba(0,0,0,0.1);
    }

    /* Info Cards */
    .info-card {
        border: none;
        border-radius: 20px;
        background: #fff;
        padding: 1.5rem;
        height: 100%;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }

    .detail-label {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 800;
        color: #94a3b8;
        margin-bottom: 5px;
    }

    .detail-value {
        font-size: 1rem;
        font-weight: 600;
        color: #1e293b;
    }

    .status-pill {
        padding: 6px 16px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.75rem;
    }
</style>

<div class="page-content">
    {{-- Breadcrumb & Actions --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="{{ route('brands.index') }}">Inventory</a></li>
                    <li class="breadcrumb-item active">{{ $brand->name }}</li>
                </ol>
            </nav>
            <h3 class="fw-bold text-dark mb-0">Brand Analysis</h3>
        </div>
        <div class="d-flex gap-2">
            @if(auth()->user()->hasPermission('brand.edit'))
            <a href="{{ route('brands.edit', $brand->id) }}" class="btn btn-primary rounded-pill px-4 shadow-sm">
                <i class='bx bx-edit-alt me-1'></i> Edit Identity
            </a>
            @endif
            <a href="{{ route('brands.index') }}" class="btn btn-light rounded-pill px-4 border shadow-sm">
                <i class='bx bx-arrow-back me-1'></i> Back
            </a>
        </div>
    </div>

    {{-- Main Brand Header --}}
    <div class="brand-header-card mb-4">
        <div class="row align-items-center">
            <div class="col-auto">
                <img src="{{ $brand->logo ? asset('storage/' . $brand->logo) : asset('assets/images/no-image.png') }}"
                     class="brand-logo-main" alt="{{ $brand->name }}">
            </div>
            <div class="col">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <h1 class="fw-bold mb-0">{{ $brand->name }}</h1>
                    @if($brand->is_active)
                        <span class="status-pill bg-white text-success shadow-sm">ACTIVE PORTFOLIO</span>
                    @else
                        <span class="status-pill bg-white text-danger shadow-sm">INACTIVE</span>
                    @endif
                </div>
                <p class="opacity-75 mb-0" style="max-width: 600px;">
                    {{ $brand->description ?? 'No manufacturer description provided for this brand entity.' }}
                </p>
            </div>
            <div class="col-auto text-end d-none d-lg-block">
                <div class="small opacity-75">Brand Unique Slug</div>
                <div class="fw-bold">{{ $brand->slug }}</div>
            </div>
        </div>
    </div>

    {{-- KPI row --}}
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="info-card">
                <div class="detail-label">Total SKUs</div>
                <div class="h3 fw-bold mb-0 text-primary">{{ number_format($brand->total_products) }}</div>
                <div class="small text-muted mt-1">Unique products listed</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="info-card">
                <div class="detail-label">Current Stock</div>
                <div class="h3 fw-bold mb-0 text-info">{{ number_format($brand->total_stock) }}</div>
                <div class="small text-muted mt-1">Units across all warehouses</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="info-card">
                <div class="detail-label">Lifetime Revenue</div>
                @php $currency = $setting->currency_symbol ?? '$'; @endphp
                <div class="h3 fw-bold mb-0 text-success">{{ $currency }}{{ number_format($brand->total_sales, 2) }}</div>
                <div class="small text-muted mt-1">Total value contribution</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="info-card">
                <div class="detail-label">Status</div>
                <div class="d-flex align-items-center mt-2">
                    <div class="p-2 rounded-circle {{ $brand->is_active ? 'bg-success' : 'bg-danger' }} me-2"></div>
                    <span class="fw-bold">{{ $brand->is_active ? 'Operational' : 'Disabled' }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- System Information --}}
        <div class="col-lg-4">
            <div class="card info-card p-4">
                <h5 class="fw-bold mb-4">System Metadata</h5>

                <div class="mb-3">
                    <div class="detail-label">Created At</div>
                    <div class="detail-value text-muted">{{ $brand->created_at->format('M d, Y - h:i A') }}</div>
                </div>

                <div class="mb-3">
                    <div class="detail-label">Last Synchronization</div>
                    <div class="detail-value text-muted">{{ $brand->updated_at->format('M d, Y - h:i A') }}</div>
                </div>

                <hr class="my-4 opacity-50">

                <div class="mb-3">
                    <div class="detail-label">Managed By</div>
                    <div class="d-flex align-items-center mt-2">
                        <div class="avatar-sm bg-light-primary text-primary p-2 rounded-circle me-2">
                            <i class='bx bx-user'></i>
                        </div>
                        <span class="fw-semibold">{{ $brand->creator->name ?? 'System Admin' }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Product Catalog Preview (Placeholder for Logic) --}}
        <div class="col-lg-8">
            <div class="card info-card">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h5 class="fw-bold mb-0">Brand Catalog Summary</h5>
                    <button class="btn btn-sm btn-outline-primary rounded-pill">View All Products</button>
                </div>

                <div class="table-responsive">
                    <table class="table table-borderless align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th class="detail-label py-3 ps-3">Metric</th>
                                <th class="detail-label py-3">Performance</th>
                                <th class="detail-label py-3 text-end pe-3">Analysis</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="ps-3 fw-bold">Inventory Concentration</td>
                                <td>
                                    <div class="progress" style="height: 6px; width: 150px;">
                                        <div class="progress-bar bg-primary" style="width: 65%"></div>
                                    </div>
                                </td>
                                <td class="text-end pe-3 text-muted">Stable</td>
                            </tr>
                            <tr>
                                <td class="ps-3 fw-bold">Market Demand</td>
                                <td>
                                    <div class="text-warning">
                                        <i class='bx bxs-star'></i>
                                        <i class='bx bxs-star'></i>
                                        <i class='bx bxs-star'></i>
                                        <i class='bx bxs-star'></i>
                                        <i class='bx bx-star'></i>
                                    </div>
                                </td>
                                <td class="text-end pe-3 text-muted">High</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 p-4 rounded-4" style="background: #f1f5f9; border-left: 4px solid #6366f1;">
                    <div class="d-flex gap-3">
                        <i class='bx bx-bulb fs-2 text-primary'></i>
                        <div>
                            <h6 class="fw-bold">Business Intelligence Note</h6>
                            <p class="small text-muted mb-0">
                                This brand represents <strong>{{ number_format(($brand->total_products / max(1, $kpis['totalProducts'] ?? 1)) * 100, 1) }}%</strong>
                                of your total SKU catalog. Strategic maintenance of this manufacturer relationship is recommended based on sales volume.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
