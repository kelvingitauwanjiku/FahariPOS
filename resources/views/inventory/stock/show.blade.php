@extends('layouts.app')

@section('title', 'Audit Summary: #SC-' . $stockCount->id)

@section('content')

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #6366f1 0%, #4338ca 100%);
    }

    .page-content { background: #f8fafc; min-height: 100vh; padding: 25px; }

    /* Main Container Styles */
    .show-container { max-width: 1100px; margin: 0 auto; }

    /* Audit Header Glass */
    .audit-header {
        background: white;
        border-radius: 24px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        margin-bottom: 25px;
        border: 1px solid rgba(255,255,255,0.8);
    }

    /* Reconciliation Visualizer */
    .recon-card {
        background: white;
        border-radius: 24px;
        border: none;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
    }

    .recon-balance {
        background: #f1f5f9;
        padding: 40px;
        display: flex;
        align-items: center;
        justify-content: space-around;
        text-align: center;
    }

    .count-circle {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: white;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        box-shadow: 0 10px 20px rgba(0,0,0,0.05);
    }

    .variance-pill {
        padding: 8px 20px;
        border-radius: 50px;
        font-weight: 800;
        font-size: 0.85rem;
    }

    .audit-sidebar {
        background: white;
        border-radius: 24px;
        padding: 25px;
        height: 100%;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
    }

    .info-label {
        font-size: 0.65rem;
        font-weight: 800;
        text-transform: uppercase;
        color: #94a3b8;
        letter-spacing: 1px;
        margin-bottom: 5px;
    }

    @media print {
        .no-print { display: none !important; }
        .page-content { background: white; padding: 0; }
        .audit-header, .recon-card, .audit-sidebar { box-shadow: none; border: 1px solid #eee; }
    }
</style>

<div class="page-content">
    <div class="show-container">

        {{-- Top Action Bar --}}
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <div>
                <a href="{{ route('stock-counts.index') }}" class="btn btn-light rounded-pill border shadow-sm px-4">
                    <i class="bx bx-left-arrow-alt me-1"></i> Audit Logs
                </a>
            </div>
            <div class="d-flex gap-2">
                <button onclick="window.print()" class="btn btn-dark rounded-pill px-4">
                    <i class="bx bx-printer me-1"></i> Print Summary
                </button>
                <a href="{{ route('stock-counts.edit', $stockCount->id) }}" class="btn btn-primary rounded-pill px-4 shadow">
                    <i class="bx bx-edit-alt me-1"></i> Edit Record
                </a>
                <form action="{{ route('stock-counts.destroy', $stockCount->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Archive this audit record?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger rounded-pill px-4">Archive</button>
                </form>
            </div>
        </div>

        {{-- Header Section --}}
        <div class="audit-header d-flex flex-wrap align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <div class="bg-primary text-white rounded-4 p-3 me-4 shadow-sm">
                    <i class="bx bx-file-find fs-1"></i>
                </div>
                <div>
                    <h2 class="fw-bold mb-1">#SC-{{ str_pad($stockCount->id, 5, '0', STR_PAD_LEFT) }}</h2>
                    <span class="text-muted"><i class="bx bx-calendar me-1"></i> Completed on {{ $stockCount->counted_at->format('M d, Y • h:i A') }}</span>
                </div>
            </div>
            <div class="text-md-end mt-3 mt-md-0">
                @php $diff = $stockCount->physical_stock - $stockCount->system_stock; @endphp
                @if($diff == 0)
                    <span class="badge bg-emerald-100 text-emerald-600 p-2 px-3 rounded-pill fw-bold"><i class="bx bx-check-circle me-1"></i> 100% ACCURATE</span>
                @else
                    <span class="badge bg-orange-100 text-orange-600 p-2 px-3 rounded-pill fw-bold"><i class="bx bx-error-circle me-1"></i> RECONCILIATION REQUIRED</span>
                @endif
            </div>
        </div>

        <div class="row g-4">
            {{-- Main Audit Data --}}
            <div class="col-lg-8">
                <div class="recon-card">
                    {{-- Visualizer --}}
                    <div class="recon-balance">
                        <div>
                            <div class="info-label">System Record</div>
                            <div class="count-circle mx-auto">
                                <h2 class="fw-bold mb-0">{{ $stockCount->system_stock }}</h2>
                                <small class="text-muted">Units</small>
                            </div>
                        </div>

                        <div class="text-center px-3">
                            <div class="info-label">Net Variance</div>
                            <i class="bx bx-transfer-alt text-muted fs-3 mb-2"></i>
                            <div>
                                @if($diff == 0)
                                    <div class="variance-pill bg-white text-success border">MATCH</div>
                                @elseif($diff > 0)
                                    <div class="variance-pill bg-primary text-white">+{{ $diff }} Units</div>
                                @else
                                    <div class="variance-pill bg-danger text-white">{{ $diff }} Units</div>
                                @endif
                            </div>
                        </div>

                        <div>
                            <div class="info-label">Physical Count</div>
                            <div class="count-circle mx-auto border-primary" style="border: 2px solid #6366f1;">
                                <h2 class="fw-bold mb-0 text-primary">{{ $stockCount->physical_stock }}</h2>
                                <small class="text-muted">Units</small>
                            </div>
                        </div>
                    </div>

                    {{-- Observations --}}
                    <div class="p-4 p-md-5">
                        <h5 class="fw-bold mb-4">Audit Observations</h5>
                        <div class="p-4 bg-light rounded-4 border-start border-4 border-primary">
                            <p class="mb-0 fs-5 text-dark italic">
                                "{{ $stockCount->notes ?? 'No specific discrepancies or observations were noted during this count session.' }}"
                            </p>
                        </div>

                        <div class="mt-5">
                            <h6 class="info-label">Financial Reconciliation (Estimated)</h6>
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <div class="p-3 border rounded-4 d-flex align-items-center">
                                        <div class="bg-light p-2 rounded-3 me-3"><i class="bx bx-trending-down fs-4"></i></div>
                                        <div>
                                            <small class="text-muted d-block">Inventory Loss Value</small>
                                            <span class="fw-bold">{{ $diff < 0 ? $setting->currency_symbol ?? '$' : '' }}{{ abs($diff) * ($stockCount->product->cost ?? 0) }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-3 border rounded-4 d-flex align-items-center">
                                        <div class="bg-light p-2 rounded-3 me-3"><i class="bx bx-refresh fs-4"></i></div>
                                        <div>
                                            <small class="text-muted d-block">Accuracy Rate</small>
                                            <span class="fw-bold">{{ $stockCount->system_stock > 0 ? round(($stockCount->physical_stock / $stockCount->system_stock) * 100, 2) : 100 }}%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Audit Metadata Sidebar --}}
            <div class="col-lg-4">
                <div class="audit-sidebar">
                    <h6 class="fw-bold mb-4">Audit Context</h6>

                    <div class="mb-4">
                        <div class="info-label">Product Detail</div>
                        <div class="fw-bold text-dark">{{ $stockCount->product->name ?? 'N/A' }}</div>
                        <small class="text-muted">SKU: {{ $stockCount->product->sku ?? 'N/A' }}</small>
                    </div>

                    <div class="mb-4">
                        <div class="info-label">Storage Location</div>
                        <div class="fw-bold text-dark"><i class="bx bx-map-pin me-1 text-primary"></i> {{ $stockCount->warehouse->name ?? 'Main Warehouse' }}</div>
                    </div>

                    <div class="mb-4">
                        <div class="info-label">Assigned Auditor</div>
                        <div class="d-flex align-items-center mt-2">
                            <div class="avatar-sm bg-indigo-100 text-indigo-600 rounded-circle p-2 me-2">
                                <i class="bx bx-user"></i>
                            </div>
                            <span class="fw-bold">{{ $stockCount->user->name ?? 'Unknown Auditor' }}</span>
                        </div>
                    </div>

                    <hr class="my-4 opacity-50">

                    <div class="bg-light p-3 rounded-4">
                        <small class="text-muted d-block mb-2"><i class="bx bx-info-circle me-1"></i> System Note</small>
                        <p class="small mb-0 text-muted">The system stock value was captured at the exact moment of the audit. Subsequent transactions do not affect this historical snapshot.</p>
                    </div>

                    {{-- Print Only Signatures --}}
                    <div class="d-none d-print-block mt-5 pt-5">
                        <div class="border-top pt-2 mb-4">
                            <small class="text-muted">Auditor Signature</small>
                        </div>
                        <div class="border-top pt-2">
                            <small class="text-muted">Manager Approval</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
