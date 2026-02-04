@extends('layouts.app')

@section('title', 'Adjustment Intelligence | #' . $productAdjustment->id)

@section('content')
<style>
    :root {
        --erp-bg: #f4f7fe;
        --glass-white: rgba(255, 255, 255, 0.9);
        --accent-primary: #4361ee;
    }
    .page-content { background: var(--erp-bg); min-height: 100vh; font-family: 'Inter', sans-serif; }

    /* Advanced Card Design */
    .audit-card {
        border: none; border-radius: 35px; background: var(--glass-white);
        backdrop-filter: blur(15px); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    /* Transformation Visualizer */
    .transformation-engine {
        background: #1e293b; border-radius: 30px; padding: 40px; color: white;
        position: relative; overflow: hidden;
    }
    .transformation-engine::before {
        content: ''; position: absolute; top: 0; right: 0;
        width: 100%; height: 100%; background: linear-gradient(45deg, transparent, rgba(67, 97, 238, 0.1));
    }

    .node-circle {
        width: 100px; height: 100px; border-radius: 50%; background: rgba(255,255,255,0.05);
        border: 2px dashed rgba(255,255,255,0.2); display: flex; flex-direction: column;
        align-items: center; justify-content: center; z-index: 1;
    }
    .node-value { font-size: 1.8rem; font-weight: 900; line-height: 1; }
    .node-label { font-size: 0.65rem; text-transform: uppercase; letter-spacing: 1px; opacity: 0.6; }

    .delta-pill {
        padding: 12px 25px; border-radius: 50px; font-weight: 900; font-size: 1.2rem;
        box-shadow: 0 10px 20px rgba(0,0,0,0.2); z-index: 2;
    }

    /* Data Grid */
    .info-tile {
        padding: 20px; border-radius: 20px; background: #f8fafc; border: 1px solid #edf2f7;
        transition: 0.3s; height: 100%;
    }
    .info-tile:hover { background: #fff; border-color: var(--accent-primary); transform: translateY(-5px); }
    .tile-label { font-size: 0.7rem; font-weight: 800; color: #94a3b8; text-transform: uppercase; margin-bottom: 8px; display: block; }
    .tile-value { font-weight: 700; color: #1e293b; font-size: 0.95rem; }

    .image-orbit {
        width: 80px; height: 80px; object-fit: cover; border-radius: 18px;
        border: 3px solid #fff; box-shadow: 0 5px 15px rgba(0,0,0,0.08); transition: 0.3s;
    }
    .image-orbit:hover { transform: scale(1.1) rotate(3deg); z-index: 10; }

    @media print {
        .btn-action-group, .navbar, .sidebar { display: none !important; }
        .audit-card { box-shadow: none !important; border: 1px solid #eee !important; }
    }
</style>

<div class="page-content py-5">
    <div class="container">

        {{-- Superior Header --}}
        <div class="d-flex justify-content-between align-items-end mb-4 btn-action-group">
            <div>
                <h2 class="fw-black text-dark mb-0">Audit <span class="text-primary">Intelligence</span></h2>
                <p class="text-muted mb-0">Record UUID: {{ strtoupper(substr(md5($productAdjustment->id), 0, 8)) }}</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('product-adjustments.index') }}" class="btn btn-white rounded-pill px-4 fw-bold border shadow-sm">
                    <i class="bx bx-chevron-left"></i> Ledger
                </a>
                <button onclick="window.print()" class="btn btn-white rounded-pill px-4 fw-bold border shadow-sm">
                    <i class="bx bx-printer"></i>
                </button>
                <a href="{{ route('product-adjustments.edit', $productAdjustment->id) }}" class="btn btn-warning rounded-pill px-4 fw-bold shadow-sm">
                    <i class="bx bx-edit-alt"></i> Edit Entry
                </a>
            </div>
        </div>

        <div class="card audit-card">
            <div class="card-body p-4 p-md-5">

                {{-- Phase 1: The Transformation Engine --}}
                <div class="transformation-engine mb-5 shadow-lg">
                    <div class="row align-items-center">
                        <div class="col-md-4 text-center text-md-start mb-4 mb-md-0">
                            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 mb-2">Verified Transaction</span>
                            <h3 class="fw-black mb-1">Stock Flux Report</h3>
                            <p class="small opacity-75 mb-0">{{ $productAdjustment->adjusted_at?->format('F d, Y • H:i A') }}</p>
                        </div>
                        <div class="col-md-8">
                            <div class="d-flex align-items-center justify-content-center gap-3 gap-md-5">
                                <div class="node-circle">
                                    <span class="node-label">Prior</span>
                                    <span class="node-value">{{ $productAdjustment->old_stock }}</span>
                                </div>

                                <div class="delta-pill {{ $productAdjustment->quantity_change > 0 ? 'bg-success' : 'bg-danger' }}">
                                    {{ $productAdjustment->quantity_change > 0 ? '+' : '' }}{{ $productAdjustment->quantity_change }}
                                </div>

                                <div class="node-circle" style="background: rgba(67, 97, 238, 0.2); border-style: solid; border-color: var(--accent-primary);">
                                    <span class="node-label text-primary opacity-100">Final</span>
                                    <span class="node-value text-white">{{ $productAdjustment->new_stock }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Phase 2: Metadata Intelligence --}}
                <div class="row g-4 mb-5">
                    <div class="col-md-7">
                        <h5 class="fw-black text-dark mb-4 d-flex align-items-center">
                            <i class="bx bx-package me-2 text-primary"></i> Product Core Analytics
                        </h5>
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="info-tile">
                                    <span class="tile-label">Product Name</span>
                                    <span class="tile-value">{{ $productAdjustment->product?->name }}</span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="info-tile">
                                    <span class="tile-label">Stock Keeping Unit (SKU)</span>
                                    <span class="tile-value text-primary">{{ $productAdjustment->product?->sku }}</span>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="info-tile">
                                    <span class="tile-label">Category</span>
                                    <span class="tile-value">{{ $productAdjustment->product?->category?->name ?? 'N/A' }}</span>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="info-tile">
                                    <span class="tile-label">Brand</span>
                                    <span class="tile-value">{{ $productAdjustment->product?->brand?->name ?? 'N/A' }}</span>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="info-tile">
                                    <span class="tile-label">Unit</span>
                                    <span class="tile-value">{{ $productAdjustment->product?->unit?->name ?? 'Units' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-5">
                        <h5 class="fw-black text-dark mb-4 d-flex align-items-center">
                            <i class="bx bx-shield-quarter me-2 text-primary"></i> Compliance & Auth
                        </h5>
                        <div class="info-tile mb-3">
                            <span class="tile-label">Adjusted By</span>
                            <div class="d-flex align-items-center mt-2">
                                <div class="avatar-sm bg-primary text-white rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px; font-weight: bold;">
                                    {{ strtoupper(substr($productAdjustment->user?->name, 0, 2)) }}
                                </div>
                                <span class="tile-value">{{ $productAdjustment->user?->name }}</span>
                            </div>
                        </div>
                        <div class="info-tile">
                            <span class="tile-label">Official Justification</span>
                            <p class="tile-value text-muted mb-0" style="font-style: italic;">
                                "{{ $productAdjustment->reason ?? 'No reason stated for this manual adjustment.' }}"
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Phase 3: Visual Evidence --}}
                <div class="mt-4">
                    <h5 class="fw-black text-dark mb-4 d-flex align-items-center">
                        <i class="bx bx-images me-2 text-primary"></i> Asset Evidence
                    </h5>
                    <div class="d-flex flex-wrap gap-3 p-4 bg-light rounded-4">
                        @forelse($productAdjustment->product?->images ?? [] as $img)
                            <a href="{{ asset('storage/' . $img->image_path) }}" target="_blank">
                                <img src="{{ asset('storage/' . $img->image_path) }}" class="image-orbit">
                            </a>
                        @empty
                            <div class="text-center w-100 py-4">
                                <i class="bx bx-cloud-off display-4 text-muted opacity-25"></i>
                                <p class="text-muted small mt-2">No visual assets attached to this product node.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>

            {{-- Superior Footer --}}
            <div class="bg-light p-4 d-flex justify-content-between align-items-center">
                <div class="text-muted small">
                    Created: {{ $productAdjustment->created_at->format('d/m/Y') }} |
                    Last Sync: {{ $productAdjustment->updated_at->diffForHumans() }}
                </div>
                <div>
                    <form action="{{ route('product-adjustments.destroy', $productAdjustment->id) }}" method="POST" class="d-inline" onsubmit="return confirm('CRITICAL: Are you sure you want to purge this record?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-link text-danger fw-bold text-decoration-none small">
                            <i class="bx bx-trash-alt"></i> Purge Record
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
