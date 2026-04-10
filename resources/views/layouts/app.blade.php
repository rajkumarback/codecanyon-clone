<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">
    <title>{{ $title ?? 'Codecanyon Clone' }}</title>
    <style>
        :root {
            --bg: #f5f7fb;
            --card: #ffffff;
            --text: #1b2a41;
            --muted: #52637a;
            --accent: #0f766e;
            --accent-strong: #0b5e57;
            --border: #d6dee8;
            --danger: #b42318;
            --danger-bg: #fef3f2;
            --success: #067647;
            --success-bg: #ecfdf3;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text);
            background: radial-gradient(circle at top right, #d9f0ec, transparent 35%), var(--bg);
        }
        .container {
            width: min(1000px, 92%);
            margin: 0 auto;
        }
        header {
            position: sticky;
            top: 0;
            z-index: 5;
            background: rgba(245, 247, 251, 0.95);
            border-bottom: 1px solid var(--border);
            backdrop-filter: blur(8px);
        }
        .topbar {
            min-height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            padding: 10px 0;
        }
        .brand {
            margin: 0;
            font-size: 1.1rem;
            font-weight: 700;
            letter-spacing: 0.2px;
        }
        nav {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        a, button {
            border-radius: 8px;
            border: 1px solid var(--border);
            background: #fff;
            color: var(--text);
            text-decoration: none;
            padding: 8px 12px;
            font-size: 0.92rem;
            cursor: pointer;
        }
        a:hover, button:hover { border-color: var(--accent); }
        .btn-primary {
            border-color: var(--accent);
            background: var(--accent);
            color: #fff;
        }
        .btn-primary:hover {
            border-color: var(--accent-strong);
            background: var(--accent-strong);
        }
        .card {
            margin-top: 24px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 10px 30px rgba(10, 40, 70, 0.05);
        }
        form.auth-form {
            display: grid;
            gap: 12px;
            margin-top: 8px;
        }
        label { font-size: 0.92rem; font-weight: 600; display: block; margin-bottom: 6px; }
        input, select {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 0.95rem;
            background: #fff;
        }
        .muted { color: var(--muted); font-size: 0.92rem; }
        .actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    </style>
</head>
<body>
<header>
    <div class="container topbar">
        <p class="brand">Codecanyon Clone</p>
        <nav>
            <a href="{{ route('home') }}">Home</a>
            @guest
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
                <a href="{{ route('password.request') }}">Forgot Password</a>
                <a href="{{ route('admin.login') }}">Admin Login</a>
            @else
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}">Admin Dashboard</a>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                @else
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                @endif
            @endguest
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
