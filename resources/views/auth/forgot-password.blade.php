@extends('layouts.auth')

@section('title', 'Reset Password')

@section('content')
<div class="auth-card mx-auto">

    <span class="auth-logo">DeraNexa</span>
    <p class="auth-tagline">Password Recovery</p>

    @if (session('status'))
        <div class="alert alert-success mb-4">
            <i class="fas fa-check-circle me-2"></i>{{ session('status') }}
        </div>
    @endif

    <p style="color: var(--dn-text-muted); font-size: 0.9rem; text-align: center; margin-bottom: 1.5rem; line-height: 1.75;">
        Enter your email address and we'll send you a password reset link.
    </p>

    @if ($errors->any())
        <div class="alert alert-danger mb-4">
            @foreach ($errors->all() as $error)
                <div><i class="fas fa-exclamation-circle me-2"></i>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-4">
            <label for="email" class="form-label">Email Address</label>
            <input id="email" type="email" name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}"
                   placeholder="your@email.com"
                   required autocomplete="email" autofocus>
        </div>

        <button type="submit" class="btn btn-gold w-100 py-3">
            <i class="fas fa-paper-plane me-2"></i>Send Reset Link
        </button>
    </form>

    <hr class="dn-divider">

    <p class="text-center mb-0" style="font-size: 0.875rem; color: var(--dn-text-muted);">
        Remember your password?
        <a href="{{ route('login') }}" class="fw-semibold">Back to login</a>
    </p>

</div>
@endsection
