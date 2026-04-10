@extends('layouts.app')

@section('content')
    <section class="card">
        <h1 style="margin-top: 0;">Forgot Password</h1>
        <p class="muted">User/Author email dalke reset link paayein.</p>

        <form method="POST" action="{{ route('password.email') }}" class="auth-form">
            @csrf

            <div>
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="actions">
                <button type="submit" class="btn-primary">Send Reset Link</button>
                <a href="{{ route('login') }}">Back to Login</a>
            </div>
        </form>
    </section>
@endsection
