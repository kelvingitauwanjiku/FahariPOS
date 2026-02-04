@extends('layouts.app')

@section('title', 'Department Details')

@section('content')

<style>
    .card-modern {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        transition: 0.3s;
    }
    .kpi-icon {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 22px;
    }
    .info-label {
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #888;
        margin-bottom: 2px;
    }
    .info-value {
        font-weight: 600;
        color: #333;
        font-size: 1.05rem;
    }
    .badge-modern {
        border-radius: 50px;
        padding: 5px 15px;
        font-weight: 500;
    }
    .accordion-button:not(.collapsed) {
        background-color: #f8f9fa;
        color: #0d6efd;
    }
</style>

<div class="page-content">

    <div class="row align-items-center mb-4">
        <div class="col-md-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="{{ route('departments.index') }}">Departments</a></li>
                    <li class="breadcrumb-item active" aria-current="page">View Details</li>
                </ol>
            </nav>
            <h3 class="fw-bold mb-0">{{ $department->name }}</h3>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            @if(auth()->user()->role?->slug === 'super-admin' || auth()->user()->hasPermission('department.edit'))
                <a href="{{ route('departments.edit', $department->id) }}" class="btn btn-warning btn-modern px-4 me-2 text-white">
                    <i class='bx bx-edit-alt'></i> Edit
                </a>
            @endif
            <a href="{{ route('departments.index') }}" class="btn btn-secondary btn-modern px-4">
                <i class='bx bx-arrow-back'></i> Back
            </a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-modern h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="kpi-icon bg-light-primary text-primary me-3">
                            <i class='bx bx-group'></i>
                        </div>
                        <div>
                            <p class="info-label mb-0">Total Staff</p>
                            <h4 class="mb-0 fw-bold">{{ $kpis['total_staff'] }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-modern h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="kpi-icon bg-light-success text-success me-3">
                            <i class='bx bx-user-check'></i>
                        </div>
                        <div>
                            <p class="info-label mb-0">Active</p>
                            <h4 class="mb-0 fw-bold">{{ $kpis['active_staff'] }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-modern h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="kpi-icon bg-light-warning text-warning me-3">
                            <i class='bx bx-wallet'></i>
                        </div>
                        <div>
                            <p class="info-label mb-0">Annual Budget</p>
                            <h4 class="mb-0 fw-bold">Ksh {{ number_format($kpis['budget'], 0) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card card-modern h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="kpi-icon bg-light-info text-info me-3">
                            <i class='bx bx-sitemap'></i>
                        </div>
                        <div>
                            <p class="info-label mb-0">Reporting To</p>
                            <h5 class="mb-0 fw-bold text-truncate" style="max-width: 130px;">
                                {{ $department->parent?->name ?? 'Top Level' }}
                            </h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4">
            <div class="card card-modern mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Core Information</h5>

                    <div class="mb-4">
                        <p class="info-label">Department Code</p>
                        <p class="info-value text-primary">{{ $department->code }}</p>
                    </div>

                    <div class="mb-4">
                        <p class="info-label">Manager</p>
                        <div class="d-flex align-items-center">
                            <div class="widgets-icons-2 rounded-circle bg-light text-dark me-2" style="width:35px; height:35px; font-size:16px;">
                                <i class='bx bx-user'></i>
                            </div>
                            <p class="info-value mb-0">
                                {{ $department->manager ? $department->manager->first_name . ' ' . $department->manager->last_name : 'Not Assigned' }}
                            </p>
                        </div>
                    </div>

                    <div class="mb-4">
                        <p class="info-label">Current Status</p>
                        @php
                            $statusClass = [
                                'active' => 'bg-success',
                                'inactive' => 'bg-danger',
                                'archived' => 'bg-secondary'
                            ][$department->status] ?? 'bg-dark';
                        @endphp
                        <span class="badge badge-modern {{ $statusClass }}">{{ ucfirst($department->status) }}</span>
                    </div>

                    <div class="mb-0">
                        <p class="info-label">Physical Location</p>
                        <p class="info-value"><i class='bx bx-map-pin text-danger'></i> {{ $department->location ?? 'Unspecified' }}</p>
                    </div>
                </div>
            </div>

            <div class="accordion card-modern shadow-none border" id="deptAccordion">
                <div class="accordion-item border-0">
                    <h2 class="accordion-header">
                        <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDesc">
                            Description
                        </button>
                    </h2>
                    <div id="collapseDesc" class="accordion-collapse collapse show" data-bs-parent="#deptAccordion">
                        <div class="accordion-body text-muted small">
                            {{ $department->description ?? 'No description provided for this department.' }}
                        </div>
                    </div>
                </div>
                <div class="accordion-item border-0">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseNotes">
                            Internal Notes
                        </button>
                    </h2>
                    <div id="collapseNotes" class="accordion-collapse collapse" data-bs-parent="#deptAccordion">
                        <div class="accordion-body text-muted small">
                            {{ $department->notes ?? 'No internal notes found.' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card card-modern">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">Department Personnel</h5>
                        <span class="badge bg-light-primary text-primary px-3">{{ $department->staffs->count() }} Members</span>
                    </div>
                </div>
                <div class="card-body">
                    @if ($department->staffs->count() > 0)
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0">Staff Name</th>
                                        <th class="border-0">Email</th>
                                        <th class="border-0">Position</th>
                                        <th class="border-0 text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($department->staffs as $staff)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-sm me-2 rounded-circle bg-light-primary text-primary d-flex align-items-center justify-content-center" style="width:32px; height:32px; font-weight:bold;">
                                                        {{ substr($staff->first_name, 0, 1) }}
                                                    </div>
                                                    <div>{{ $staff->first_name }} {{ $staff->last_name }}</div>
                                                </div>
                                            </td>
                                            <td class="small text-muted">{{ $staff->email }}</td>
                                            <td><span class="text-dark small fw-bold">{{ $staff->role?->name ?? 'General Staff' }}</span></td>
                                            <td class="text-center">
                                                <div class="badge rounded-pill {{ $staff->status === 'active' ? 'bg-light-success text-success' : 'bg-light-danger text-danger' }} w-100">
                                                    {{ ucfirst($staff->status) }}
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class='bx bx-user-plus display-1 text-light'></i>
                            <p class="text-muted mt-3">No staff members are currently assigned to this department.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
