@extends('layouts.app')

@section('title', 'Onboard New Brand')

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
        transition: all 0.3s ease;
    }

    .logo-display {
        width: 120px;
        height: 120px;
        border-radius: 16px;
        object-fit: contain;
        background: white;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        margin-bottom: 15px;
    }

    .btn-save-brand {
        background: var(--brand-gradient);
        border: none;
        border-radius: 12px;
        padding: 12px 30px;
        font-weight: 600;
        color: white;
        box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
    }

    .btn-save-brand:hover {
        opacity: 0.9;
        color: white;
        transform: translateY(-1px);
    }
</style>

<div class="page-content">
    {{-- Upgraded Breadcrumb Section --}}
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-4">
        <div class="breadcrumb-title pe-3">Inventory</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('brands.index') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item active" aria-current="page">Register New Brand</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <a href="{{ route('brands.index') }}" class="btn btn-light shadow-sm rounded-pill px-4">
                <i class='bx bx-undo me-1'></i> Back to List
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-9 mx-auto">
            <div class="card main-card">
                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('brands.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row g-4">
                            {{-- Left side: Basic Info --}}
                            <div class="col-lg-7">
                                <h5 class="mb-4 fw-bold text-dark">Brand Identity Details</h5>

                                <div class="mb-4">
                                    <label class="form-label">Brand Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                           placeholder="e.g. Sony, Microsoft, Apple" value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                                              placeholder="Enter manufacturer details or brand history..." rows="5">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label class="form-label d-block">Initial Status</label>
                                    <div class="form-check form-switch form-check-success">
                                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="flexSwitchCheckDefault" checked>
                                        <label class="form-check-label text-muted ms-2" for="flexSwitchCheckDefault">Enable brand immediately upon creation</label>
                                    </div>
                                </div>
                            </div>

                            {{-- Right side: Logo & Preview --}}
                            <div class="col-lg-5">
                                <h5 class="mb-4 fw-bold text-dark text-center">Brand Visuals</h5>

                                <div class="preview-box">
                                    <img id="logoPreview" src="{{ asset('assets/images/no-image.png') }}" class="logo-display" alt="Preview">
                                    <div class="mb-3">
                                        <label class="form-label">Upload Corporate Logo</label>
                                        <input type="file" name="logo" class="form-control form-control-sm @error('logo') is-invalid @enderror"
                                               accept="image/png,image/jpg,image/jpeg,image/webp">
                                        @error('logo')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <p class="small text-muted mb-0">Max size 2MB. Optimized for PNG/WebP</p>
                                </div>

                                <div class="mt-5 d-grid">
                                    <button type="submit" class="btn btn-save-brand mb-2">
                                        <i class='bx bx-cloud-upload me-1'></i> Create Brand Entity
                                    </button>
                                    <a href="{{ route('brands.index') }}" class="btn btn-link text-muted text-decoration-none">Discard Changes</a>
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
    // Live Image Preview script (Vanilla JS)
    document.querySelector('input[name="logo"]').addEventListener('change', function(event) {
        if (event.target.files && event.target.files[0]) {
            let reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('logoPreview').src = e.target.result;
                document.querySelector('.preview-box').style.borderColor = '#6366f1';
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    });
</script>
@endsection
