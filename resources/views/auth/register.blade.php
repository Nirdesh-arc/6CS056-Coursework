@extends('layouts.app')

@section('title', 'Register | BookShelf')

@section('content')
<div class="card" style="max-width:500px;margin:auto;">
    <h1>Create Account</h1>
    <p class="muted">Join BookShelf and organise your reading collection.</p>

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <label>Full Name</label>
        <input type="text" name="name" value="{{ old('name') }}" required>
        @error('name') <p class="error">{{ $message }}</p> @enderror

        <label>Email Address</label>
        <input type="email" name="email" value="{{ old('email') }}" required>
        @error('email') <p class="error">{{ $message }}</p> @enderror

        <label>Password</label>
        <input type="password" name="password" required>
        @error('password') <p class="error">{{ $message }}</p> @enderror

        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" required>

        <button type="submit" class="btn">Create Account</button>
    </form>

    <p>Already have an account?
        <a href="{{ route('login') }}">Login here</a>
    </p>
</div>
@endsection
