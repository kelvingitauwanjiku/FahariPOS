@extends('layouts.app')

@section('title', 'Inventory Intelligence | Stock Adjustment')

@section('content')
<style>
    :root {
        --erp-danger: #ef4444;
        --erp-success: #10b981;
        --erp-bg: #f4f7fe;
        --glass-white: rgba(255, 255, 255, 0.9);
    }

    .page-content { background: var(--erp-bg); min-height: 100vh; font-family: 'Inter', sans-serif; }

    .adjustment-card {
        border-radius: 35px;
        border: none;
        background: var(--glass-white);
        backdrop-filter: blur(15px);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
    }

    .product-preview-box {
        background: #ffffff;
        border-radius: 28px;
        border: 2px dashed #e2e8f0;
        transition: all 0.4s ease;
        min-height: 400px;
    }

    .form-control-intel {
        background: #f8fafc !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 18px !important;
        padding: 15px 20px !important;
        transition: 0.3s;
    }

    .form-control-intel:focus {
        background: #fff !important;
        border-color: #4361ee !important;
        box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.1) !important;
    }

    .stat-monitor {
        border-radius: 20px;
        padding: 20px;
        background: #f8fafc;
        border: 1px solid #edf2f7;
    }

    .pulse-warning {
        animation: pulse-red 2s infinite;
    }

    @keyframes pulse-red {
        0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4); }
        70% { box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); }
        100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
    }

    .letter-spacing-1 { letter-spacing: 1px; }
    .fw-black { font-weight: 900; }
</style>

<div class="page-content py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-11">

                {{-- Header Section --}}
                <div class="d-flex justify-content-between align-items-end mb-5">
                    <div>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-2">
                                <li class="breadcrumb-item"><a href="{{ route('product-adjustments.index') }}" class="text-decoration-none">Ledger</a></li>
                                <li class="breadcrumb-item active">New Entry</li>
                            </ol>
                        </nav>
                        <h2 class="fw-black text-dark mb-0">Stock <span class="text-primary">Adjustment</span></h2>
                        <p class="text-muted mb-0">Operational Node: {{ Auth::user()->name }}</p>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-white text-dark shadow-sm rounded-pill px-3 py-2 border">
                            <i class="bx bx-calendar me-1"></i> {{ date('D, d M Y') }}
                        </span>
                    </div>
                </div>

                <form action="{{ route('product-adjustments.store') }}" method="POST" id="adjustmentForm">
                    @csrf
                    <div class="card adjustment-card p-4 p-md-5">
                        <div class="row g-5">

                            {{-- Input Column --}}
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="form-label fw-bold text-uppercase small letter-spacing-1 text-muted">1. Select Inventory Node</label>
                                    <select name="product_id" id="productSelector" class="form-select form-control-intel" required onchange="updateProductContext()">
                                        <option value="" selected disabled>Begin typing product name...</option>
                                        @foreach($products as $product)
                                            <option value="{{ $product->id }}"
                                                    data-stock="{{ $product->stock }}"
                                                    data-unit="{{ $product->unit->name ?? 'Units' }}"
                                                    data-image="{{ $product->image ? asset('storage/'.$product->image) : 'https://ui-avatars.com/api/?name='.urlencode($product->name).'&background=random' }}"
                                                    data-sku="{{ $product->sku }}"
                                                    data-name="{{ $product->name }}">
                                                {{ $product->name }} — ({{ $product->sku }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-bold text-uppercase small letter-spacing-1 text-muted">2. Adjustment Delta</label>
                                    <div class="input-group">
                                        <span class="input-group-text border-0 bg-light rounded-start-4 px-3">
                                            <i class="bx bx-transfer-alt"></i>
                                        </span>
                                        <input type="number" name="quantity_change" id="qtyInput" class="form-control form-control-intel rounded-start-0"
                                               placeholder="Enter value (e.g. -5 for damage, 10 for restock)" required oninput="liveCalculate()">
                                    </div>
                                    <div class="mt-2 d-flex justify-content-between px-1">
                                        <small class="text-muted">Negative = Loss/Damage</small>
                                        <small class="text-muted">Positive = Addition</small>
                                    </div>
                                </div>

                                <div class="mb-0">
                                    <label class="form-label fw-bold text-uppercase small letter-spacing-1 text-muted">3. Authorization Reason</label>
                                    <textarea name="reason" class="form-control form-control-intel" rows="4"
                                              placeholder="Required: State the reason for this adjustment (e.g., Annual Audit, Expired Batch, Received Shipment)"></textarea>
                                </div>
                            </div>

                            {{-- Intelligence / Preview Column --}}
                            <div class="col-md-6">
                                <div class="product-preview-box p-4 d-flex flex-column align-items-center justify-content-center shadow-inner">

                                    {{-- Placeholder State --}}
                                    <div id="emptyState" class="text-center">
                                        <div class="bg-light rounded-circle mb-3 d-inline-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                                            <i class="bx bx-barcode-reader display-4 text-muted"></i>
                                        </div>
                                        <h5 class="fw-bold text-muted">Awaiting Selection</h5>
                                        <p class="small text-muted px-4">Select a product to initialize the real-time stock projection engine.</p>
                                    </div>

                                    {{-- Active Selection State --}}
                                    <div id="contextState" class="d-none w-100 h-100 d-flex flex-column">
                                        <div class="text-center mb-4">
                                            <img id="previewImg" src="" class="img-fluid rounded-4 mb-3 shadow-sm border" style="height: 140px; width: 140px; object-fit: cover;">
                                            <h4 id="previewName" class="fw-black text-dark mb-0"></h4>
                                            <span id="previewSKU" class="badge bg-primary-subtle text-primary rounded-pill px-3"></span>
                                        </div>

                                        <div class="mt-auto">
                                            <div class="row g-3">
                                                <div class="col-6">
                                                    <div class="stat-monitor text-center">
                                                        <span class="d-block text-muted small fw-bold mb-1 uppercase">Current</span>
                                                        <h3 class="mb-0 fw-black text-dark" id="currentStock">0</h3>
                                                        <small class="text-muted" id="unitType"></small>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div id="projectionBox" class="stat-monitor text-center border-primary border-opacity-25" style="background: #fff;">
                                                        <span class="d-block text-muted small fw-bold mb-1 uppercase">Projected</span>
                                                        <h3 class="mb-0 fw-black" id="projectedStock">0</h3>
                                                        <small class="text-muted" id="unitType2"></small>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- Safety Alerts --}}
                                            <div id="warningAlert" class="alert alert-danger mt-4 rounded-4 pulse-warning d-none border-0 shadow-sm">
                                                <div class="d-flex align-items-center">
                                                    <i class="bx bxs-error-alt fs-3 me-2"></i>
                                                    <div>
                                                        <strong class="d-block">CRITICAL: Negative Inventory</strong>
                                                        <small>This adjustment results in a stock deficit.</small>
                                                    </div>
                                                </div>
                                            </div>

                                            <div id="successAlert" class="alert alert-success mt-4 rounded-4 d-none border-0 shadow-sm">
                                                <div class="d-flex align-items-center text-success">
                                                    <i class="bx bxs-check-shield fs-3 me-2"></i>
                                                    <div>
                                                        <strong class="d-block">Valid Stock Delta</strong>
                                                        <small>Inventory levels remain within safe bounds.</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            {{-- Actions --}}
                            <div class="col-12 mt-4">
                                <div class="d-flex justify-content-between align-items-center bg-light p-4 rounded-4">
                                    <div class="d-none d-md-block">
                                        <p class="mb-0 text-muted small"><i class="bx bx-info-circle me-1"></i> Changes will be logged in the system audit trail with your user ID.</p>
                                    </div>
                                    <div class="d-flex gap-3">
                                        <button type="reset" class="btn btn-link text-muted text-decoration-none fw-bold" onclick="location.reload()">Reset Engine</button>
                                        <button type="submit" class="btn btn-primary rounded-pill px-5 py-3 fw-bold shadow-lg d-flex align-items-center">
                                            Commit Change <i class="bx bx-right-arrow-alt ms-2"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
    function updateProductContext() {
        const select = document.getElementById('productSelector');
        const option = select.options[select.selectedIndex];

        if(!option.value) return;

        // Transitions
        document.getElementById('emptyState').classList.add('d-none');
        document.getElementById('contextState').classList.remove('d-none');
        document.getElementById('contextState').classList.add('animate__animated', 'animate__fadeIn');

        // Data Injection
        document.getElementById('previewImg').src = option.dataset.image;
        document.getElementById('previewName').innerText = option.dataset.name;
        document.getElementById('previewSKU').innerText = 'ID: ' + option.dataset.sku;
        document.getElementById('currentStock').innerText = option.dataset.stock;
        document.getElementById('unitType').innerText = option.dataset.unit;
        document.getElementById('unitType2').innerText = option.dataset.unit;

        liveCalculate();
    }

    function liveCalculate() {
        const select = document.getElementById('productSelector');
        const option = select.options[select.selectedIndex];
        if(!option.value) return;

        const current = parseInt(option.dataset.stock);
        const change = parseInt(document.getElementById('qtyInput').value) || 0;
        const projected = current + change;

        const projectedEl = document.getElementById('projectedStock');
        const boxEl = document.getElementById('projectionBox');
        const warnEl = document.getElementById('warningAlert');
        const succEl = document.getElementById('successAlert');

        projectedEl.innerText = projected;

        // Real-time Logic Styling
        if (projected < 0) {
            projectedEl.style.color = 'var(--erp-danger)';
            boxEl.style.background = '#fef2f2';
            boxEl.style.borderColor = 'var(--erp-danger)';
            warnEl.classList.remove('d-none');
            succEl.classList.add('d-none');
        } else {
            projectedEl.style.color = (change >= 0) ? 'var(--erp-success)' : '#1e293b';
            boxEl.style.background = (change >= 0) ? '#f0fdf4' : '#fff';
            boxEl.style.borderColor = (change >= 0) ? 'var(--erp-success)' : '#edf2f7';
            warnEl.classList.add('d-none');

            if(change !== 0) {
                succEl.classList.remove('d-none');
            }
        }
    }
</script>
@endsection

@endsection
