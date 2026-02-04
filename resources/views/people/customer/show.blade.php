@extends('layouts.app')

@section('title', 'Customer Details')

@section('content')
    <div class="page-content">

        <div class="page-breadcrumb d-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Customer Details</div>
            <div class="ms-auto">
                <a href="{{ route('customers.index') }}" class="btn btn-outline-primary btn-sm">
                    Back to Customers
                </a>
            </div>
        </div>

        <div class="row g-4">

            {{-- Personal & Company Info --}}
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0">Personal / Company Info</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Full Name:</strong> {{ $customer->full_name }}</p>
                        <p><strong>Company:</strong> {{ $customer->company_name ?? '-' }}</p>
                        <p><strong>Email:</strong> {{ $customer->email ?? '-' }}</p>
                        <p><strong>Phone:</strong> {{ $customer->phone ?? '-' }}</p>
                        <p><strong>Alternate Phone:</strong> {{ $customer->alternate_phone ?? '-' }}</p>
                        <p>
                            <strong>Status:</strong>
                            <span class="badge bg-{{ $customer->status == 'active' ? 'success' : 'secondary' }}">
                                {{ ucfirst($customer->status) }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>

            {{-- Address Info --}}
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0">Address</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Address:</strong> {{ $customer->address ?? '-' }}</p>
                        <p><strong>City:</strong> {{ $customer->city ?? '-' }}</p>
                        <p><strong>State:</strong> {{ $customer->state ?? '-' }}</p>
                        <p><strong>Postal Code:</strong> {{ $customer->postal_code ?? '-' }}</p>
                        <p><strong>Country:</strong> {{ $customer->country ?? '-' }}</p>
                    </div>
                </div>
            </div>

            {{-- Notes --}}
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0">Notes</h5>
                    </div>
                    <div class="card-body">
                        <p>{{ $customer->notes ?? '-' }}</p>
                    </div>
                </div>
            </div>

            {{-- Credit Overview --}}
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0">Credit Overview</h5>
                    </div>
                    <div class="card-body">

                        <p><strong>Credit Limit:</strong> {{ number_format($customer->credit_limit, 2) }}</p>
                        <p><strong>Current Balance:</strong> {{ number_format($customer->current_balance, 2) }}</p>
                        <p><strong>Credit Remaining:</strong> {{ number_format($customer->credit_remaining, 2) }}</p>

                        <p><strong>Credit Usage:</strong></p>
                        <div class="progress mb-2" style="height: 20px;">
                            <div class="progress-bar bg-{{ $credit_usage_percent >= 100 ? 'danger' : 'primary' }}"
                                 role="progressbar"
                                 style="width: {{ min($credit_usage_percent, 100) }}%;">
                                {{ $credit_usage_percent }}%
                            </div>
                        </div>

                        <p><strong>Status:</strong>
                            <span class="badge
                                bg-{{ $status_flag == 'Over Credit Limit' ? 'danger' : ($status_flag == 'Overpaid' ? 'success' : ($status_flag == 'Good Standing' ? 'primary' : 'secondary')) }}">
                                {{ $status_flag }}
                            </span>
                        </p>

                    </div>
                </div>
            </div>

        </div>

        {{-- Audit Info --}}
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0">Audit Info</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Created By:</strong> {{ $customer->creator?->name ?? '-' }}</p>
                        <p><strong>Updated By:</strong> {{ $customer->updater?->name ?? '-' }}</p>
                        <p><strong>Created At:</strong> {{ $customer->created_at->format('d M Y, H:i') }}</p>
                        <p><strong>Updated At:</strong> {{ $customer->updated_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
