@extends('layouts.app')

@section('title', 'Brand Portfolio')

@section('content')

    <style>
        /* Synced with Project Premium UI */
        :root {
            --glass-bg: rgba(255, 255, 255, 0.9);
            --brand-gradient: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
        }

        .page-content {
            background: #f8fafc;
            min-height: 100vh;
            padding: 2rem;
        }

        /* Modern KPI Cards */
        .kpi-card {
            border: none;
            border-radius: 20px;
            background: #fff;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .kpi-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.08);
        }

        .kpi-icon-box {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        /* Helper Backgrounds for KPI colors if not in main CSS */
        .bg-light-primary {
            background-color: rgba(99, 102, 241, 0.1);
        }

        .bg-light-info {
            background-color: rgba(6, 182, 212, 0.1);
        }

        .bg-light-success {
            background-color: rgba(34, 197, 94, 0.1);
        }

        .bg-light-warning {
            background-color: rgba(245, 158, 11, 0.1);
        }

        .bg-light-danger {
            background-color: rgba(239, 68, 68, 0.1);
        }

        /* Brand List UI */
        .main-card {
            border: none;
            border-radius: 24px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
        }

        .brand-logo-container {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #f1f5f9;
            padding: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .brand-logo-container img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .table-modern thead th {
            background-color: #f8fafc;
            text-transform: uppercase;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 1px;
            color: #64748b;
            padding: 20px 15px;
            border: none;
        }

        .btn-create-brand {
            background: var(--brand-gradient);
            border: none;
            border-radius: 12px;
            padding: 12px 24px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
            color: white;
        }

        .btn-create-brand:hover {
            color: white;
            opacity: 0.9;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
        }
    </style>

    <div class="page-content">
        <div class="row align-items-center mb-5">
            <div class="col">
                <h2 class="fw-bold text-dark mb-1">Brand Identity Hub</h2>
                <p class="text-muted mb-0">Manage manufacturer profiles and catalog distribution</p>
            </div>
            <div class="col-auto d-flex gap-3">
                <div class="search-box">
                    <form action="{{ route('brands.index') }}" method="GET" class="d-flex">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-0 shadow-sm rounded-start-pill ps-3">
                                <i class='bx bx-search text-muted'></i>
                            </span>
                            <input type="text" name="search" value="{{ $search }}"
                                class="form-control rounded-end-pill border-0 shadow-sm px-3"
                                placeholder="Search brands...">
                        </div>
                    </form>
                </div>
                @if (auth()->user()->hasPermission('brand.create'))
                    <a href="{{ route('brands.create') }}" class="btn btn-create-brand">
                        <i class="bx bx-plus-circle me-1"></i> New Brand
                    </a>
                @endif
            </div>
        </div>

        <div class="row g-4 mb-5">
            @php
                $currency = $setting->currency_symbol ?? '$';
                $stats = [
                    [
                        'label' => 'Total Brands',
                        'value' => number_format($kpis['totalBrands']),
                        'icon' => 'bx-collection',
                        'color' => 'primary',
                    ],
                    [
                        'label' => 'Total Products',
                        'value' => number_format($kpis['totalProducts']),
                        'icon' => 'bx-package',
                        'color' => 'info',
                    ],
                    [
                        'label' => 'Global Stock',
                        'value' => number_format($kpis['totalStock']),
                        'icon' => 'bx-archive-in',
                        'color' => 'success',
                    ],
                    [
                        'label' => 'Brand Sales',
                        'value' => $currency . number_format($kpis['totalSales'], 2),
                        'icon' => 'bx-trending-up',
                        'color' => 'warning',
                    ],
                ];
            @endphp

            @foreach ($stats as $stat)
                <div class="col-md-3">
                    <div class="kpi-card p-4">
                        <div class="d-flex align-items-center">
                            <div class="kpi-icon-box bg-light-{{ $stat['color'] }} text-{{ $stat['color'] }} me-3">
                                <i class='bx {{ $stat['icon'] }}'></i>
                            </div>
                            <div>
                                <h6 class="text-muted small fw-bold mb-1">{{ $stat['label'] }}</h6>
                                <h4 class="mb-0 fw-bold">{{ $stat['value'] }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="card main-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-modern mb-0 align-middle">
                        <thead>
                            <tr>
                                <th class="ps-4">Brand Details</th>
                                <th>Status</th>
                                <th>Products</th>
                                <th>Total Stock</th>
                                <th>Rev. Contribution</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($brands as $brand)
                                <tr>
                                    <td class="ps-4 py-4">
                                        <div class="d-flex align-items-center">
                                            <div class="brand-logo-container me-3 shadow-sm">
                                                @if ($brand->logo)
                                                    <img src="{{ asset('storage/' . $brand->logo) }}"
                                                        alt="{{ $brand->name }}">
                                                @else
                                                    <span
                                                        class="text-muted fw-bold">{{ strtoupper(substr($brand->name, 0, 1)) }}</span>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark fs-6">{{ $brand->name }}</div>
                                                <div class="text-muted small">Slug: {{ $brand->slug }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if ($brand->is_active)
                                            <span class="status-badge bg-light-success text-success">
                                                <i class="bx bxs-circle me-1" style="font-size: 8px;"></i> ACTIVE
                                            </span>
                                        @else
                                            <span class="status-badge bg-light-danger text-danger">
                                                <i class="bx bxs-circle me-1" style="font-size: 8px;"></i> INACTIVE
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ number_format($brand->total_products) }}
                                            Items</div>
                                    </td>
                                    <td>
                                        <div class="badge bg-light text-dark border px-3">
                                            {{ number_format($brand->total_stock) }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark">
                                            {{ $currency }}{{ number_format($brand->total_sales, 2) }}</div>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex justify-content-end gap-2">
                                            <a href="{{ route('brands.show', $brand->id) }}"
                                                class="btn btn-light btn-sm rounded-3 border" title="View Details">
                                                <i class='bx bx-show-alt'></i>
                                            </a>

                                            @if (auth()->user()->hasPermission('brand.edit'))
                                                <a href="{{ route('brands.edit', $brand->id) }}"
                                                    class="btn btn-light btn-sm rounded-3 border" title="Edit Brand">
                                                    <i class='bx bx-edit-alt'></i>
                                                </a>
                                            @endif

                                            @if (auth()->user()->hasPermission('brand.delete'))
                                                <form action="{{ route('brands.destroy', $brand->id) }}" method="POST"
                                                    class="delete-form d-inline">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-light-danger btn-sm rounded-3"
                                                        title="Delete Brand">
                                                        <i class='bx bx-trash'></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <div class="py-4">
                                            <i class='bx bx-package fs-1 text-muted mb-3'></i>
                                            <p class="text-muted">No brands found in the inventory system.</p>
                                            @if ($search)
                                                <a href="{{ route('brands.index') }}"
                                                    class="btn btn-sm btn-outline-primary rounded-pill">Clear Search</a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="mt-4 px-2 d-flex justify-content-between align-items-center">
            <div class="text-muted small">
                Showing {{ $brands->firstItem() }} to {{ $brands->lastItem() }} of {{ $brands->total() }} brands
            </div>
            <div>
                {{ $brands->appends(['search' => $search])->links() }}
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Handle Success Alerts from Controller
            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Operation Successful',
                    text: '{{ session('success') }}',
                    timer: 3000,
                    showConfirmButton: false
                });
            @endif

            // Handle Delete Confirmation
            document.querySelectorAll('.delete-form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Remove Brand?',
                        text: "Deleting this brand might affect associated products and reports.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc2626',
                        cancelButtonColor: '#64748b',
                        confirmButtonText: 'Yes, Delete It',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            this.submit();
                        }
                    });
                });
            });
        });
    </script>
@endsection
