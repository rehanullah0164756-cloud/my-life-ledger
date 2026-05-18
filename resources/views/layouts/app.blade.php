<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $isRtl ?? false ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('app.app_name')) — {{ __('app.app_name') }}</title>

    <!-- Google Fonts: Latin + Urdu (Noto Nastaliq) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=DM+Sans:wght@300;400;500;600&family=Noto+Nastaliq+Urdu:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        forest: { 50:'#f0fdf4', 100:'#dcfce7', 500:'#22c55e', 700:'#15803d', 800:'#166534', 900:'#14532d', 950:'#0a2e1a' },
                        sand:   { 50:'#fdfaf3', 100:'#fef3c7', 200:'#fde68a', 300:'#fcd34d' },
                        ink:    { 400:'#9c9488', 500:'#6b6356', 700:'#3d3830', 900:'#1c1a16' },
                    },
                    fontFamily: {
                        display: ['"Cormorant Garamond"', 'serif'],
                        body:    ['"DM Sans"', 'sans-serif'],
                        urdu:    ['"Noto Nastaliq Urdu"', 'serif'],
                    },
                }
            }
        }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        @if(($isRtl ?? false))
        * { font-family: 'Noto Nastaliq Urdu', serif; direction: rtl; }
        body { direction: rtl; text-align: right; }
        .sidebar-rtl { right: 0; left: auto; }
        .main-rtl { margin-right: 16rem; margin-left: 0; }
        @else
        * { font-family: 'DM Sans', sans-serif; }
        h1, h2, h3, .font-display { font-family: 'Cormorant Garamond', serif; }
        @endif

        body { background: #fdfaf3; color: #1c1a16; }
        [x-cloak] { display: none !important; }

        .sidebar-link { display:flex; align-items:center; gap:0.75rem; padding:0.625rem 1rem; border-radius:0.75rem; font-size:0.875rem; font-weight:500; color:rgba(255,255,255,0.7); transition:all 0.2s; text-decoration:none; }
        .sidebar-link:hover { background:rgba(255,255,255,0.1); color:white; }
        .sidebar-link.active { background:#166534; color:white; }

        .btn-primary { background:#166534; color:white; padding:0.625rem 1.25rem; border-radius:0.75rem; font-weight:500; font-size:0.875rem; transition:background 0.2s; display:inline-block; border:none; cursor:pointer; text-decoration:none; }
        .btn-primary:hover { background:#14532d; }
        .btn-secondary { background:white; color:#3d3830; border:1px solid #fde68a; padding:0.625rem 1.25rem; border-radius:0.75rem; font-weight:500; font-size:0.875rem; transition:all 0.2s; display:inline-block; cursor:pointer; text-decoration:none; }

        .input { width:100%; background:white; border:1px solid #fde68a; border-radius:0.75rem; padding:0.625rem 1rem; font-size:0.875rem; outline:none; transition:all 0.2s; }
        .input:focus { border-color:#15803d; box-shadow:0 0 0 3px rgba(21,128,61,0.1); }
        .label { display:block; font-size:0.75rem; font-weight:600; color:#6b6356; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:0.375rem; }
        .card { background:white; border-radius:1rem; border:1px solid #fef3c7; box-shadow:0 1px 3px rgba(0,0,0,0.04); }
        .badge { display:inline-flex; align-items:center; gap:0.25rem; padding:0.125rem 0.625rem; border-radius:9999px; font-size:0.75rem; font-weight:500; }
        .entry-card { background:white; border-radius:1rem; border:1px solid #fef3c7; padding:1.25rem; transition:all 0.3s; cursor:pointer; display:block; text-decoration:none; }
        .entry-card:hover { box-shadow:0 8px 24px rgba(0,0,0,0.08); border-color:#fcd34d; }

        @keyframes fadeUp { from { opacity:0; transform:translateY(12px); } to { opacity:1; transform:translateY(0); } }
        .animate-fade-up { animation: fadeUp 0.4s ease forwards; }

        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: #fef3c7; }
        ::-webkit-scrollbar-thumb { background: #fcd34d; border-radius: 3px; }

        /* RTL sidebar fix */
        @media (min-width: 1024px) {
            .sidebar-fixed {
                {{ ($isRtl ?? false) ? 'right: 0; left: auto;' : 'left: 0; right: auto;' }}
            }
            .main-content {
                {{ ($isRtl ?? false) ? 'margin-right: 16rem; margin-left: 0;' : 'margin-left: 16rem; margin-right: 0;' }}
            }
        }
    </style>

    @stack('head')
</head>
<body class="min-h-screen">

@auth
<div class="flex min-h-screen" x-data="{ sidebarOpen: false }">

    <!-- ─── SIDEBAR ──────────────────────────── -->
    <aside class="w-64 flex-shrink-0 flex flex-col fixed inset-y-0 z-30 sidebar-fixed transition-transform duration-300 lg:translate-x-0"
           style="background:#1c1a16;"
           :class="sidebarOpen ? 'translate-x-0' : '{{ ($isRtl ?? false) ? 'translate-x-full lg:translate-x-0' : '-translate-x-full lg:translate-x-0' }}'">

        <!-- Logo -->
        <div class="p-6" style="border-bottom:1px solid rgba(255,255,255,0.08);">
            <a href="{{ route('dashboard') }}" style="text-decoration:none;">
                <div style="font-size:1.4rem; font-weight:600; color:white;">
                    📖 {{ __('app.app_name') }}
                </div>
                <div style="font-size:0.7rem; color:rgba(255,255,255,0.4); margin-top:2px;">
                    {{ __('app.tagline') }}
                </div>
            </a>
        </div>

        <!-- Quick Add -->
        <div style="padding:1rem;">
            <a href="{{ route('entries.create') }}" class="btn-primary"
               style="display:flex; align-items:center; justify-content:center; gap:0.5rem; width:100%; text-align:center;">
                ＋ {{ __('app.nav.new_entry') }}
            </a>
        </div>

        <!-- Nav Links -->
        <nav style="flex:1; padding:0 0.75rem; overflow-y:auto;">
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                🏠 <span>{{ __('app.nav.dashboard') }}</span>
            </a>
            <a href="{{ route('entries.index') }}" class="sidebar-link {{ request()->routeIs('entries.*') ? 'active' : '' }}">
                📓 <span>{{ __('app.nav.entries') }}</span>
            </a>
            <a href="{{ route('on-this-day') }}" class="sidebar-link {{ request()->routeIs('on-this-day') ? 'active' : '' }}">
                🕰️ <span>{{ __('app.nav.on_this_day') }}</span>
            </a>
            <a href="{{ route('loans.index') }}" class="sidebar-link {{ request()->routeIs('loans.*') ? 'active' : '' }}">
                💰 <span>{{ __('app.nav.finances') }}</span>
            </a>
            <a href="{{ route('contacts.index') }}" class="sidebar-link {{ request()->routeIs('contacts.*') ? 'active' : '' }}">
                👥 <span>{{ __('app.nav.contacts') }}</span>
            </a>
            <a href="{{ route('entries.index', ['starred' => 1]) }}" class="sidebar-link">
                ⭐ <span>{{ __('app.nav.starred') }}</span>
            </a>

            <div style="padding:1rem 0.25rem 0.5rem; font-size:0.65rem; font-weight:700; color:rgba(255,255,255,0.3); text-transform:uppercase; letter-spacing:0.1em;">
                {{ __('app.nav.by_type') }}
            </div>
            @foreach(config('app.ledger.entry_types') as $key => $meta)
            <a href="{{ route('entries.index', ['type' => $key]) }}"
               class="sidebar-link" style="font-size:0.8rem; padding:0.4rem 1rem;">
                <span>{{ $meta['icon'] }}</span>
                <span>{{ __('app.entry_types.'.$key) }}</span>
            </a>
            @endforeach
        </nav>

        <!-- Language Switcher -->
        <div style="padding:0.75rem 1rem; border-top:1px solid rgba(255,255,255,0.08);">
            <div style="display:flex; gap:0.5rem; justify-content:center;">
                <form action="{{ route('language.switch') }}" method="POST">
                    @csrf
                    <input type="hidden" name="locale" value="en">
                    <button type="submit"
                            style="padding:0.3rem 0.75rem; border-radius:0.5rem; font-size:0.75rem; border:none; cursor:pointer;
                                   {{ app()->getLocale() === 'en' ? 'background:#166534; color:white;' : 'background:rgba(255,255,255,0.1); color:rgba(255,255,255,0.6);' }}">
                        EN
                    </button>
                </form>
                <form action="{{ route('language.switch') }}" method="POST">
                    @csrf
                    <input type="hidden" name="locale" value="ur">
                    <button type="submit"
                            style="padding:0.3rem 0.75rem; border-radius:0.5rem; font-size:0.8rem; border:none; cursor:pointer; font-family:'Noto Nastaliq Urdu',serif;
                                   {{ app()->getLocale() === 'ur' ? 'background:#166534; color:white;' : 'background:rgba(255,255,255,0.1); color:rgba(255,255,255,0.6);' }}">
                        اردو
                    </button>
                </form>
            </div>
        </div>

        <!-- User footer -->
        <div style="padding:1rem; border-top:1px solid rgba(255,255,255,0.08);">
            <div style="display:flex; align-items:center; gap:0.75rem;">
                <img src="{{ auth()->user()->avatar_url }}" style="width:2rem; height:2rem; border-radius:50%;" alt="">
                <div style="flex:1; min-width:0;">
                    <div style="font-size:0.875rem; font-weight:500; color:white; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                        {{ auth()->user()->name }}
                    </div>
                    <a href="{{ route('profile.edit') }}" style="font-size:0.7rem; color:rgba(255,255,255,0.4); text-decoration:none;">
                        {{ __('app.nav.profile') }}
                    </a>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button style="font-size:0.75rem; color:rgba(255,255,255,0.4); background:none; border:none; cursor:pointer;">
                        {{ __('app.nav.sign_out') }}
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Mobile overlay -->
    <div x-show="sidebarOpen" @click="sidebarOpen=false" x-cloak
         style="position:fixed; inset:0; z-index:20; background:rgba(0,0,0,0.5);"
         class="lg:hidden"></div>

    <!-- ─── MAIN CONTENT ─────────────────────── -->
    <main class="main-content" style="flex:1; min-height:100vh; {{ ($isRtl ?? false) ? 'margin-right:0;' : 'margin-left:0;' }}">

        <!-- Top bar -->
        <header style="position:sticky; top:0; z-index:10; background:rgba(253,250,243,0.92); backdrop-filter:blur(8px); border-bottom:1px solid #fde68a; padding:0.75rem 1.5rem; display:flex; align-items:center; justify-content:space-between; gap:1rem;">
            <div style="display:flex; align-items:center; gap:1rem;">
                <button @click="sidebarOpen=!sidebarOpen"
                        style="background:none; border:none; cursor:pointer; font-size:1.25rem; color:#3d3830;"
                        class="lg:hidden">☰</button>
                <h1 style="font-size:1.2rem; font-weight:600; color:#1c1a16; margin:0;">
                    @yield('page-title', __('app.nav.dashboard'))
                </h1>
            </div>

            <!-- Global Search -->
            <form action="{{ route('entries.index') }}" method="GET" style="flex:1; max-width:28rem; margin:0 1.5rem;">
                <div style="position:relative;">
                    <span style="position:absolute; {{ ($isRtl ?? false) ? 'right:0.75rem;' : 'left:0.75rem;' }} top:50%; transform:translateY(-50%); font-size:0.875rem;">🔍</span>
                    <input type="search" name="q" value="{{ request('q') }}"
                           placeholder="{{ __('app.entries.title') }}…"
                           style="width:100%; padding:0.5rem 1rem 0.5rem {{ ($isRtl ?? false) ? '1rem' : '2.25rem' }}; background:white; border:1px solid #fde68a; border-radius:0.75rem; font-size:0.875rem; outline:none;">
                </div>
            </form>

            <div style="font-size:0.8rem; color:#9c9488; white-space:nowrap;">
                {{ now()->translatedFormat('D, d M Y') }}
            </div>
        </header>

        <!-- Flash Messages -->
        @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show=false, 4000)"
             style="margin:1rem 1.5rem 0; padding:0.75rem 1rem; background:#f0fdf4; border:1px solid #bbf7d0; color:#166534; border-radius:0.75rem; font-size:0.875rem; display:flex; align-items:center; justify-content:space-between;">
            <span>✅ {{ session('success') }}</span>
            <button @click="show=false" style="background:none; border:none; cursor:pointer; color:#166534;">✕</button>
        </div>
        @endif

        @if(session('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show=false, 5000)"
             style="margin:1rem 1.5rem 0; padding:0.75rem 1rem; background:#fef2f2; border:1px solid #fecaca; color:#dc2626; border-radius:0.75rem; font-size:0.875rem; display:flex; align-items:center; justify-content:space-between;">
            <span>❌ {{ session('error') }}</span>
            <button @click="show=false" style="background:none; border:none; cursor:pointer;">✕</button>
        </div>
        @endif

        <!-- Page Content -->
        <div style="padding:1.5rem;">
            @yield('content')
        </div>
    </main>
</div>

@else
    @yield('content')
@endauth

@stack('scripts')
</body>
</html>
