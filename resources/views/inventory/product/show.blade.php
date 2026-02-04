@extends('layouts.app')

@section('title', 'Intelligence Node | ' . $product->name)

@section('content')

<style>
    :root {
        --erp-primary: #4361ee;
        --erp-secondary: #3f37c9;
        --glass-bg: rgba(255, 255, 255, 0.95);
    }

    .page-content { background: #f0f2f9; min-height: 100vh; font-family: 'Inter', sans-serif; }

    .intel-header {
        background: white; border-bottom: 1px solid #e2e8f0;
        padding: 1.5rem 2rem; margin-bottom: 2rem; border-radius: 0 0 30px 30px;
    }

    .card-modern {
        border: none; border-radius: 28px; background: var(--glass-bg);
        backdrop-filter: blur(15px); box-shadow: 0 20px 50px rgba(0,0,0,0.04);
    }

    .pulse-card {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 24px; color: white; position: relative; overflow: hidden;
    }

    .bi-label { font-size: 0.65rem; text-transform: uppercase; color: #94a3b8; font-weight: 800; letter-spacing: 1.2px; }
    .bi-value { font-size: 1.25rem; color: #1e293b; font-weight: 800; }

    .health-ring {
        width: 12px; height: 12px; border-radius: 50%; display: inline-block;
        box-shadow: 0 0 12px currentColor;
    }

    .btn-action {
        border-radius: 14px; padding: 10px 20px; font-weight: 700;
        transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1); border: 1px solid #e2e8f0;
        background: white; color: #1e293b; text-decoration: none; display: inline-flex; align-items: center;
    }

    .btn-action:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0,0,0,0.08); color: var(--erp-primary); }

    .main-img-host {
        background: white; border-radius: 20px; overflow: hidden;
        display: flex; align-items: center; justify-content: center;
    }

    .nav-pills-modern .nav-link {
        border-radius: 12px; color: #64748b; font-weight: 600; padding: 10px 20px; border: 1px solid transparent;
    }

    .nav-pills-modern .nav-link.active {
        background: white; color: var(--erp-primary); border-color: #e2e8f0; box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
</style>

<div class="page-content">
    <div class="intel-header shadow-sm d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <div class="bg-primary-subtle p-3 rounded-4 me-3">
                <i class="bx bx-package fs-2 text-primary"></i>
            </div>
            <div>
                <h3 class="fw-bold mb-0 text-dark">{{ $product->name }}</h3>
                <span class="badge bg-light text-muted border px-2">SKU: {{ $product->sku }}</span>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('products.edit', $product->id) }}" class="btn-action">
                <i class="bx bx-edit-alt me-2 text-warning"></i>Modify
            </a>
            <button class="btn-action" onclick="window.print()">
                <i class="bx bx-printer me-2 text-primary"></i>Export
            </button>
            <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Archive Node?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn-action text-danger border-0 bg-transparent">
                    <i class="bx bx-trash me-2"></i>Archive
                </button>
            </form>
        </div>
    </div>

    <div class="container-fluid px-4">
        <div class="row g-4">
            <div class="col-xl-4 col-lg-5">
                <div class="card card-modern p-4 mb-4">
                    <div class="main-img-host bg-light mb-3" style="height: 350px;">
                        <img src="{{ $product->image ? asset('storage/'.$product->image) : asset('assets/images/no-image.png') }}"
                             id="primaryDisplay" class="img-fluid w-100 h-100 object-fit-contain p-4">
                    </div>
                    <div class="d-flex gap-2 overflow-auto pb-2">
                        @foreach($product->images as $img)
                            <img src="{{ asset('storage/'.$img->image_path) }}"
                                 class="rounded-3 border"
                                 style="width: 60px; height: 60px; cursor:pointer; object-fit: cover;"
                                 onclick="document.getElementById('primaryDisplay').src=this.src">
                        @endforeach
                    </div>
                </div>

                <div class="pulse-card p-4 shadow-lg">
                    <div class="row g-0">
                        <div class="col-6 border-end border-white border-opacity-10">
                            <span class="bi-label text-white-50">Market Price</span>
                            <h3 class="fw-bold mb-0">KSh {{ number_format($product->selling_price, 2) }}</h3>
                        </div>
                        <div class="col-6 ps-4">
                            <span class="bi-label text-white-50">ROI Margin</span>
                            @php
                                $profit = $product->selling_price - $product->purchase_price;
                                $margin = ($product->selling_price > 0) ? ($profit / $product->selling_price) * 100 : 0;
                            @endphp
                            <h3 class="fw-bold mb-0 {{ $margin > 15 ? 'text-success' : 'text-warning' }}">
                                {{ number_format($margin, 1) }}%
                            </h3>
                        </div>
                    </div>
                </div>

                <div class="card card-modern mt-4 p-4 text-center">
                    <span class="bi-label mb-3 d-block">Inventory Trace</span>
                    <div class="d-inline-block p-3 bg-white border rounded-4 shadow-sm">
                        <img src="https://chart.googleapis.com/chart?chs=150x150&cht=qr&chl={{ urlencode($product->sku) }}&choe=UTF-8"
                             style="width: 120px; height: 120px;">
                    </div>
                    <p class="text-muted small mt-3 mb-0">System Node: {{ $product->sku }}</p>
                </div>
            </div>

            <div class="col-xl-8 col-lg-7">
                <div class="card card-modern mb-4 p-4">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-2">
                                <span class="health-ring me-2 {{ $product->stock <= $product->alert_quantity ? 'text-danger bg-danger' : 'text-success bg-success' }}"></span>
                                <span class="fw-bold text-dark text-uppercase small">
                                    {{ $product->stock <= $product->alert_quantity ? 'Reorder Required' : 'Stock Healthy' }}
                                </span>
                            </div>
                            <h1 class="fw-bold text-dark mb-0 display-5">{{ number_format($product->stock) }}
                                <span class="fs-4 fw-light text-muted">{{ $product->unit?->name ?? 'Units' }}</span>
                            </h1>
                        </div>
                        <div class="col-md-6 border-start ps-4">
                            <span class="bi-label d-block mb-2">Inventory Capacity</span>
                            <div class="progress mb-2" style="height: 8px; border-radius: 10px;">
                                @php $fill = ($product->max_stock > 0) ? ($product->stock / $product->max_stock) * 100 : 50; @endphp
                                <div class="progress-bar bg-primary" style="width: {{ min($fill, 100) }}%"></div>
                            </div>
                            <div class="d-flex justify-content-between small">
                                <span class="text-muted">Min: {{ $product->alert_quantity }}</span>
                                <span class="fw-bold text-dark">Limit: {{ $product->max_stock ?? '∞' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card card-modern">
                    <div class="card-header bg-transparent border-0 px-4 pt-4">
                        <ul class="nav nav-pills nav-pills-modern gap-2" id="intelTabs">
                            <li class="nav-item">
                                <a class="nav-link active" data-bs-toggle="pill" href="#specs">Specifications</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="pill" href="#logistics">Logistics</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="pill" href="#lifecycle">Audit</a>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body p-4">
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="specs">
                                <div class="row g-4">
                                    <div class="col-md-4">
                                        <span class="bi-label">Category</span>
                                        <div class="bi-value mt-1">{{ $product->category?->name ?? 'N/A' }}</div>
                                    </div>
                                    <div class="col-md-4">
                                        <span class="bi-label">Brand</span>
                                        <div class="bi-value mt-1">{{ $product->brand?->name ?? 'N/A' }}</div>
                                    </div>
                                    <div class="col-md-4">
                                        <span class="bi-label">Tax Class</span>
                                        <div class="bi-value mt-1">{{ $product->tax?->name ?? 'None' }}</div>
                                    </div>
                                    <div class="col-12 mt-4">
                                        <div class="p-4 rounded-4 border bg-light bg-opacity-50">
                                            <span class="bi-label d-block mb-2">Description</span>
                                            <p class="text-secondary mb-0">{{ $product->description ?? 'No data provided.' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="logistics">
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <div class="p-3 rounded-4 border">
                                            <span class="bi-label d-block mb-2">Location</span>
                                            <div class="fw-bold">{{ $product->warehouse?->name ?? 'Main Repository' }}</div>
                                            <small class="text-muted">Rack: {{ $product->rack_number ?? 'N/A' }}</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="p-3 rounded-4 border">
                                            <span class="bi-label d-block mb-2">Batch Info</span>
                                            <div class="fw-bold">BN: {{ $product->batch_number ?? 'N/A' }}</div>
                                            <small class="{{ $product->expiry_date && $product->expiry_date < now() ? 'text-danger' : 'text-primary' }}">
                                                Expires: {{ $product->expiry_date ?? 'Indefinite' }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="lifecycle">
                                <div class="p-2">
                                    <div class="d-flex mb-4">
                                        <div class="me-3 text-primary"><i class="bx bxs-circle"></i></div>
                                        <div>
                                            <span class="fw-bold d-block">Creation</span>
                                            <small class="text-muted">{{ $product->created_at->format('M d, Y H:i') }}</small>
                                        </div>
                                    </div>
                                    <div class="d-flex">
                                        <div class="me-3 text-warning"><i class="bx bxs-circle"></i></div>
                                        <div>
                                            <span class="fw-bold d-block">Last Modification</span>
                                            <small class="text-muted">{{ $product->updated_at->diffForHumans() }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
