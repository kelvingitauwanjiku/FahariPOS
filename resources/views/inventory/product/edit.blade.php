@extends('layouts.app')

@section('title', 'Refine Product: ' . $product->name)

@section('content')
<style>
    :root {
        --brand-gradient: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
        --glass-white: rgba(255, 255, 255, 0.85);
        --intel-blue: #6366f1;
    }

    .page-content { background: #f4f7fe; min-height: 100vh; padding-bottom: 100px; font-family: 'Inter', sans-serif; }

    .intel-card {
        background: var(--glass-white);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.6);
        border-radius: 28px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.04);
        margin-bottom: 2rem;
    }

    .step-sidebar { position: sticky; top: 30px; }
    .nav-step {
        padding: 18px 25px; border-radius: 20px; margin-bottom: 12px;
        cursor: pointer; transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        display: flex; align-items: center; background: rgba(255,255,255,0.4); border: 1px solid transparent;
    }
    .nav-step.active { background: #fff; border-color: #e2e8f0; transform: translateX(10px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
    .nav-step.active .step-icon { background: var(--brand-gradient); color: white; }

    .step-icon {
        width: 36px; height: 36px; border-radius: 12px; background: #e2e8f0;
        display: flex; align-items: center; justify-content: center; margin-right: 15px; font-weight: 800;
    }

    .section-label { font-size: 0.65rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1.5px; color: #94a3b8; margin-bottom: 10px; display: block; }

    .form-control-ai {
        border-radius: 16px; border: 2px solid #edf2f7; padding: 14px 18px;
        background: #fff; transition: all 0.3s ease; font-size: 0.95rem;
    }
    .form-control-ai:focus { border-color: var(--intel-blue); box-shadow: 0 0 0 5px rgba(99, 102, 241, 0.08); outline: none; }

    .btn-update {
        background: var(--brand-gradient); color: white; border: none;
        padding: 16px 45px; border-radius: 50px; font-weight: 800;
        box-shadow: 0 12px 24px rgba(99, 102, 241, 0.3); transition: 0.3s;
    }

    .existing-asset {
        position: relative; width: 140px; height: 140px; border-radius: 20px;
        overflow: hidden; border: 4px solid white; box-shadow: 0 10px 20px rgba(0,0,0,0.05);
    }
    .asset-overlay {
        position: absolute; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0,0,0,0.4); display: flex; align-items: center;
        justify-content: center; opacity: 0; transition: 0.3s;
    }
    .existing-asset:hover .asset-overlay { opacity: 1; }
</style>

<div class="page-content">
    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" id="productArchitect">
        @csrf
        @method('PUT')

        <div class="container-fluid px-lg-5">
            {{-- Header --}}
            <div class="d-flex justify-content-between align-items-center py-5">
                <div>
                    <span class="badge bg-warning-subtle text-warning px-3 py-2 rounded-pill mb-2 fw-bold">UPDATE MODE</span>
                    <h1 class="fw-black text-dark mb-0" style="letter-spacing: -1px;">Modify <span class="text-primary">Registry</span></h1>
                    <p class="text-muted small">Editing: {{ $product->sku }}</p>
                </div>
                <div class="d-flex gap-3 align-items-center">
                    <a href="{{ route('products.index') }}" class="text-secondary fw-bold text-decoration-none me-3">Cancel Changes</a>
                    <button type="submit" class="btn btn-update">
                        <i class="bx bx-save me-2 fs-5"></i>Commit Updates
                    </button>
                </div>
            </div>

            <div class="row g-4">
                {{-- Sidebar --}}
                <div class="col-lg-3 d-none d-lg-block">
                    <div class="step-sidebar">
                        <div class="nav-step active" onclick="scrollToSection('identity', this)">
                            <div class="step-icon">01</div>
                            <div><span class="d-block fw-bold">Identity</span><small class="text-muted">Edit Core Data</small></div>
                        </div>
                        <div class="nav-step" onclick="scrollToSection('financials', this)">
                            <div class="step-icon">02</div>
                            <div><span class="d-block fw-bold">Commercials</span><small class="text-muted">Pricing & Tax</small></div>
                        </div>
                        <div class="nav-step" onclick="scrollToSection('logistics', this)">
                            <div class="step-icon">03</div>
                            <div><span class="d-block fw-bold">Logistics</span><small class="text-muted">Stock Status</small></div>
                        </div>
                        <div class="nav-step" onclick="scrollToSection('assets', this)">
                            <div class="step-icon">04</div>
                            <div><span class="d-block fw-bold">Media Assets</span><small class="text-muted">Gallery Hub</small></div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-9">
                    {{-- Identity Section --}}
                    <div id="identity" class="intel-card p-5">
                        <div class="section-label mb-4">Registry Information</div>
                        <div class="row g-4">
                            <div class="col-md-12">
                                <span class="section-label">Full Designation *</span>
                                <input type="text" name="name" class="form-control-ai w-100 @error('name') is-invalid @enderror" value="{{ old('name', $product->name) }}" required>
                            </div>
                            <div class="col-md-6">
                                <span class="section-label">Internal SKU</span>
                                <input type="text" name="sku" class="form-control-ai w-100 bg-light" value="{{ $product->sku }}" readonly>
                            </div>
                            <div class="col-md-6">
                                <span class="section-label">Category Node</span>
                                <select name="category_id" class="form-control-ai w-100">
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch mt-4">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ $product->is_active ? 'checked' : '' }}>
                                    <label class="form-check-label fw-bold small text-muted ms-2" for="is_active">NODE ACTIVE</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch mt-4">
                                    <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" {{ $product->is_featured ? 'checked' : '' }}>
                                    <label class="form-check-label fw-bold small text-muted ms-2" for="is_featured">FEATURED STATUS</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Financials Section --}}
                    <div id="financials" class="intel-card p-5">
                        <div class="section-label mb-4">Commercial Intelligence</div>
                        <div class="row g-4">
                            <div class="col-md-4">
                                <div class="p-4 rounded-4 bg-light border">
                                    <span class="section-label">Cost Price</span>
                                    <div class="input-group">
                                        <span class="fw-bold me-2 mt-2">KSh</span>
                                        <input type="number" step="0.01" name="purchase_price" id="cost" class="form-control border-0 bg-transparent fw-bold fs-5" value="{{ $product->purchase_price }}" oninput="calculateFinancials()">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-4 rounded-4 bg-primary-subtle border border-primary">
                                    <span class="section-label">Retail Price</span>
                                    <div class="input-group">
                                        <span class="fw-bold text-primary me-2 mt-2">KSh</span>
                                        <input type="number" step="0.01" name="selling_price" id="price" class="form-control border-0 bg-transparent fw-bold text-primary fs-5" value="{{ $product->selling_price }}" oninput="calculateFinancials()">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div id="pulse_card" class="p-4 rounded-4 bg-white border h-100 d-flex flex-column justify-content-center text-center shadow-sm">
                                    <h2 class="fw-black mb-0" id="profit_margin">0%</h2>
                                    <span class="section-label mb-2">Net Margin</span>
                                    <div id="markup_perc" class="text-muted small fw-bold">Markup: 0%</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Media Hub --}}
                    <div id="assets" class="intel-card p-5">
                        <div class="section-label mb-4">Existing Media Assets</div>
                        <div class="d-flex flex-wrap gap-3 mb-5">
                            @foreach($product->images as $image)
                                <div class="existing-asset">
                                    <img src="{{ asset('storage/' . $image->image_path) }}" class="w-100 h-100 object-fit-cover">
                                    <div class="asset-overlay">
                                        <a href="{{ route('products.image.destroy', $image->id) }}" class="btn btn-danger btn-sm rounded-circle" onclick="return confirm('Erase this asset?')">
                                            <i class='bx bx-trash'></i>
                                        </a>
                                    </div>
                                    @if($image->is_primary)
                                        <span class="badge bg-primary position-absolute bottom-0 w-100 rounded-0" style="font-size: 8px;">PRIMARY</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <div class="section-label mb-4">Inject New Assets</div>
                        <div class="dropzone-area text-center p-5 rounded-4" style="border: 3px dashed #e2e8f0; background: #f8fafc; cursor: pointer;" onclick="document.getElementById('imageInput').click()">
                            <input type="file" name="images[]" id="imageInput" multiple class="d-none" accept="image/*">
                            <i class='bx bx-plus-circle display-4 text-muted mb-2'></i>
                            <p class="text-muted mb-0">Append more images to gallery</p>
                        </div>
                        <div id="imagePreview" class="d-flex flex-wrap gap-3 mt-4"></div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    function scrollToSection(id, element) {
        document.getElementById(id).scrollIntoView({ behavior: 'smooth', block: 'center' });
        document.querySelectorAll('.nav-step').forEach(n => n.classList.remove('active'));
        element.classList.add('active');
    }

    function calculateFinancials() {
        const cost = parseFloat(document.getElementById('cost').value) || 0;
        const price = parseFloat(document.getElementById('price').value) || 0;
        const marginDisplay = document.getElementById('profit_margin');
        const markupDisplay = document.getElementById('markup_perc');

        if (price > 0 && cost > 0) {
            const margin = (((price - cost) / price) * 100).toFixed(1);
            const markup = (((price - cost) / cost) * 100).toFixed(1);

            marginDisplay.innerText = `${margin}%`;
            markupDisplay.innerText = `Markup: ${markup}%`;

            marginDisplay.className = margin < 15 ? "fw-black text-warning mb-0" : "fw-black text-success mb-0";
        }
    }

    document.getElementById('imageInput').addEventListener('change', function(e) {
        const preview = document.getElementById('imagePreview');
        preview.innerHTML = '';
        [...e.target.files].forEach((file, i) => {
            const reader = new FileReader();
            reader.onload = (event) => {
                const div = document.createElement('div');
                div.style.cssText = "position:relative; width:120px; height:120px; border-radius:15px; overflow:hidden; border:2px solid white; box-shadow:0 5px 15px rgba(0,0,0,0.1)";
                div.innerHTML = `<img src="${event.target.result}" style="width:100%; height:100%; object-fit:cover;">`;
                preview.appendChild(div);
            }
            reader.readAsDataURL(file);
        });
    });

    window.onload = calculateFinancials;
</script>
@endsection
