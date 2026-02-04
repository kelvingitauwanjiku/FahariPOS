@extends('layouts.app')

@section('title', 'Edit Stock Audit')

@section('content')

<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.95);
        --warning-gradient: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        --input-focus: #6366f1;
    }

    .page-content { background: #f8fafc; min-height: 100vh; padding: 25px; }

    /* Premium Form Styling */
    .form-card {
        border: none;
        border-radius: 24px;
        background: #fff;
        box-shadow: 0 10px 40px rgba(0,0,0,0.03);
        border-top: 5px solid #f59e0b; /* Warning color to indicate editing mode */
    }

    .input-premium {
        border: 2px solid #f1f5f9;
        border-radius: 12px;
        padding: 12px 15px;
        font-weight: 500;
        transition: all 0.3s;
    }

    .input-premium:focus {
        border-color: var(--input-focus);
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        background: #fff;
    }

    /* Intelligence Panel (Right Column) */
    .intelligence-panel {
        background: var(--warning-gradient);
        border-radius: 24px;
        padding: 30px;
        color: white;
        height: 100%;
        position: sticky;
        top: 25px;
    }

    .stat-box {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        border-radius: 16px;
        padding: 15px;
        margin-bottom: 15px;
        border: 1px solid rgba(255,255,255,0.1);
    }

    .status-pill {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 10px;
        font-size: 0.7rem;
        font-weight: 800;
        background: white;
        color: #d97706;
        text-transform: uppercase;
    }
</style>

<div class="page-content">
    {{-- Header --}}
    <div class="row align-items-center mb-4">
        <div class="col">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="{{ route('stock-counts.index') }}" class="text-decoration-none">Stock Counts</a></li>
                    <li class="breadcrumb-item active">Edit Audit #{{ $stockCount->id }}</li>
                </ol>
            </nav>
            <h2 class="fw-bold text-dark">Adjust Audit Record</h2>
        </div>
    </div>

    <form action="{{ route('stock-counts.update', $stockCount->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-4">
            {{-- Left Side: Editing Form --}}
            <div class="col-lg-7">
                <div class="card form-card p-4 p-md-5">

                    <div class="alert alert-warning border-0 rounded-4 d-flex align-items-center mb-4">
                        <i class="bx bxs-info-circle me-3 fs-3"></i>
                        <div>
                            <span class="fw-bold d-block">Modification Mode</span>
                            <small>You are editing an existing audit. This will update the historical discrepancy log.</small>
                        </div>
                    </div>

                    <div class="row g-4">
                        {{-- Product (Disabled in Edit usually, but keeping as per your controller) --}}
                        <div class="col-12">
                            <label class="form-label fw-bold small text-muted">Product Under Audit</label>
                            <select name="product_id" id="product_id" class="form-select input-premium" required>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}"
                                            data-stock="{{ $product->stock }}"
                                            {{ $stockCount->product_id == $product->id ? 'selected' : '' }}>
                                        {{ $product->name }} (System: {{ $product->stock }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Warehouse --}}
                        <div class="col-12">
                            <label class="form-label fw-bold small text-muted">Warehouse</label>
                            <select name="warehouse_id" class="form-select input-premium">
                                <option value="">Main Warehouse</option>
                                @foreach ($warehouses as $warehouse)
                                    <option value="{{ $warehouse->id }}" {{ $stockCount->warehouse_id == $warehouse->id ? 'selected' : '' }}>
                                        {{ $warehouse->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Physical Stock --}}
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">New Counted Quantity</label>
                            <input type="number" name="physical_stock" id="physical_stock"
                                class="form-control input-premium @error('physical_stock') is-invalid @enderror"
                                value="{{ old('physical_stock', $stockCount->physical_stock) }}" required>
                            @error('physical_stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Original Auditor --}}
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted">Original Auditor</label>
                            <input type="text" class="form-control input-premium bg-light" value="{{ $stockCount->user->name }}" readonly>
                        </div>

                        {{-- Notes --}}
                        <div class="col-12">
                            <label class="form-label fw-bold small text-muted">Revision Notes</label>
                            <textarea name="notes" rows="4" class="form-control input-premium" placeholder="Reason for change...">{{ old('notes', $stockCount->notes) }}</textarea>
                        </div>

                        <div class="col-12 d-flex gap-3">
                            <button type="submit" class="btn btn-warning flex-grow-1 py-3 rounded-pill fw-bold shadow-sm text-white">
                                <i class="bx bx-refresh me-2"></i> Update Record
                            </button>
                            <a href="{{ route('stock-counts.index') }}" class="btn btn-light px-4 rounded-pill border fw-bold">Cancel</a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Side: Comparative Intelligence --}}
            <div class="col-lg-5">
                <div class="intelligence-panel shadow-lg">
                    <h5 class="fw-bold mb-4 d-flex align-items-center">
                        <i class="bx bx-git-compare me-2"></i> Reconciliation Change
                    </h5>

                    <div class="stat-box">
                        <small class="text-white-50 text-uppercase fw-bold d-block mb-1">Live Variance</small>
                        <h1 class="fw-bold mb-2" id="var-val">0</h1>
                        <div class="status-pill" id="var-status">Calculating...</div>
                    </div>

                    <div class="stat-box">
                        <div class="row text-center">
                            <div class="col-6 border-end border-white-50">
                                <small class="text-white-50 d-block">System</small>
                                <span class="fs-4 fw-bold" id="sys-val">0</span>
                            </div>
                            <div class="col-6">
                                <small class="text-white-50 d-block">New Physical</small>
                                <span class="fs-4 fw-bold" id="phys-val">0</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <div class="p-3 rounded-4 bg-black bg-opacity-10">
                            <h6 class="fw-bold small mb-2"><i class="bx bx-history me-1"></i> Snapshot at creation:</h6>
                            <div class="d-flex justify-content-between small opacity-75">
                                <span>Original Count:</span>
                                <span class="fw-bold">{{ $stockCount->physical_stock }}</span>
                            </div>
                            <div class="d-flex justify-content-between small opacity-75">
                                <span>Original Variance:</span>
                                <span class="fw-bold">{{ $stockCount->physical_stock - $stockCount->system_stock }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 text-center opacity-25">
                        <i class="bx bx-edit" style="font-size: 100px;"></i>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const productSelect = document.getElementById('product_id');
        const physicalInput = document.getElementById('physical_stock');
        const sysVal = document.getElementById('sys-val');
        const physVal = document.getElementById('phys-val');
        const varVal = document.getElementById('var-val');
        const varStatus = document.getElementById('var-status');

        function updateEditIntelligence() {
            const selected = productSelect.options[productSelect.selectedIndex];
            const systemStock = parseInt(selected.getAttribute('data-stock')) || 0;
            const physicalStock = parseInt(physicalInput.value) || 0;
            const variance = physicalStock - systemStock;

            sysVal.textContent = systemStock;
            physVal.textContent = physicalStock;
            varVal.textContent = (variance > 0 ? '+' : '') + variance;

            if (variance === 0) {
                varStatus.textContent = "Perfect Match";
                varStatus.style.color = "#059669";
            } else if (variance < 0) {
                varStatus.textContent = "Stock Deficit";
                varStatus.style.color = "#dc2626";
            } else {
                varStatus.textContent = "Stock Surplus";
                varStatus.style.color = "#059669";
            }
        }

        productSelect.addEventListener('change', updateEditIntelligence);
        physicalInput.addEventListener('input', updateEditIntelligence);
        updateEditIntelligence(); // Run on load
    });
</script>
@endsection
