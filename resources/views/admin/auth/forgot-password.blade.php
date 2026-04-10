@extends('admin.layout')

@section('content')
    <section class="card">
        <h1 style="margin-top: 0;">Admin Forgot Password</h1>
        <p class="muted">Admin email pe password reset link bheja jayega.</p>

        <form method="POST" action="{{ route('admin.password.email') }}" class="auth-form">
            @csrf

            <div>
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="actions">
                <button type="submit" class="btn-primary">Send Reset Link</button>
                <a href="{{ route('admin.login') }}">Back to Login</a>
            </div>
        </form>
    </section>
@endsection
