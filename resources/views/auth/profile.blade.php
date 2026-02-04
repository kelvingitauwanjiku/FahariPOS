@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="page-content">
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-4">
        <h4 class="mb-0 text-primary">User Profile</h4>
        <div class="ms-auto">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item active" aria-current="page">Profile</li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="container">
        <div class="main-body">
            <div class="row">

                <div class="col-lg-4">
                    <div class="card shadow-lg border-0 rounded-4">
                        <div class="card-body">
                            <div class="text-center pt-4">
                                <img src="{{ $user->profile_photo ? asset('storage/profile_photos/' . $user->profile_photo) : 'https://via.placeholder.com/150/007bff/ffffff?text=U' }}"
                                     alt="{{ $user->name }}" class="rounded-circle border border-5 border-light-subtle shadow-sm" width="130" height="130">
                                <h4 class="mt-4 mb-1 text-dark">{{ $user->name }}</h4>
                                <p class="text-secondary fw-bold mb-3">{{ $user->role ? $user->role->name : 'User' }}</p>
                                <p class="text-muted font-size-sm"><i class='bx bxs-map me-1'></i> {{ $user->address ?? 'Address not set' }}</p>
                            </div>

                            <hr class="my-4" />

                            <ul class="list-group list-group-flush text-start">
                                <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                    <h6 class="mb-0"><i class='bx bx-envelope me-2 text-primary'></i>Email</h6>
                                    <span class="text-secondary">{{ $user->email }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                    <h6 class="mb-0"><i class='bx bx-phone me-2 text-primary'></i>Phone</h6>
                                    <span class="text-secondary">{{ $user->phone ?? 'N/A' }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                    <h6 class="mb-0"><i class='bx bx-check-circle me-2 text-primary'></i>Status</h6>
                                    <span class="badge bg-{{ $user->is_active ? 'success' : 'danger' }}">{{ $user->is_active ? 'Active' : 'Inactive' }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                    <h6 class="mb-0"><i class='bx bx-time me-2 text-primary'></i>Last Login</h6>
                                    <span class="text-secondary">{{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Never' }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="card shadow-lg border-0 rounded-4">
                        <div class="card-body">

                            <ul class="nav nav-tabs nav-tabs-bordered d-flex" id="profileTabs" role="tablist">
                                <li class="nav-item flex-fill" role="presentation">
                                    <button class="nav-link w-100 active" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile-details" type="button" role="tab" aria-controls="profile-details" aria-selected="true">
                                        <i class="bx bxs-user-detail me-1"></i> Profile Details
                                    </button>
                                </li>
                                <li class="nav-item flex-fill" role="presentation">
                                    <button class="nav-link w-100" id="password-tab" data-bs-toggle="tab" data-bs-target="#password-change" type="button" role="tab" aria-controls="password-change" aria-selected="false">
                                        <i class="bx bxs-lock-alt me-1"></i> Change Password
                                    </button>
                                </li>
                            </ul>

                            <div class="tab-content pt-4" id="profileTabsContent">

                                <div class="tab-pane fade show active" id="profile-details" role="tabpanel" aria-labelledby="profile-tab">
                                    <h5 class="mb-4">Update Profile Information</h5>

                                    @if(session('success'))
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <i class='bx bx-check-circle me-2'></i> {{ session('success') }}
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                    @endif

                                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')

                                        <div class="row mb-3">
                                            <label for="name" class="col-sm-3 col-form-label">Full Name</label>
                                            <div class="col-sm-9">
                                                <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}">
                                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label for="email" class="col-sm-3 col-form-label">Email Address</label>
                                            <div class="col-sm-9">
                                                <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}">
                                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label for="phone" class="col-sm-3 col-form-label">Phone Number</label>
                                            <div class="col-sm-9">
                                                <input type="text" id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}">
                                                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label for="address" class="col-sm-3 col-form-label">Address</label>
                                            <div class="col-sm-9">
                                                <input type="text" id="address" name="address" class="form-control @error('address') is-invalid @enderror" value="{{ old('address', $user->address) }}">
                                                @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label for="profile_photo" class="col-sm-3 col-form-label">Profile Photo</label>
                                            <div class="col-sm-9">
                                                <input type="file" id="profile_photo" name="profile_photo" class="form-control @error('profile_photo') is-invalid @enderror">
                                                @error('profile_photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                                <small class="text-muted">Max file size: 2MB. JPG, PNG only.</small>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-sm-3 col-form-label">User Role</label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control bg-light" value="{{ $user->role ? $user->role->name : 'User' }}" readonly>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-9 offset-sm-3">
                                                <button type="submit" class="btn btn-primary px-4 shadow-sm"><i class='bx bx-save me-2'></i> Save Changes</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <div class="tab-pane fade" id="password-change" role="tabpanel" aria-labelledby="password-tab">
                                    <h5 class="mb-4">Secure Password Update</h5>

                                    @if(session('password_success'))
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <i class='bx bx-lock-open me-2'></i> {{ session('password_success') }}
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                    @endif

                                    @if(session('password_error'))
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <i class='bx bx-error-alt me-2'></i> {{ session('password_error') }}
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                    @endif

                                    <form action="{{ route('profile.updatePassword') }}" method="POST">
                                        @csrf

                                        <div class="row mb-3">
                                            <label for="current_password" class="col-sm-3 col-form-label">Current Password</label>
                                            <div class="col-sm-9">
                                                <input type="password" id="current_password" name="current_password" class="form-control @error('current_password') is-invalid @enderror">
                                                @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label for="new_password" class="col-sm-3 col-form-label">New Password</label>
                                            <div class="col-sm-9">
                                                <input type="password" id="new_password" name="new_password" class="form-control @error('new_password') is-invalid @enderror">
                                                @error('new_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label for="new_password_confirmation" class="col-sm-3 col-form-label">Confirm New Password</label>
                                            <div class="col-sm-9">
                                                <input type="password" id="new_password_confirmation" name="new_password_confirmation" class="form-control">
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-9 offset-sm-3">
                                                <button type="submit" class="btn btn-warning px-4 shadow-sm"><i class='bx bxs-key me-2'></i> Update Password</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                </div>
                            </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // This script ensures the correct tab stays active after a form submission redirect
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const activeTab = urlParams.get('tab');
        if (activeTab) {
            var tabElement = document.getElementById(activeTab + '-tab');
            if (tabElement) {
                var tab = new bootstrap.Tab(tabElement);
                tab.show();
            }
        }
    });
</script>
@endpush
