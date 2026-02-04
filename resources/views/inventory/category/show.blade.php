@extends('layouts.app')

@section('title', 'Category Intelligence | ' . $category->name)

@section('content')

<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.9);
        --brand-gradient: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
    }

    .page-content { background: #f8fafc; min-height: 100vh; padding: 2rem; }

    /* Glass Cards */
    .card-glass {
        border: none;
        border-radius: 24px;
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        box-shadow: 0 10px 40px rgba(0,0,0,0.03);
        transition: transform 0.3s ease;
    }

    .card-glass:hover { transform: translateY(-5px); }

    /* Banner Logic */
    .category-banner {
        height: 240px;
        border-radius: 24px;
        background: var(--brand-gradient);
        display: flex;
        align-items: flex-end;
        padding: 2.5rem;
        position: relative;
        overflow: hidden;
        margin-bottom: 2rem;
    }

    .banner-img-overlay {
        position: absolute;
        right: -50px;
        top: -20px;
        height: 120%;
        opacity: 0.15;
        transform: rotate(-10deg);
        filter: grayscale(100%) brightness(2);
    }

    .stat-pill {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(8px);
        padding: 10px 20px;
        border-radius: 16px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
    }

    /* Table & List Styling */
    .node-icon {
        width: 42px; height: 42px;
        display: flex; align-items: center; justify-content: center;
        border-radius: 12px; background: #f1f5f9; color: #6366f1;
    }

    .table-modern thead th {
        background: #f8fafc;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 1px;
        font-weight: 700;
        color: #64748b;
        border: none;
    }
</style>

<div class="page-content">

    {{-- 1. TOP NAVIGATION & GLOBAL KPIs --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0">Intelligence Dashboard</h4>
            <p class="text-muted small mb-0">Deep analysis for <strong>{{ $category->name }}</strong></p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('categories.index') }}" class="btn btn-white border px-4 rounded-3 fw-bold shadow-sm">
                <i class='bx bx-arrow-back me-1'></i> Return
            </a>
            @if(auth()->user()->hasPermission('category.edit'))
            <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-primary px-4 rounded-3 fw-bold shadow-sm" style="background: var(--brand-gradient); border:none;">
                <i class='bx bx-edit-alt me-1'></i> Edit Node
            </a>
            @endif
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card card-glass p-3 border-start border-primary border-4">
                <small class="text-muted fw-bold">TOTAL STOCK</small>
                <h3 class="fw-bold mb-0">{{ number_format($category->products->sum('stock')) }} <span class="fs-6 fw-normal text-muted">Units</span></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-glass p-3 border-start border-success border-4">
                <small class="text-muted fw-bold">CATEGORY VALUE</small>
                <h3 class="fw-bold mb-0">${{ number_format($category->products->sum(fn($p) => $p->stock * $p->selling_price), 2) }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-glass p-3 border-start border-info border-4">
                <small class="text-muted fw-bold">SUB-NODES</small>
                <h3 class="fw-bold mb-0">{{ $category->children->count() }} <span class="fs-6 fw-normal text-muted">Categories</span></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-glass p-3 border-start border-warning border-4">
                <small class="text-muted fw-bold">ACTIVE STATUS</small>
                <div>
                    @if($category->is_active)
                        <span class="badge bg-light-success text-success rounded-pill px-3">Indexed & Public</span>
                    @else
                        <span class="badge bg-light-danger text-danger rounded-pill px-3">Hidden Architecture</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- 2. HERO BANNER --}}
    <div class="category-banner shadow-lg">
        @if($category->image)
            <img src="{{ asset('uploads/categories/' . $category->image) }}" class="banner-img-overlay" alt="node-bg">
        @endif
        <div class="position-relative z-index-2 w-100 d-flex justify-content-between align-items-end">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-2">
                        <li class="breadcrumb-item"><a href="#" class="text-white opacity-75 text-decoration-none">Root</a></li>
                        @if($category->parent)
                            <li class="breadcrumb-item"><a href="{{ route('categories.show', $category->parent_id) }}" class="text-white opacity-75 text-decoration-none">{{ $category->parent->name }}</a></li>
                        @endif
                    </ol>
                </nav>
                <h1 class="text-white fw-bolder display-5 mb-1">{{ $category->name }}</h1>
                <span class="text-white-50 small fw-bold"><i class='bx bx-fingerprint'></i> UID: {{ str_pad($category->id, 6, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div class="d-flex gap-2">
                <div class="stat-pill text-center">
                    <div class="small opacity-75">Assigned Products</div>
                    <div class="h4 mb-0 fw-bold">{{ $category->products->count() }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- 3. LEFT COLUMN: AUDIT & HIERARCHY --}}
        <div class="col-lg-4">
            <div class="card card-glass p-4 mb-4">
                <h6 class="fw-bold mb-4 text-primary"><i class='bx bx-shield-alt-2 me-2'></i>Governance & Audit</h6>

                <div class="d-flex align-items-center mb-4">
                    <div class="node-icon me-3"><i class='bx bx-user-plus'></i></div>
                    <div>
                        <div class="text-muted extra-small fw-bold uppercase">ORIGINATOR</div>
                        <div class="small fw-bold text-dark">{{ $category->creator->name ?? 'System' }}</div>
                        <div class="extra-small text-muted">{{ $category->created_at->format('M d, Y - H:i') }}</div>
                    </div>
                </div>

                <div class="d-flex align-items-center mb-4">
                    <div class="node-icon me-3"><i class='bx bx-refresh'></i></div>
                    <div>
                        <div class="text-muted extra-small fw-bold uppercase">LAST MODIFICATION</div>
                        <div class="small fw-bold text-dark">{{ $category->updater->name ?? 'System' }}</div>
                        <div class="extra-small text-muted">{{ $category->updated_at->diffForHumans() }}</div>
                    </div>
                </div>

                <div class="d-flex align-items-center">
                    <div class="node-icon me-3"><i class='bx bx-link-external'></i></div>
                    <div class="w-100">
                        <div class="text-muted extra-small fw-bold uppercase">SEO URL SLUG</div>
                        <div class="bg-light p-2 rounded mt-1 border text-primary small fw-bold">/{{ $category->slug }}</div>
                    </div>
                </div>
            </div>

            <div class="card card-glass p-4">
                <h6 class="fw-bold mb-3 text-primary"><i class='bx bx-sitemap me-2'></i>Hierarchy Branch</h6>
                @forelse($category->children as $child)
                    <a href="{{ route('categories.show', $child->id) }}" class="text-decoration-none d-flex align-items-center p-3 rounded-4 mb-2 bg-light border-0 transition-all hover-translate">
                        <div class="fw-bold text-dark small">{{ $child->name }}</div>
                        <span class="ms-auto badge bg-white text-muted border small">{{ $child->products->count() }} Items</span>
                        <i class='bx bx-chevron-right ms-2 text-primary'></i>
                    </a>
                @empty
                    <div class="text-center py-3">
                        <i class='bx bx-leaf fs-1 text-muted opacity-25'></i>
                        <p class="text-muted small mt-2 mb-0">This is a terminal node (No children)</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- 4. RIGHT COLUMN: PRODUCT INVENTORY --}}
        <div class="col-lg-8">
            <div class="card card-glass p-4 mb-4">
                <h6 class="fw-bold mb-2 text-primary">Description & Scope</h6>
                <p class="text-secondary leading-relaxed mb-0">
                    {{ $category->description ?? 'No taxonomic documentation has been provided for this specific category node.' }}
                </p>
            </div>

            <div class="card card-glass overflow-hidden">
                <div class="p-4 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-primary"><i class='bx bx-package me-2'></i>Stock Distribution</h6>
                    <span class="badge bg-light text-dark">{{ $category->products->count() }} Total Items</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Product Identity</th>
                                <th class="text-center">SKU Code</th>
                                <th class="text-center">Stock Level</th>
                                <th class="text-center">Market Price</th>
                                <th class="pe-4 text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($category->products as $product)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark">{{ $product->name }}</div>
                                    <div class="extra-small text-muted">{{ $product->brand->name ?? 'No Brand' }}</div>
                                </td>
                                <td class="text-center">
                                    <code class="small text-secondary">{{ $product->sku }}</code>
                                </td>
                                <td class="text-center">
                                    @if($product->stock <= 5)
                                        <span class="text-danger fw-bold"><i class='bx bxs-error-circle'></i> {{ $product->stock }}</span>
                                    @else
                                        <span class="fw-bold">{{ $product->stock }}</span>
                                    @endif
                                </td>
                                <td class="text-center fw-bold text-dark">
                                    {{ $product->currency->symbol ?? 'Ksh' }} {{ number_format($product->selling_price, 2) }}
                                </td>
                                <td class="pe-4 text-end">
                                    <a href="{{ route('products.show', $product->id) }}" class="btn btn-sm btn-light border-0 rounded-pill px-3 fw-bold">View</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <img src="https://cdn-icons-png.flaticon.com/512/5089/5089733.png" style="width: 60px; opacity: 0.3;" alt="empty">
                                    <p class="text-muted mt-3 small">Inventory is currently empty for this node.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
