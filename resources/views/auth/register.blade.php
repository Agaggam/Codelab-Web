@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="card">
    <div class="card-header">
        <h1>Register</h1>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="form-group">
            <label class="form-label" for="name">Nama</label>
            <input type="text" class="form-input" id="name" name="name" value="{{ old('name') }}" required autofocus>
            @error('name')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="email">Email</label>
            <input type="email" class="form-input" id="email" name="email" value="{{ old('email') }}" required>
            @error('email')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="password">Password</label>
            <input type="password" class="form-input" id="password" name="password" required>
            @error('password')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
            <input type="password" class="form-input" id="password_confirmation" name="password_confirmation" required>
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-primary">Register</button>
        </div>

        <div class="text-center mt-4">
            <span>Sudah punya akun?</span>
            <a href="{{ route('login') }}" class="link">Login disini</a>
        </div>
    </form>
</div>
@endsection
