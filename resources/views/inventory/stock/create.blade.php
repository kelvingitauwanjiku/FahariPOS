@extends('layouts.app')

@section('title', 'Add Stock Count')

@section('content')

<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.95);
        --primary-gradient: linear-gradient(135deg, #6366f1 0%, #4338ca 100%);
        --input-focus: #6366f1;
    }

    .page-content { background: #f8fafc; min-height: 100vh; padding: 25px; }

    /* Premium Form Styling */
    .form-card {
        border: none;
        border-radius: 24px;
        background: #fff;
        box-shadow: 0 10px 40px rgba(0,0,0,0.03);
    }

    .form-section-title {
        font-size: 0.75rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: #94a3b8;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
    }

    .form-section-title::after {
        content: "";
        flex: 1;
        height: 1px;
        background: #f1f5f9;
        margin-left: 15px;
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
        background: var(--primary-gradient);
        border-radius: 24px;
        padding: 30px;
        color: white;
        height: 100%;
        position: sticky;
        top: 25px;
        overflow: hidden;
    }

    .intelligence-panel::before {
        content: "";
        position: absolute;
        top: -50px;
        right: -50px;
        width: 150px;
        height: 150px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
    }

    .stat-box {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 20px;
        border: 1px solid rgba(255,255,255,0.1);
    }

    .variance-indicator {
        font-size: 2.5rem;
        font-weight: 800;
        margin: 10px 0;
    }

    .status-pill {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 10px;
        font-size: 0.7rem;
        font-weight: 700;
        background: white;
        color: #4338ca;
    }

</style>

<div class="page-content">
    {{-- Breadcrumb/Header --}}
    <div class="row align-items-center mb-4">
        <div class="col">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="{{ route('stock-counts.index') }}" class="text-decoration-none">Stock Counts</a></li>
                    <li class="breadcrumb-item active">New Reconciliation</li>
                </ol>
            </nav>
            <h2 class="fw-bold text-dark">Add Physical Count</h2>
        </div>
        <div class="col-auto">
            <a href="{{ route('stock-counts.index') }}" class="btn btn-light rounded-pill px-4 border shadow-sm">
                <i class="bx bx-arrow-back me-1"></i> Cancel
            </a>
        </div>
    </div>

    <form action="{{ route('stock-counts.store') }}" method="POST" id="auditForm">
        @csrf
        <div class="row g-4">
            {{-- Left Side: The Form --}}
            <div class="col-lg-7">
                <div class="card form-card p-4 p-md-5">

                    <div class="form-section-title">Reconciliation Details</div>

                    <div class="row g-4">
                        {{-- Product --}}
                        <div class="col-12">
                            <label class="form-label fw-bold small">Select Product <span class="text-danger">*</span></label>
                            <select name="product_id" id="product_id" class="form-select input-premium @error('product_id') is-invalid @enderror" required>
                                <option value="" selected disabled>Search product...</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}"
                                            data-stock="{{ $product->stock }}"
                                            data-sku="{{ $product->sku }}"
                                            {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                        {{ $product->name }} ({{ $product->sku }})
                                    </option>
                                @endforeach
                            </select>
                            @error('product_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Warehouse --}}
                        <div class="col-12">
                            <label class="form-label fw-bold small">Warehouse Location</label>
                            <select name="warehouse_id" class="form-select input-premium">
                                <option value="">Main Warehouse (Default)</option>
                                @foreach ($warehouses as $warehouse)
                                    <option value="{{ $warehouse->id }}" {{ old('warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                        {{ $warehouse->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Physical Stock --}}
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Actual Counted Stock <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0" style="border-radius: 12px 0 0 12px;"><i class="bx bx-calculator"></i></span>
                                <input type="number" name="physical_stock" id="physical_stock" min="0"
                                    class="form-control input-premium border-start-0 @error('physical_stock') is-invalid @enderror"
                                    style="border-radius: 0 12px 12px 0;"
                                    value="{{ old('physical_stock') }}" placeholder="0" required>
                            </div>
                            @error('physical_stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Counted At (Visual Only) --}}
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Audit Timestamp</label>
                            <input type="text" class="form-control input-premium bg-light" value="{{ now()->format('d M Y, H:i') }}" readonly>
                        </div>

                        {{-- Notes --}}
                        <div class="col-12">
                            <label class="form-label fw-bold small">Audit Observations</label>
                            <textarea name="notes" rows="4" class="form-control input-premium" placeholder="Example: 2 units were found damaged, 1 unit misplaced in aisle B...">{{ old('notes') }}</textarea>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-lg">
                                <i class="bx bx-save me-2"></i> Commit Audit Record
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Side: The Intelligence --}}
            <div class="col-lg-5">
                <div class="intelligence-panel">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0">Audit Intelligence</h5>
                        <i class="bx bx-chip fs-3 opacity-50"></i>
                    </div>

                    <div class="stat-box">
                        <small class="text-white-50 text-uppercase fw-bold">Calculated Variance</small>
                        <div class="variance-indicator" id="var-val">0</div>
                        <div class="status-pill" id="var-status">Select a product</div>
                    </div>

                    <div class="row g-3">
                        <div class="col-6">
                            <div class="stat-box mb-0">
                                <small class="text-white-50 d-block">System Record</small>
                                <span class="fs-4 fw-bold" id="sys-val">0</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-box mb-0">
                                <small class="text-white-50 d-block">Physical Entry</small>
                                <span class="fs-4 fw-bold" id="phys-val">0</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 p-3 border border-white-50 rounded-4">
                        <div class="d-flex">
                            <i class="bx bx-info-circle me-2 fs-4"></i>
                            <small class="opacity-75">
                                Pro-Tip: If the physical count is lower than the system, it will be logged as a **Stock Loss**. If higher, it is a **Stock Gain**.
                            </small>
                        </div>
                    </div>

                    {{-- Dynamic Visual Chart Placeholder --}}
                    <div class="mt-auto pt-5 text-center opacity-25">
                        <i class="bx bx-bar-chart-alt-2" style="font-size: 80px;"></i>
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

        // Displays
        const sysVal = document.getElementById('sys-val');
        const physVal = document.getElementById('phys-val');
        const varVal = document.getElementById('var-val');
        const varStatus = document.getElementById('var-status');

        function calculateAudit() {
            const selected = productSelect.options[productSelect.selectedIndex];
            const systemStock = parseInt(selected.getAttribute('data-stock')) || 0;
            const physicalStock = parseInt(physicalInput.value) || 0;
            const variance = physicalStock - systemStock;

            // Update UI
            sysVal.textContent = systemStock;
            physVal.textContent = physicalStock;
            varVal.textContent = (variance > 0 ? '+' : '') + variance;

            if (variance === 0) {
                varStatus.textContent = "✅ PERFECT MATCH";
                varStatus.style.background = "#ffffff";
                varStatus.style.color = "#059669";
            } else if (variance < 0) {
                varStatus.textContent = "⚠️ STOCK DEFICIT (LOSS)";
                varStatus.style.background = "#fee2e2";
                varStatus.style.color = "#dc2626";
            } else {
                varStatus.textContent = "📈 STOCK SURPLUS (GAIN)";
                varStatus.style.background = "#d1fae5";
                varStatus.style.color = "#059669";
            }
        }

        productSelect.addEventListener('change', calculateAudit);
        physicalInput.addEventListener('input', calculateAudit);
    });
</script>
@endsection
