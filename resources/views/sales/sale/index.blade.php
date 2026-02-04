@extends('layouts.app')

@section('title', 'Sales Dashboard')

@section('content')
<div class="page-content">

    {{-- ========================= --}}
    {{-- KPI CARDS                --}}
    {{-- ========================= --}}
    <div class="row mb-4 g-3">
        @php
            $kpi_cards = [
                ['title' => "Today's Sales", 'count' => 'Ksh '.number_format($kpis['today_sales'] ?? 0,2), 'icon' => 'bx-money', 'color' => 'bg-primary'],
                ['title' => 'Pending Payments', 'count' => 'Ksh '.number_format($kpis['pending_payments'] ?? 0,2), 'icon' => 'bx-time', 'color' => 'bg-warning'],
                ['title' => 'Total Customers', 'count' => $kpis['total_customers'] ?? 0, 'icon' => 'bx-user-circle', 'color' => 'bg-success'],
                ['title' => 'Gross Revenue', 'count' => 'Ksh '.number_format($kpis['gross_revenue'] ?? 0,2), 'icon' => 'bx-trending-up', 'color' => 'bg-info'],
                ['title' => 'Completed Sales', 'count' => $kpis['completed_sales'] ?? 0, 'icon' => 'bx-check-circle', 'color' => 'bg-dark'],
            ];
        @endphp

        @foreach($kpi_cards as $kpi)
            <div class="col-md-3 col-sm-6 {{ $loop->iteration > 4 ? 'col-lg-2' : '' }}">
                <div class="card text-white {{ $kpi['color'] }} shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title mb-1"><i class="bx {{ $kpi['icon'] }} me-2"></i> {{ $kpi['title'] }}</h5>
                        <h3 class="card-text fw-bold">{{ $kpi['count'] }}</h3>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ========================= --}}
    {{-- ACTION BUTTONS           --}}
    {{-- ========================= --}}
    <div class="d-flex justify-content-end align-items-center mb-3">
        <a href="{{ route('sales.create') }}" class="btn btn-primary me-2"><i class="bx bx-plus-circle me-1"></i> New Sale</a>
        <a href="{{ route('pos.index') }}" class="btn btn-success"><i class="bx bx-cart me-1"></i> Go to POS</a>
    </div>

    {{-- ========================= --}}
    {{-- FILTER/SEARCH FORM       --}}
    {{-- ========================= --}}
    <div class="card shadow-sm mb-4 p-3">
        <form method="GET" action="{{ route('sales.index') }}" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label for="search_invoice" class="form-label mb-1">Invoice No</label>
                <input type="text" name="search_invoice" value="{{ request('search_invoice') }}" class="form-control" placeholder="Invoice No">
            </div>
            <div class="col-md-3">
                <label for="search_customer" class="form-label mb-1">Customer</label>
                <input type="text" name="search_customer" value="{{ request('search_customer') }}" class="form-control" placeholder="Customer Name">
            </div>
            <div class="col-md-2">
                <label for="status" class="form-label mb-1">Status</label>
                <select name="status" id="status" class="form-select">
                    <option value="">All</option>
                    <option value="draft" {{ request('status')=='draft'?'selected':'' }}>Draft</option>
                    <option value="completed" {{ request('status')=='completed'?'selected':'' }}>Completed</option>
                    <option value="cancelled" {{ request('status')=='cancelled'?'selected':'' }}>Cancelled</option>
                    <option value="returned" {{ request('status')=='returned'?'selected':'' }}>Returned</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="payment_status" class="form-label mb-1">Payment Status</label>
                <select name="payment_status" id="payment_status" class="form-select">
                    <option value="">All</option>
                    <option value="paid" {{ request('payment_status')=='paid'?'selected':'' }}>Paid</option>
                    <option value="partial" {{ request('payment_status')=='partial'?'selected':'' }}>Partial</option>
                    <option value="due" {{ request('payment_status')=='due'?'selected':'' }}>Due</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="from" class="form-label mb-1">From</label>
                <input type="date" name="from" value="{{ request('from') }}" class="form-control">
            </div>
            <div class="col-md-2">
                <label for="to" class="form-label mb-1">To</label>
                <input type="date" name="to" value="{{ request('to') }}" class="form-control">
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary"><i class="bx bx-search-alt-2 me-1"></i> Filter</button>
            </div>
            <div class="col-md-2 d-grid">
                <a href="{{ route('sales.index') }}" class="btn btn-secondary"><i class="bx bx-reset me-1"></i> Reset</a>
            </div>
        </form>
    </div>

    {{-- ========================= --}}
    {{-- SALES TABLE              --}}
    {{-- ========================= --}}
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Invoice No</th>
                            <th>Customer</th>
                            <th>Warehouse</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th class="text-end">Total</th>
                            <th class="text-end">Paid</th>
                            <th class="text-end">Due</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales as $sale)
                        <tr>
                            <td>{{ $loop->iteration + ($sales->currentPage()-1)*$sales->perPage() }}</td>
                            <td><a href="{{ route('sales.show', $sale->id) }}" class="text-primary fw-bold text-decoration-none">{{ $sale->invoice_no }}</a></td>
                            <td>{{ $sale->customer?->name ?? 'Walk-in' }}</td>
                            <td>{{ $sale->warehouse?->name ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($sale->sale_date)->format('d M Y') }}</td>
                            <td>
                                @php
                                    $statusClass = match($sale->status) {
                                        'draft' => 'bg-secondary',
                                        'completed' => 'bg-success',
                                        'cancelled' => 'bg-danger',
                                        'returned' => 'bg-warning text-dark',
                                        default => 'bg-light text-dark',
                                    };
                                @endphp
                                <span class="badge {{ $statusClass }}">{{ ucfirst($sale->status) }}</span>
                            </td>
                            <td class="text-end fw-bold text-danger">Ksh {{ number_format($sale->total_amount,2) }}</td>
                            <td class="text-end fw-bold text-success">Ksh {{ number_format($sale->paid_amount,2) }}</td>
                            <td class="text-end fw-bold text-warning">Ksh {{ number_format($sale->due_amount,2) }}</td>
                            <td class="text-center">
                                <a href="{{ route('sales.show', $sale->id) }}" class="btn btn-info btn-sm"><i class="bx bx-show"></i></a>
                                <a href="{{ route('sales.edit', $sale->id) }}" class="btn btn-warning btn-sm"><i class="bx bx-edit"></i></a>
                                <form action="{{ route('sales.destroy', $sale->id) }}" method="POST" class="d-inline delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Delete" {{ $sale->status=='completed'?'disabled':'' }}><i class="bx bx-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">No sales found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="mt-3 d-flex justify-content-between align-items-center px-3 pb-3">
                @if($sales->total() > 0)
                    <div>
                        Showing <strong>{{ $sales->firstItem() }}</strong> to <strong>{{ $sales->lastItem() }}</strong> of <strong>{{ $sales->total() }}</strong> sales
                    </div>
                @endif
                <div>
                    {{ $sales->appends(request()->except('page'))->links('vendor.pagination.bootstrap-5') }}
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

    document.querySelectorAll('.delete-form').forEach(form=>{
        form.addEventListener('submit', function(e){
            if(e.submitter.disabled) return;
            e.preventDefault();
            Swal.fire({
                title:'Are you sure?',
                text:'Deleting this sale will rollback inventory and payments.',
                icon:'warning',
                showCancelButton:true,
                confirmButtonText:'Yes, Delete it!',
                confirmButtonColor:'#d33',
                cancelButtonColor:'#6c757d',
            }).then(result=>{
                if(result.isConfirmed) form.submit();
            });
        });
    });
});
</script>
@endsection
