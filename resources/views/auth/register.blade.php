@extends('layouts.auth')

@section('title', 'Create Account')

@section('content')
<div class="auth-card mx-auto">

    <span class="auth-logo">DeraNexa</span>
    <p class="auth-tagline">Create Your Account</p>

    @if ($errors->any())
        <div class="alert alert-danger mb-4">
            @foreach ($errors->all() as $error)
                <div><i class="fas fa-exclamation-circle me-2"></i>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-4">
            <label for="name" class="form-label">Full Name</label>
            <input id="name" type="text" name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name') }}"
                   placeholder="John Doe"
                   required autocomplete="name" autofocus>
        </div>

        <div class="mb-4">
            <label for="email" class="form-label">Email Address</label>
            <input id="email" type="email" name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}"
                   placeholder="your@email.com"
                   required autocomplete="email">
        </div>

        <div class="mb-4">
            <label for="password" class="form-label">Password</label>
            <input id="password" type="password" name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="Min. 8 characters"
                   required autocomplete="new-password">
        </div>

        <div class="mb-5">
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation"
                   class="form-control"
                   placeholder="Re-enter password"
                   required autocomplete="new-password">
        </div>

        <button type="submit" class="btn btn-gold w-100 py-3">
            <i class="fas fa-user-plus me-2"></i>Create Account
        </button>
    </form>

    <hr class="dn-divider">

    <p class="text-center mb-0" style="font-size: 0.875rem; color: var(--dn-text-muted);">
        Already have an account?
        <a href="{{ route('login') }}" class="fw-semibold">Sign in</a>
    </p>

</div>
@endsection
