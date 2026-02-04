@extends('layouts.app')

@section('title', 'Stock Reconciliation')

@section('content')

<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.9);
        --primary-gradient: linear-gradient(135deg, #6366f1 0%, #4338ca 100%);
        --surface-color: #ffffff;
    }

    .page-content { background: #f8fafc; min-height: 100vh; padding: 25px; }

    /* Enhanced KPI Cards */
    .kpi-card {
        border: none;
        border-radius: 20px;
        background: var(--surface-color);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        position: relative;
        overflow: hidden;
    }
    .kpi-card:hover { transform: translateY(-7px); box-shadow: 0 12px 25px rgba(0,0,0,0.06); }

    .kpi-card::after {
        content: ""; position: absolute; top: 0; right: 0;
        width: 100px; height: 100px;
        background: currentColor; opacity: 0.03;
        border-radius: 50%; transform: translate(30%, -30%);
    }

    .kpi-icon {
        width: 56px; height: 56px;
        border-radius: 16px;
        display: flex; align-items: center; justify-content: center;
        font-size: 26px;
    }

    /* Action Hub & Search */
    .action-hub {
        background: white;
        border-radius: 20px;
        padding: 15px 25px;
        margin-bottom: 25px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.02);
    }

    .search-input-wrapper {
        background: #f1f5f9;
        border-radius: 50px;
        padding: 5px 20px;
        display: flex;
        align-items: center;
        transition: 0.3s;
        border: 1px solid transparent;
    }
    .search-input-wrapper:focus-within {
        background: white;
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
    }

    /* Main Table Styling */
    .main-card {
        border: none;
        border-radius: 28px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.04);
        background: var(--glass-bg);
        backdrop-filter: blur(12px);
        overflow: hidden;
    }

    .table-modern thead th {
        background-color: #f8fafc;
        text-transform: uppercase;
        font-size: 0.65rem;
        font-weight: 800;
        letter-spacing: 1.5px;
        color: #94a3b8;
        padding: 20px 15px;
        border: none;
    }

    .table-modern tbody tr { transition: 0.3s; }
    .table-modern tbody tr:hover { background-color: rgba(99, 102, 241, 0.02); }

    .diff-badge {
        font-weight: 800;
        padding: 6px 12px;
        border-radius: 10px;
        font-size: 0.7rem;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .avatar-wrapper { position: relative; }
    .status-dot {
        position: absolute; bottom: 0; right: 0;
        width: 12px; height: 12px;
        border-radius: 50%; border: 2px solid white;
    }

    .btn-action {
        width: 38px; height: 38px;
        display: inline-flex; align-items: center; justify-content: center;
        border-radius: 10px; transition: 0.2s;
    }
</style>

<div class="page-content">
    {{-- Dynamic Header & Action Hub --}}
    <div class="row align-items-center mb-4">
        <div class="col-lg-6">
            <h2 class="fw-bold text-dark mb-1">Stock Reconciliation</h2>
            <p class="text-muted mb-0">Intellectual audit logs for warehouse inventory verification.</p>
        </div>
        <div class="col-lg-6 text-lg-end mt-3 mt-lg-0">
            <div class="d-flex justify-content-lg-end gap-2">
                <a href="{{ route('stock-counts.export') }}" class="btn btn-outline-dark rounded-pill px-4 fw-bold shadow-sm bg-white">
                    <i class="bx bx-export me-1"></i> Export Data
                </a>
                @if (auth()->user()->hasPermission('stock-count.create'))
                <a href="{{ route('stock-counts.create') }}" class="btn btn-primary rounded-pill px-4 shadow fw-bold">
                    <i class="bx bx-plus me-1"></i> Start New Audit
                </a>
                @endif
            </div>
        </div>
    </div>

    {{-- Advanced KPI Analytics --}}
    <div class="row g-4 mb-4">
        @php
            $total = $stockCounts->total();
            $discrepancies = $stockCounts->filter(fn($sc) => $sc->system_stock != $sc->physical_stock)->count();
            $accuracy = $total > 0 ? round((($total - $discrepancies) / $total) * 100, 1) : 100;
        @endphp

        <div class="col-md-4">
            <div class="kpi-card p-4 d-flex align-items-center">
                <div class="kpi-icon bg-indigo-100 text-indigo-600 me-3"><i class="bx bx-layer"></i></div>
                <div>
                    <h3 class="fw-bold mb-0">{{ number_format($total) }}</h3>
                    <small class="text-muted fw-bold text-uppercase" style="font-size: 10px;">Audit Sessions</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="kpi-card p-4 d-flex align-items-center" style="color: #dc2626;">
                <div class="kpi-icon bg-danger-100 text-danger-600 me-3"><i class="bx bx-git-repo-forked"></i></div>
                <div>
                    <h3 class="fw-bold mb-0">{{ $discrepancies }}</h3>
                    <small class="text-muted fw-bold text-uppercase" style="font-size: 10px;">Anomalies Found</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="kpi-card p-4 d-flex align-items-center" style="color: #059669;">
                <div class="kpi-icon bg-emerald-100 text-emerald-600 me-3"><i class="bx bx-shield-quarter"></i></div>
                <div>
                    <h3 class="fw-bold mb-0">{{ $accuracy }}%</h3>
                    <small class="text-muted fw-bold text-uppercase" style="font-size: 10px;">Warehouse Integrity</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Filters & Search --}}
    <div class="action-hub">
        <form action="{{ route('stock-counts.index') }}" method="GET" class="row g-3 align-items-center">
            <div class="col-md-5">
                <div class="search-input-wrapper">
                    <i class="bx bx-search fs-5 text-muted me-2"></i>
                    <input type="text" name="search" class="form-control border-0 bg-transparent" placeholder="Search by product name or SKU..." value="{{ $search ?? '' }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="warehouse" class="form-select border-0 bg-light rounded-pill px-3 fw-semibold text-muted">
                    <option value="">All Warehouses</option>
                    {{-- Loop warehouses if available --}}
                </select>
            </div>
            <div class="col-md-4 text-md-end">
                <button type="submit" class="btn btn-dark rounded-pill px-4 fw-bold">Apply Filters</button>
                <a href="{{ route('stock-counts.index') }}" class="btn btn-light rounded-pill px-3 ms-1"><i class="bx bx-refresh"></i></a>
            </div>
        </form>
    </div>

    {{-- Main Table Section --}}
    <div class="card main-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Resource / Audit Date</th>
                            <th>Storage Node</th>
                            <th>System vs Physical</th>
                            <th>Net Variance</th>
                            <th>Audit Authority</th>
                            <th class="text-end pe-4">Management</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stockCounts as $stock)
                        <tr>
                            <td class="ps-4 py-3">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-wrapper me-3">
                                        <div class="product-avatar shadow-sm">
                                            {{ substr($stock->product->name ?? 'P', 0, 1) }}
                                        </div>
                                        <div class="status-dot {{ ($stock->physical_stock - $stock->system_stock) == 0 ? 'bg-success' : 'bg-danger' }}"></div>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark fs-6">{{ $stock->product->name ?? '-' }}</div>
                                        <div class="d-flex align-items-center gap-2">
                                            <small class="text-muted small fw-bold">{{ $stock->counted_at->format('d M Y') }}</small>
                                            <span class="text-muted" style="font-size: 8px;">•</span>
                                            <small class="text-primary fw-bold" style="font-size: 10px;">ID: #{{ $stock->id }}</small>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-light p-2 rounded-3 me-2 text-muted"><i class="bx bx-buildings"></i></div>
                                    <span class="small fw-bold text-secondary">{{ $stock->warehouse->name ?? 'Main' }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="text-center me-2">
                                        <small class="d-block text-muted" style="font-size: 9px;">SYSTEM</small>
                                        <span class="fw-bold">{{ $stock->system_stock }}</span>
                                    </div>
                                    <i class="bx bx-chevron-right text-muted mx-1"></i>
                                    <div class="text-center ms-2">
                                        <small class="d-block text-muted" style="font-size: 9px;">ACTUAL</small>
                                        <span class="fw-bold text-primary">{{ $stock->physical_stock }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @php $diff = $stock->physical_stock - $stock->system_stock; @endphp
                                @if($diff == 0)
                                    <span class="diff-badge bg-emerald-100 text-emerald-700">
                                        <i class="bx bx-check-shield"></i> Validated
                                    </span>
                                @elseif($diff > 0)
                                    <span class="diff-badge bg-indigo-100 text-indigo-700">
                                        <i class="bx bx-trending-up"></i> +{{ $diff }} Surplus
                                    </span>
                                @else
                                    <span class="diff-badge bg-danger-100 text-danger-700">
                                        <i class="bx bx-trending-down"></i> {{ $diff }} Deficit
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-light text-muted rounded-circle p-1 me-2"><i class="bx bx-user-circle fs-5"></i></div>
                                    <span class="small fw-bold">{{ $stock->user->name ?? 'System' }}</span>
                                </div>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-1">
                                    <a href="{{ route('stock-counts.show', $stock->id) }}" class="btn-action bg-light text-dark border" title="View Certificate">
                                        <i class="bx bx-receipt"></i>
                                    </a>
                                    <a href="{{ route('stock-counts.edit', $stock->id) }}" class="btn-action bg-light text-primary border" title="Adjust Record">
                                        <i class="bx bx-slider-alt"></i>
                                    </a>
                                    <form action="{{ route('stock-counts.destroy', $stock->id) }}" method="POST" class="delete-form">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-action bg-danger-100 text-danger border-0" title="Delete Permanent">
                                            <i class="bx bx-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" class="opacity-25 mb-3">
                                <h5 class="text-muted">No audit data available</h5>
                                <p class="small text-muted">Try adjusting your filters or search term.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($stockCounts->hasPages())
            <div class="px-4 py-4 border-top bg-light-subtle">
                {{ $stockCounts->withQueryString()->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Archive Record?',
                text: "Deleting this record will affect historical audit accuracy reporting.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#4338ca',
                cancelButtonColor: '#f1f5f9',
                confirmButtonText: '<span class="fw-bold">Yes, Archive</span>',
                cancelButtonText: '<span class="text-dark">Cancel</span>',
                customClass: {
                    confirmButton: 'rounded-pill px-4',
                    cancelButton: 'rounded-pill px-4'
                }
            }).then((result) => {
                if (result.isConfirmed) this.submit();
            });
        });
    });
</script>
@endsection
