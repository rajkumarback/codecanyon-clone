@extends('admin.layout')

@section('content')
    <section class="card">
        <h1 style="margin-top: 0;">Admin Login</h1>
        <p class="muted">Sirf admin account yaha login kar sakta hai.</p>

        <form method="POST" action="{{ route('admin.login.submit') }}" class="auth-form">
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
                <a href="{{ route('admin.password.request') }}">Forgot Password</a>
            </div>
        </form>
    </section>
@endsection
