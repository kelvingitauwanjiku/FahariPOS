@extends('layouts.app')

@section('title', 'Barcodes List')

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

    <!-- ======= KPI CARDS ======= -->
    <div class="row g-3 row-cols-1 row-cols-md-3 row-cols-xl-3 mb-4">
        <div class="col">
            <div class="card card-modern kpi-card border-start border-info border-3">
                <div class="card-body">
                    <p class="mb-1 text-secondary">Total Barcodes</p>
                    <h4 class="my-1 text-info fw-bold">{{ $kpis['totalBarcodes'] }}</h4>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card card-modern kpi-card border-start border-success border-3">
                <div class="card-body">
                    <p class="mb-1 text-secondary">Active Barcodes</p>
                    <h4 class="my-1 text-success fw-bold">{{ $kpis['activeBarcodes'] }}</h4>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card card-modern kpi-card border-start border-danger border-3">
                <div class="card-body">
                    <p class="mb-1 text-secondary">Inactive Barcodes</p>
                    <h4 class="my-1 text-danger fw-bold">{{ $kpis['inactiveBarcodes'] }}</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- ======= SEARCH & ADD BUTTON ======= -->
    <div class="d-flex justify-content-between mb-3">
        <form action="{{ route('barcodes.index') }}" method="GET" class="d-flex">
            <input type="text" name="search" class="form-control me-2" placeholder="Search barcodes..." value="{{ $search }}">
            <button type="submit" class="btn btn-primary btn-modern">Search</button>
        </form>
        <a href="{{ route('barcodes.create') }}" class="btn btn-success btn-modern"><i class="bx bx-plus"></i> Add Barcode</a>
    </div>

    <!-- ======= BARCODE TABLE ======= -->
    <div class="card card-modern">
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Code</th>
                        <th>Type</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Created By</th>
                        <th>Updated By</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($barcodes as $barcode)
                        <tr>
                            <td>{{ $loop->iteration + ($barcodes->currentPage() - 1) * $barcodes->perPage() }}</td>
                            <td>{{ $barcode->code }}</td>
                            <td>{{ $barcode->type }}</td>
                            <td>{{ $barcode->description ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $barcode->is_active ? 'bg-success' : 'bg-danger' }}">
                                    {{ $barcode->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>{{ $barcode->creator?->name ?? '-' }}</td>
                            <td>{{ $barcode->updater?->name ?? '-' }}</td>
                            <td>
                                <a href="{{ route('barcodes.show', $barcode) }}" class="btn btn-info btn-sm"><i class="bx bx-show"></i></a>
                                <a href="{{ route('barcodes.edit', $barcode) }}" class="btn btn-warning btn-sm"><i class="bx bx-edit-alt"></i></a>
                                <form action="{{ route('barcodes.destroy', $barcode) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this barcode?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"><i class="bx bx-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">No barcodes found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $barcodes->withQueryString()->links() }}
        </div>
    </div>

</div>

@endsection
