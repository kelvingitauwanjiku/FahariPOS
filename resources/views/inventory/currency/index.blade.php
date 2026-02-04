@extends('layouts.app')

@section('title', 'Currencies')

@section('content')

<style>
    .card-modern {
        border: none;
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.06);
        transition: 0.25s ease-in-out;
    }

    .card-modern:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 26px rgba(0, 0, 0, 0.10);
    }

    .kpi-card:hover h4 {
        transform: scale(1.06);
        transition: .2s ease-in-out;
    }

    table.table-modern thead {
        background: #f7f9fc;
        border-bottom: 2px solid #e6e9ef;
    }

    table.table-modern tbody tr:hover {
        background: #f5fafe;
    }

    .badge {
        border-radius: 30px !important;
        padding: 6px 14px;
        font-size: 0.75rem;
    }

    .btn-modern {
        border-radius: 30px;
        padding: 6px 14px;
    }
</style>

<div class="page-content">

    <!-- ======= KPI CARDS ======= -->
    <div class="row g-3 row-cols-1 row-cols-md-2 row-cols-xl-3 mb-4">

        <div class="col">
            <div class="card card-modern kpi-card border-start border-primary border-3">
                <div class="card-body">
                    <p class="mb-1 text-secondary">Total Currencies</p>
                    <h4 class="my-1 text-primary fw-bold">{{ $kpis['totalCurrencies'] }}</h4>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card card-modern kpi-card border-start border-success border-3">
                <div class="card-body">
                    <p class="mb-1 text-secondary">Active Currencies</p>
                    <h4 class="my-1 text-success fw-bold">{{ $kpis['activeCurrencies'] }}</h4>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card card-modern kpi-card border-start border-danger border-3">
                <div class="card-body">
                    <p class="mb-1 text-secondary">Inactive Currencies</p>
                    <h4 class="my-1 text-danger fw-bold">{{ $kpis['inactiveCurrencies'] }}</h4>
                </div>
            </div>
        </div>

    </div>

    <!-- ======= CURRENCIES TABLE ======= -->
    <div class="card card-modern">
        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">Currencies</h5>
            <a href="{{ route('currencies.create') }}" class="btn btn-primary btn-modern">
                <i class="bi bi-plus-lg"></i> Add Currency
            </a>
        </div>

        <div class="card-body">
            <form action="{{ route('currencies.index') }}" method="GET" class="mb-3">
                <div class="input-group">
                    <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control form-control-modern" placeholder="Search by name, code or symbol">
                    <button class="btn btn-secondary btn-modern" type="submit">Search</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-modern table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Code</th>
                            <th>Symbol</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($currencies as $currency)
                            <tr>
                                <td>{{ $loop->iteration + ($currencies->currentPage() - 1) * $currencies->perPage() }}</td>
                                <td>{{ $currency->name }}</td>
                                <td>{{ $currency->code }}</td>
                                <td>{{ $currency->symbol ?? '-' }}</td>
                                <td>
                                    @if ($currency->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('currencies.show', $currency->id) }}" class="btn btn-info btn-sm"><i class="bx bx-show"></i> View</a>
                                    <a href="{{ route('currencies.edit', $currency->id) }}" class="btn btn-warning btn-sm"><i class="bx bx-edit-alt"></i> Edit</a>
                                    <form action="{{ route('currencies.destroy', $currency->id) }}" method="POST" class="d-inline delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"><i class="bx bx-trash"></i> Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No currencies found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-3">
                    {{ $currencies->links() }}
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

    // Delete confirmation
    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            Swal.fire({
                title: 'Are you sure?',
                text: "This action cannot be undone.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Delete',
                confirmButtonColor: '#e3342f',
                cancelButtonColor: '#6c757d',
            }).then(result => {
                if (result.isConfirmed) form.submit();
            });
        });
    });

});
</script>
@endsection
