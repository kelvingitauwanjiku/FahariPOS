@extends('layouts.app')

@section('title', 'Customers')

@section('content')

    <div class="page-content">

        {{-- Page Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold">Customers</h4>
            <a href="{{ route('customers.create') }}" class="btn btn-primary px-4">
                <i class="bx bx-plus-circle me-1"></i> Add Customer
            </a>
        </div>

        {{-- KPI CARDS --}}
        <div class="row mb-4">

            <div class="col-md-3">
                <div class="card shadow-sm border-0 kpi-card">
                    <div class="card-body">
                        <h6 class="text-muted mb-1">Total Customers</h6>
                        <h3 class="fw-bold">{{ $total_customers }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-0 kpi-card">
                    <div class="card-body">
                        <h6 class="text-muted mb-1">Active</h6>
                        <h3 class="text-success fw-bold">{{ $active_customers }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-0 kpi-card">
                    <div class="card-body">
                        <h6 class="text-muted mb-1">Inactive</h6>
                        <h3 class="text-danger fw-bold">{{ $inactive_customers }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-0 kpi-card">
                    <div class="card-body">
                        <h6 class="text-muted mb-1">Total Credit Balance</h6>
                        <h3 class="text-primary fw-bold">Ksh {{ number_format($total_credit_balance, 2) }}</h3>
                    </div>
                </div>
            </div>

        </div>

        {{-- Search + Filter --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('customers.index') }}" class="row g-3">

                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                            placeholder="Search customer name, company, email, phone...">
                    </div>

                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">Filter by Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <select name="sort" class="form-select">
                            <option value="">Sort By</option>
                            <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name</option>
                            <option value="created" {{ request('sort') == 'created' ? 'selected' : '' }}>Newest</option>
                        </select>
                    </div>

                    <div class="col-md-2 d-grid">
                        <button class="btn btn-dark">Apply</button>
                    </div>

                </form>
            </div>
        </div>

        {{-- Customer TABLE --}}
        <div class="card shadow-sm border-0">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Company</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th>Credit</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($customers as $customer)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        <strong>{{ $customer->full_name }}</strong>
                                        <br>
                                        <small class="text-muted">ID: {{ $customer->id }}</small>
                                    </td>

                                    <td>{{ $customer->company_name ?? '-' }}</td>

                                    <td>{{ $customer->email ?? '-' }}</td>

                                    <td>{{ $customer->phone ?? '-' }}</td>

                                    <td>
                                        @if ($customer->status === 'active')
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="fw-bold text-primary">
                                            Ksh {{ number_format($customer->current_balance, 2) }}
                                        </span>
                                        <br>
                                        <small class="text-muted">
                                            Limit: Ksh {{ number_format($customer->credit_limit, 2) }}
                                        </small>
                                    </td>

                                    <td>
                                        {{-- Container for grouping action buttons --}}
                                        <div class="d-flex gap-2">

                                            {{-- 1. View Button (Info/Blue) --}}
                                            <a href="{{ route('customers.show', $customer->id) }}"
                                                class="btn btn-info btn-sm btn-modern" title="View Customer Details">
                                                <i class="bx bx-show"></i> View
                                            </a>

                                            {{-- 2. Edit Button (Warning/Yellow) --}}
                                            <a href="{{ route('customers.edit', $customer->id) }}"
                                                class="btn btn-warning btn-sm btn-modern" title="Edit Customer">
                                                <i class="bx bx-edit-alt"></i> Edit
                                            </a>

                                            {{-- 3. Delete Form/Button (Danger/Red) --}}
                                            {{-- Note: The `delete-form` class is added for SweetAlert2 integration, as seen in the Department index. --}}
                                            <form action="{{ route('customers.destroy', $customer->id) }}" method="POST"
                                                class="d-inline delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm btn-modern"
                                                    title="Delete Customer">
                                                    <i class="bx bx-trash"></i> Delete
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">
                                        No customers found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-3">
                    {{ $customers->links() }}
                </div>

            </div>
        </div>

    </div>

@endsection
