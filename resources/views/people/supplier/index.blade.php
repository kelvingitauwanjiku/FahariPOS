@extends('layouts.app')

@section('title', 'Suppliers')

@section('content')
    <div class="page-content">

        {{-- Breadcrumb + Create Button --}}
        <div class="d-flex align-items-center mb-3">
            <h4 class="mb-0">Suppliers</h4>
            <div class="ms-auto">
                <a href="{{ route('suppliers.create') }}" class="btn btn-primary btn-sm bx bx-plus">
                    Add Supplier
                </a>
            </div>
        </div>

        {{-- KPIs --}}
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h5>Total Suppliers</h5>
                        <h3>{{ $total_suppliers }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h5>Active Suppliers</h5>
                        <h3>{{ $active_suppliers }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h5>Inactive Suppliers</h5>
                        <h3>{{ $inactive_suppliers }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h5>Total Credit Balance</h5>
                        <h3>{{ number_format($total_credit_balance, 2) }}</h3>
                    </div>
                </div>
            </div>
        </div>

        {{-- Search --}}
        <form method="GET" action="{{ route('suppliers.index') }}" class="mb-3">
            <div class="input-group">
                <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control" placeholder="Search suppliers...">
                <button class="btn btn-outline-primary" type="submit">Search</button>
            </div>
        </form>

        {{-- Suppliers Table --}}
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Full Name / Company</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Credit Remaining</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($suppliers as $supplier)
                    <tr>
                        <td>{{ $supplier->id }}</td>
                        <td>{{ $supplier->full_name }}</td>
                        <td>{{ $supplier->email ?? '-' }}</td>
                        <td>{{ $supplier->phone ?? '-' }}</td>
                        <td>
                            <span class="badge bg-{{ $supplier->status == 'active' ? 'success' : 'secondary' }}">
                                {{ ucfirst($supplier->status) }}
                            </span>
                        </td>
                        <td>{{ number_format($supplier->credit_remaining, 2) }}</td>
                        <td>
                            <a href="{{ route('suppliers.show', $supplier->id) }}" class="btn btn-info btn-sm bx bx-show"> View</a>
                            <a href="{{ route('suppliers.edit', $supplier->id) }}" class="btn btn-warning btn-sm bx bx-edit"> Edit</a>
                            <form action="{{ route('suppliers.destroy', $supplier->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Are you sure you want to delete this supplier?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm bx bx-trash"> Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">No suppliers found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-3">
            {{ $suppliers->withQueryString()->links() }}
        </div>

    </div>
@endsection
