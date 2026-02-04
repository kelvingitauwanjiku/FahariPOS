@extends('layouts.app')

@section('title', 'Define New Measurement | Units')

@section('content')

<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.9);
        --brand-gradient: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
    }

    .page-content { background: #f8fafc; min-height: 100vh; padding: 2rem; }

    .card-glass {
        border: none;
        border-radius: 20px;
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        box-shadow: 0 10px 40px rgba(0,0,0,0.03);
    }

    .form-control-modern {
        border-radius: 12px;
        padding: 0.75rem 1.2rem;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        transition: all 0.3s ease;
    }

    .form-control-modern:focus {
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        border-color: #6366f1;
        background: #fff;
    }

    .symbol-preview-circle {
        width: 80px;
        height: 80px;
        background: var(--brand-gradient);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 20px;
        font-weight: 800;
        font-size: 1.5rem;
        box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2);
        margin: 0 auto;
        transition: transform 0.3s ease;
    }

    .symbol-preview-circle:hover {
        transform: scale(1.05);
    }

    .input-label-caps {
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 1px;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 0.5rem;
        display: block;
    }
</style>

<div class="page-content">
    <div class="container-fluid">
        {{-- Header Navigation --}}
        <div class="d-flex align-items-center mb-4">
            <a href="{{ route('units.index') }}" class="btn btn-white btn-sm rounded-circle me-3 shadow-sm" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; background: white;">
                <i class='bx bx-chevron-left fs-3 text-dark'></i>
            </a>
            <div>
                <h4 class="fw-bold text-dark mb-0">Define New Unit</h4>
                <p class="text-muted small mb-0">Create a new global Unit of Measure (UOM) for the inventory system.</p>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-8">
                <form action="{{ route('units.store') }}" method="POST">
                    @csrf

                    <div class="card card-glass p-4 p-md-5">
                        <div class="row g-4">
                            {{-- Unit Details --}}
                            <div class="col-md-7">
                                <div class="mb-4">
                                    <label class="input-label-caps">Unit Full Name</label>
                                    <input type="text" name="name"
                                           class="form-control form-control-modern @error('name') is-invalid @enderror"
                                           placeholder="e.g., Kilogram, Metric Tonne, Pieces"
                                           value="{{ old('name') }}" required autofocus>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-0">
                                    <label class="input-label-caps">Detailed Description</label>
                                    <textarea name="description" rows="5"
                                              class="form-control form-control-modern"
                                              placeholder="Describe the usage of this unit (Optional)">{{ old('description') }}</textarea>
                                </div>
                            </div>

                            {{-- Visual Identity & Status --}}
                            <div class="col-md-5 border-start-md ps-md-4">
                                <div class="p-4 rounded-4 text-center" style="background: #f1f5f9;">
                                    <label class="input-label-caps mb-3">Symbol Identity</label>

                                    <div class="mb-4">
                                        <div id="symbolPreview" class="symbol-preview-circle">?</div>
                                    </div>

                                    <input type="text" name="symbol" id="symbolInput" maxlength="10"
                                           class="form-control form-control-modern text-center fw-bold fs-5"
                                           placeholder="KG / PCS" value="{{ old('symbol') }}">
                                    <p class="extra-small text-muted mt-2 mb-0">System will use this symbol in stock reports.</p>
                                </div>

                                <div class="mt-4 pt-2">
                                    <div class="card border-0 shadow-none rounded-4 p-3" style="background: rgba(99, 102, 241, 0.05);">
                                        <div class="form-check form-switch d-flex justify-content-between align-items-center ps-0">
                                            <label class="fw-bold text-dark mb-0" for="is_active">Availability Status</label>
                                            <input class="form-check-input ms-0" type="checkbox" name="is_active" id="is_active" value="1" checked>
                                        </div>
                                        <small class="text-muted d-block mt-2">Inactive units cannot be assigned to new products.</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 d-flex justify-content-between align-items-center pt-4 border-top">
                            <button type="button" class="btn btn-link text-decoration-none text-muted fw-bold" onclick="window.location='{{ route('units.index') }}'">
                                Discard Changes
                            </button>
                            <button type="submit" class="btn btn-primary px-5 py-3 rounded-pill fw-bold shadow-lg"
                                    style="background: var(--brand-gradient); border: none;">
                                <i class='bx bx-cloud-upload me-2'></i> Deploy Unit Standard
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Informational Sidebar --}}
            <div class="col-xl-4">
                <div class="card card-glass p-4 border-0 mb-4" style="background: #6366f1; color: white;">
                    <h5 class="fw-bold mb-3"><i class='bx bx-info-circle me-2'></i>Best Practices</h5>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3 d-flex align-items-start small">
                            <i class='bx bx-check-circle me-2 mt-1'></i>
                            <span>Use standard ISO symbols (e.g., <strong>kg</strong> for Kilogram, <strong>m</strong> for Meter).</span>
                        </li>
                        <li class="mb-3 d-flex align-items-start small">
                            <i class='bx bx-check-circle me-2 mt-1'></i>
                            <span>Keep symbols short to ensure they fit in table columns and mobile views.</span>
                        </li>
                        <li class="d-flex align-items-start small">
                            <i class='bx bx-check-circle me-2 mt-1'></i>
                            <span>The <strong>Slug</strong> will be generated automatically based on the name for system URL safety.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const symbolInput = document.getElementById('symbolInput');
    const previewBox = document.getElementById('symbolPreview');

    // Live Symbol Preview logic
    symbolInput.addEventListener('input', function(e) {
        let val = e.target.value.trim().toUpperCase();
        previewBox.textContent = val ? val : '?';

        // Dynamic font size for longer symbols
        if(val.length > 4) {
            previewBox.style.fontSize = '1rem';
        } else {
            previewBox.style.fontSize = '1.5rem';
        }
    });

    // Initialize preview if old value exists
    if(symbolInput.value) {
        previewBox.textContent = symbolInput.value.toUpperCase();
    }
});
</script>
@endsection
