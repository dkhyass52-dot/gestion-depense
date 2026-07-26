<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'BudgetFlow') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: -apple-system, BlinkMacSystemFont, 'Inter', 'Segoe UI', sans-serif; background: #0f1012; }
        input, select, button, textarea { font-family: inherit; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #0f1012; }
        ::-webkit-scrollbar-thumb { background: #1f2937; border-radius: 3px; }
        .sb-search input { background: transparent; border: none; outline: none; font-size: 12px; color: #6b7280; width: 100%; }
        .sb-search input::placeholder { color: #374151; }
    </style>
</head>

<body>
<div style="min-height:100vh">

    <!-- SIDEBAR -->
    <aside style="background:#141618;border-right:1px solid rgba(255,255,255,.06);display:flex;flex-direction:column;position:fixed;top:0;left:0;height:100vh;width:220px;z-index:10">

        <!-- Logo -->
        <div style="padding:18px 14px 14px;border-bottom:1px solid rgba(255,255,255,.06)">
            <div style="display:flex;align-items:center;gap:10px">
                <div style="width:34px;height:34px;background:linear-gradient(135deg,#A3E635,#65a30d);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                    <svg style="width:17px;height:17px;stroke:#0f1012;stroke-width:2.5" viewBox="0 0 24 24" fill="none">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/>
                        <path d="M14.8 9a2 2 0 0 0 -1.8 -1h-2a2 2 0 1 0 0 4h2a2 2 0 1 0 0 4h-2a2 2 0 0 1 -1.8 -1"/>
                        <path d="M12 6v2m0 8v2"/>
                    </svg>
                </div>
                <div>
                    <div style="font-size:14px;font-weight:700;color:#f1f5f9;letter-spacing:-.3px">Dépenses</div>
                    <div style="font-size:11px;color:#4b5563;margin-top:1px">Gestion de dépenses</div>
                </div>
            </div>
        </div>


        <!-- Nav -->
        <nav style="flex:1;padding:12px 10px;display:flex;flex-direction:column;gap:1px;overflow-y:auto">

            <div style="font-size:10px;font-weight:600;color:#374151;text-transform:uppercase;letter-spacing:.08em;padding:10px 8px 4px">Principal</div>

            <a href="{{ route('dashboard') }}" style="display:flex;align-items:center;gap:9px;padding:8px 10px;border-radius:8px;font-size:13px;text-decoration:none;transition:all .15s;
                {{ request()->routeIs('dashboard') ? 'background:rgba(163,230,53,.1);color:#A3E635;font-weight:500' : 'color:#6b7280' }}">
                <svg style="width:15px;height:15px;stroke:currentColor;flex-shrink:0" viewBox="0 0 24 24" fill="none" stroke-width="2">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M4 4h6v6h-6z"/><path d="M14 4h6v6h-6z"/>
                    <path d="M4 14h6v6h-6z"/><path d="M14 14h6v6h-6z"/>
                </svg>
                Tableau de bord
            </a>

            <a href="{{ route('depenses.index') }}" style="display:flex;align-items:center;gap:9px;padding:8px 10px;border-radius:8px;font-size:13px;text-decoration:none;transition:all .15s;
                {{ request()->routeIs('depenses.index') ? 'background:rgba(163,230,53,.1);color:#A3E635;font-weight:500' : 'color:#6b7280' }}">
                <svg style="width:15px;height:15px;stroke:currentColor;flex-shrink:0" viewBox="0 0 24 24" fill="none" stroke-width="2">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2"/>
                    <path d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z"/>
                </svg>
                Dépenses
                <span style="margin-left:auto;background:rgba(163,230,53,.15);color:#A3E635;font-size:10px;font-weight:600;padding:1px 7px;border-radius:20px">
                    {{ Auth::user()->depenses()->count() }}
                </span>
            </a>

            <a href="{{ route('depenses.create') }}" style="display:flex;align-items:center;gap:9px;padding:8px 10px;border-radius:8px;font-size:13px;text-decoration:none;transition:all .15s;
                {{ request()->routeIs('depenses.create') ? 'background:rgba(163,230,53,.1);color:#A3E635;font-weight:500' : 'color:#6b7280' }}">
                <svg style="width:15px;height:15px;stroke:currentColor;flex-shrink:0" viewBox="0 0 24 24" fill="none" stroke-width="2">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M12 5l0 14"/><path d="M5 12l14 0"/>
                </svg>
                Ajouter
            </a>

            <div style="font-size:10px;font-weight:600;color:#374151;text-transform:uppercase;letter-spacing:.08em;padding:10px 8px 4px">Compte</div>

            <a href="{{ route('profile.edit') }}" style="display:flex;align-items:center;gap:9px;padding:8px 10px;border-radius:8px;font-size:13px;text-decoration:none;color:#6b7280">
                <svg style="width:15px;height:15px;stroke:currentColor;flex-shrink:0" viewBox="0 0 24 24" fill="none" stroke-width="2">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"/>
                    <path d="M16 12v1.5a2.5 2.5 0 0 0 5 0v-1.5a9 9 0 1 0 -5.5 8.28"/>
                </svg>
                Profil
            </a>

        </nav>

        <!-- User -->
        <div style="padding:10px;border-top:1px solid rgba(255,255,255,.06)">
            <div style="display:flex;align-items:center;gap:8px;padding:8px 10px;border-radius:8px">
                <div style="width:30px;height:30px;border-radius:50%;background:linear-gradient(135deg,#A3E635,#65a30d);display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:#0f1012;flex-shrink:0">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div style="flex:1;min-width:0">
                    <div style="font-size:12px;font-weight:500;color:#d1d5db;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ Auth::user()->name }}</div>
                    <div style="font-size:10px;color:#4b5563;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ Auth::user()->email }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" style="background:transparent;border:none;cursor:pointer;color:#374151;display:flex;align-items:center;padding:4px">
                        <svg style="width:14px;height:14px;stroke:currentColor" viewBox="0 0 24 24" fill="none" stroke-width="2">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2"/>
                            <path d="M9 12h12l-3 -3"/><path d="M18 15l3 -3"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>

    </aside>

    <!-- MAIN -->
    <div style="margin-left:220px;display:flex;flex-direction:column;min-height:100vh">

        <!-- Topbar -->
        <div style="padding:14px 22px;border-bottom:1px solid rgba(255,255,255,.06);display:flex;justify-content:space-between;align-items:center;background:#141618;position:sticky;top:0;z-index:9">
            <div>
                <h1 style="font-size:16px;font-weight:700;color:#f1f5f9;letter-spacing:-.3px;margin:0">
                    Bonjour, {{ Auth::user()->name }} 
                </h1>
                <p style="font-size:12px;color:#4b5563;margin:2px 0 0">Voici un aperçu de vos dépenses</p>
            </div>
            <div style="display:flex;align-items:center;gap:8px">
                <div style="font-size:12px;color:#6b7280;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.07);padding:5px 12px;border-radius:8px;display:flex;align-items:center;gap:5px">
                    <svg style="width:13px;height:13px;stroke:#6b7280" viewBox="0 0 24 24" fill="none" stroke-width="2">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z"/>
                        <path d="M16 3v4"/><path d="M8 3v4"/><path d="M4 11h16"/>
                    </svg>
                    {{ now()->translatedFormat('d F Y') }}
                </div>
                <a href="{{ route('depenses.create') }}" style="display:flex;align-items:center;gap:6px;background:#A3E635;color:#0f1012;text-decoration:none;padding:7px 14px;border-radius:8px;font-size:12px;font-weight:700">
                    <svg style="width:13px;height:13px;stroke:#0f1012;stroke-width:2.5" viewBox="0 0 24 24" fill="none">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M12 5l0 14"/><path d="M5 12l14 0"/>
                    </svg>
                    Nouvelle dépense
                </a>
            </div>
        </div>

        <!-- Content -->
        <main style="padding:20px 22px;flex:1;background:#0f1012">

            @if(session('succes'))
                <div style="display:flex;align-items:center;gap:8px;background:rgba(163,230,53,.08);border:1px solid rgba(163,230,53,.2);color:#A3E635;padding:10px 16px;border-radius:10px;margin-bottom:16px;font-size:13px">
                    <svg style="width:15px;height:15px;stroke:currentColor;flex-shrink:0" viewBox="0 0 24 24" fill="none" stroke-width="2">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M5 12l5 5l10 -10"/>
                    </svg>
                    {{ session('succes') }}
                </div>
            @endif

            @yield('content')

        </main>
    </div>

</div>
</body>
</html>