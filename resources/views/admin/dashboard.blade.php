@extends('admin.layout')

@section('content')
    <section class="card">
        <h1 style="margin-top: 0;">Admin Dashboard</h1>
        <p class="muted">Welcome, {{ auth()->user()->name }}.</p>
        <img src="{{ auth()->user()->profile_image_url }}" alt="Admin Profile Image" style="width: 84px; height: 84px; border-radius: 50%; object-fit: cover; border: 1px solid #2a3652; margin-bottom: 12px;">
        <p>Admin login successful. Ab yaha se aap products, users, orders, reports ke modules add kar sakte ho.</p>
    </section>
@endsection
