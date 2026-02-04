@php
    $setting = \App\Models\Setting::first();
@endphp

@extends('layouts.app')

@section('title', 'Unauthorized Access')

@section('content')

<div class="page-content d-flex justify-content-center align-items-center" style="min-height: 80vh; background: #f8f9fa;">
    <div class="card shadow-lg border-0 rounded-4 p-5 text-center" style="max-width: 500px; width: 100%;">
        <div class="mb-4">
            <div class="icon-circle bg-danger text-white d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 100px; height: 100px; font-size: 50px;">
                <i class="bx bx-shield-quarter"></i>
            </div>
        </div>
        <h1 class="display-5 fw-bold text-danger mb-3">Access Denied</h1>
        <p class="lead mb-4">Oops! You do not have permission to view this page. This action requires higher-level privileges.</p>

    <div class="d-flex justify-content-center gap-3">
        <a href="{{ url('/') }}" class="btn btn-primary btn-lg rounded-pill">
            <i class="bx bx-home-alt me-2"></i> Go to Dashboard
        </a>
        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary btn-lg rounded-pill">
            <i class="bx bx-arrow-back me-2"></i> Go Back
        </a>
    </div>

    <div class="mt-5">
        <img src="{{ asset('images/unauthorized.svg') }}" alt="Unauthorized" style="max-width: 250px;" class="img-fluid animate__animated animate__fadeIn">
    </div>
</div>

</div>

{{-- Optional animation library --}}
@push('scripts')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
@endpush
@endsection
