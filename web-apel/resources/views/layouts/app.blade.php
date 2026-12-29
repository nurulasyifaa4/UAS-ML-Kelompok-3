<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AppleVision — Deteksi Kualitas Apel')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #faf8f5;
            --surface: rgba(255, 255, 255, 0.92);
            --surface-solid: #ffffff;
            --text: #18181b;
            --muted: #52525b;
            --border: rgba(24, 24, 27, 0.08);
            --primary: #be123c;
            --primary-hover: #9f1239;
            --primary-soft: #ffe4e6;
            --fresh: #15803d;
            --fresh-soft: #dcfce7;
            --amber: #d97706;
            --amber-soft: #fef3c7;
            --radius: 22px;
            --shadow-sm: 0 3px 12px rgba(24, 24, 27, 0.04);
            --shadow: 0 16px 40px -12px rgba(24, 24, 27, 0.09);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow-x: hidden;
            line-height: 1.65;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, .display-font {
            font-family: 'Outfit', 'Plus Jakarta Sans', sans-serif;
        }

        /* Soft decorative background blobs */
        .bg-blob {
            position: fixed;
            border-radius: 999px;
            filter: blur(95px);
            z-index: -1;
            opacity: 0.35;
            pointer-events: none;
        }
        .blob-1 {
            width: 440px;
            height: 440px;
            background: #fecdd3;
            top: -140px;
            left: -100px;
        }
        .blob-2 {
            width: 400px;
            height: 400px;
            background: #bbf7d0;
            bottom: -140px;
            right: -100px;
        }
        .blob-3 {
            width: 280px;
            height: 280px;
            background: #fde68a;
            top: 42%;
            right: 8%;
            opacity: 0.24;
        }

        /* Navbar */
        .navbar-wrap {
            position: sticky;
            top: 16px;
            z-index: 50;
            padding: 0 16px;
        }
        .navbar {
            max-width: 1080px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
            border-radius: 999px;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--text);
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 1.15rem;
            letter-spacing: -0.02em;
        }
        .brand-mark {
            width: 36px;
            height: 36px;
            border-radius: 12px;
            background: linear-gradient(135deg, #e11d48, #9f1239);
            color: #fff;
            display: grid;
            place-items: center;
            font-size: 1.1rem;
            box-shadow: 0 4px 12px rgba(190, 18, 60, 0.25);
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .nav-link {
            text-decoration: none;
            color: var(--muted);
            font-weight: 600;
            font-size: 0.92rem;
            padding: 8px 16px;
            border-radius: 999px;
            transition: all 0.2s ease;
        }
        .nav-link:hover {
            color: var(--text);
            background: rgba(24, 24, 27, 0.05);
        }
        .nav-link.active {
            color: #fff;
            background: var(--primary);
            box-shadow: 0 4px 14px rgba(190, 18, 60, 0.25);
        }
        .menu-toggle {
            display: none;
            background: none;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 6px 10px;
            font-size: 1.05rem;
            cursor: pointer;
            color: var(--text);
        }

        main {
            flex: 1;
            width: 100%;
            max-width: 1080px;
            margin: 0 auto;
            padding: 40px 16px 56px;
        }

        .card {
            background: var(--surface);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 28px;
            box-shadow: var(--shadow);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 13px 26px;
            border-radius: 14px;
            font-weight: 700;
            font-size: 0.95rem;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: transform 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
        }
        .btn:active { transform: scale(0.98); }
        .btn-primary {
            background: linear-gradient(135deg, #e11d48, #9f1239);
            color: #fff;
            box-shadow: 0 8px 20px -6px rgba(190, 18, 60, 0.38);
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 26px -6px rgba(190, 18, 60, 0.45);
        }
        .btn-secondary {
            background: #fff;
            color: var(--text);
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
        }
        .btn-secondary:hover {
            transform: translateY(-2px);
            background: #f4f4f5;
        }

        footer {
            text-align: center;
            padding: 24px 16px;
            color: var(--muted);
            font-size: 0.85rem;
            border-top: 1px solid var(--border);
            background: rgba(255, 255, 255, 0.55);
        }

        @media (max-width: 720px) {
            .navbar { border-radius: 20px; flex-wrap: wrap; }
            .menu-toggle { display: inline-flex; }
            .nav-links {
                display: none;
                width: 100%;
                flex-direction: column;
                align-items: stretch;
                padding-top: 8px;
            }
            .nav-links.open { display: flex; }
            .nav-link { text-align: center; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="bg-blob blob-1"></div>
    <div class="bg-blob blob-2"></div>
    <div class="bg-blob blob-3"></div>

    <div class="navbar-wrap">
        <nav class="navbar">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand-mark">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 20.94c1.5 0 2.75 1.06 4 1.06 3 0 6-8 6-12.22A4.91 4.91 0 0 0 17 5c-2.22 0-4 1.44-5 2-1-.56-2.78-2-5-2a4.9 4.9 0 0 0-5 4.78C2 14 5 22 8 22c1.25 0 2.5-1.06 4-1.06Z"/>
                        <path d="M10 2c1 .5 2 2 2 5"/>
                    </svg>
                </span>
                <span>AppleVision</span>
            </a>

            <button class="menu-toggle" id="menuToggle" aria-label="Buka menu">☰</button>

            <div class="nav-links" id="navLinks">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                <a href="{{ route('funfact') }}" class="nav-link {{ request()->routeIs('funfact') ? 'active' : '' }}">Fun Fact</a>
                <a href="{{ route('deteksi') }}" class="nav-link {{ request()->routeIs('deteksi') || request()->routeIs('detect') ? 'active' : '' }}">Deteksi AI</a>
            </div>
        </nav>
    </div>

    <main>
        @yield('content')
    </main>

    <footer>
        AppleVision — Deteksi Kualitas Apel dengan Computer Vision (YOLOv8)
    </footer>

    <script>
        const menuToggle = document.getElementById('menuToggle');
        const navLinks = document.getElementById('navLinks');
        if (menuToggle && navLinks) {
            menuToggle.addEventListener('click', () => {
                navLinks.classList.toggle('open');
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
