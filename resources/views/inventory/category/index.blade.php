@extends('layouts.app')

@section('title', 'Category Architecture')

@section('content')

<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.9);
        --brand-gradient: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
    }

    .page-content { background: #f8fafc; min-height: 100vh; padding: 2rem; }

    /* Glass KPI Cards */
    .kpi-card {
        border: none;
        border-radius: 20px;
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        box-shadow: 0 4px 20px rgba(0,0,0,0.04);
        transition: all 0.3s ease;
    }
    .kpi-card:hover { transform: translateY(-5px); box-shadow: 0 12px 30px rgba(0,0,0,0.08); }

    /* Table Modernization */
    .main-card {
        border: none;
        border-radius: 24px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.03);
        overflow: hidden;
    }

    .table thead th {
        background: #f1f5f9;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 1px;
        font-weight: 800;
        color: #64748b;
        border: none;
        padding: 1.2rem;
    }

    .table tbody td {
        padding: 1.2rem;
        vertical-align: middle;
        color: #1e293b;
        border-bottom: 1px solid #f1f5f9;
    }

    /* Status Pills */
    .status-pill {
        padding: 6px 14px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.7rem;
    }

    /* Action Buttons Glass effect */
    .btn-action {
        width: 35px;
        height: 35px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        transition: all 0.2s;
        border: none;
    }
    .btn-view { background: rgba(99, 102, 241, 0.1); color: #6366f1; }
    .btn-edit { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
    .btn-delete { background: rgba(239, 68, 68, 0.1); color: #ef4444; }

    .btn-action:hover { transform: scale(1.1); color: white !important; }
    .btn-view:hover { background: #6366f1; }
    .btn-edit:hover { background: #f59e0b; }
    .btn-delete:hover { background: #ef4444; }

    .add-btn {
        background: var(--brand-gradient);
        border: none;
        border-radius: 12px;
        padding: 10px 24px;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
    }
</style>

<div class="page-content">

    {{-- Header & Breadcrumb --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">Category Architecture</h3>
            <p class="text-muted small mb-0">Manage your product hierarchy and taxonomic organization.</p>
        </div>
        @if(auth()->user()->hasPermission('category.create'))
        <a href="{{ route('categories.create') }}" class="btn btn-primary add-btn">
            <i class='bx bx-plus-circle me-1'></i> New Category
        </a>
        @endif
    </div>

    {{-- KPI row --}}
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="kpi-card p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small fw-bold text-uppercase mb-1">Total</p>
                        <h3 class="fw-bold mb-0 text-dark">{{ $kpis['totalCategories'] }}</h3>
                    </div>
                    <div class="bg-light-primary text-primary p-3 rounded-circle">
                        <i class='bx bx-grid-alt fs-4'></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="kpi-card p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small fw-bold text-uppercase mb-1">Active</p>
                        <h3 class="fw-bold mb-0 text-success">{{ $kpis['activeCategories'] }}</h3>
                    </div>
                    <div class="bg-light-success text-success p-3 rounded-circle">
                        <i class='bx bx-check-double fs-4'></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="kpi-card p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small fw-bold text-uppercase mb-1">Inactive</p>
                        <h3 class="fw-bold mb-0 text-danger">{{ $kpis['inactiveCategories'] }}</h3>
                    </div>
                    <div class="bg-light-danger text-danger p-3 rounded-circle">
                        <i class='bx bx-block fs-4'></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="kpi-card p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small fw-bold text-uppercase mb-1">Assigned</p>
                        <h3 class="fw-bold mb-0 text-warning">{{ $kpis['totalProducts'] }}</h3>
                    </div>
                    <div class="bg-light-warning text-warning p-3 rounded-circle">
                        <i class='bx bx-package fs-4'></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Table Card --}}
    <div class="card main-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4"># ID</th>
                            <th>Category Identity</th>
                            <th>Reference Slug</th>
                            <th>Parent Structure</th>
                            <th>SKU Count</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td class="ps-4 text-muted small">#{{ str_pad($category->id, 4, '0', STR_PAD_LEFT) }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="p-2 bg-light rounded-3 me-3 text-primary">
                                            <i class='bx bx-folder'></i>
                                        </div>
                                        <span class="fw-bold">{{ $category->name }}</span>
                                    </div>
                                </td>
                                <td><code class="text-primary small bg-light px-2 py-1 rounded">{{ $category->slug }}</code></td>
                                <td>
                                    @if($category->parent)
                                        <span class="badge bg-light text-dark fw-normal border">
                                            <i class='bx bx-subdirectory-right text-muted'></i> {{ $category->parent->name }}
                                        </span>
                                    @else
                                        <span class="text-muted small">— Root</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="fw-bold">{{ $category->products_count ?? $category->products->count() }}</span>
                                    <small class="text-muted">Items</small>
                                </td>
                                <td>
                                    @if ($category->is_active)
                                        <span class="status-pill bg-light-success text-success">● Active</span>
                                    @else
                                        <span class="status-pill bg-light-danger text-danger">● Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        @if(auth()->user()->hasPermission('category.show'))
                                        <a href="{{ route('categories.show', $category->id) }}" class="btn-action btn-view" title="Analysis">
                                            <i class='bx bx-show'></i>
                                        </a>
                                        @endif

                                        @if(auth()->user()->hasPermission('category.edit'))
                                        <a href="{{ route('categories.edit', $category->id) }}" class="btn-action btn-edit" title="Modify">
                                            <i class='bx bx-edit-alt'></i>
                                        </a>
                                        @endif

                                        @if(auth()->user()->hasPermission('category.delete'))
                                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="d-inline delete-form">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn-action btn-delete" title="Archive">
                                                <i class='bx bx-trash'></i>
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-top">
                {{ $categories->links() }}
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });

        @if (session('success'))
            Toast.fire({ icon: 'success', title: '{{ session('success') }}' });
        @endif

        // Delete confirmation
        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Remove Category?',
                    text: "Ensure no active products depend on this category.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Confirm Deletion',
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#94a3b8',
                    background: '#fff',
                    customClass: {
                        confirmButton: 'rounded-pill px-4',
                        cancelButton: 'rounded-pill px-4'
                    }
                }).then(result => {
                    if (result.isConfirmed) form.submit();
                });
            });
        });
    });
</script>
@endsection
