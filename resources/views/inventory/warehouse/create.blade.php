@extends('layouts.app')

@section('title', 'Establish Warehouse | Logistics Intelligence')

@section('content')

<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.9);
        --logistic-gradient: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%);
        --surface-bg: #f8fafc;
    }

    .page-content { background: var(--surface-bg); min-height: 100vh; padding: 2rem; }

    .card-glass {
        border: none;
        border-radius: 24px;
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        box-shadow: 0 10px 40px rgba(0,0,0,0.03);
    }

    .form-control-modern {
        border-radius: 12px;
        padding: 0.8rem 1.2rem;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        transition: all 0.3s ease;
    }

    .form-control-modern:focus {
        box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.1);
        border-color: #0ea5e9;
    }

    .input-label-caps {
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 1.2px;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 0.6rem;
        display: flex;
        align-items: center;
    }

    .capacity-viz {
        background: #f1f5f9;
        border-radius: 16px;
        padding: 20px;
        text-align: center;
        border: 1px dashed #cbd5e1;
    }

    .code-preview {
        background: #1e293b;
        color: #38bdf8;
        padding: 2px 8px;
        border-radius: 6px;
        font-family: 'Monaco', monospace;
        font-size: 0.9rem;
    }
</style>

<div class="page-content">
    <div class="container-fluid">

        {{-- Header Navigation --}}
        <div class="d-flex align-items-center mb-5">
            <a href="{{ route('warehouses.index') }}" class="btn btn-white btn-sm rounded-circle me-3 shadow-sm" style="width: 42px; height: 42px; display: flex; align-items: center; justify-content: center; background: white;">
                <i class='bx bx-chevron-left fs-3 text-dark'></i>
            </a>
            <div>
                <h4 class="fw-bold text-dark mb-0">Establish New Warehouse</h4>
                <p class="text-muted small mb-0">Register a new logistics node into the global supply chain network.</p>
            </div>
        </div>

        <form action="{{ route('warehouses.store') }}" method="POST" id="warehouseForm">
            @csrf

            <div class="row g-4">
                {{-- Left Column: Primary Details --}}
                <div class="col-xl-8">
                    <div class="card card-glass p-4 p-md-5">
                        <div class="row g-4">
                            <div class="col-md-8">
                                <label class="input-label-caps">
                                    <i class='bx bx-building-house me-2'></i>Warehouse Name
                                </label>
                                <input type="text" name="name" id="nameInput"
                                       class="form-control form-control-modern @error('name') is-invalid @enderror"
                                       placeholder="e.g. Central Distribution Hub"
                                       value="{{ old('name') }}" required autofocus>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="input-label-caps">
                                    <i class='bx bx-barcode me-2'></i>Unique Code
                                </label>
                                <input type="text" name="code" id="codeInput"
                                       class="form-control form-control-modern @error('code') is-invalid @enderror"
                                       placeholder="WH-001"
                                       value="{{ old('code') }}" required>
                                <small class="text-muted">System will auto-uppercase this.</small>
                                @error('code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="input-label-caps">
                                    <i class='bx bx-map-alt me-2'></i>Physical Location / Address
                                </label>
                                <input type="text" name="location"
                                       class="form-control form-control-modern @error('location') is-invalid @enderror"
                                       placeholder="Street address, City, Country"
                                       value="{{ old('location') }}">
                            </div>

                            <div class="col-12">
                                <label class="input-label-caps">
                                    <i class='bx bx-detail me-2'></i>Operational Description
                                </label>
                                <textarea name="description" rows="4"
                                          class="form-control form-control-modern"
                                          placeholder="Notes regarding specialized storage conditions (e.g. Cold storage, hazardous materials)...">{{ old('description') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right Column: Capacity & Status --}}
                <div class="col-xl-4">
                    <div class="card card-glass p-4 mb-4">
                        <label class="input-label-caps mb-3">Storage Intelligence</label>

                        <div class="mb-4">
                            <label class="small fw-bold text-dark mb-2">Maximum Unit Capacity</label>
                            <div class="input-group">
                                <input type="number" name="capacity" id="capacityInput"
                                       class="form-control form-control-modern @error('capacity') is-invalid @enderror"
                                       placeholder="10000" value="{{ old('capacity') }}">
                                <span class="input-group-text bg-light border-start-0" style="border-radius: 0 12px 12px 0;">Units</span>
                            </div>
                        </div>

                        <div class="capacity-viz mb-4">
                            <p class="extra-small text-muted text-uppercase fw-bold mb-2">Visualization</p>
                            <div class="d-flex align-items-center justify-content-center">
                                <i class='bx bx-package fs-1 text-primary me-2'></i>
                                <div class="text-start">
                                    <h5 class="mb-0 fw-bold" id="capacityDisplay">0</h5>
                                    <p class="extra-small text-muted mb-0">Total Slots Available</p>
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 shadow-none rounded-4 p-3" style="background: rgba(14, 165, 233, 0.05);">
                            <div class="form-check form-switch d-flex justify-content-between align-items-center ps-0">
                                <label class="fw-bold text-dark mb-0" for="is_active">Activate Node</label>
                                <input class="form-check-input ms-0 shadow-none" type="checkbox" name="is_active" id="is_active" value="1" checked>
                            </div>
                            <small class="text-muted d-block mt-2">Inactive warehouses are excluded from stock transfers.</small>
                        </div>
                    </div>

                    <div class="card card-glass p-4 bg-dark text-white border-0">
                        <h6 class="fw-bold mb-3"><i class='bx bx-info-square me-2 text-info'></i>Establishment Protocol</h6>
                        <ul class="list-unstyled mb-0 small opacity-75">
                            <li class="mb-2 border-bottom border-secondary pb-2">✓ Codes must be unique and immutable once created.</li>
                            <li class="mb-2 border-bottom border-secondary pb-2">✓ Location is required for regional reporting.</li>
                            <li>✓ Capacity allows for stock overflow warnings.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="mt-5 d-flex justify-content-between align-items-center bg-white p-4 rounded-4 shadow-sm">
                <a href="{{ route('warehouses.index') }}" class="text-decoration-none text-muted fw-bold">
                    <i class='bx bx-x me-1'></i> Discard Registry
                </a>
                <button type="submit" class="btn btn-primary px-5 py-3 rounded-pill fw-bold shadow-lg"
                        style="background: var(--logistic-gradient); border: none;">
                    <i class='bx bx-check-double me-2'></i> Finalize Establishment
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const codeInput = document.getElementById('codeInput');
    const capacityInput = document.getElementById('capacityInput');
    const capacityDisplay = document.getElementById('capacityDisplay');

    // Auto-Uppercase Code Logic
    codeInput.addEventListener('input', function(e) {
        this.value = this.value.toUpperCase().replace(/\s+/g, '-');
    });

    // Real-time Capacity Visualization
    capacityInput.addEventListener('input', function(e) {
        const val = e.target.value;
        capacityDisplay.textContent = val ? parseInt(val).toLocaleString() : '0';
    });
});
</script>
@endsection
