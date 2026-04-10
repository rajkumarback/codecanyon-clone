@extends('layouts.app')

@section('content')
    <section class="card">
        <h1 style="margin-top: 0;">User/Author Login</h1>
        <p class="muted">User aur author dono ke liye common login page.</p>

        <form method="POST" action="{{ route('login.submit') }}" class="auth-form">
            @csrf

            <div>
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>

            <div>
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>
            </div>

            <div class="actions">
                <label style="display: inline-flex; align-items: center; gap: 6px; margin: 0;">
                    <input type="checkbox" name="remember" value="1" style="width: auto;">
                    Remember me
                </label>
            </div>

            <div class="actions">
                <button type="submit" class="btn-primary">Login</button>
                <a href="{{ route('password.request') }}">Forgot Password</a>
                <a href="{{ route('register') }}">Create Account</a>
            </div>
        </form>
    </section>
@endsection
