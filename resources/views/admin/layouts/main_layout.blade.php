<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Área Administrativa') — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,600;1,500&display=swap" rel="stylesheet">
    <style>
        :root {
            --rosa-claro: #fce4ec;
            --rosa-medio: #f8bbd9;
            --rosa-principal: #e91e8c;
            --rosa-escuro: #c2185b;
            --rosa-texto: #880e4f;
            --branco: #fff;
            --cinza-texto: #374151;
            --borda: #f3d5e3;
            --sombra: 0 4px 32px rgba(194, 24, 91, 0.10);
            --t: 0.2s ease;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', system-ui, sans-serif;
            min-height: 100vh;
            background: linear-gradient(145deg, #fce4ec 0%, #f8d7e8 40%, #fce4ec 100%);
            color: var(--cinza-texto);
            -webkit-font-smoothing: antialiased;
        }

        /* ── HEADER ─────────────────────────────────── */
        .site-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            padding: 0 2rem;
            height: 62px;
            background: linear-gradient(135deg, var(--rosa-principal) 0%, var(--rosa-escuro) 100%);
            box-shadow: 0 2px 20px rgba(194,24,91,0.25);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .site-header-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            color: rgba(255,255,255,0.95);
            font-weight: 600;
            white-space: nowrap;
            display: flex;
            flex-direction: column;
            gap: 0.1rem;
        }

        .admin-badge {
            display: block;
            font-size: 0.68rem;
            font-weight: 600;
            color: rgba(255,255,255,0.70);
            letter-spacing: 0.1em;
            text-transform: uppercase;
            font-family: 'Inter', sans-serif;
        }

        .site-nav { display: flex; gap: 0.25rem; flex-wrap: wrap; }
        .site-nav a {
            text-decoration: none;
            color: rgba(255,255,255,0.85);
            font-weight: 500;
            font-size: 0.875rem;
            padding: 0.4rem 0.85rem;
            border-radius: 8px;
            transition: background var(--t), color var(--t);
        }
        .site-nav a:hover {
            background: rgba(255,255,255,0.15);
            color: #fff;
        }

        .site-header-right { display: flex; align-items: center; gap: 0.75rem; }
        .site-header-right span {
            font-size: 0.85rem;
            color: rgba(255,255,255,0.85);
            font-weight: 500;
        }
        .site-header .btn {
            padding: 0.42rem 1rem;
            font-size: 0.82rem;
        }
        .site-header .btn-outline {
            color: #fff;
            border-color: rgba(255,255,255,0.6);
        }
        .site-header .btn-outline:hover {
            background: rgba(255,255,255,0.15);
        }

        /* ── LOGIN ───────────────────────────────────── */
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        .login-card {
            background: var(--branco);
            padding: 2.75rem 2.5rem;
            border-radius: 24px;
            box-shadow: var(--sombra);
            max-width: 420px;
            width: 100%;
            border: 1px solid var(--borda);
        }

        .logo-container { text-align: center; margin-bottom: 2rem; }
        .logo-container.logo-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            text-align: left;
        }
        .logo { max-width: 72px; height: auto; border-radius: 50%; }
        .logo-text {
            font-family: 'Playfair Display', serif;
            font-size: 1.55rem;
            font-weight: 600;
            color: var(--rosa-principal);
            line-height: 1.2;
        }
        .logo-container .admin-badge {
            font-family: 'Inter', sans-serif;
            display: block;
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--rosa-texto);
            margin-top: 0.35rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .campos-input { margin-bottom: 1.25rem; }
        .campos-input label {
            display: block;
            margin-bottom: 0.45rem;
            color: var(--rosa-texto);
            font-weight: 500;
            font-size: 0.825rem;
            letter-spacing: 0.01em;
        }
        .campos-input input {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1.5px solid var(--borda);
            border-radius: 10px;
            font-size: 0.95rem;
            font-family: inherit;
            color: var(--cinza-texto);
            background: #fafafa;
            transition: border-color var(--t), box-shadow var(--t), background var(--t);
            outline: none;
        }
        .campos-input input:focus {
            border-color: var(--rosa-principal);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(233, 30, 140, 0.10);
        }

        .botao-submit { margin-top: 1.5rem; }
        .botao-submit button {
            width: 100%;
            padding: 0.875rem;
            background: linear-gradient(135deg, var(--rosa-principal) 0%, var(--rosa-escuro) 100%);
            color: var(--branco);
            border: none;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            transition: opacity var(--t), transform var(--t), box-shadow var(--t);
        }
        .botao-submit button:hover {
            opacity: 0.91;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(194, 24, 91, 0.30);
        }
        .botao-submit button:active { transform: translateY(0); box-shadow: none; }

        .aviso-erro { color: #b91c1c; font-size: 0.8rem; margin-top: 0.3rem; }

        .alert-warning {
            background: #fff1f5;
            color: var(--rosa-texto);
            padding: 0.75rem 1rem;
            border-radius: 10px;
            margin-top: 1rem;
            font-size: 0.875rem;
            border: 1px solid var(--borda);
        }

        .alert-success {
            background: #f0fdf4;
            color: #166534;
            padding: 0.75rem 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            font-size: 0.875rem;
            border: 1px solid #bbf7d0;
        }

        .text-center { text-align: center; }

        /* ── PAGE ────────────────────────────────────── */
        .page-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2.5rem 1rem;
            min-height: calc(100vh - 62px);
        }

        .card {
            background: var(--branco);
            padding: 2rem 2.25rem;
            border-radius: 20px;
            box-shadow: var(--sombra);
            max-width: 480px;
            width: 100%;
            border: 1px solid var(--borda);
        }

        .card h1 {
            font-family: 'Playfair Display', serif;
            color: var(--rosa-principal);
            margin-bottom: 0.75rem;
            font-size: 1.65rem;
        }
        .card p { margin-bottom: 1rem; color: var(--cinza-texto); line-height: 1.65; }

        /* ── BUTTONS ─────────────────────────────────── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.6rem 1.35rem;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: none;
            font-size: 0.875rem;
            font-family: inherit;
            transition: all var(--t);
            line-height: 1;
            white-space: nowrap;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--rosa-principal) 0%, var(--rosa-escuro) 100%);
            color: var(--branco);
        }
        .btn-primary:hover {
            opacity: 0.90;
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(194, 24, 91, 0.28);
        }
        .btn-outline {
            background: transparent;
            color: var(--rosa-principal);
            border: 1.5px solid var(--rosa-principal);
        }
        .btn-outline:hover { background: var(--rosa-claro); }

        /* ── TABLES ──────────────────────────────────── */
        .table-wrap {
            overflow: auto;
            border-radius: 14px;
            border: 1px solid var(--borda);
            margin-top: 0.5rem;
        }
        table { width: 100%; border-collapse: collapse; }
        thead tr { background: linear-gradient(135deg, #fce4ec 0%, #fdf0f6 100%); }
        th {
            padding: 0.75rem 1rem;
            text-align: left;
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--rosa-texto);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            border-bottom: 2px solid var(--borda);
        }
        td {
            padding: 0.7rem 1rem;
            border-bottom: 1px solid #fdf0f5;
            font-size: 0.875rem;
            vertical-align: middle;
        }
        tbody tr { transition: background var(--t); }
        tbody tr:hover { background: #fdf5f9; }
        tbody tr:last-child td { border-bottom: none; }

        /* ── FORMS ───────────────────────────────────── */
        .grid { display: grid; gap: 1rem; }
        .grid-2 { grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); }
        .field { display: flex; flex-direction: column; gap: 0.35rem; }
        .field label {
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--rosa-texto);
        }
        .field input, .field select, .field textarea {
            width: 100%;
            padding: 0.65rem 0.9rem;
            border: 1.5px solid var(--borda);
            border-radius: 8px;
            font-size: 0.9rem;
            font-family: inherit;
            color: var(--cinza-texto);
            background: #fafafa;
            transition: border-color var(--t), box-shadow var(--t), background var(--t);
            outline: none;
        }
        .field input:focus, .field select:focus, .field textarea:focus {
            border-color: var(--rosa-principal);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(233, 30, 140, 0.10);
        }
        .field input[readonly], .field textarea[readonly] {
            background: #f9f0f4;
            color: #6b7280;
            cursor: default;
        }

        .row { display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: center; }

        /* ── BADGES ──────────────────────────────────── */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.2rem 0.65rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .badge-ok { background: #dcfce7; color: #15803d; }
        .badge-block { background: #fef9c3; color: #854d0e; }
        .badge-res { background: #fce4ec; color: #be185d; }

        /* ── MODALS ──────────────────────────────────── */
        #modal-slot, #modal-gerenciar, #modal-reservar-horario, #modal-reserva {
            border-radius: 20px !important;
            box-shadow: 0 24px 64px rgba(0,0,0,0.18) !important;
            padding: 1.75rem 1.75rem 1.5rem !important;
            border: 1px solid var(--borda);
        }
        #modal-slot h2, #modal-gerenciar h2, #modal-reservar-horario h2, #modal-reserva h2 {
            font-family: 'Playfair Display', serif !important;
            font-size: 1.2rem !important;
            color: var(--rosa-principal) !important;
            margin-bottom: 1.25rem !important;
        }
        #modal-slot-overlay {
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
        }

        /* ── SECTION HEADINGS ────────────────────────── */
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.15rem;
            color: var(--rosa-principal);
            margin: 1.75rem 0 0.6rem;
            padding-bottom: 0.4rem;
            border-bottom: 2px solid var(--borda);
        }

        /* ── HINT TEXT ───────────────────────────────── */
        .hint-text {
            font-size: 0.82rem;
            color: #9ca3af;
            margin: 0.4rem 0 0.75rem;
        }
    </style>
    @stack('styles')
</head>
<body>
    @if(session()->has('admin'))
        <header class="site-header">
            <div style="display:flex;align-items:center;gap:1.5rem;">
                <div class="site-header-brand">
                    {{ config('app.name') }}
                    <span class="admin-badge">Painel Administrativo</span>
                </div>
                <nav class="site-nav">
                    <a href="{{ route('admin.index') }}">Início</a>
                    <a href="{{ route('admin.agenda') }}">Agenda</a>
                </nav>
            </div>
            <div class="site-header-right">
                <span>{{ session('admin.nome_usuario') }}</span>
                <form action="{{ route('admin.logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-outline">Sair</button>
                </form>
            </div>
        </header>
    @endif
    @yield('content')
</body>
</html>
