@extends('layouts.app')

@section('title', 'Modify Warehouse | ' . $warehouse->name)

@section('content')

<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.9);
        --edit-gradient: linear-gradient(135deg, #f59e0b 0%, #ea580c 100%);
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
        box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1);
        border-color: #f59e0b;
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

    .alert-modification {
        background: #fffbeb;
        border: 1px solid #fef3c7;
        border-radius: 16px;
        color: #92400e;
    }

    .status-card {
        transition: all 0.3s ease;
        border-radius: 16px;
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
                <h4 class="fw-bold text-dark mb-0">Modify Logistics Node</h4>
                <p class="text-muted small mb-0">Updating: <span class="fw-bold text-primary">{{ $warehouse->name }}</span> ({{ $warehouse->code }})</p>
            </div>
        </div>

        <form action="{{ route('warehouses.update', $warehouse->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-4">
                {{-- Primary Configuration --}}
                <div class="col-xl-8">
                    <div class="card card-glass p-4 p-md-5">
                        <div class="alert alert-modification d-flex align-items-center mb-4 p-3">
                            <i class='bx bx-info-circle fs-4 me-3'></i>
                            <div class="small">
                                <strong>Integrity Note:</strong> Changes to warehouse details will immediately reflect across all inventory stock sheets and transfer orders linked to this node.
                            </div>
                        </div>

                        <div class="row g-4">
                            <div class="col-md-7">
                                <label class="input-label-caps">Warehouse Name</label>
                                <input type="text" name="name"
                                       class="form-control form-control-modern @error('name') is-invalid @enderror"
                                       value="{{ old('name', $warehouse->name) }}" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-5">
                                <label class="input-label-caps">Registry Code</label>
                                <input type="text" name="code" id="codeInput"
                                       class="form-control form-control-modern @error('code') is-invalid @enderror"
                                       value="{{ old('code', $warehouse->code) }}" required>
                                @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label class="input-label-caps">Geo-Location / Contact Address</label>
                                <input type="text" name="location"
                                       class="form-control form-control-modern"
                                       value="{{ old('location', $warehouse->location) }}">
                            </div>

                            <div class="col-12">
                                <label class="input-label-caps">Operational Scope</label>
                                <textarea name="description" rows="4"
                                          class="form-control form-control-modern">{{ old('description', $warehouse->description) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Capacity & Logistics Status --}}
                <div class="col-xl-4">
                    <div class="card card-glass p-4 mb-4">
                        <label class="input-label-caps mb-3">Capacity Management</label>

                        <div class="mb-4">
                            <label class="small fw-bold text-dark mb-2">Maximum Capacity Threshold</label>
                            <div class="input-group">
                                <input type="number" name="capacity" id="capacityInput"
                                       class="form-control form-control-modern"
                                       value="{{ old('capacity', $warehouse->capacity) }}">
                                <span class="input-group-text bg-light border-start-0" style="border-radius: 0 12px 12px 0;">Units</span>
                            </div>
                        </div>

                        <div class="status-card p-3 mb-4 {{ $warehouse->is_active ? 'bg-light-success' : 'bg-light-danger' }}" style="border: 1px solid rgba(0,0,0,0.05);">
                            <div class="form-check form-switch d-flex justify-content-between align-items-center ps-0">
                                <label class="fw-bold text-dark mb-0" for="is_active">
                                    Node Status: {{ $warehouse->is_active ? 'Online' : 'Offline' }}
                                </label>
                                <input class="form-check-input ms-0 shadow-none" type="checkbox" name="is_active" id="is_active" value="1" {{ $warehouse->is_active ? 'checked' : '' }}>
                            </div>
                        </div>

                        <div class="bg-dark rounded-4 p-3 text-white">
                            <p class="extra-small text-uppercase fw-bold text-info mb-2">Audit Trail</p>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="extra-small opacity-50">Established:</span>
                                <span class="extra-small">{{ $warehouse->created_at->format('d M Y') }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="extra-small opacity-50">Last Modified:</span>
                                <span class="extra-small">{{ $warehouse->updated_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Help Card --}}
                    <div class="card card-glass p-4 border-0 shadow-sm">
                        <h6 class="fw-bold small mb-2 text-dark"><i class='bx bx-help-circle me-1 text-primary'></i> Need help?</h6>
                        <p class="extra-small text-muted mb-0">
                            Deactivating a warehouse will hide it from active selection in "Stock Transfers," but existing data remains for historical reporting.
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-5 d-flex justify-content-between align-items-center bg-white p-4 rounded-4 shadow-sm border">
                <button type="button" class="btn btn-link text-muted fw-bold text-decoration-none" onclick="window.history.back()">
                    Cancel Changes
                </button>
                <button type="submit" class="btn btn-warning px-5 py-3 rounded-pill fw-bold shadow-lg text-white"
                        style="background: var(--edit-gradient); border: none;">
                    <i class='bx bx-refresh me-2'></i> Sync Updates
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
    codeInput.addEventListener('input', function(e) {
        this.value = this.value.toUpperCase().replace(/\s+/g, '-');
    });
});
</script>
@endsection
