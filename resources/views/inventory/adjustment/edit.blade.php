@extends('layouts.app')

@section('title', 'Refine Adjustment | ' . $productAdjustment->product->name)

@section('content')
<style>
    :root {
        --erp-warning: #f59e0b;
        --erp-bg: #f8fafc;
    }
    .page-content { background: var(--erp-bg); min-height: 100vh; font-family: 'Inter', sans-serif; }

    .edit-card {
        border-radius: 35px;
        border: none;
        background: white;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.05);
    }

    .original-data-box {
        background: #f1f5f9;
        border-radius: 24px;
        border: 1px solid #e2e8f0;
    }

    .form-control-intel {
        background: #ffffff !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 16px !important;
        padding: 12px 18px !important;
    }

    .form-control-intel:focus {
        border-color: var(--erp-warning) !important;
        box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1) !important;
    }

    .stat-monitor {
        border-radius: 18px;
        padding: 15px;
        background: white;
        border: 1px solid #e2e8f0;
    }

    .badge-original { background: #64748b; color: white; border-radius: 8px; padding: 5px 10px; font-size: 0.7rem; }
</style>

<div class="page-content py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-11">

                {{-- Header --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-black text-dark mb-0">Refine <span class="text-warning">Adjustment</span></h2>
                        <p class="text-muted">Modify Entry #{{ $productAdjustment->id }} — Authorized by {{ $productAdjustment->user->name }}</p>
                    </div>
                    <a href="{{ route('product-adjustments.index') }}" class="btn btn-light rounded-pill px-4 fw-bold shadow-sm">
                        <i class="bx bx-arrow-back me-1"></i> Return to Ledger
                    </a>
                </div>

                <form action="{{ route('product-adjustments.update', $productAdjustment->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="card edit-card p-4 p-md-5">
                        <div class="row g-5">

                            {{-- Left Column: Reference Logic --}}
                            <div class="col-md-5">
                                <div class="original-data-box p-4 h-100">
                                    <div class="d-flex align-items-center mb-4">
                                        <img src="{{ $productAdjustment->product->image ? asset('storage/'.$productAdjustment->product->image) : 'https://ui-avatars.com/api/?name='.urlencode($productAdjustment->product->name) }}"
                                             class="rounded-4 me-3 border shadow-sm" style="width: 70px; height: 70px; object-fit: cover;">
                                        <div>
                                            <h5 class="fw-bold mb-0">{{ $productAdjustment->product->name }}</h5>
                                            <small class="text-muted text-uppercase tracking-wider">{{ $productAdjustment->product->sku }}</small>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <span class="badge-original mb-2 d-inline-block">ORIGINAL TRANSACTION</span>
                                        <div class="stat-monitor d-flex justify-content-between align-items-center mb-2">
                                            <span class="small fw-bold text-muted">Delta</span>
                                            <span class="fw-black {{ $productAdjustment->quantity_change > 0 ? 'text-success' : 'text-danger' }}">
                                                {{ $productAdjustment->quantity_change > 0 ? '+' : '' }}{{ $productAdjustment->quantity_change }}
                                            </span>
                                        </div>
                                        <div class="stat-monitor d-flex justify-content-between align-items-center">
                                            <span class="small fw-bold text-muted">Stock Result</span>
                                            <span class="fw-black text-dark">{{ $productAdjustment->new_stock }}</span>
                                        </div>
                                    </div>

                                    <div class="p-3 bg-white bg-opacity-50 rounded-4 border">
                                        <span class="bi-label d-block text-muted small fw-bold mb-2 uppercase">Original Reason</span>
                                        <p class="small text-secondary mb-0">"{{ $productAdjustment->reason ?? 'No reason provided.' }}"</p>
                                    </div>
                                </div>
                            </div>

                            {{-- Right Column: Refinement Form --}}
                            <div class="col-md-7">
                                <div class="mb-4">
                                    <label class="form-label fw-bold text-uppercase small text-muted">Change Target Product</label>
                                    <select name="product_id" id="productSelector" class="form-select form-control-intel" required onchange="liveCalculate()">
                                        @foreach($products as $product)
                                            <option value="{{ $product->id }}"
                                                    data-stock="{{ $product->id == $productAdjustment->product_id ? ($product->stock - $productAdjustment->quantity_change) : $product->stock }}"
                                                    {{ $product->id == $productAdjustment->product_id ? 'selected' : '' }}>
                                                {{ $product->name }} (Current Base: {{ $product->id == $productAdjustment->product_id ? ($product->stock - $productAdjustment->quantity_change) : $product->stock }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-info mt-1 d-block"><i class="bx bx-info-circle"></i> Base stock is calculated by reverting this adjustment first.</small>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-bold text-uppercase small text-muted">New Adjustment Value</label>
                                    <input type="number" name="quantity_change" id="qtyInput" class="form-control form-control-intel"
                                           value="{{ $productAdjustment->quantity_change }}" required oninput="liveCalculate()">
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-bold text-uppercase small text-muted">Update Reason</label>
                                    <textarea name="reason" class="form-control form-control-intel" rows="4">{{ $productAdjustment->reason }}</textarea>
                                </div>

                                <div class="bg-light p-4 rounded-4 border">
                                    <div class="row align-items-center">
                                        <div class="col-6">
                                            <span class="d-block text-muted small fw-bold mb-1">NEW PROJECTED STOCK</span>
                                            <h2 class="mb-0 fw-black" id="projectedStock">--</h2>
                                        </div>
                                        <div class="col-6 text-end">
                                            <div id="warningAlert" class="text-danger d-none animate__animated animate__shakeX">
                                                <i class="bx bxs-error fs-4"></i><br><small class="fw-bold">Negative Stock!</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-5 d-flex gap-3">
                                    <button type="submit" class="btn btn-warning rounded-pill px-5 py-3 fw-bold shadow-lg flex-grow-1">
                                        Update Ledger Entry
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        liveCalculate();
    });

    function liveCalculate() {
        const select = document.getElementById('productSelector');
        const option = select.options[select.selectedIndex];

        const baseStock = parseInt(option.dataset.stock);
        const change = parseInt(document.getElementById('qtyInput').value) || 0;
        const projected = baseStock + change;

        const projectedEl = document.getElementById('projectedStock');
        const warnEl = document.getElementById('warningAlert');

        projectedEl.innerText = projected;

        if (projected < 0) {
            projectedEl.style.color = '#ef4444';
            warnEl.classList.remove('d-none');
        } else {
            projectedEl.style.color = '#1e293b';
            warnEl.classList.add('d-none');
        }
    }
</script>
@endsection
