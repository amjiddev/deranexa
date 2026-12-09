@extends('layouts.auth')

@section('title', 'Set New Password')

@section('content')
<div class="auth-card mx-auto">

    <span class="auth-logo">DeraNexa</span>
    <p class="auth-tagline">Set New Password</p>

    @if ($errors->any())
        <div class="alert alert-danger mb-4">
            @foreach ($errors->all() as $error)
                <div><i class="fas fa-exclamation-circle me-2"></i>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="mb-4">
            <label for="email" class="form-label">Email Address</label>
            <input id="email" type="email" name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email', $request->email) }}"
                   placeholder="your@email.com"
                   required autocomplete="email" autofocus>
        </div>

        <div class="mb-4">
            <label for="password" class="form-label">New Password</label>
            <input id="password" type="password" name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="Min. 8 characters"
                   required autocomplete="new-password">
        </div>

        <div class="mb-5">
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation"
                   class="form-control"
                   placeholder="Re-enter new password"
                   required autocomplete="new-password">
        </div>

        <button type="submit" class="btn btn-gold w-100 py-3">
            <i class="fas fa-lock me-2"></i>Reset Password
        </button>
    </form>

</div>
@endsection
