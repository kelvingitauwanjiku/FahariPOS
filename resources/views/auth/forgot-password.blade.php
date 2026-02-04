@extends('layouts.auth')

@section('title', 'Forgot Password')

@section('content')
<div class="section-authentication-signin d-flex align-items-center justify-content-center my-5 my-lg-0">
    <div class="container">
        <div class="row row-cols-1 row-cols-lg-2 row-cols-xl-3">
            <div class="col mx-auto">
                <div class="mb-4 text-center">
                    <img src="{{ asset('assets/images/logo-img.png') }}" width="180" alt="logo" />
                </div>
                <div class="card">
                    <div class="card-body">
                        <div class="border p-4 rounded">
                            <div class="text-center mb-4">
                                <h3>Forgot Password</h3>
                                <p>Enter your email to reset password</p>
                            </div>
                            <form method="POST" action="{{ route('send-reset-link') }}">
                                @csrf
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" name="email" class="form-control" id="email" placeholder="Enter your email" required>
                                </div>
                                <button type="submit" class="btn btn-primary d-grid w-100">Send Reset Link</button>
                                @if(session('status'))
                                    <div class="alert alert-success mt-3">{{ session('status') }}</div>
                                @endif
                                @if(session('error'))
                                    <div class="alert alert-danger mt-3">{{ session('error') }}</div>
                                @endif
                            </form>
                            <div class="mt-3 text-center">
                                <a href="{{ route('login') }}">Back to Login</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
