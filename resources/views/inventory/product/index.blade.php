@extends('layouts.app')

@section('title', 'Product Intelligence Registry')

@section('content')
<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.9);
        --product-gradient: linear-gradient(135deg, #6366f1 0%, #4338ca 100%);
    }

    .page-content { background: #f8fafc; min-height: 100vh; padding: 1.5rem; }

    /* Glassmorphism KPI Cards */
    .kpi-card {
        border: none;
        border-radius: 20px;
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
        border: 1px solid rgba(255,255,255,0.4);
    }
    .kpi-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
    .kpi-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }

    /* Product Table Styling */
    .product-table-card {
        border-radius: 24px;
        border: none;
        box-shadow: 0 10px 40px rgba(0,0,0,0.02);
        overflow: hidden;
    }
    .product-img { width: 50px; height: 50px; object-fit: cover; border-radius: 10px; border: 2px solid #f1f5f9; }

    /* Stock Status Badges */
    .stock-badge {
        padding: 5px 12px;
        border-radius: 30px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
    }
    .status-healthy { background: #dcfce7; color: #166534; }
    .status-low { background: #fef3c7; color: #92400e; }
    .status-out { background: #fee2e2; color: #991b1b; }

    .search-container {
        background: white;
        border-radius: 50px;
        padding: 5px 20px;
        box-shadow: 0 2px 15px rgba(0,0,0,0.05);
    }
</style>

<div class="page-content">
    {{-- Header & Search --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">Product Intelligence</h3>
            <p class="text-muted small">Real-time inventory mapping & valuation</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-white rounded-pill px-4 shadow-sm border" data-bs-toggle="modal" data-bs-target="#importModal">
                <i class='bx bx-import me-1'></i> Import
            </button>
            <a href="{{ route('products.create') }}" class="btn btn-primary rounded-pill px-4 shadow-lg fw-bold" style="background: var(--product-gradient); border: none;">
                <i class='bx bx-plus me-1'></i> Create Product
            </a>
        </div>
    </div>

    {{-- KPI Row --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card kpi-card p-3">
                <div class="d-flex align-items-center">
                    <div class="kpi-icon bg-light-primary text-primary me-3"><i class='bx bx-package'></i></div>
                    <div>
                        <p class="text-muted small mb-0">Total Registry</p>
                        <h4 class="fw-bold mb-0">{{ number_format($kpis['totalProducts']) }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card kpi-card p-3">
                <div class="d-flex align-items-center text-warning">
                    <div class="kpi-icon bg-light-warning me-3"><i class='bx bx-error'></i></div>
                    <div>
                        <p class="text-muted small mb-0">Low Stock Alert</p>
                        <h4 class="fw-bold mb-0">{{ $kpis['lowStock'] }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card kpi-card p-3">
                <div class="d-flex align-items-center text-danger">
                    <div class="kpi-icon bg-light-danger me-3"><i class='bx bx-timer'></i></div>
                    <div>
                        <p class="text-muted small mb-0">Expiring Soon</p>
                        <h4 class="fw-bold mb-0">{{ $kpis['expiringSoon'] }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card kpi-card p-3">
                <div class="d-flex align-items-center text-success">
                    <div class="kpi-icon bg-light-success me-3"><i class='bx bx-check-shield'></i></div>
                    <div>
                        <p class="text-muted small mb-0">Active Nodes</p>
                        <h4 class="fw-bold mb-0">{{ $kpis['activeProducts'] }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card product-table-card mb-4">
        <div class="card-header bg-white p-4 border-0">
            <form action="{{ route('products.index') }}" method="GET" class="row g-3">
                <div class="col-md-4">
                    <div class="search-container d-flex align-items-center">
                        <i class='bx bx-search text-muted me-2'></i>
                        <input type="text" name="search" class="form-control border-0 shadow-none bg-transparent" placeholder="Search SKU, Name or Batch..." value="{{ $search }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select border-0 shadow-sm rounded-pill px-3">
                        <option value="">All Status</option>
                        <option value="active">Active Only</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-dark rounded-circle" style="width: 42px; height: 42px;"><i class='bx bx-filter-alt'></i></button>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Product Info</th>
                        <th>Classification</th>
                        <th>Stock Health</th>
                        <th>Price/Unit</th>
                        <th>Facility</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white">
                    @forelse($products as $product)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <img src="{{ $product->image ? asset('storage/'.$product->image) : asset('assets/images/no-image.png') }}" class="product-img me-3">
                                <div>
                                    <h6 class="fw-bold mb-0 text-dark">{{ $product->name }}</h6>
                                    <span class="extra-small text-muted">{{ $product->sku }}</span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="d-block small fw-bold">{{ $product->category->name ?? 'Uncategorized' }}</span>
                            <span class="extra-small text-muted">{{ $product->brand->name ?? 'No Brand' }}</span>
                        </td>
                        <td>
                            @php
                                $statusClass = $product->stock <= 0 ? 'status-out' : ($product->stock <= $product->alert_quantity ? 'status-low' : 'status-healthy');
                                $statusText = $product->stock <= 0 ? 'Out of Stock' : ($product->stock <= $product->alert_quantity ? 'Low Stock' : 'Healthy');
                            @endphp
                            <div class="fw-bold mb-1">{{ number_format($product->stock) }} {{ $product->unit->name ?? 'pcs' }}</div>
                            <span class="stock-badge {{ $statusClass }}">{{ $statusText }}</span>
                        </td>
                        <td>
                            <div class="fw-bold text-primary">{{ $setting->currency_symbol ?? 'Ksh' }} {{ number_format($product->selling_price, 2) }}</div>
                            <span class="extra-small text-muted">Cost: {{ number_format($product->purchase_price, 2) }}</span>
                        </td>
                        <td>
                            <span class="badge bg-light-info text-info rounded-pill px-2 small">{{ $product->warehouse->name ?? 'Not Assigned' }}</span>
                        </td>
                        <td class="text-end pe-4">
                            <div class="dropdown">
                                <button class="btn btn-light btn-sm rounded-circle shadow-none" data-bs-toggle="dropdown">
                                    <i class='bx bx-dots-vertical-rounded'></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-4 p-2">
                                    <li><a class="dropdown-item rounded-3" href="{{ route('products.show', $product->slug) }}"><i class='bx bx-show me-2'></i> View Intelligence</a></li>
                                    <li><a class="dropdown-item rounded-3 text-warning" href="{{ route('products.edit', $product->slug) }}"><i class='bx bx-edit-alt me-2'></i> Edit Details</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('products.destroy', $product->slug) }}" method="POST" class="d-inline delete-form">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="dropdown-item rounded-3 text-danger"><i class='bx bx-trash me-2'></i> Archive Product</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">No products found in the current registry.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-top">
            {{ $products->links() }}
        </div>
    </div>
</div>

{{-- Import Modal --}}
<div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('products.import') }}" method="POST" enctype="multipart/form-data" class="modal-content card-glass">
            @csrf
            <div class="modal-header border-0">
                <h5 class="fw-bold">Bulk Inbound Import</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small mb-4">Upload your .xlsx or .csv file to bulk-update inventory nodes.</p>
                <input type="file" name="file" class="form-control rounded-4 shadow-none p-3" required>
            </div>
            <div class="modal-footer border-0">
                <button type="submit" class="btn btn-primary px-4 rounded-pill">Process Import</button>
            </div>
        </form>
    </div>
</div>
@endsection
