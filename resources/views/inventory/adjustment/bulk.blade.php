@extends('layouts.app')
@section('title', 'Bulk Adjustment')

@section('content')
<div class="page-content py-4">
    <div class="container-fluid">
        <div class="row align-items-center mb-5">
            <div class="col">
                <h2 class="fw-bold text-dark mb-1">Bulk Stock Adjustment</h2>
                <p class="text-muted mb-0">Update multiple product levels simultaneously</p>
            </div>
        </div>

        <form action="{{ route('product-adjustments.bulk-store') }}" method="POST">
            @csrf
            <div class="card main-card shadow-sm border-0" style="border-radius: 24px; overflow: hidden;">
                <div class="card-body p-0">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3">Product Name</th>
                                <th class="py-3">Current Stock</th>
                                <th class="py-3" style="width: 200px;">Adjustment (+/-)</th>
                                <th class="pe-4 py-3">Preview Result</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $index => $product)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark">{{ $product->name }}</div>
                                    <input type="hidden" name="adjustments[{{ $index }}][product_id]" value="{{ $product->id }}">
                                </td>
                                <td><span class="badge bg-light text-dark border p-2">{{ $product->stock }} Units</span></td>
                                <td>
                                    <input type="number"
                                           name="adjustments[{{ $index }}][change]"
                                           class="form-control adj-input"
                                           placeholder="e.g. 10 or -5"
                                           data-current="{{ $product->stock }}">
                                </td>
                                <td class="pe-4">
                                    <span class="preview-text text-muted">No change</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white p-4 border-top">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <input type="text" name="reason" class="form-control" placeholder="Common reason for this bulk update (optional)">
                        </div>
                        <div class="col-md-6 text-end">
                            <a href="{{ route('product-adjustments.index') }}" class="btn btn-light rounded-pill px-4 me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold" style="background: linear-gradient(135deg, #6366f1 0%, #4338ca 100%); border:none;">
                                Apply All Changes
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    // Real-time preview of new stock levels
    document.querySelectorAll('.adj-input').forEach(input => {
        input.addEventListener('input', function() {
            const current = parseInt(this.dataset.current);
            const change = parseInt(this.value) || 0;
            const preview = this.closest('tr').querySelector('.preview-text');

            if (change === 0) {
                preview.innerHTML = 'No change';
                preview.className = 'preview-text text-muted';
            } else {
                const total = current + change;
                preview.innerHTML = `Result: <strong>${total}</strong>`;
                preview.className = change > 0 ? 'preview-text text-success' : 'preview-text text-danger';
            }
        });
    });
</script>
@endsection
