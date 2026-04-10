@extends('admin.layout')

@section('content')
    <section class="card">
        <h1 style="margin-top: 0;">Edit Admin Profile</h1>
        <p class="muted">Yaha se aap apna name, email, profile image aur password update kar sakte ho.</p>

        <form method="POST" action="{{ route('admin.edit-profile.update') }}" class="auth-form" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div>
                <label>Current Profile Image</label>
                <img src="{{ $admin->profile_image_url }}" alt="Admin Profile Image" style="width: 96px; height: 96px; border-radius: 50%; object-fit: cover; border: 1px solid #2a3652;">
            </div>

            <div>
                <label for="name">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $admin->name) }}" required autofocus>
            </div>

            <div>
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $admin->email) }}" required>
            </div>

            <div>
                <label for="profile_image">Profile Image (jpg, png, webp - max 2MB)</label>
                <input id="profile_image" type="file" name="profile_image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
            </div>

            <div class="actions">
                <label style="display: inline-flex; align-items: center; gap: 8px; margin: 0;">
                    <input type="checkbox" name="change_password" value="1" style="width: auto;" {{ old('change_password') ? 'checked' : '' }}>
                    Change Password
                </label>
            </div>

            <div>
                <label for="password">New Password (optional)</label>
                <input id="password" type="password" name="password" autocomplete="new-password">
            </div>

            <div>
                <label for="password_confirmation">Confirm Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password">
            </div>

            <div class="actions">
                <button type="submit" class="btn-primary">Save Changes</button>
                <a href="{{ route('admin.dashboard') }}">Back to Dashboard</a>
            </div>
        </form>
    </section>
@endsection
