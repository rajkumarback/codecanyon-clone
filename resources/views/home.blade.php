@extends('layouts.app')

@section('content')
    <section class="card">
        <h1 style="margin-top: 0;">Codecanyon Clone Home</h1>
        <p class="muted">Yaha se aap frontend user/author login, register, password reset aur admin panel access kar sakte ho.</p>

        <div class="actions" style="margin-top: 16px;">
            @guest
                <a class="btn-primary" href="{{ route('login') }}">User/Author Login</a>
                <a href="{{ route('register') }}">Register</a>
                <a href="{{ route('password.request') }}">Forgot Password</a>
                <a href="{{ route('admin.login') }}">Admin Login</a>
            @else
                @if(auth()->user()->role === 'admin')
                    <a class="btn-primary" href="{{ route('admin.dashboard') }}">Go to Admin Dashboard</a>
                @else
                    <a class="btn-primary" href="{{ route('dashboard') }}">Go to Dashboard</a>
                @endif
            @endguest
        </div>
    </section>
@endsection
