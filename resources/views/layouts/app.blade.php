<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ App::getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? __('Dashboard') }} — FreelanceHub</title>

    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @if(App::getLocale() == 'ar')
        <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @endif

    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --primary-h: 235;
            --primary-s: 86%;
            --primary-l: 65%;
            --primary: hsl(var(--primary-h), var(--primary-s), var(--primary-l));
            --primary-glow: hsla(var(--primary-h), var(--primary-s), var(--primary-l), 0.3);
            
            --bg: #09090b;
            --sidebar-bg: #121214;
            --card-bg: #18181b;
            --border: rgba(255, 255, 255, 0.08);
            --text-main: #fafafa;
            --text-muted: #a1a1aa;
            
            --radius: 12px;
            --glass: rgba(24, 24, 27, 0.7);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body { 
            font-family: {{ App::getLocale() == 'ar' ? "'IBM Plex Sans Arabic', sans-serif" : "'Outfit', sans-serif" }};
            background: var(--bg); color: var(--text-main); min-height: 100vh; overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* ─── Sidebar Overhaul ─── */
        .sidebar {
            position: fixed; top: 0; 
            {{ App::getLocale() == 'ar' ? 'right: 0;' : 'left: 0;' }}
            width: 260px; height: 100vh;
            background: var(--sidebar-bg);
            border-{{ App::getLocale() == 'ar' ? 'left' : 'right' }}: 1px solid var(--border);
            display: flex; flex-direction: column; z-index: 100;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .sidebar-brand {
            padding: 2rem 1.5rem;
        }
        .sidebar-brand h1 {
            font-size: 1.5rem; font-weight: 700;
            letter-spacing: -0.03em;
            background: linear-gradient(135deg, var(--primary), #a78bfa);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }

        .sidebar-nav { flex: 1; padding: 1rem 0.75rem; overflow-y: auto; }
        
        .nav-label {
            font-size: 0.75rem; font-weight: 600; letter-spacing: 0.05em;
            color: #52525b; text-transform: uppercase; padding: 1.5rem 1rem 0.5rem;
        }
        
        .nav-item {
            display: flex; align-items: center; gap: 0.85rem;
            padding: 0.75rem 1rem; border-radius: var(--radius); margin-bottom: 4px;
            color: var(--text-muted); font-size: 0.95rem; font-weight: 500;
            text-decoration: none; transition: all 0.2s ease;
        }
        
        .nav-item:hover { 
            background: rgba(255, 255, 255, 0.03); 
            color: var(--text-main); 
        }
        
        .nav-item.active { 
            background: rgba(99, 102, 241, 0.1); 
            color: var(--primary);
            box-shadow: inset 0 0 0 1px hsla(var(--primary-h), var(--primary-s), var(--primary-l), 0.2);
        }
        
        .nav-item svg { width: 20px; height: 20px; transition: stroke 0.2s; }

        /* ─── Main Content ─── */
        .main-content {
            margin-{{ App::getLocale() == 'ar' ? 'right' : 'left' }}: 260px; 
            min-height: 100vh; display: flex; flex-direction: column;
        }
        
        .topbar {
            height: 72px; padding: 0 2rem;
            border-bottom: 1px solid var(--border);
            background: var(--glass); backdrop-filter: blur(16px);
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 50;
        }
        
        .topbar h2 { font-size: 1.25rem; font-weight: 600; letter-spacing: -0.02em; }

        .page-body { padding: 2.5rem; max-width: 1400px; margin: 0 auto; width: 100%; }

        /* ─── Premium Cards ─── */
        .card {
            background: var(--card-bg);
            border: 1px solid var(--border); border-radius: 16px;
            padding: 1.75rem; transition: all 0.3s ease;
        }
        .card:hover { 
            border-color: rgba(255, 255, 255, 0.15); 
            transform: translateY(-2px);
            box-shadow: 0 12px 24px -10px rgba(0,0,0,0.5);
        }

        /* ─── Buttons ─── */
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;
            padding: 0.75rem 1.25rem; border-radius: 10px; font-size: 0.9rem;
            font-weight: 600; border: none; cursor: pointer; transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none; font-family: inherit;
        }
        
        .btn-primary {
            background: var(--primary); color: #fff;
            box-shadow: 0 0 20px var(--primary-glow);
        }
        .btn-primary:hover { opacity: 0.9; transform: scale(1.02); }
        .btn-primary:active { transform: scale(0.98); }

        .btn-secondary { 
            background: #27272a; color: #e4e4e7; border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .btn-secondary:hover { background: #3f3f46; color: #fff; }

        /* ─── Forms ─── */
        .form-control {
            width: 100%; padding: 0.8rem 1rem;
            background: #121214; border: 1px solid #27272a;
            border-radius: 10px; color: #fff; font-size: 0.95rem; font-family: inherit;
            transition: all 0.2s; outline: none;
        }
        .form-control:focus {
            border-color: var(--primary); box-shadow: 0 0 0 4px var(--primary-glow);
        }

        /* ─── Tables ─── */
        .table-wrap { overflow-x: auto; margin-top: 1rem; }
        table { width: 100%; border-collapse: separate; border-spacing: 0 8px; }
        thead th {
            padding: 0.75rem 1.5rem; font-size: 0.7rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.1em; color: #52525b; text-align: {{ App::getLocale() == 'ar' ? 'right' : 'left' }};
        }
        tbody tr { background: rgba(255, 255, 255, 0.02); transition: background 0.2s; }
        tbody tr:hover { background: rgba(255, 255, 255, 0.04); }
        tbody td { 
            padding: 1.25rem 1.5rem; font-size: 0.9rem;
            border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);
        }
        tbody td:first-child { 
            border-{{ App::getLocale() == 'ar' ? 'right' : 'left' }}: 1px solid var(--border); 
            border-top-{{ App::getLocale() == 'ar' ? 'right' : 'left' }}-radius: 12px;
            border-bottom-{{ App::getLocale() == 'ar' ? 'right' : 'left' }}-radius: 12px;
        }
        tbody td:last-child { 
            border-{{ App::getLocale() == 'ar' ? 'left' : 'right' }}: 1px solid var(--border); 
            border-top-{{ App::getLocale() == 'ar' ? 'left' : 'right' }}-radius: 12px;
            border-bottom-{{ App::getLocale() == 'ar' ? 'left' : 'right' }}-radius: 12px;
        }

        /* ─── Badges ─── */
        .badge {
            padding: 0.35rem 0.85rem; border-radius: 99px; font-size: 0.75rem; font-weight: 600;
            background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* ─── Utilities ─── */
        .grid { display: grid; gap: 1.5rem; }
        .grid-4 { grid-template-columns: repeat(4, 1fr); }
        .flex { display: flex; align-items: center; gap: 1rem; }
        .hidden { display: none; }
        
        @media (max-width: 1024px) {
            .sidebar { transform: translateX({{ App::getLocale() == 'ar' ? '100%' : '-100%' }}); }
            .main-content { margin: 0; }
            .grid-4 { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-brand">
        <h1>⚡ FreelanceHub</h1>
    </div>

    <nav class="sidebar-nav">
        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            {{ __('Dashboard') }}
        </a>

        <div class="nav-label">{{ __('Business') }}</div>
        <a href="{{ route('clients.index') }}" class="nav-item {{ request()->routeIs('clients.*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            {{ __('Clients') }}
        </a>
        <a href="{{ route('projects.index') }}" class="nav-item {{ request()->routeIs('projects.*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            {{ __('Projects') }}
        </a>

        <div class="nav-label">{{ __('Finance') }}</div>
        <a href="{{ route('invoices.index') }}" class="nav-item {{ request()->routeIs('invoices.*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            {{ __('Invoices') }}
        </a>
        <a href="{{ route('expenses.index') }}" class="nav-item {{ request()->routeIs('expenses.*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ __('Expenses') }}
        </a>

        @auth @if(auth()->user()->hasRole('Admin'))
            <div class="nav-label">{{ __('System') }}</div>
            <a href="{{ route('activity-logs.index') }}" class="nav-item {{ request()->routeIs('activity-logs.*') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ __('Activity Log') }}
            </a>
        @endif @endauth
    </nav>

    <div style="padding: 1.5rem; border-top: 1px solid var(--border);">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-secondary w-full" style="justify-content: flex-start;">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" width="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                {{ __('Sign Out') }}
            </button>
        </form>
    </div>
</aside>

<div class="main-content">
    <div class="topbar">
        <h2>{{ $title ?? __('Dashboard') }}</h2>
        <div class="flex">
            <!-- Language Switcher -->
            <div class="flex" style="background: rgba(255,255,255,0.05); padding: 4px; border-radius: 8px;">
                <a href="{{ route('lang.switch', 'en') }}" 
                   style="padding: 4px 10px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; text-decoration: none; 
                          {{ App::getLocale() == 'en' ? 'background: var(--primary); color: #fff;' : 'color: var(--text-muted);' }}">
                    EN
                </a>
                <a href="{{ route('lang.switch', 'ar') }}" 
                   style="padding: 4px 10px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; text-decoration: none;
                          {{ App::getLocale() == 'ar' ? 'background: var(--primary); color: #fff;' : 'color: var(--text-muted);' }}">
                    AR
                </a>
            </div>
            
            <div class="topbar-actions">{{ $actions ?? '' }}</div>
        </div>
    </div>

    <div class="page-body">
        @if(session('success'))
            <div style="background: rgba(34, 197, 94, 0.1); border: 1px solid rgba(34, 197, 94, 0.2); padding: 1rem; border-radius: 10px; margin-bottom: 2rem; color: #4ade80; font-size: 0.9rem;">
                ✓ {{ session('success') }}
            </div>
        @endif

        {{ $slot }}
    </div>
</div>

</body>
</html>
