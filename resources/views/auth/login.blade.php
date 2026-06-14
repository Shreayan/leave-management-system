@extends('layouts.auth')

@section('title', 'Login — Leave Management System')

@section('card')
    <div class="auth-brand">
        <span class="brand-mark">L</span>
        <span>
            <h1 class="auth-title">Leave Management System</h1>
            <p class="auth-sub">Sign in to your account</p>
        </span>
    </div>

    @if (session('error'))
        <div class="flash-error">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="flash-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/login">
        @csrf
        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required class="input">
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required class="input">
        </div>
        <button type="submit" class="btn-primary">Sign In</button>
    </form>
@endsection
