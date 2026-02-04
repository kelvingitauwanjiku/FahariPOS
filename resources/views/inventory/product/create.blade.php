@extends('layouts.app')

@section('title', 'Architect New Product')

@section('content')
<style>
    :root {
        --brand-gradient: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
        --glass-white: rgba(255, 255, 255, 0.85);
        --intel-blue: #6366f1;
    }

    .page-content { background: #f4f7fe; min-height: 100vh; padding-bottom: 100px; font-family: 'Inter', sans-serif; }

    /* Intel Cards */
    .intel-card {
        background: var(--glass-white);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.6);
        border-radius: 28px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.04);
        margin-bottom: 2rem;
    }

    /* Navigation Architecture */
    .step-sidebar { position: sticky; top: 30px; }
    .nav-step {
        padding: 18px 25px; border-radius: 20px; margin-bottom: 12px;
        cursor: pointer; transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        display: flex; align-items: center; background: rgba(255,255,255,0.4); border: 1px solid transparent;
    }
    .nav-step.active { background: #fff; border-color: #e2e8f0; transform: translateX(10px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
    .nav-step.active .step-icon { background: var(--brand-gradient); color: white; transform: rotate(10deg); }
    .step-icon {
        width: 36px; height: 36px; border-radius: 12px; background: #e2e8f0;
        display: flex; align-items: center; justify-content: center; margin-right: 15px; font-weight: 800; transition: 0.3s;
    }

    /* AI Input Fields */
    .section-label { font-size: 0.65rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1.5px; color: #94a3b8; margin-bottom: 10px; display: block; }
    .form-control-ai {
        border-radius: 16px; border: 2px solid #edf2f7; padding: 14px 18px;
        background: #fff; transition: all 0.3s ease; font-size: 0.95rem;
    }
    .form-control-ai:focus { border-color: var(--intel-blue); box-shadow: 0 0 0 5px rgba(99, 102, 241, 0.08); outline: none; }

    /* Action Buttons */
    .btn-deploy {
        background: var(--brand-gradient); color: white; border: none;
        padding: 16px 45px; border-radius: 50px; font-weight: 800; letter-spacing: 0.5px;
        box-shadow: 0 12px 24px rgba(99, 102, 241, 0.3); transition: 0.3s;
    }
    .btn-deploy:hover { transform: translateY(-3px); box-shadow: 0 15px 30px rgba(99, 102, 241, 0.4); color: white; }

    /* Financial Pulse */
    .pulse-box { transition: 0.4s; border: 2px solid transparent; }
    .pulse-healthy { border-color: #10b981 !important; background: #ecfdf5 !important; }
    .pulse-warning { border-color: #f59e0b !important; background: #fffbeb !important; }
</style>

<div class="page-content">
    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" id="productArchitect">
        @csrf

        <div class="container-fluid px-lg-5">
            {{-- Global Command Header --}}
            <div class="d-flex justify-content-between align-items-center py-5">
                <div>
                    <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill mb-2 fw-bold">NODE V3.1</span>
                    <h1 class="fw-black text-dark mb-0" style="letter-spacing: -1px;">Architect <span class="text-primary">Product</span></h1>
                </div>
                <div class="d-flex gap-3 align-items-center">
                    <a href="{{ route('products.index') }}" class="text-secondary fw-bold text-decoration-none me-3">Discard Node</a>
                    <button type="submit" class="btn btn-deploy">
                        <i class="bx bx-bolt-circle me-2 fs-5"></i>Deploy to Inventory
                    </button>
                </div>
            </div>

            <div class="row g-4">
                {{-- Side Navigation --}}
                <div class="col-lg-3 d-none d-lg-block">
                    <div class="step-sidebar">
                        <div class="nav-step active" onclick="scrollToSection('identity', this)">
                            <div class="step-icon">01</div>
                            <div><span class="d-block fw-bold">Identity</span><small class="text-muted">Core registry</small></div>
                        </div>
                        <div class="nav-step" onclick="scrollToSection('financials', this)">
                            <div class="step-icon">02</div>
                            <div><span class="d-block fw-bold">Commercials</span><small class="text-muted">Revenue & Tax</small></div>
                        </div>
                        <div class="nav-step" onclick="scrollToSection('logistics', this)">
                            <div class="step-icon">03</div>
                            <div><span class="d-block fw-bold">Logistics</span><small class="text-muted">Stock & Storage</small></div>
                        </div>
                        <div class="nav-step" onclick="scrollToSection('assets', this)">
                            <div class="step-icon">04</div>
                            <div><span class="d-block fw-bold">Media Assets</span><small class="text-muted">Visual Gallery</small></div>
                        </div>
                    </div>
                </div>

                {{-- Main Content Registry --}}
                <div class="col-lg-9">

                    {{-- 1. Identity --}}
                    <div id="identity" class="intel-card p-5">
                        <div class="section-label mb-4">Registry Information</div>
                        <div class="row g-4">
                            <div class="col-md-12">
                                <span class="section-label">Full Designation *</span>
                                <input type="text" name="name" class="form-control-ai w-100 @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="e.g. Ultra-Thin Mechanical Keyboard" required>
                                @error('name') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <span class="section-label">Internal SKU / Barcode</span>
                                <div class="input-group">
                                    <input type="text" name="sku" id="sku_input" class="form-control-ai" placeholder="Auto-generate enabled" value="{{ old('sku') }}">
                                    <button class="btn btn-white border px-3" type="button" onclick="generateSKU()"><i class='bx bx-refresh fs-4'></i></button>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <span class="section-label">Category Node</span>
                                <select name="category_id" class="form-control-ai w-100">
                                    <option value="">Select Category...</option>
                                    @foreach($categories as $cat) <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option> @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <span class="section-label">Brand</span>
                                <select name="brand_id" class="form-control-ai w-100">
                                    <option value="">Choose Brand</option>
                                    @foreach($brands as $brand) <option value="{{ $brand->id }}">{{ $brand->name }}</option> @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <span class="section-label">Unit of Measure</span>
                                <select name="unit_id" class="form-control-ai w-100">
                                    @foreach($units as $unit) <option value="{{ $unit->id }}">{{ $unit->name }}</option> @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch mt-4">
                                    <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1">
                                    <label class="form-check-label fw-bold small text-muted ms-2" for="is_featured">FEATURE ON DASHBOARD</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 2. Financials --}}
                    <div id="financials" class="intel-card p-5">
                        <div class="section-label mb-4">Commercial Intelligence</div>
                        <div class="row g-4">
                            <div class="col-md-4">
                                <div class="p-4 rounded-4 bg-light border">
                                    <span class="section-label">Cost Price</span>
                                    <div class="input-group">
                                        <span class="fw-bold me-2 mt-2">KSh</span>
                                        <input type="number" step="0.01" name="purchase_price" id="cost" class="form-control border-0 bg-transparent fw-bold fs-5" value="{{ old('purchase_price', 0) }}" oninput="calculateFinancials()">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-4 rounded-4 bg-primary-subtle border border-primary">
                                    <span class="section-label">Retail Price</span>
                                    <div class="input-group">
                                        <span class="fw-bold text-primary me-2 mt-2">KSh</span>
                                        <input type="number" step="0.01" name="selling_price" id="price" class="form-control border-0 bg-transparent fw-bold text-primary fs-5" value="{{ old('selling_price', 0) }}" oninput="calculateFinancials()">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div id="pulse_card" class="p-4 rounded-4 bg-white border h-100 d-flex flex-column justify-content-center text-center pulse-box shadow-sm">
                                    <h2 class="fw-black mb-0" id="profit_margin">0%</h2>
                                    <span class="section-label mb-2">Net Margin</span>
                                    <div id="markup_perc" class="text-muted small fw-bold">Markup: 0%</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <span class="section-label">Wholesale Price</span>
                                <input type="number" name="wholesale_price" class="form-control-ai w-100" placeholder="0.00">
                            </div>
                            <div class="col-md-4">
                                <span class="section-label">Tax Profile</span>
                                <select name="tax_id" class="form-control-ai w-100">
                                    <option value="">No Tax</option>
                                    @foreach($taxes as $tax) <option value="{{ $tax->id }}">{{ $tax->name }} ({{ $tax->rate }}%)</option> @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <span class="section-label">Currency Node</span>
                                <select name="currency_id" class="form-control-ai w-100">
                                    @foreach($currencies as $currency) <option value="{{ $currency->id }}">{{ $currency->code }} - {{ $currency->symbol }}</option> @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- 3. Logistics --}}
                    <div id="logistics" class="intel-card p-5">
                        <div class="section-label mb-4">Supply Chain & Storage</div>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <span class="section-label">Primary Warehouse</span>
                                <select name="warehouse_id" class="form-control-ai w-100">
                                    @foreach($warehouses as $wh) <option value="{{ $wh->id }}">{{ $wh->name }}</option> @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <span class="section-label">Opening Stock</span>
                                <input type="number" name="stock" class="form-control-ai w-100" value="{{ old('stock', 0) }}">
                            </div>
                            <div class="col-md-3">
                                <span class="section-label">Safety Alert</span>
                                <input type="number" name="alert_quantity" class="form-control-ai w-100 text-danger" value="5">
                            </div>
                            <div class="col-md-6">
                                <span class="section-label">Batch Reference</span>
                                <input type="text" name="batch_number" class="form-control-ai w-100" placeholder="LOT-XXXX">
                            </div>
                            <div class="col-md-6">
                                <span class="section-label">Expiration Registry</span>
                                <input type="date" name="expiry_date" class="form-control-ai w-100">
                            </div>
                            <div class="col-md-12">
                                <span class="section-label">Technical Remarks / Notes</span>
                                <textarea name="description" rows="3" class="form-control-ai w-100" placeholder="Enter internal product specifications..."></textarea>
                            </div>
                        </div>
                    </div>

                    {{-- 4. Assets --}}
                    <div id="assets" class="intel-card p-5">
                        <div class="section-label mb-4">Media Repository</div>
                        <div class="dropzone-area text-center p-5 rounded-4" style="border: 3px dashed #e2e8f0; background: #f8fafc; cursor: pointer;" onclick="document.getElementById('imageInput').click()">
                            <input type="file" name="images[]" id="imageInput" multiple class="d-none" accept="image/*">
                            <i class='bx bx-cloud-upload display-3 text-primary mb-3'></i>
                            <h4 class="fw-bold">Upload Product Assets</h4>
                            <p class="text-muted">High-resolution renders (PNG, JPG) up to 2MB</p>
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
    // 89% IQ UI Engine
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
        const pulseCard = document.getElementById('pulse_card');

        if (price > 0 && cost > 0) {
            // Your Specific Revenue Logic
            const margin = (((price - cost) / price) * 100).toFixed(1);
            const markup = (((price - cost) / cost) * 100).toFixed(1);

            marginDisplay.innerText = `${margin}%`;
            markupDisplay.innerText = `Markup: ${markup}%`;

            // Intelligence Feedback
            pulseCard.classList.remove('pulse-healthy', 'pulse-warning');
            if (margin >= 20) pulseCard.classList.add('pulse-healthy');
            else if (margin < 10) pulseCard.classList.add('pulse-warning');
        } else {
            marginDisplay.innerText = "0%";
            markupDisplay.innerText = "Markup: 0%";
        }
    }

    function generateSKU() {
        const code = Math.random().toString(36).substring(2, 8).toUpperCase();
        document.getElementById('sku_input').value = `PRD-${code}`;
    }

    document.getElementById('imageInput').addEventListener('change', function(e) {
        const preview = document.getElementById('imagePreview');
        preview.innerHTML = '';
        [...e.target.files].forEach((file, i) => {
            const reader = new FileReader();
            reader.onload = (event) => {
                const div = document.createElement('div');
                div.style.cssText = "position:relative; width:140px; height:140px; border-radius:20px; overflow:hidden; border:4px solid white; box-shadow:0 10px 20px rgba(0,0,0,0.05)";
                div.innerHTML = `
                    <img src="${event.target.result}" style="width:100%; height:100%; object-fit:cover;">
                    <input type="radio" name="primary_image" value="${i}" ${i === 0 ? 'checked' : ''} class="position-absolute top-0 start-0 m-2" style="accent-color: #6366f1; width:20px; height:20px;">
                    ${i === 0 ? '<span class="badge bg-primary position-absolute bottom-0 w-100" style="font-size:8px">DEFAULT PRIMARY</span>' : ''}
                `;
                preview.appendChild(div);
            }
            reader.readAsDataURL(file);
        });
    });

    // Auto-calculate on load
    window.onload = calculateFinancials;
</script>
@endsection
