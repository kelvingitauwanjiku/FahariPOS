@extends('layouts.app')

@section('title', 'Supplier Details')

@section('content')
    <div class="page-content">

        {{-- Breadcrumb + Back --}}
        <div class="d-flex align-items-center mb-3">
            <h4 class="mb-0">Supplier Details</h4>
            <div class="ms-auto">
                <a href="{{ route('suppliers.index') }}" class="btn btn-outline-primary btn-sm">
                    Back to Suppliers
                </a>
            </div>
        </div>

        {{-- KPIs --}}
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h6>Credit Limit</h6>
                        <h4>{{ number_format($supplier->credit_limit, 2) }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h6>Current Balance</h6>
                        <h4>{{ number_format($supplier->current_balance, 2) }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h6>Credit Remaining</h6>
                        <h4>{{ number_format($supplier->credit_remaining, 2) }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h6>Status</h6>
                        <span class="badge bg-{{ $supplier->status == 'active' ? 'success' : 'secondary' }}">
                            {{ ucfirst($supplier->status) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Supplier Details --}}
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-3">Supplier Information</h5>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Full Name / Company:</strong> {{ $supplier->full_name }}
                    </div>
                    <div class="col-md-6">
                        <strong>Email:</strong> {{ $supplier->email ?? '-' }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong>Phone:</strong> {{ $supplier->phone ?? '-' }}
                    </div>
                    <div class="col-md-4">
                        <strong>Alternate Phone:</strong> {{ $supplier->alternate_phone ?? '-' }}
                    </div>
                    <div class="col-md-4">
                        <strong>City:</strong> {{ $supplier->city ?? '-' }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong>State:</strong> {{ $supplier->state ?? '-' }}
                    </div>
                    <div class="col-md-4">
                        <strong>Postal Code:</strong> {{ $supplier->postal_code ?? '-' }}
                    </div>
                    <div class="col-md-4">
                        <strong>Country:</strong> {{ $supplier->country ?? '-' }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <strong>Notes:</strong>
                        <p>{{ $supplier->notes ?? 'No notes added.' }}</p>
                    </div>
                </div>

                {{-- Credit Status Flag --}}
                <div class="row">
                    <div class="col-md-12">
                        @php
                            $status_flag = $supplier->current_balance > $supplier->credit_limit ? 'Over Credit Limit' : ($supplier->current_balance < 0 ? 'Overpaid' : ($supplier->current_balance == 0 ? 'Zero Balance' : 'Good Standing'));
                        @endphp
                        <div class="alert alert-{{ $status_flag == 'Good Standing' ? 'success' : ($status_flag == 'Zero Balance' ? 'info' : 'danger') }}">
                            <strong>Credit Status:</strong> {{ $status_flag }}
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="mt-3">
                    <a href="{{ route('suppliers.edit', $supplier->id) }}" class="btn btn-warning">Edit Supplier</a>
                    <form action="{{ route('suppliers.destroy', $supplier->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Are you sure you want to delete this supplier?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete Supplier</button>
                    </form>
                </div>

            </div>
        </div>

    </div>
@endsection
