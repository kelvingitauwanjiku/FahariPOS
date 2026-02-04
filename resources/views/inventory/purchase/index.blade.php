@extends('layouts.app')

@section('title', 'Purchases')

@section('content')

<style>
    /* Modern card shadow */
    .card-modern {
        border: none;
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(0,0,0,0.06);
        transition: 0.25s ease-in-out;
    }

    .card-modern:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 26px rgba(0,0,0,0.10);
    }

    /* KPI hover animations */
    .kpi-card:hover h4 {
        transform: scale(1.06);
        transition: .2s ease-in-out;
    }

    /* Table modern look */
    table.table-modern thead {
        background: #f7f9fc;
        border-bottom: 2px solid #e6e9ef;
    }

    table.table-modern tbody tr {
        transition: 0.2s ease;
    }

    table.table-modern tbody tr:hover {
        background: #f5fafe;
    }

    /* Badge rounded */
    .badge {
        border-radius: 30px !important;
        padding: 6px 14px;
        font-size: 0.75rem;
    }

    .btn-modern {
        border-radius: 30px;
        padding: 6px 14px;
    }

    .kpi-icon {
        font-size: 1.5rem;
        margin-right: 8px;
    }
</style>

<div class="page-content">

    <!-- ======= KPI CARDS ======= -->
    <div class="row g-3 row-cols-1 row-cols-md-2 row-cols-xl-5 mb-4">
        <div class="col">
            <div class="card card-modern kpi-card border-start border-info border-3">
                <div class="card-body d-flex align-items-center">
                    <i class="bx bx-cart kpi-icon text-info"></i>
                    <div>
                        <p class="mb-1 text-secondary">Total Purchases</p>
                        <h4 class="my-1 text-info fw-bold">{{ $kpis['total_purchases'] }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card card-modern kpi-card border-start border-success border-3">
                <div class="card-body d-flex align-items-center">
                    <i class="bx bx-money kpi-icon text-success"></i>
                    <div>
                        <p class="mb-1 text-secondary">Total Paid</p>
                        <h4 class="my-1 text-success fw-bold">Ksh {{ number_format($kpis['total_paid'], 2) }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card card-modern kpi-card border-start border-danger border-3">
                <div class="card-body d-flex align-items-center">
                    <i class="bx bx-error kpi-icon text-danger"></i>
                    <div>
                        <p class="mb-1 text-secondary">Total Due</p>
                        <h4 class="my-1 text-danger fw-bold">Ksh {{ number_format($kpis['total_due'], 2) }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card card-modern kpi-card border-start border-warning border-3">
                <div class="card-body d-flex align-items-center">
                    <i class="bx bx-time kpi-icon text-warning"></i>
                    <div>
                        <p class="mb-1 text-secondary">Pending</p>
                        <h4 class="my-1 text-warning fw-bold">{{ $kpis['count_pending'] }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card card-modern kpi-card border-start border-primary border-3">
                <div class="card-body d-flex align-items-center">
                    <i class="bx bx-check-circle kpi-icon text-primary"></i>
                    <div>
                        <p class="mb-1 text-secondary">Completed</p>
                        <h4 class="my-1 text-primary fw-bold">{{ $kpis['count_completed'] }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ======= PURCHASES TABLE ======= -->
    <div class="card card-modern">
        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">Purchases</h5>
            <a href="{{ route('purchases.create') }}" class="btn btn-primary btn-modern">
                <i class="bx bx-plus-lg"></i> Add Purchase
            </a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-modern table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Invoice</th>
                            <th>Supplier</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Total</th>
                            <th>Paid</th>
                            <th>Due</th>
                            <th>Items</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($purchases as $purchase)
                            <tr>
                                <td>{{ $loop->iteration + ($purchases->currentPage() - 1) * $purchases->perPage() }}</td>
                                <td>{{ $purchase->invoice_no ?? '-' }}</td>
                                <td>{{ $purchase->supplier?->name ?? '-' }}</td>
                                <td>{{ $purchase->purchase_date->format('d M Y') }}</td>
                                <td>
                                    @php
                                        $statusClass = match($purchase->status) {
                                            'pending' => 'bg-warning',
                                            'partial' => 'bg-info',
                                            'completed' => 'bg-success',
                                            'cancelled' => 'bg-secondary',
                                            default => 'bg-light text-dark',
                                        };
                                    @endphp
                                    <span class="badge {{ $statusClass }}">{{ ucfirst($purchase->status) }}</span>
                                </td>
                                <td>Ksh {{ number_format($purchase->total_amount, 2) }}</td>
                                <td>Ksh {{ number_format($purchase->paid_amount, 2) }}</td>
                                <td>Ksh {{ number_format($purchase->due_amount, 2) }}</td>
                                <td>{{ $purchase->items->count() }}</td>
                                <td>
                                    <a href="{{ route('purchases.show', $purchase->id) }}" class="btn btn-info btn-sm" title="View"><i class="bx bx-show"></i></a>
                                    <a href="{{ route('purchases.edit', $purchase->id) }}" class="btn btn-warning btn-sm" title="Edit"><i class="bx bx-edit-alt"></i></a>
                                    <a href="{{ route('purchases.print-receipt', $purchase->id) }}" target="_blank" class="btn btn-secondary btn-sm" title="Print Receipt"><i class="bx bx-receipt"></i></a>
                                    <a href="{{ route('purchases.print-invoice', $purchase->id) }}" target="_blank" class="btn btn-dark btn-sm" title="Print Invoice"><i class="bx bx-file"></i></a>
                                    <form action="{{ route('purchases.destroy', $purchase->id) }}" method="POST" class="d-inline delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Delete"><i class="bx bx-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-secondary">No purchases found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-3 d-flex justify-content-between align-items-center">
                    <div>
                        Showing {{ $purchases->firstItem() ?? 0 }} to {{ $purchases->lastItem() ?? 0 }} of {{ $purchases->total() }} purchases
                    </div>
                    <div>
                        {{ $purchases->links() }}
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

    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Are you sure?',
                text: "This action is permanent.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Delete',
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
