@extends('layouts.app')

@section('title', 'Role Details: ' . $getRecord->name)

@section('content')
<div class="page-content">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h3 class="fw-bold mb-0 text-dark">{{ $getRecord->name }}</h3>
            <p class="text-muted mb-0">Security Profile Overview</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('role-permissions.index') }}" class="btn btn-light border px-4 rounded-pill">
                <i class="bx bx-arrow-back"></i> Back
            </a>
            @can('role-permissions.edit')
            <a href="{{ route('role-permissions.edit', $getRecord->id) }}" class="btn btn-primary px-4 rounded-pill">
                <i class="bx bx-edit"></i> Modify Role
            </a>
            @endcan
        </div>
    </div>

    <div class="row">
        <div class="col-xl-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <div class="bg-light-primary text-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                            <i class='bx bxs-shield-alt-2 fs-1'></i>
                        </div>
                        <h5 class="fw-bold">{{ $getRecord->name }}</h5>
                        <span class="badge bg-light-info text-info rounded-pill px-3">Slug: {{ $getRecord->slug }}</span>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Total Permissions</span>
                        <span class="fw-bold text-dark">{{ $getRecord->permissions->count() }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Established</span>
                        <span class="text-dark">{{ $getRecord->created_at?->format('d M, Y') ?? 'N/A' }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Last Modified</span>
                        <span class="text-dark">{{ $getRecord->updated_at?->diffForHumans() ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-transparent border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">Authorized Capabilities</h5>
                </div>
                <div class="card-body p-4">
                    @php
                        // Grouping for visual clarity
                        $grouped = $getRecord->permissions->groupBy('group');
                    @endphp

                    <div class="row g-4">
                        @forelse($grouped as $group => $perms)
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 bg-light-alt">
                                    <h6 class="fw-bold text-primary text-uppercase small mb-3 border-bottom pb-2">
                                        {{ $group }}
                                    </h6>
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach($perms as $p)
                                            <span class="badge bg-white text-dark border fw-normal shadow-sm">
                                                <i class='bx bx-check-circle text-success me-1'></i>
                                                {{ explode('.', $p->slug)[1] ?? $p->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-5">
                                <i class='bx bx-lock-open fs-1 text-muted mb-3'></i>
                                <p class="text-muted">This role currently has no specific permissions assigned.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-light-primary { background-color: rgba(13, 110, 253, 0.1); }
    .bg-light-alt { background-color: #fbfcfd; }
    .extra-small { font-size: 0.7rem; }
</style>
@endsection
