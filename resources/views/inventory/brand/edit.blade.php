@extends('layouts.app')

@section('title', 'Edit Brand Identity')

@section('content')

<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.9);
        --brand-gradient: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
    }

    .page-content { background: #f8fafc; min-height: 100vh; padding: 2rem; }

    /* Modern Breadcrumb */
    .breadcrumb-title { font-size: 1.5rem; font-weight: 700; color: #1e293b; }

    /* Main Card Styling */
    .main-card {
        border: none;
        border-radius: 24px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
    }

    .form-label {
        font-weight: 700;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        margin-bottom: 8px;
    }

    .form-control, .form-select {
        border-radius: 12px;
        padding: 12px 15px;
        border: 1px solid #e2e8f0;
        background: #fff;
    }

    .form-control:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
    }

    /* Logo Preview Area */
    .preview-box {
        border: 2px dashed #e2e8f0;
        border-radius: 20px;
        padding: 30px;
        text-align: center;
        background: #f8fafc;
        position: relative;
    }

    .logo-display {
        width: 140px;
        height: 140px;
        border-radius: 16px;
        object-fit: contain;
        background: white;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        margin-bottom: 15px;
        padding: 10px;
    }

    .current-label {
        position: absolute;
        top: 10px;
        right: 10px;
        font-size: 10px;
        background: #6366f1;
        color: white;
        padding: 2px 8px;
        border-radius: 20px;
        font-weight: bold;
    }

    .btn-update-brand {
        background: var(--brand-gradient);
        border: none;
        border-radius: 12px;
        padding: 12px 30px;
        font-weight: 600;
        color: white;
        box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
    }

    .btn-update-brand:hover {
        opacity: 0.9;
        color: white;
        transform: translateY(-1px);
    }
</style>

<div class="page-content">
    {{-- Breadcrumb Navigation --}}
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-4">
        <div class="breadcrumb-title pe-3">Inventory</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('brands.index') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Brand Identity</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <a href="{{ route('brands.index') }}" class="btn btn-light shadow-sm rounded-pill px-4">
                <i class='bx bx-undo me-1'></i> Back to Portfolio
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-9 mx-auto">
            <div class="card main-card">
                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('brands.update', $brand->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row g-4">
                            {{-- Left side: Basic Info --}}
                            <div class="col-lg-7 border-end">
                                <h5 class="mb-4 fw-bold text-dark">Modify Core Details</h5>

                                <div class="mb-4">
                                    <label class="form-label">Brand Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                           placeholder="Enter brand name" value="{{ old('name', $brand->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Manufacturer Description</label>
                                    <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                                              placeholder="Update brand bio..." rows="6">{{ old('description', $brand->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label class="form-label d-block">System Status</label>
                                    <div class="form-check form-switch form-check-success">
                                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="activeSwitch"
                                               {{ old('is_active', $brand->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label text-muted ms-2" for="activeSwitch">
                                            Currently: {{ $brand->is_active ? 'Active' : 'Inactive' }}
                                        </label>
                                    </div>
                                </div>
                            </div>

                            {{-- Right side: Logo & Preview --}}
                            <div class="col-lg-5">
                                <h5 class="mb-4 fw-bold text-dark text-center">Identity Assets</h5>

                                <div class="preview-box">
                                    <span class="current-label">PREVIEW</span>

                                    @php
                                        $currentLogo = $brand->logo ? asset('storage/' . $brand->logo) : asset('assets/images/no-image.png');
                                    @endphp

                                    <img id="logoPreview" src="{{ $currentLogo }}" class="logo-display" alt="Current Logo">

                                    <div class="mb-3">
                                        <label class="form-label">Update Logo Image</label>
                                        <input type="file" name="logo" class="form-control form-control-sm @error('logo') is-invalid @enderror"
                                               accept="image/png,image/jpg,image/jpeg,image/webp">
                                        @error('logo')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <p class="small text-muted mb-0">Uploading a new file will replace the current logo.</p>
                                </div>

                                <div class="mt-5 d-grid gap-2">
                                    <button type="submit" class="btn btn-update-brand">
                                        <i class='bx bx-check-shield me-1'></i> Apply Changes
                                    </button>
                                    <a href="{{ route('brands.index') }}" class="btn btn-outline-secondary border-0 text-muted">Discard Updates</a>
                                </div>

                                <div class="mt-4 p-3 bg-light rounded-3">
                                    <div class="d-flex justify-content-between small mb-1">
                                        <span class="text-muted">Total Products:</span>
                                        <span class="fw-bold">{{ number_format($brand->total_products) }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between small">
                                        <span class="text-muted">Slug:</span>
                                        <span class="text-primary">{{ $brand->slug }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // Advanced Preview Logic
    document.querySelector('input[name="logo"]').addEventListener('change', function(event) {
        if (event.target.files && event.target.files[0]) {
            let reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('logoPreview');
                preview.src = e.target.result;
                // Add a glow effect to indicate change
                preview.style.boxShadow = "0 0 20px rgba(99, 102, 241, 0.4)";
                document.querySelector('.current-label').textContent = "NEW UPLOAD";
                document.querySelector('.current-label').style.background = "#22c55e";
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    });

    // Update the label text when toggle changes
    document.getElementById('activeSwitch').addEventListener('change', function() {
        const label = this.nextElementSibling;
        label.textContent = this.checked ? 'Currently: Active' : 'Currently: Inactive';
    });
</script>
@endsection
