@extends('layouts.app')

@section('title', 'Expense Categories')

@section('content')

<style>
    /* Modern card shadow */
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
</style>

<div class="page-content">

    <!-- ======= KPI CARDS ======= -->
    <div class="row g-3 row-cols-1 row-cols-md-2 row-cols-xl-4">

        <div class="col">
            <div class="card card-modern kpi-card border-start border-info border-3">
                <div class="card-body">
                    <p class="mb-1 text-secondary">Total Categories</p>
                    <h4 class="my-1 text-info fw-bold">{{ $kpis['total_categories'] }}</h4>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card card-modern kpi-card border-start border-success border-3">
                <div class="card-body">
                    <p class="mb-1 text-secondary">Active Categories</p>
                    <h4 class="my-1 text-success fw-bold">{{ $kpis['active_categories'] }}</h4>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card card-modern kpi-card border-start border-danger border-3">
                <div class="card-body">
                    <p class="mb-1 text-secondary">Inactive Categories</p>
                    <h4 class="my-1 text-danger fw-bold">{{ $kpis['inactive_categories'] }}</h4>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card card-modern kpi-card border-start border-warning border-3">
                <div class="card-body">
                    <p class="mb-1 text-secondary">Total Expenses</p>
                    <h4 class="my-1 text-warning fw-bold">{{ $kpis['total_expenses'] }}</h4>
                </div>
            </div>
        </div>

    </div>

    <!-- ======= EXPENSE CATEGORIES TABLE ======= -->
    <div class="card card-modern mt-4">
        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">Expense Categories</h5>
            <a href="{{ route('expense-categories.create') }}" class="btn btn-primary btn-modern">
                <i class="bi bi-plus-lg"></i> Add Category
            </a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-modern table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td>{{ $loop->iteration + ($categories->currentPage() - 1) * $categories->perPage() }}</td>
                                <td class="fw-semibold">{{ $category->name }}</td>
                                <td>{{ $category->description ?? '-' }}</td>
                                <td>
                                    @if ($category->status === 'active')
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>{{ $category->created_at->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('expense-categories.show', $category->id) }}" class="btn btn-info btn-sm" title="View Category">
                                        <i class="bx bx-show"></i> View
                                    </a>
                                    <a href="{{ route('expense-categories.edit', $category->id) }}" class="btn btn-warning btn-sm" title="Edit Category">
                                        <i class="bx bx-edit-alt"></i> Edit
                                    </a>
                                    <form action="{{ route('expense-categories.destroy', $category->id) }}" method="POST" class="d-inline delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Delete Category">
                                            <i class="bx bx-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-3">
                    {{ $categories->links() }}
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

    @if (session('success'))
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
                text: "This action is permanent.",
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
