<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Resort Digital')</title>
    <style>
        :root {
            --bg: #0f172a;
            --surface: #1e293b;
            --border: #334155;
            --text: #f8fafc;
            --muted: #94a3b8;
            --accent: #38bdf8;
            --accent-hover: #0ea5e9;
            --danger: #ef4444;
            --success: #22c55e;
            --warning: #f59e0b;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            line-height: 1.6;
        }
        nav {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 1rem 2rem;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }
        .brand {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--accent);
            text-decoration: none;
        }
        .nav-links {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.75rem;
        }
        .nav-links a, .nav-links button {
            color: var(--text);
            text-decoration: none;
            padding: 0.4rem 0.8rem;
            border-radius: 6px;
            font-size: 0.9rem;
            border: 1px solid transparent;
            background: transparent;
            cursor: pointer;
            transition: background 0.15s, border-color 0.15s;
        }
        .nav-links a:hover, .nav-links button:hover {
            background: rgba(56, 189, 248, 0.12);
            border-color: var(--border);
        }
        .user-badge {
            font-size: 0.85rem;
            color: var(--muted);
            padding: 0.35rem 0.75rem;
            background: rgba(255, 255, 255, 0.04);
            border-radius: 999px;
            border: 1px solid var(--border);
        }
        main {
            max-width: 820px;
            margin: 2.5rem auto;
            padding: 0 1.25rem;
        }
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 2rem;
        }
        h1 {
            font-size: 1.85rem;
            margin-bottom: 0.75rem;
        }
        h2 {
            font-size: 1.25rem;
            margin: 1.5rem 0 0.75rem;
        }
        p {
            color: var(--muted);
            margin-bottom: 1rem;
        }
        .alert {
            padding: 0.9rem 1.1rem;
            border-radius: 8px;
            margin-bottom: 1.25rem;
            font-weight: 500;
        }
        .alert-error {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid var(--danger);
            color: #fecaca;
        }
        .alert-success {
            background: rgba(34, 197, 94, 0.15);
            border: 1px solid var(--success);
            color: #bbf7d0;
        }
        form.stack {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-top: 1rem;
        }
        label {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
            font-size: 0.9rem;
            color: var(--text);
        }
        input {
            padding: 0.65rem 0.85rem;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: var(--bg);
            color: var(--text);
            font-size: 0.95rem;
        }
        button.btn-primary, a.btn-primary {
            display: inline-block;
            background: var(--accent);
            color: #0f172a;
            font-weight: 600;
            border: none;
            padding: 0.65rem 1.25rem;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
        }
        button.btn-primary:hover, a.btn-primary:hover {
            background: var(--accent-hover);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
            font-size: 0.9rem;
        }
        th, td {
            text-align: left;
            padding: 0.6rem 0.75rem;
            border-bottom: 1px solid var(--border);
        }
        th { color: var(--muted); }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1rem;
            margin-top: 1.25rem;
        }
        .zone {
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 1.15rem;
        }
        .zone h3 { font-size: 1.05rem; margin-bottom: 0.4rem; }
        .zone p { font-size: 0.88rem; margin-bottom: 0.75rem; }
        .tag {
            display: inline-block;
            font-size: 0.75rem;
            padding: 0.15rem 0.55rem;
            border-radius: 999px;
            background: rgba(56, 189, 248, 0.15);
            color: var(--accent);
            margin-bottom: 0.5rem;
        }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('home') }}" class="brand">Resort Digital</a>
        <div class="nav-links">
            <a href="{{ route('home') }}">Inicio</a>
            <a href="{{ route('panel') }}">Habitación (/panel)</a>
            <a href="{{ route('casino') }}">Casino (/casino)</a>
            <a href="{{ route('admin') }}">Dirección (/admin)</a>

            @auth
                <span class="user-badge">
                    {{ auth()->user()->name }} ({{ auth()->user()->age }} años{{ auth()->user()->is_admin ? ' · Admin' : '' }})
                </span>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit">Cerrar sesión</button>
                </form>
            @else
                <a href="{{ route('login') }}">Iniciar sesión</a>
                <a href="{{ route('register') }}">Registro</a>
            @endauth
        </div>
    </nav>

    <main>
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>
