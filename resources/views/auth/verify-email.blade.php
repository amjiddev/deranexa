@extends('layouts.auth')

@section('title', 'Verify Email')

@section('content')
<div class="auth-card mx-auto text-center">

    <span class="auth-logo">DeraNexa</span>

    <div class="mb-4 mt-2">
        <i class="fas fa-envelope-open-text" style="font-size: 3rem; color: var(--dn-gold); opacity: 0.8;"></i>
    </div>

    <h5 class="mb-3" style="color: var(--dn-gold);">Verify Your Email Address</h5>

    <p style="color: var(--dn-text-muted); font-size: 0.9rem; line-height: 1.75; margin-bottom: 1.5rem;">
        Thanks for signing up! Before getting started, please verify your email address
        by clicking the link we just sent you. If you didn't receive the email, we'll
        gladly send another.
    </p>

    @if (session('resent'))
        <div class="alert alert-success mb-4">
            <i class="fas fa-check-circle me-2"></i>
            A fresh verification link has been sent to your email address.
        </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="btn btn-gold w-100 py-3">
            <i class="fas fa-paper-plane me-2"></i>Resend Verification Email
        </button>
    </form>

    <hr class="dn-divider">

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-dn-dark w-100">
            <i class="fas fa-sign-out-alt me-2"></i>Sign Out
        </button>
    </form>

</div>
@endsection
