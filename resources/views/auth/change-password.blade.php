@extends('layouts.auth')

@section('title', 'Change Password — Leave Management System')

@section('card')
    <div class="auth-brand">
        <span class="brand-mark">L</span>
        <span>
            <h1 class="auth-title">Change Password</h1>
            @if (session('auth_user.must_change_password'))
                <p class="auth-sub">You must change your temporary password before continuing.</p>
            @else
                <p class="auth-sub">Choose a new password for your account.</p>
            @endif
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

    <form method="POST" action="/change-password">
        @csrf
        <div class="field">
            <label for="current_password">Current Password</label>
            <input type="password" id="current_password" name="current_password" required class="input">
        </div>
        <div class="field">
            <label for="new_password">New Password</label>
            <input type="password" id="new_password" name="new_password" required minlength="8" class="input">
        </div>
        <div class="field">
            <label for="new_password_confirmation">Confirm New Password</label>
            <input type="password" id="new_password_confirmation" name="new_password_confirmation" required minlength="8" class="input">
        </div>
        <button type="submit" class="btn-primary">Change Password</button>
    </form>
@endsection
