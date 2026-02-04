@extends('layouts.app')

@section('title', 'Purchase Returns List')

@section('content')

<style>
    /* Modern UI styling */
    .card-modern {
        border: none;
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(0,0,0,0.06);
        transition: 0.25s ease-in-out;
    }
    .card-modern:hover { transform: translateY(-4px); box-shadow: 0 8px 26px rgba(0,0,0,0.10); }
    .kpi-card:hover h4 { transform: scale(1.06); transition: .2s ease-in-out; }
    table.table-modern thead { background: #f7f9fc; border-bottom: 2px solid #e6e9ef; }
    table.table-modern tbody tr:hover { background: #f5fafe; transition: 0.2s ease; }
    .badge { border-radius: 30px !important; padding: 6px 14px; font-size: 0.75rem; }
    .btn-modern { border-radius: 30px; padding: 6px 14px; }
    .kpi-icon { font-size: 1.5rem; margin-right: 8px; }
</style>

<div class="page-content">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold"><i class="bx bx-list-ul me-2 text-primary"></i>Purchase Return Dashboard</h3>
    </div>

    {{-- KPI Cards --}}
    <div class="row g-3 row-cols-1 row-cols-md-2 row-cols-xl-5 mb-4">
        {{-- Total Credit Value --}}
        <div class="col">
            <div class="card card-modern kpi-card border-start border-info border-3">
                <div class="card-body d-flex align-items-center">
                    <i class="bx bx-undo kpi-icon text-info"></i>
                    <div>
                        <p class="mb-1 text-secondary">Total Credit Value</p>
                        <h4 class="my-1 text-info fw-bold">Ksh {{ number_format($kpis['totalReturns'] ?? 0, 2) }}</h4>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Refunded --}}
        <div class="col">
            <div class="card card-modern kpi-card border-start border-success border-3">
                <div class="card-body d-flex align-items-center">
                    <i class="bx bx-money kpi-icon text-success"></i>
                    <div>
                        <p class="mb-1 text-secondary">Total Refunded</p>
                        <h4 class="my-1 text-success fw-bold">Ksh {{ number_format($kpis['total_refunded'] ?? 0, 2) }}</h4>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pending Returns --}}
        <div class="col">
            <div class="card card-modern kpi-card border-start border-warning border-3">
                <div class="card-body d-flex align-items-center">
                    <i class="bx bx-time kpi-icon text-warning"></i>
                    <div>
                        <p class="mb-1 text-secondary">Pending Returns</p>
                        <h4 class="my-1 text-warning fw-bold">{{ $kpis['pendingReturns'] ?? 0 }}</h4>
                    </div>
                </div>
            </div>
        </div>

        {{-- Processed Returns --}}
        <div class="col">
            <div class="card card-modern kpi-card border-start border-primary border-3">
                <div class="card-body d-flex align-items-center">
                    <i class="bx bx-check-circle kpi-icon text-primary"></i>
                    <div>
                        <p class="mb-1 text-secondary">Processed Returns</p>
                        <h4 class="my-1 text-primary fw-bold">{{ $kpis['processedReturns'] ?? 0 }}</h4>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Records --}}
        <div class="col">
            <div class="card card-modern kpi-card border-start border-dark border-3">
                <div class="card-body d-flex align-items-center">
                    <i class="bx bx-archive kpi-icon text-dark"></i>
                    <div>
                        <p class="mb-1 text-secondary">Total Records</p>
                        <h4 class="my-1 text-dark fw-bold">{{ $returns->total() }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Purchase Returns Table --}}
    <div class="card card-modern">
        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">Purchase Returns History</h5>
            <a href="{{ route('purchase-returns.create') }}" class="btn btn-primary btn-modern">
                <i class="bx bx-plus-lg me-1"></i> Add Return
            </a>
        </div>

        <div class="card-body pt-0">
            <div class="table-responsive">
                <table class="table table-modern align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Reference</th>
                            <th>Purchase Ref</th>
                            <th>Supplier</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th class="text-end">Total Credit</th>
                            <th class="text-end">Refunded</th>
                            <th>Items</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($returns as $return)
                        <tr>
                            <td>{{ $loop->iteration + ($returns->currentPage() - 1) * $returns->perPage() }}</td>
                            <td><a href="{{ route('purchase-returns.show', $return->id) }}" class="text-primary fw-bold text-decoration-none">{{ $return->reference_no ?? '-' }}</a></td>
                            <td><a href="{{ route('purchases.show', $return->purchase_id) }}">{{ $return->purchase?->reference_no ?? '-' }}</a></td>
                            <td>{{ $return->supplier?->name ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($return->return_date)->format('d M Y') }}</td>
                            <td>
                                @php
                                    $statusClass = match($return->status) {
                                        'draft' => 'bg-secondary',
                                        'approved' => 'bg-warning text-dark',
                                        'partial_refund' => 'bg-info text-white',
                                        'refunded' => 'bg-success',
                                        'closed' => 'bg-dark text-white',
                                        default => 'bg-light text-dark',
                                    };
                                @endphp
                                <span class="badge {{ $statusClass }}">{{ ucfirst($return->status) }}</span>
                            </td>
                            <td class="text-end fw-bold text-danger">
                                Ksh {{ number_format($return->items->sum(fn($i)=>$i->quantity * $i->unit_price), 2) }}
                            </td>
                            <td class="text-end fw-bold text-success">
                                Ksh {{ number_format($return->payments->sum('amount'), 2) }}
                            </td>
                            <td>{{ $return->items->count() }}</td>
                            <td class="text-center">
                                <a href="{{ route('purchase-returns.show', $return->id) }}" class="btn btn-info btn-sm" title="View"><i class="bx bx-show"></i></a>
                                <a href="{{ route('purchase-returns.edit', $return->id) }}" class="btn btn-warning btn-sm" title="Edit"><i class="bx bx-edit-alt"></i></a>
                                <a href="{{ route('purchase-returns.print-invoice', $return->id) }}" target="_blank" class="btn btn-dark btn-sm" title="Print Invoice"><i class="bx bx-file"></i></a>
                                <a href="{{ route('purchase-returns.print-receipt', $return->id) }}" target="_blank" class="btn btn-dark btn-sm" title="Print receipt"><i class="bx bx-receipt"></i></a>
                                <form action="{{ route('purchase-returns.destroy', $return->id) }}" method="POST" class="d-inline delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Delete" {{ in_array($return->status, ['refunded','closed']) ? 'disabled' : '' }}>
                                        <i class="bx bx-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-4 text-secondary">No purchase returns found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- Pagination --}}
                <div class="mt-3 d-flex justify-content-between align-items-center">
                    <div>
                        Showing <strong>{{ $returns->firstItem() ?? 0 }}</strong> to <strong>{{ $returns->lastItem() ?? 0 }}</strong> of <strong>{{ $returns->total() }}</strong> returns
                    </div>
                    <div>
                        {{ $returns->links() }}
                    </div>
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

    // --- Flash Messages ---
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '{{ session('success') }}',
            timer: 2600,
            timerProgressBar: true,
            showConfirmButton: false
        });
    @endif

    // --- Delete Confirmation ---
    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Are you sure?',
                text: "Deleting this return will rollback stock. Proceed?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, Delete it!',
                confirmButtonColor: '#e3342f',
                cancelButtonColor: '#6c757d',
            }).then(result => {
                if(result.isConfirmed) form.submit();
            });
        });
    });

});
</script>
@endsection
