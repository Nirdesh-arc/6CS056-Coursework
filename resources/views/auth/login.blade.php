@extends('layouts.app')

@section('title', 'Login | BookShelf')

@section('content')
<div class="card" style="max-width:500px;margin:auto;">
    <h1>Welcome Back</h1>
    <p class="muted">Log in to access your personal library.</p>

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <label>Email Address</label>
        <input type="email" name="email" value="{{ old('email') }}" required>
        @error('email') <p class="error">{{ $message }}</p> @enderror

        <label>Password</label>
        <input type="password" name="password" required>
        @error('password') <p class="error">{{ $message }}</p> @enderror

        <button type="submit" class="btn">Login</button>
    </form>

    <p>Don't have an account?
        <a href="{{ route('register') }}">Register here</a>
    </p>
</div>
@endsection
