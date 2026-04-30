@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 400px; margin-top: 60px;">
    
    <h3 class="text-center mb-4">Login</h3>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div class="mb-3">
            <input type="email" name="email"
                class="form-control @error('email') is-invalid @enderror"
                placeholder="Email"
                value="{{ old('email') }}" required autofocus>

            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-3">
            <input type="password" name="password"
                class="form-control @error('password') is-invalid @enderror"
                placeholder="Password" required>

            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Remember -->
        <div class="mb-3 form-check">
            <input type="checkbox" name="remember" class="form-check-input" id="remember">
            <label class="form-check-label" for="remember">Remember me</label>
        </div>

        <!-- Button -->
        <div class="d-grid mb-2">
            <button type="submit" class="btn btn-primary">
                Login
            </button>
        </div>

        <!-- Forgot -->
        @if (Route::has('password.request'))
            <div class="text-center">
                <a href="{{ route('password.request') }}" class="small">
                    Lupa password?
                </a>
            </div>
        @endif
    </form>
</div>
@endsection