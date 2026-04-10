<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">
    <title>{{ $title ?? 'Admin - Codecanyon Clone' }}</title>
    <style>
        :root {
            --bg: #0f172a;
            --panel: #111c34;
            --text: #e2e8f0;
            --muted: #94a3b8;
            --accent: #f97316;
            --border: #2a3652;
            --danger: #fca5a5;
            --danger-bg: #3f1d1d;
            --success: #86efac;
            --success-bg: #123625;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text);
            background: linear-gradient(135deg, #0b1222, #101c35);
            min-height: 100vh;
        }
        .container {
            width: min(960px, 92%);
            margin: 0 auto;
        }
        header {
            border-bottom: 1px solid var(--border);
            background: rgba(11, 18, 34, 0.85);
            backdrop-filter: blur(8px);
        }
        .topbar {
            min-height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            padding: 10px 0;
        }
        .brand { margin: 0; font-size: 1.1rem; font-weight: 700; }
        nav {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        a, button {
            border-radius: 8px;
            border: 1px solid var(--border);
            color: var(--text);
            background: transparent;
            text-decoration: none;
            padding: 8px 12px;
            font-size: 0.92rem;
            cursor: pointer;
        }
        a:hover, button:hover {
            border-color: var(--accent);
            color: #fff;
        }
        .btn-primary {
            border-color: var(--accent);
            background: var(--accent);
            color: #fff;
        }
        .card {
            margin-top: 24px;
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 24px;
        }
        form.auth-form {
            display: grid;
            gap: 12px;
            margin-top: 8px;
        }
        label { font-size: 0.92rem; font-weight: 600; display: block; margin-bottom: 6px; }
        input {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 0.95rem;
            color: var(--text);
            background: #0d1629;
        }
        .muted { color: var(--muted); font-size: 0.92rem; }
        .actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .admin-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 1px solid var(--border);
            border-radius: 999px;
            padding: 4px 10px 4px 4px;
            font-size: 0.85rem;
            color: var(--muted);
        }
        .admin-chip img {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            object-fit: cover;
            border: 1px solid var(--border);
        }
    </style>
</head>
<body>
<header>
    <div class="container topbar">
        <p class="brand">Admin Panel</p>
        <nav>
            <a href="{{ route('home') }}">Frontend Home</a>
            @auth
                @if(auth()->user()->role === 'admin')
                    <span class="admin-chip">
                        <img src="{{ auth()->user()->profile_image_url }}" alt="Admin Avatar">
                        {{ auth()->user()->name }}
                    </span>
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <a href="{{ route('admin.email-configuration.edit') }}">Email Config</a>
                    <a href="{{ route('admin.edit-profile') }}">Edit Profile</a>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                @endif
            @else
                <a href="{{ route('admin.login') }}">Admin Login</a>
            @endauth
        </nav>
    </div>
</header>

<main class="container">
    @yield('content')
</main>
<script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const notyf = new Notyf({
            duration: 3500,
            position: { x: 'right', y: 'top' }
        });

        const successMessages = [];
        @if(session('status'))
        successMessages.push(@json(session('status')));
        @endif
        @if(session('success'))
        successMessages.push(@json(session('success')));
        @endif

        const errorMessages = @json($errors->all());
        @if(session('error'))
        errorMessages.unshift(@json(session('error')));
        @endif

        successMessages.forEach(function (message) { notyf.success(message); });
        errorMessages.forEach(function (message) { notyf.error(message); });
    });
</script>
</body>
</html>
