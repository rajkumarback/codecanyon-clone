@extends('layouts.app')

@section('content')
    <section class="card">
        <h1 style="margin-top: 0;">Register</h1>
        <p class="muted">Aap `user` ya `author` account create kar sakte ho.</p>

        <form method="POST" action="{{ route('register.submit') }}" class="auth-form">
            @csrf

            <div>
                <label for="name">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>
            </div>

            <div>
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div>
                <label for="role">Account Type</label>
                <select id="role" name="role" required>
                    <option value="user" {{ old('role', 'user') === 'user' ? 'selected' : '' }}>User</option>
                    <option value="author" {{ old('role') === 'author' ? 'selected' : '' }}>Author</option>
                </select>
            </div>

            <div>
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>
            </div>

            <div>
                <label for="password_confirmation">Confirm Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required>
            </div>

            <div class="actions">
                <button type="submit" class="btn-primary">Register</button>
                <a href="{{ route('login') }}">Already have account?</a>
            </div>
        </form>
    </section>
@endsection
