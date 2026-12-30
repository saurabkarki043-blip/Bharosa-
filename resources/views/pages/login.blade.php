@extends('layouts.app')
@section('title', 'Login')
@section('body_class', 'auth-page')
@section('auth_layout', 'true')

@section('content')
<div class="auth-shell">
    <section class="auth-visual">
        <a class="auth-brand" href="{{ route('home') }}" aria-label="BHAROSA home">
            <img class="brand-logo" src="{{ asset('images/logo.png') }}" alt="" width="43" height="43">
            <span class="brand-copy"><strong>BHAROSA</strong><small>TRAVEL SAFE</small></span>
        </a>
        <div class="auth-visual-content">
            <span class="eyebrow eyebrow-light">A trusted way to explore Nepal</span>
            <h1>Confidence starts before the journey.</h1>
            <p>Access verified operators, qualified teams and trip readiness information in one secure platform.</p>
            <div class="auth-proof">
                <div><i class="bi bi-shield-fill-check"></i><span><strong>Verified</strong><small>Operator network</small></span></div>
                <div><i class="bi bi-person-badge"></i><span><strong>Qualified</strong><small>Travel teams</small></span></div>
            </div>
        </div>
        <p class="auth-visual-caption"><i class="bi bi-geo-alt-fill"></i> Himalayan region, Nepal</p>
    </section>

    <section class="auth-form-side">
        <a class="back-home" href="{{ route('home') }}"><i class="bi bi-arrow-left"></i> Back to home</a>
        <div class="auth-form-wrap">
            <div class="auth-heading">
                <span class="eyebrow">Welcome back</span>
                <h1>Sign in to BHAROSA</h1>
                <p>Enter your details to continue to your account.</p>
            </div>
            <form id="loginForm" novalidate>
                <div class="role-label">Select role</div>
                <div class="role-picker" role="radiogroup" aria-label="Demo role">
                    @foreach(['Administrator','Operator Manager','Staff','Tourist'] as $role)
                        <label class="role-option">
                            <input type="radio" name="role" value="{{ $role }}" {{ $loop->first ? 'checked' : '' }}>
                            <span>{{ $role }}</span>
                        </label>
                    @endforeach
                </div>
                <div class="mb-3">
                    <label for="loginEmail" class="form-label">Email address</label>
                    <div class="input-with-icon">
                        <i class="bi bi-envelope"></i>
                        <input type="email" class="form-control" id="loginEmail" placeholder="name@example.com" required>
                    </div>
                    <div class="invalid-feedback">Enter a valid email address.</div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <label for="loginPassword" class="form-label">Password</label>
                        <a class="forgot-link" href="#" data-demo-message="Password reset is available after account verification.">Forgot password?</a>
                    </div>
                    <div class="input-with-icon password-input">
                        <i class="bi bi-lock"></i>
                        <input type="password" class="form-control" id="loginPassword" placeholder="Enter your password" minlength="6" required>
                        <button type="button" class="password-toggle" data-password-target="loginPassword" aria-label="Show password"><i class="bi bi-eye"></i></button>
                    </div>
                    <div class="invalid-feedback">Password must be at least 6 characters.</div>
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" id="rememberMe">
                    <label class="form-check-label" for="rememberMe">Remember me</label>
                </div>
                <button type="submit" class="btn btn-primary w-100 auth-submit">Login <i class="bi bi-arrow-right"></i></button>
            </form>
            <p class="auth-register">New operator? <a href="{{ route('register') }}">Register your company</a></p>
        </div>
    </section>
</div>
@endsection
