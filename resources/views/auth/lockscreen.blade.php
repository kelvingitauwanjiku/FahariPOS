@extends('layouts.auth')

@section('title', 'Lockscreen')

@section('content')
<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card p-4 shadow-sm" style="max-width: 400px; width: 100%;">
        <div class="text-center mb-3">
            <img src="{{ $user->profile_photo ? asset('storage/profile_photos/' . $user->profile_photo) : asset('assets/images/avatars/avatar-2.png') }}"
                 alt="{{ $user->name }}" class="rounded-circle p-1 bg-primary" width="100">
            <h4 class="mt-3">{{ $user->name }}</h4>
            <p class="text-muted">Locked</p>
        </div>

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ route('unlock') }}" method="POST">
            @csrf
            <div class="mb-3">
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Enter password" required autofocus>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100">Unlock</button>
        </form>

        <div class="mt-3 text-center">
            <a href="{{ route('login') }}">Not {{ $user->name }}? Login with another account</a>
        </div>
    </div>
</div>
@endsection
