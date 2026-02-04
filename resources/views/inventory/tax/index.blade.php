@extends('layouts.app')

@section('title', 'Taxes')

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
        box-shadow: 0 8px 26px rgba(0,0,0,0.1);
    }
    .kpi-card:hover h4 {
        transform: scale(1.06);
        transition: 0.2s ease-in-out;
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
    table.table-modern thead {
        background: #f7f9fc;
        border-bottom: 2px solid #e6e9ef;
    }
    table.table-modern tbody tr:hover {
        background: #f5fafe;
    }
</style>

<div class="page-content">

    <!-- ======= KPI CARDS ======= -->
    <div class="row g-3 row-cols-1 row-cols-md-2 row-cols-xl-3 mb-4">
        <div class="col">
            <div class="card card-modern kpi-card border-start border-primary border-3">
                <div class="card-body">
                    <p class="mb-1 text-secondary">Total Taxes</p>
                    <h4 class="my-1 text-primary fw-bold">{{ $kpis['totalTaxes'] }}</h4>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card card-modern kpi-card border-start border-success border-3">
                <div class="card-body">
                    <p class="mb-1 text-secondary">Active Taxes</p>
                    <h4 class="my-1 text-success fw-bold">{{ $kpis['activeTaxes'] }}</h4>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card card-modern kpi-card border-start border-danger border-3">
                <div class="card-body">
                    <p class="mb-1 text-secondary">Inactive Taxes</p>
                    <h4 class="my-1 text-danger fw-bold">{{ $kpis['inactiveTaxes'] }}</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- ======= TAXES TABLE ======= -->
    <div class="card card-modern">
        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">Taxes</h5>
            <a href="{{ route('tax-rates.create') }}" class="btn btn-primary btn-modern">
                <i class="bi bi-plus-lg"></i> Add Tax
            </a>
        </div>

        <div class="card-body">
            <form method="GET" action="{{ route('tax-rates.index') }}" class="mb-3">
                <div class="input-group">
                    <input type="text" name="search" class="form-control form-control-modern" placeholder="Search taxes..." value="{{ $search }}">
                    <button class="btn btn-outline-secondary btn-modern" type="submit"><i class="bi bi-search"></i> Search</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-modern table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Code</th>
                            <th>Rate (%)</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($taxes as $tax)
                        <tr>
                            <td>{{ $loop->iteration + ($taxes->currentPage() - 1) * $taxes->perPage() }}</td>
                            <td>{{ $tax->name }}</td>
                            <td>{{ $tax->code }}</td>
                            <td>{{ number_format($tax->rate, 2) }}</td>
                            <td>
                                @if($tax->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('tax-rates.show', $tax->id) }}" class="btn btn-info btn-sm" title="View Tax">
                                    <i class="bx bx-show"></i>
                                </a>
                                <a href="{{ route('tax-rates.edit', $tax->id) }}" class="btn btn-warning btn-sm" title="Edit Tax">
                                    <i class="bx bx-edit-alt"></i>
                                </a>
                                <form action="{{ route('tax-rates.destroy', $tax->id) }}" method="POST" class="d-inline delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Delete Tax">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">No taxes found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-3">
                    {{ $taxes->links() }}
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
                text: "This action is permanent!",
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
