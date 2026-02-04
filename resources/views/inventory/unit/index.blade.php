@extends('layouts.app')

@section('title', 'Measurement Intelligence | Units')

@section('content')

<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.9);
        --brand-gradient: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
    }

    .page-content { background: #f8fafc; min-height: 100vh; padding: 2rem; }

    .card-glass {
        border: none;
        border-radius: 20px;
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        box-shadow: 0 10px 40px rgba(0,0,0,0.03);
    }

    .unit-symbol-avatar {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eef2ff;
        color: #6366f1;
        font-weight: 800;
        border-radius: 10px;
        font-size: 0.8rem;
    }

    .search-bar-modern {
        border-radius: 15px;
        padding-left: 45px;
        border: 1px solid #e2e8f0;
        height: 50px;
    }

    .search-icon {
        position: absolute;
        left: 15px;
        top: 15px;
        color: #94a3b8;
    }
</style>

<div class="page-content">
    {{-- Header Section --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">Measurement Units</h3>
            <p class="text-muted small">Manage global UOM (Unit of Measure) standards.</p>
        </div>
        @if(auth()->user()->hasPermission('unit.create'))
        <a href="{{ route('units.create') }}" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm" style="background: var(--brand-gradient); border: none;">
            <i class='bx bx-plus me-1'></i> Define New Unit
        </a>
        @endif
    </div>

    {{-- KPI Intelligence Row --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card card-glass p-3 border-start border-primary border-4">
                <div class="d-flex align-items-center">
                    <div class="node-icon bg-light-primary text-primary me-3 p-2 rounded">
                        <i class='bx bx-ruler fs-4'></i>
                    </div>
                    <div>
                        <small class="text-muted fw-bold d-block">TOTAL UNITS</small>
                        <h4 class="fw-bold mb-0 text-primary">{{ $kpis['totalUnits'] }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-glass p-3 border-start border-success border-4">
                <div class="d-flex align-items-center">
                    <div class="node-icon bg-light-success text-success me-3 p-2 rounded">
                        <i class='bx bx-check-double fs-4'></i>
                    </div>
                    <div>
                        <small class="text-muted fw-bold d-block">ACTIVE STANDARDS</small>
                        <h4 class="fw-bold mb-0 text-success">{{ $kpis['activeUnits'] }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-glass p-3 border-start border-danger border-4">
                <div class="d-flex align-items-center">
                    <div class="node-icon bg-light-danger text-danger me-3 p-2 rounded">
                        <i class='bx bx-block fs-4'></i>
                    </div>
                    <div>
                        <small class="text-muted fw-bold d-block">DEPRECATED</small>
                        <h4 class="fw-bold mb-0 text-danger">{{ $kpis['inactiveUnits'] }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Search & Table Card --}}
    <div class="card card-glass overflow-hidden">
        <div class="card-header bg-white border-0 p-4">
            <form action="{{ route('units.index') }}" method="GET" class="position-relative w-100">
                <i class='bx bx-search search-icon fs-4'></i>
                <input type="text" name="search" value="{{ $search }}" class="form-control search-bar-modern shadow-sm" placeholder="Search by name, symbol, or slug...">
            </form>
        </div>

        <div class="table-responsive">
            <table class="table align-middle mb-0 table-hover">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 border-0">#</th>
                        <th class="py-3 border-0">UNIT IDENTITY</th>
                        <th class="py-3 border-0 text-center">SYMBOL</th>
                        <th class="py-3 border-0">DESCRIPTION</th>
                        <th class="py-3 border-0 text-center">STATUS</th>
                        <th class="pe-4 py-3 border-0 text-end">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($units as $unit)
                    <tr>
                        <td class="ps-4 text-muted small">
                            {{ $loop->iteration + ($units->currentPage() - 1) * $units->perPage() }}
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="unit-symbol-avatar me-3">
                                    {{ strtoupper(substr($unit->name, 0, 2)) }}
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">{{ $unit->name }}</div>
                                    <div class="extra-small text-muted">{{ $unit->slug }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-soft-info text-primary border px-3 py-2 rounded-pill fw-bold">
                                {{ $unit->symbol ?? 'N/A' }}
                            </span>
                        </td>
                        <td>
                            <small class="text-muted">{{ Str::limit($unit->description, 50) ?? '-' }}</small>
                        </td>
                        <td class="text-center">
                            @if($unit->is_active)
                                <span class="badge bg-light-success text-success px-3 py-2 rounded-pill">Active</span>
                            @else
                                <span class="badge bg-light-danger text-danger px-3 py-2 rounded-pill">Inactive</span>
                            @endif
                        </td>
                        <td class="pe-4 text-end">
                            <div class="dropdown">
                                <button class="btn btn-light btn-sm rounded-circle shadow-sm" data-bs-toggle="dropdown">
                                    <i class='bx bx-dots-vertical-rounded'></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-2 rounded-4">
                                    <li><a class="dropdown-item rounded-3" href="{{ route('units.show', $unit->id) }}"><i class='bx bx-show me-2'></i>Intelligence</a></li>
                                    <li><a class="dropdown-item rounded-3 text-warning" href="{{ route('units.edit', $unit->id) }}"><i class='bx bx-edit-alt me-2'></i>Modify</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('units.destroy', $unit->id) }}" method="POST" class="delete-form">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="dropdown-item rounded-3 text-danger"><i class='bx bx-trash me-2'></i>Delete</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="text-muted">No units found matching your parameters.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 bg-light border-top">
            {{ $units->links() }}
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
            showConfirmButton: false,
            background: '#ffffff',
            customClass: { popup: 'rounded-4' }
        });
    @endif

    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Are you sure?',
                text: "This unit will be permanently removed from the system.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, Delete',
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                background: '#ffffff',
                customClass: { popup: 'rounded-4', confirmButton: 'rounded-pill px-4', cancelButton: 'rounded-pill px-4' }
            }).then(result => {
                if(result.isConfirmed) form.submit();
            });
        });
    });
});
</script>
@endsection
