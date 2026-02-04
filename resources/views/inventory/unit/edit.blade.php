@extends('layouts.app')

@section('title', 'Modify Unit Standard | Units')

@section('content')

<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.9);
        --brand-gradient: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
        --warning-gradient: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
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
        box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1);
        border-color: #f59e0b;
    }

    .symbol-preview-circle {
        width: 80px;
        height: 80px;
        background: var(--warning-gradient);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 20px;
        font-weight: 800;
        font-size: 1.5rem;
        box-shadow: 0 10px 20px rgba(245, 158, 11, 0.2);
        margin: 0 auto;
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
                <h4 class="fw-bold text-dark mb-0">Modify Unit: <span class="text-warning">{{ $unit->name }}</span></h4>
                <p class="text-muted small mb-0">System ID: #{{ $unit->id }} &bull; Slug: {{ $unit->slug }}</p>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-8">
                <form action="{{ route('units.update', $unit->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="card card-glass p-4 p-md-5">
                        <div class="row g-4">
                            {{-- Unit Details --}}
                            <div class="col-md-7">
                                <div class="mb-4">
                                    <label class="input-label-caps">Unit Full Name</label>
                                    <input type="text" name="name"
                                           class="form-control form-control-modern @error('name') is-invalid @enderror"
                                           value="{{ old('name', $unit->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted mt-1 d-block">Changing this will regenerate the URL slug.</small>
                                </div>

                                <div class="mb-0">
                                    <label class="input-label-caps">Detailed Description</label>
                                    <textarea name="description" rows="5"
                                              class="form-control form-control-modern"
                                              placeholder="Update usage notes...">{{ old('description', $unit->description) }}</textarea>
                                </div>
                            </div>

                            {{-- Visual Identity & Status --}}
                            <div class="col-md-5 border-start-md ps-md-4">
                                <div class="p-4 rounded-4 text-center" style="background: #fffbeb;">
                                    <label class="input-label-caps mb-3">Symbol Identity</label>

                                    <div class="mb-4">
                                        <div id="symbolPreview" class="symbol-preview-circle">
                                            {{ strtoupper($unit->symbol ?? substr($unit->name, 0, 1)) }}
                                        </div>
                                    </div>

                                    <input type="text" name="symbol" id="symbolInput" maxlength="10"
                                           class="form-control form-control-modern text-center fw-bold fs-5"
                                           placeholder="KG" value="{{ old('symbol', $unit->symbol) }}">
                                </div>

                                <div class="mt-4 pt-2">
                                    <div class="card border-0 shadow-none rounded-4 p-3" style="background: {{ $unit->is_active ? 'rgba(16, 185, 129, 0.05)' : 'rgba(239, 68, 68, 0.05)' }}">
                                        <div class="form-check form-switch d-flex justify-content-between align-items-center ps-0">
                                            <label class="fw-bold text-dark mb-0" for="is_active">Status: {{ $unit->is_active ? 'Active' : 'Inactive' }}</label>
                                            <input class="form-check-input ms-0" type="checkbox" name="is_active" id="is_active" value="1" {{ $unit->is_active ? 'checked' : '' }}>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 d-flex justify-content-between align-items-center pt-4 border-top">
                            <button type="button" class="btn btn-link text-decoration-none text-muted fw-bold" onclick="window.location='{{ route('units.index') }}'">
                                Cancel Edit
                            </button>
                            <button type="submit" class="btn btn-warning px-5 py-3 rounded-pill fw-bold shadow-lg text-white"
                                    style="background: var(--warning-gradient); border: none;">
                                <i class='bx bx-save me-2'></i> Sync Changes
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Audit/Info Sidebar --}}
            <div class="col-xl-4">
                <div class="card card-glass p-4 border-0">
                    <h6 class="input-label-caps mb-3">Standardization Info</h6>
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-light-primary text-primary rounded p-2 me-3">
                            <i class='bx bx-history fs-4'></i>
                        </div>
                        <div>
                            <p class="mb-0 small fw-bold">System Impact</p>
                            <p class="mb-0 extra-small text-muted">Updates will reflect on all products using this unit.</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="bg-light-warning text-warning rounded p-2 me-3">
                            <i class='bx bx-shield-quarter fs-4'></i>
                        </div>
                        <div>
                            <p class="mb-0 small fw-bold">Permission Required</p>
                            <p class="mb-0 extra-small text-muted">unit.edit permission is required to save.</p>
                        </div>
                    </div>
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

    symbolInput.addEventListener('input', function(e) {
        let val = e.target.value.trim().toUpperCase();
        previewBox.textContent = val ? val : '?';

        if(val.length > 4) {
            previewBox.style.fontSize = '1rem';
        } else {
            previewBox.style.fontSize = '1.5rem';
        }
    });
});
</script>
@endsection
