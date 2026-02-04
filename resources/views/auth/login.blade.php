@extends('layouts.auth')

@section('title', 'Login')

@section('content')

@php
    // Fetch settings from DB
    $setting = \App\Models\Setting::first();
@endphp

<div class="position-relative vh-100 w-100 overflow-hidden bg-light">

    <!-- Animated Particle Background -->
    <canvas id="login-bg" class="position-absolute top-0 start-0 w-100 h-100"></canvas>

    <div class="row g-0 vh-100">

        <!-- Left Column – Login Form -->
        <div class="col-md-6 d-flex align-items-center justify-content-center bg-white shadow-lg position-relative z-1 animate__animated animate__fadeInLeft">
            <div class="w-75 p-5 rounded-3">

                <!-- Header -->
                <div class="text-center mb-5">
                    <img src="{{ $setting && $setting->company_logo ? asset('storage/' . $setting->company_logo) : asset('assets/images/logo-img.png') }}"
                         alt="Logo" width="80"
                         class="mb-3 animate__animated animate__fadeInDown">

                    <h1 class="fw-bold text-dark mb-2 animate__animated animate__fadeInDown">
                        {{ $setting->company_name ?? 'Welcome Back!' }}
                    </h1>

                    <p class="text-muted animate__animated animate__fadeInUp">
                        Login to your {{ $setting->company_name ?? 'Transacta Inventory System' }}
                    </p>
                </div>

                <!-- Alerts -->
                @if(session('status'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('status') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ $errors->first() }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Login Form -->
                <form action="{{ route('auth_login') }}" method="POST" id="loginForm">
                    @csrf

                    <!-- Email -->
                    <div class="mb-4 animate__animated animate__fadeInLeft animate__delay-1s">
                        <label class="form-label fw-semibold">Email Address</label>
                        <input type="email" name="email" class="form-control form-control-lg shadow-sm rounded-3" value="{{ old('email') }}" placeholder="Enter your email" required autofocus>
                    </div>

                    <!-- Password -->
                    <div class="mb-4 animate__animated animate__fadeInLeft animate__delay-2s position-relative">
                        <label class="form-label fw-semibold">Password</label>
                        <div class="input-group shadow-sm rounded-3 overflow-hidden">
                            <input type="password" name="password" id="passwordField" class="form-control form-control-lg border-0" placeholder="Enter your password" required>
                            <button type="button" class="btn btn-outline-secondary bg-white" id="togglePassword">
                                <i class="bx bx-show"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Remember & Forgot -->
                    <div class="d-flex justify-content-between align-items-center mb-4 animate__animated animate__fadeInLeft animate__delay-3s">
                        <div>
                            <input type="checkbox" name="remember" id="remember" class="form-check-input me-1">
                            <label for="remember" class="text-muted small">Remember me</label>
                        </div>
                        <a href="{{ route('forgot-password') }}" class="text-primary small">Forgot password?</a>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="btn btn-primary w-100 btn-lg shadow-sm position-relative overflow-hidden animate__animated animate__fadeInLeft animate__delay-4s" id="loginButton">
                        <span class="btn-text">Login</span>
                        <span class="spinner-border spinner-border-sm text-white ms-2 d-none" id="loader"></span>
                    </button>
                </form>

                <!-- Footer -->
                <p class="text-center text-muted mt-5 animate__animated animate__fadeInUp animate__delay-5s">
                    &copy; {{ date('Y') }} {{ $setting->company_name ?? 'Transacta Inventory System' }}. All rights reserved by <a href="tel:0790453376"> Probusiness & Office Solutions.</a>
                </p>

            </div>
        </div>

        <!-- Right Column – Inventory Lottie Animation -->
        <div class="col-md-6 d-none d-md-flex align-items-center justify-content-center bg-light position-relative rounded-end overflow-hidden animate__animated animate__fadeInRight">

            <lottie-player
                src="https://assets9.lottiefiles.com/packages/lf20_touohxv0.json"
                background="transparent"
                speed="1"
                style="width: 80%; height: 80%;"
                loop autoplay>
            </lottie-player>

            <div class="position-absolute bottom-0 start-0 w-100 text-center p-4">
                <h2 class="text-dark fw-bold mb-2 animate__animated animate__fadeInDown">Smart Inventory & Business Control</h2>
                <p class="text-muted animate__animated animate__fadeInUp">Track stock, sales & performance with ease</p>
            </div>

        </div>

    </div>

</div>

<!-- Lottie + Particle JS -->
<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {

    /* Show/Hide Password */
    const passwordField = document.getElementById('passwordField');
    const togglePassword = document.getElementById('togglePassword');
    const icon = togglePassword.querySelector('i');
    const form = document.getElementById('loginForm');
    const loader = document.getElementById('loader');
    const btnText = document.querySelector('.btn-text');

    togglePassword.addEventListener('click', () => {
        const isPassword = passwordField.type === 'password';
        passwordField.type = isPassword ? 'text' : 'password';
        icon.classList.toggle('bx-show');
        icon.classList.toggle('bx-hide');
    });

    /* Loading Animation */
    form.addEventListener('submit', () => {
        loader.classList.remove('d-none');
        btnText.textContent = 'Signing in...';
        form.querySelector('button').disabled = true;
    });

    /* Particle Background */
    const canvas = document.getElementById('login-bg');
    const ctx = canvas.getContext('2d');
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;

    const particles = [];
    const colors = ['#1d4ed8', '#3b82f6', '#60a5fa', '#93c5fd'];

    class Particle {
        constructor() {
            this.x = Math.random() * canvas.width;
            this.y = Math.random() * canvas.height;
            this.size = Math.random() * 2 + 1;
            this.speedX = Math.random() * 1 - 0.5;
            this.speedY = Math.random() * 1 - 0.5;
            this.color = colors[Math.floor(Math.random() * colors.length)];
        }
        update() {
            this.x += this.speedX;
            this.y += this.speedY;
            if (this.x < 0 || this.x > canvas.width) this.speedX *= -1;
            if (this.y < 0 || this.y > canvas.height) this.speedY *= -1;
        }
        draw() {
            ctx.fillStyle = this.color;
            ctx.beginPath();
            ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
            ctx.fill();
        }
    }

    function initParticles() {
        for (let i = 0; i < 80; i++) particles.push(new Particle());
    }

    function animate() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        particles.forEach(p => { p.update(); p.draw(); });
        requestAnimationFrame(animate);
    }

    initParticles();
    animate();

});
</script>

@endsection
