@extends('layouts.app')

@section('title', 'Product Adjustments')

@section('content')

<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.95);
        --primary-gradient: linear-gradient(135deg, #6366f1 0%, #4338ca 100%);
        --surface-color: #ffffff;
    }

    .page-content { background: #f8fafc; min-height: 100vh; padding: 25px; }

    /* Glassmorphism KPI Section */
    .kpi-wrapper {
        background: white;
        border-radius: 24px;
        padding: 25px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.02);
        margin-bottom: 30px;
        border: 1px solid rgba(226, 232, 240, 0.8);
    }

    .kpi-card {
        border: none;
        background: transparent;
        position: relative;
    }

    .kpi-divider {
        width: 1px;
        height: 50px;
        background: #e2e8f0;
        margin: 0 20px;
    }

    .kpi-icon-box {
        width: 54px;
        height: 54px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        transition: 0.3s;
    }

    /* Table Enhancements */
    .main-card {
        border: none;
        border-radius: 24px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.04);
        background: var(--glass-bg);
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
        border-bottom: 1px solid #f1f5f9;
    }

    .table-modern tbody tr { border-bottom: 1px solid #f8fafc; transition: 0.2s; }
    .table-modern tbody tr:hover { background-color: #f1f5f9; }

    /* Advanced Status Tags */
    .type-tag {
        font-size: 9px;
        font-weight: 800;
        padding: 4px 8px;
        border-radius: 6px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-action {
        width: 35px;
        height: 35px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        transition: 0.3s;
        border: 1px solid #e2e8f0;
        background: white;
        color: #64748b;
    }

    .btn-action:hover {
        background: #6366f1;
        color: white;
        border-color: #6366f1;
        transform: translateY(-2px);
    }

    .btn-delete:hover {
        background: #ef4444;
        border-color: #ef4444;
    }
</style>

<div class="page-content">
    {{-- Header Section --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">Inventory Control</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-muted">Inventory</a></li>
                    <li class="breadcrumb-item active fw-semibold text-primary">Adjustments</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            @if(auth()->user()->role?->slug === 'super-admin' || auth()->user()->hasPermission('product-adjustment.manage'))
            <a href="{{ route('product-adjustments.pdf') }}" class="btn btn-white border rounded-pill px-4 shadow-sm fw-bold small">
                <i class="bx bxs-file-pdf text-danger me-1"></i> Export PDF
            </a>
            @endif

            @if(auth()->user()->role?->slug === 'super-admin' || auth()->user()->hasPermission('product-adjustment.create'))
            <a href="{{ route('product-adjustments.bulk-create') }}" class="btn btn-dark rounded-pill px-4 shadow-sm fw-bold small">
                <i class="bx bx-layer me-1"></i> Bulk
            </a>
            <a href="{{ route('product-adjustments.create') }}" class="btn btn-primary btn-create px-4 text-white">
                <i class="bx bx-plus-circle me-1"></i> Add Entry
            </a>
            @endif
        </div>
    </div>

    {{-- Advanced KPI Section --}}
    <div class="kpi-wrapper">
        <div class="row align-items-center">
            @php
                $stats = [
                    ['label' => 'Total Entries', 'value' => $kpis['total_logs'], 'icon' => 'bx-spreadsheet', 'color' => 'indigo'],
                    ['label' => 'Stock Added', 'value' => '+' . $kpis['positive_flux'], 'icon' => 'bx-trending-up', 'color' => 'emerald'],
                    ['label' => 'Stock Removed', 'value' => $kpis['negative_flux'], 'icon' => 'bx-trending-down', 'color' => 'danger'],
                    ['label' => 'Audit Activity', 'value' => $kpis['recent_24h'], 'icon' => 'bx-history', 'color' => 'orange']
                ];
            @endphp

            @foreach($stats as $index => $stat)
                <div class="col">
                    <div class="kpi-card d-flex align-items-center">
                        <div class="kpi-icon-box bg-{{ $stat['color'] }}-100 text-{{ $stat['color'] }}-600 me-3">
                            <i class='bx {{ $stat['icon'] }}'></i>
                        </div>
                        <div>
                            <div class="text-muted fw-bold extra-small mb-1">{{ $stat['label'] }}</div>
                            <h4 class="mb-0 fw-bold">{{ $stat['value'] }}</h4>
                        </div>
                    </div>
                </div>
                @if(!$loop->last) <div class="kpi-divider d-none d-md-block"></div> @endif
            @endforeach
        </div>
    </div>

    {{-- Table Section --}}
    <div class="card main-card">
        <div class="card-header bg-white p-4 border-0">
            <div class="row g-3 justify-content-between">
                <div class="col-md-4">
                    <form action="{{ route('product-adjustments.index') }}" method="GET">
                        <div class="input-group border rounded-pill bg-light px-3 py-1">
                            <span class="input-group-text bg-transparent border-0"><i class="bx bx-search text-muted"></i></span>
                            <input type="text" name="search" class="form-control border-0 bg-transparent small" placeholder="Track by product, SKU or user..." value="{{ $search ?? '' }}">
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Product Artifact</th>
                            <th>Modification</th>
                            <th>Audit Trail</th>
                            <th>Reasoning</th>
                            <th class="text-end pe-4">System Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($adjustments as $adj)
                        <tr>
                            <td class="ps-4 py-4">
                                <div class="d-flex align-items-center">
                                    <div class="adj-avatar me-3">
                                        <i class="bx bx-package"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $adj->product->name ?? 'Deleted Product' }}</div>
                                        <div class="d-flex gap-2 align-items-center">
                                            <span class="text-muted extra-small">SKU: {{ $adj->product->sku ?? 'N/A' }}</span>
                                            <span class="type-tag bg-light text-muted border">Ref: #{{ $adj->id }}</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="mb-1">
                                    @if($adj->quantity_change > 0)
                                        <span class="badge bg-emerald-100 text-emerald-600 rounded-pill px-3">
                                            <i class="bx bx-plus me-1"></i>{{ $adj->quantity_change }}
                                        </span>
                                    @else
                                        <span class="badge bg-danger-100 text-danger-600 rounded-pill px-3">
                                            <i class="bx bx-minus me-1"></i>{{ abs($adj->quantity_change) }}
                                        </span>
                                    @endif
                                </div>
                                <div class="extra-small text-muted fw-semibold">
                                    {{ $adj->old_stock }} <i class="bx bx-right-arrow-alt"></i> {{ $adj->new_stock }} Units
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="me-2">
                                        <div class="fw-bold text-dark small">{{ $adj->user->name ?? 'System' }}</div>
                                        <div class="extra-small text-muted">{{ $adj->adjusted_at->format('M d, Y • H:i') }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <p class="mb-0 small text-muted text-wrap" style="max-width: 200px;">
                                    {{ Str::limit($adj->reason, 50) ?? 'No classification provided' }}
                                </p>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-2">
                                    {{-- View Details --}}
                                    @if(auth()->user()->hasPermission('product-adjustment.manage'))
                                    <a href="{{ route('product-adjustments.show', $adj->id) }}" class="btn-action" title="View Audit">
                                        <i class='bx bx-show-alt'></i>
                                    </a>
                                    @endif

                                    {{-- NEW: Advanced Edit (Note/Reason only) --}}
                                    @if(auth()->user()->hasPermission('product-adjustment.edit'))
                                    <a href="{{ route('product-adjustments.edit', $adj->id) }}" class="btn-action" title="Amend Details">
                                        <i class='bx bx-edit-alt'></i>
                                    </a>
                                    @endif

                                    {{-- Delete Log --}}
                                    @if(auth()->user()->hasPermission('product-adjustment.delete'))
                                    <form action="{{ route('product-adjustments.destroy', $adj->id) }}" method="POST" class="delete-form d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete" title="Purge Log">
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
                                <img src="https://cdn-icons-png.flaticon.com/512/5058/5058432.png" width="60" class="mb-3 opacity-25">
                                <p class="text-muted fw-semibold">No audit logs found for this period.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($adjustments->hasPages())
            <div class="p-4 border-top">
                {{ $adjustments->appends(['search' => $search])->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

{{-- Styles for KPI Colors --}}
<style>
    .bg-indigo-100 { background: #e0e7ff; } .text-indigo-600 { color: #4f46e5; }
    .bg-emerald-100 { background: #d1fae5; } .text-emerald-600 { color: #059669; }
    .bg-orange-100 { background: #ffedd5; } .text-orange-600 { color: #ea580c; }
    .bg-danger-100 { background: #fee2e2; } .text-danger-600 { color: #dc2626; }
</style>

@endsection

@section('scripts')
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        @if (session('success'))
            Swal.fire({ icon: 'success', title: 'Action Successful', text: '{{ session('success') }}', timer: 2000, showConfirmButton: false, borderRadius: '15px' });
        @endif

        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Purge Audit Log?',
                    text: "You are about to remove this audit trail. Note: Inventory levels will NOT be reverted.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Confirm Purge',
                    cancelButtonText: 'Abort',
                    customClass: {
                        popup: 'rounded-4'
                    }
                }).then((result) => {
                    if (result.isConfirmed) this.submit();
                });
            });
        });
    });
</script>
@endsection
