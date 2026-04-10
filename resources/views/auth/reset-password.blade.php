@extends('layouts.app')

@section('content')
    <section class="card">
        <h1 style="margin-top: 0;">Reset Password</h1>
        <p class="muted">Naya password set karein.</p>

        <form method="POST" action="{{ route('password.update') }}" class="auth-form">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required autofocus>
            </div>

            <div>
                <label for="password">New Password</label>
                <input id="password" type="password" name="password" required>
            </div>

            <div>
                <label for="password_confirmation">Confirm Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required>
            </div>

            <div class="actions">
                <button type="submit" class="btn-primary">Reset Password</button>
                <a href="{{ route('login') }}">Back to Login</a>
            </div>
        </form>
    </section>
@endsection
