@extends('layouts.auth')

@section('title', 'Sign In')

@section('content')
<div class="auth-card mx-auto">

    <span class="auth-logo">DeraNexa</span>
    <p class="auth-tagline">Premium Client Portal</p>

    {{-- Validation errors --}}
    @if ($errors->any())
        <div class="alert alert-danger mb-4">
            @foreach ($errors->all() as $error)
                <div><i class="fas fa-exclamation-circle me-2"></i>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-4">
            <label for="email" class="form-label">Email Address</label>
            <input id="email" type="email" name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}"
                   placeholder="your@email.com"
                   required autocomplete="email" autofocus>
        </div>

        <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <label for="password" class="form-label mb-0">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" style="font-size: 0.8rem; color: var(--dn-gold-muted);">
                        Forgot password?
                    </a>
                @endif
            </div>
            <input id="password" type="password" name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="••••••••"
                   required autocomplete="current-password">
        </div>

        <div class="mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember" style="color: var(--dn-text-muted); font-size: 0.875rem;">
                    Remember me
                </label>
            </div>
        </div>

        <button type="submit" class="btn btn-gold w-100 py-3">
            <i class="fas fa-sign-in-alt me-2"></i>Sign In
        </button>
    </form>

    <hr class="dn-divider">

    <p class="text-center mb-0" style="font-size: 0.875rem; color: var(--dn-text-muted);">
        Don't have an account?
        <a href="{{ route('register') }}" class="fw-semibold">Create one</a>
    </p>

</div>
@endsection
