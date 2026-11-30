@extends('layouts.app')

@section('content')
<div class="container py-5" style="max-width: 460px;">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h2 class="mb-4 text-center">Create Account</h2>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input id="username" type="text" name="username" value="{{ old('username') }}"
                           class="form-control @error('username') is-invalid @enderror" required autofocus>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror" required>
                </div>

                <div class="mb-3">
                    <label for="code" class="form-label">4-Digit Security Code</label>
                    <input id="code" type="password" name="code"
                           maxlength="4" pattern="\d{4}" inputmode="numeric" placeholder="••••"
                           class="form-control @error('code') is-invalid @enderror" required>
                </div>

                <div class="mb-4">
                    <label for="code_confirmation" class="form-label">Confirm 4-Digit Code</label>
                    <input id="code_confirmation" type="password" name="code_confirmation"
                           maxlength="4" pattern="\d{4}" inputmode="numeric" placeholder="••••"
                           class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">Register</button>
            </form>

            <div class="text-center mt-3 small">
                Already have an account? <a href="{{ route('login') }}">Sign In</a>
            </div>
        </div>
    </div>
</div>
@endsection