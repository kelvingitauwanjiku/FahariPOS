@extends('layouts.app')

@section('title', 'Category Architecture | Create')

@section('content')

<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.9);
        --brand-gradient: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
    }

    .page-content { background: #f8fafc; min-height: 100vh; padding: 2rem; }

    .card-modern {
        border: none;
        border-radius: 24px;
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        box-shadow: 0 10px 40px rgba(0,0,0,0.03);
    }

    .form-control-modern {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 0.75rem 1.1rem;
        background: #ffffff;
        transition: all 0.2s;
    }

    .form-control-modern:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
    }

    .form-label {
        font-weight: 700;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #64748b;
        margin-bottom: 0.6rem;
    }

    /* Image Preview Container */
    .image-upload-wrapper {
        width: 100%;
        height: 200px;
        border: 2px dashed #e2e8f0;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
        background: #fcfdfe;
        transition: all 0.3s ease;
    }

    .image-upload-wrapper:hover { border-color: #6366f1; background: #f8faff; }

    #image-preview {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: none;
        z-index: 10;
    }

    .upload-placeholder { text-align: center; color: #94a3b8; }

    /* Action Buttons */
    .btn-save {
        background: var(--brand-gradient);
        border: none;
        border-radius: 12px;
        padding: 12px 30px;
        font-weight: 600;
        color: white;
        box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
    }
</style>

<div class="page-content">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">Construct New Category</h3>
            <p class="text-muted small">Expand your digital taxonomy with high-quality assets.</p>
        </div>
        <a href="{{ route('categories.index') }}" class="btn btn-light border px-4 rounded-3">Discard</a>
    </div>

    <div class="row">
        <div class="col-12 col-xl-10 mx-auto">
            <form action="{{ route('categories.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-4">
                    {{-- Left Column: Details --}}
                    <div class="col-lg-7">
                        <div class="card card-modern h-100">
                            <div class="card-body p-4">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label">Category Identity</label>
                                        <input type="text" name="name" id="name" class="form-control form-control-modern" placeholder="Enter Name" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Hierarchy Location</label>
                                        <select name="parent_id" class="form-select form-control-modern">
                                            <option value="">Root Level</option>
                                            @foreach($categories as $cat)
                                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Description</label>
                                        <textarea name="description" rows="5" class="form-control form-control-modern" placeholder="Describe this category..."></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Right Column: Media & Status --}}
                    <div class="col-lg-5">
                        <div class="card card-modern mb-4">
                            <div class="card-body p-4 text-center">
                                <label class="form-label d-block text-start">Visual Asset (Thumbnail)</label>
                                <div class="image-upload-wrapper mb-3" onclick="document.getElementById('image-input').click()">
                                    <img id="image-preview" src="" alt="Preview">
                                    <div class="upload-placeholder" id="placeholder">
                                        <i class='bx bx-cloud-upload fs-1'></i>
                                        <p class="small mb-0">Click to upload image</p>
                                    </div>
                                </div>
                                <input type="file" name="image" id="image-input" class="d-none" accept="image/*">
                                <p class="text-muted extra-small">Recommended: 800x800px (PNG/JPG)</p>
                            </div>
                        </div>

                        <div class="card card-modern">
                            <div class="card-body p-4">
                                <label class="form-label">Status Configuration</label>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" checked id="statusSwitch">
                                    <label class="form-check-label fw-bold ms-2 text-primary" for="statusSwitch">Category is Active</label>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-save w-100 py-3">
                                <i class='bx bx-check-shield me-2'></i> Secure & Save Category
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.getElementById('image-input').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('image-preview').src = e.target.result;
                document.getElementById('image-preview').style.display = 'block';
                document.getElementById('placeholder').style.display = 'none';
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
