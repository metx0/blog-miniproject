<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Blog de Peliculas')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;700&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f3efe5;
            --surface: #fff9ef;
            --ink: #1f1a14;
            --muted: #6d6053;
            --brand: #c04f2f;
            --brand-dark: #98381f;
            --line: #ddcfbd;
            --success: #2d6b3f;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Source Sans 3', sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at 20% 0%, #fff4df 0%, transparent 40%),
                radial-gradient(circle at 90% 10%, #f7e5cc 0%, transparent 35%),
                var(--bg);
            min-height: 100vh;
        }

        .container {
            width: min(1080px, 92vw);
            margin: 0 auto;
        }

        .topbar {
            border-bottom: 1px solid var(--line);
            position: sticky;
            top: 0;
            backdrop-filter: blur(6px);
            background: rgba(243, 239, 229, 0.9);
            z-index: 10;
        }

        .topbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 0.9rem 0;
        }

        .brand {
            text-decoration: none;
            color: var(--ink);
            font-family: 'Oswald', sans-serif;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            font-size: 1.35rem;
        }

        .nav {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            flex-wrap: wrap;
        }

        .btn,
        .btn-ghost,
        .btn-danger {
            border: 1px solid transparent;
            padding: 0.5rem 0.9rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
        }

        .btn {
            background: var(--brand);
            color: #fff;
        }

        .btn:hover {
            background: var(--brand-dark);
        }

        .btn-ghost {
            border-color: var(--line);
            color: var(--ink);
            background: transparent;
        }

        .btn-ghost:hover {
            background: #f0e5d7;
        }

        .btn-danger {
            background: #a43131;
            color: #fff;
        }

        .btn-danger:hover {
            background: #812626;
        }

        .status {
            margin-top: 1rem;
            border: 1px solid #a5c8ad;
            background: #e9f6ec;
            color: var(--success);
            border-radius: 8px;
            padding: 0.7rem 0.9rem;
        }

        .page {
            padding: 1.5rem 0 2.2rem;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 1rem;
            box-shadow: 0 10px 25px rgba(31, 26, 20, 0.06);
        }

        h1, h2, h3 {
            font-family: 'Oswald', sans-serif;
            line-height: 1.15;
            margin: 0 0 0.5rem;
            letter-spacing: 0.02em;
        }

        p {
            margin: 0 0 0.8rem;
            line-height: 1.65;
        }

        .form-group {
            display: grid;
            gap: 0.35rem;
            margin-bottom: 0.85rem;
        }

        label {
            font-weight: 700;
        }

        input,
        textarea {
            width: 100%;
            border: 1px solid #cbbba7;
            border-radius: 10px;
            padding: 0.62rem 0.72rem;
            font: inherit;
            background: #fff;
        }

        textarea {
            min-height: 220px;
            resize: vertical;
        }

        .error {
            color: #9f2c2c;
            font-size: 0.9rem;
            margin-top: 0.2rem;
        }

        .footer {
            padding: 1.3rem 0 2rem;
            color: var(--muted);
            text-align: center;
            font-size: 0.95rem;
        }
    </style>
    @stack('styles')
</head>
<body>
    <header class="topbar">
        <div class="container topbar-inner">
            <a href="{{ route('landing') }}" class="brand">Cineteca Blog</a>

            <nav class="nav">
                <a href="{{ route('landing') }}" class="btn-ghost">Inicio</a>
                @auth
                    <a href="{{ route('admin.posts.index') }}" class="btn">Panel admin</a>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="btn-ghost">Salir</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn">Login admin</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="page">
        <div class="container">
            @if (session('status'))
                <div class="status">{{ session('status') }}</div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="footer">
        Blog de peliculas hecho con Laravel y Blade.
    </footer>

    @stack('scripts')
</body>
</html>
