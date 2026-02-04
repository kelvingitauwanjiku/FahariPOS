@extends('layouts.app')

@section('title', 'Barcode Details')

@section('content')

<style>
.card-modern {
    border: none;
    border-radius: 14px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.06);
    transition: 0.25s ease-in-out;
}
.card-modern:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 26px rgba(0,0,0,0.1);
}
.kpi-card:hover h4 {
    transform: scale(1.06);
    transition: .2s ease-in-out;
}
.btn-modern {
    border-radius: 30px;
    padding: 6px 14px;
}
</style>

<div class="page-content">

    {{-- ===== KPI CARDS ===== --}}
    <div class="row g-3 row-cols-1 row-cols-md-3 row-cols-xl-3 mb-4">
        <div class="col">
            <div class="card card-modern kpi-card border-start border-info border-3">
                <div class="card-body text-center">
                    <p class="mb-1 text-secondary">Total Barcodes</p>
                    <h4 class="my-1 text-info fw-bold">{{ \App\Models\Barcode::count() }}</h4>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card card-modern kpi-card border-start border-success border-3">
                <div class="card-body text-center">
                    <p class="mb-1 text-secondary">Active Barcodes</p>
                    <h4 class="my-1 text-success fw-bold">{{ \App\Models\Barcode::where('is_active', true)->count() }}</h4>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card card-modern kpi-card border-start border-danger border-3">
                <div class="card-body text-center">
                    <p class="mb-1 text-secondary">Inactive Barcodes</p>
                    <h4 class="my-1 text-danger fw-bold">{{ \App\Models\Barcode::where('is_active', false)->count() }}</h4>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== BARCODE DETAILS CARD ===== --}}
    <div class="card card-modern shadow-sm">
        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">Barcode Details: {{ $barcode->code }}</h5>
            <div>
                @can('edit-barcode')
                <a href="{{ route('barcodes.edit', $barcode->id) }}" class="btn btn-warning btn-modern me-2">
                    <i class="bx bx-edit-alt"></i> Edit
                </a>
                @endcan
                <a href="{{ route('barcodes.index') }}" class="btn btn-secondary btn-modern">Back to List</a>
            </div>
        </div>
        <div class="card-body">

            {{-- Tabs: Info / Related Products / History --}}
            <ul class="nav nav-tabs mb-3" id="barcodeTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="info-tab" data-bs-toggle="tab" data-bs-target="#info" type="button" role="tab">Info</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="products-tab" data-bs-toggle="tab" data-bs-target="#products" type="button" role="tab">Products</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="history-tab" data-bs-toggle="tab" data-bs-target="#history" type="button" role="tab">History</button>
                </li>
            </ul>

            <div class="tab-content" id="barcodeTabContent">

                {{-- Info Tab --}}
                <div class="tab-pane fade show active" id="info" role="tabpanel">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <p class="text-secondary mb-1">Code</p>
                            <h6 class="fw-bold">{{ $barcode->code }}</h6>
                        </div>

                        <div class="col-md-4">
                            <p class="text-secondary mb-1">Type</p>
                            <h6 class="fw-bold">{{ $barcode->type }}</h6>
                        </div>

                        <div class="col-md-4">
                            <p class="text-secondary mb-1">Status</p>
                            <span class="badge {{ $barcode->is_active ? 'bg-success' : 'bg-danger' }}">
                                {{ $barcode->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>

                        <div class="col-md-12">
                            <p class="text-secondary mb-1">Description</p>
                            <h6 class="fw-bold">{{ $barcode->description ?? '-' }}</h6>
                        </div>

                        <div class="col-md-4">
                            <p class="text-secondary mb-1">Created By</p>
                            <h6 class="fw-bold">{{ $barcode->creator?->name ?? '-' }}</h6>
                        </div>

                        <div class="col-md-4">
                            <p class="text-secondary mb-1">Updated By</p>
                            <h6 class="fw-bold">{{ $barcode->updater?->name ?? '-' }}</h6>
                        </div>

                        <div class="col-md-4">
                            <p class="text-secondary mb-1">Created At</p>
                            <h6 class="fw-bold">{{ $barcode->created_at->format('d M, Y H:i') }}</h6>
                        </div>

                        <div class="col-md-4">
                            <p class="text-secondary mb-1">Updated At</p>
                            <h6 class="fw-bold">{{ $barcode->updated_at->format('d M, Y H:i') }}</h6>
                        </div>
                    </div>
                </div>

                {{-- Related Products Tab --}}
                <div class="tab-pane fade" id="products" role="tabpanel">
                    @if($barcode->products && $barcode->products->count() > 0)
                        <table class="table table-hover mt-3">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Product Name</th>
                                    <th>SKU</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($barcode->products as $product)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $product->name }}</td>
                                        <td>{{ $product->sku }}</td>
                                        <td>{{ number_format($product->price, 2) }}</td>
                                        <td>{{ $product->stock }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-muted mt-3 text-center">No products linked to this barcode.</p>
                    @endif
                </div>

                {{-- History Tab --}}
                <div class="tab-pane fade" id="history" role="tabpanel">
                    <p class="text-muted mt-3">Recent activity or audit trail for this barcode can be displayed here.</p>
                    {{-- Optional: Implement logs table with created_by / updated_by / timestamp --}}
                </div>

            </div>

        </div>
    </div>

</div>

@endsection

@section('scripts')
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {

    // Toast notifications
    @if(session('success'))
        Swal.fire({toast:true, position:'top-end', icon:'success', title:'{{ session('success') }}', showConfirmButton:false, timer:2500, timerProgressBar:true});
    @endif

    @if(session('error'))
        Swal.fire({toast:true, position:'top-end', icon:'error', title:'{{ session('error') }}', showConfirmButton:false, timer:2500, timerProgressBar:true});
    @endif

});
</script>
@endsection
