@extends('layouts.app')

@section('content')
<div class="container py-5" style="max-width: 440px;">
    <h2 class="mb-4 text-center">Login</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
            <div class="mb-3">
            <label for="username" class="form-label">Email or Username</label>
            <input id="username" type="text" name="username" value="{{ old('username') }}" class="form-control" required autofocus>
        </div>
       
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input id="password" type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Sign In</button>
    </form>
            <div class="text-center mt-3 small">
            Don't have an account? <a href="{{ route('register') }}">Create one</a>
        </div>
</div>
@endsection