@extends('layouts.app')

@section('content')
    <section class="card">
        <h1 style="margin-top: 0;">User/Author Dashboard</h1>
        <p class="muted">Welcome, {{ auth()->user()->name }} ({{ auth()->user()->role }}).</p>
        <p>Yeh common dashboard placeholder hai, jahan se aage codecanyon clone ke features build kar sakte hain.</p>
    </section>
@endsection
