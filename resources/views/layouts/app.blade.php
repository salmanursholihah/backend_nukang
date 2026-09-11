<!-- <!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1" />
    <title>@yield('title', 'Akun Saya') - Nukang</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/topbar.css') }}">
    @stack('styles')
</head>

<body>

    {{-- ===== TOPBAR ===== --}}
    <header class="app-topbar">
        <div class="container app-topbar-inner">
            <a href="{{ route('home') }}" class="logo">Nu<span>kang</span></a>

            <nav class="app-nav-links">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('public.services.index') }}">Layanan</a>
                <a href="{{ route('public.tukangs.index') }}">Cari Tukang</a>
                @auth
                @if (auth()->user()->role === 'customer')
                <a href="{{ route('customer.orders.index') }}">Pesanan Saya</a>
                @elseif (auth()->user()->role === 'tukang')
                <a href="{{ route('tukang.dashboard') }}">Dashboard Mitra</a>
                @elseif (in_array(auth()->user()->role, ['admin', 'superadmin']))
                <a href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                @endif
                @endauth
            </nav>

            <div class="app-topbar-actions">
                @auth
                <a href="{{ route('notifications.index') }}" class="icon-btn" title="Notifikasi">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9" />
                        <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0" />
                    </svg>
                    @isset($unreadNotifications)
                    @if ($unreadNotifications > 0)
                    <span class="icon-badge">{{ $unreadNotifications > 9 ? '9+' : $unreadNotifications }}</span>
                    @endif
                    @endisset
                </a>
                <a href="{{ route('chats.index') }}" class="icon-btn" title="Pesan">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                    </svg>
                </a>

                <div class="user-menu" id="userMenu">
                    <button type="button" class="user-menu-trigger" id="userMenuTrigger">
                        <span class="user-avatar">
                            @if (auth()->user()->avatar)
                            <img src="{{ asset(auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}">
                            @else
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            @endif
                        </span>
                        <span class="user-name-txt">{{ auth()->user()->name }}</span>
                        <svg class="chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </button>

                    <div class="user-menu-dropdown">
                        <div class="dropdown-head">
                            <strong>{{ auth()->user()->name }}</strong>
                            <span>{{ auth()->user()->email }}</span>
                        </div>
                        <a href="{{ route('me') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>
                            Profil Saya
                        </a>
                        <a href="{{ route('chats.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                            </svg>
                            Pesan
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="danger">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                    <polyline points="16 17 21 12 16 7" />
                                    <line x1="21" y1="12" x2="9" y2="12" />
                                </svg>
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
                @else
                <a href="{{ route('login') }}" class="btn btn-outline btn-small">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-small">Daftar</a>
                @endauth

                <button class="app-hamburger" id="appHamburger" aria-label="Menu">
                    <span class="bar"></span><span class="bar"></span><span class="bar"></span>
                </button>
            </div>
        </div>
    </header>

    {{-- ===== FLASH MESSAGES ===== --}}
    <div class="container" style="padding-top: 20px;">
        @if (session('success'))
        <div class="alert alert-success" id="flashAlert">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 6 9 17l-5-5" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
        @endif
        @if (session('error'))
        <div class="alert alert-error" id="flashAlert">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" y1="8" x2="12" y2="12" />
                <line x1="12" y1="16" x2="12.01" y2="16" />
            </svg>
            <span>{{ session('error') }}</span>
        </div>
        @endif
    </div>

    {{-- ===== MAIN CONTENT ===== --}}
    <main class="app-main">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <script src="{{ asset('assets/js/auth.js') }}"></script>
    @stack('scripts')
</body>

</html> -->



<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <title>@yield('title', 'Akun Saya') - Nukang</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/topbar.css') }}">
    {{-- Dipakai halaman chat (chats.index / chats.messages.index): chat-list, bubble, composer, dst --}}
    <link rel="stylesheet" href="{{ asset('css/chat.css') }}">

    @auth
    {{--
        Sidebar + shell dashboard: CSS-nya HARUS sama persis dengan yang dipakai
        layouts.customer / layouts.tukang, supaya halaman shared (chat, notifikasi,
        profil, dst) tampilannya identik dengan dashboard masing-masing role,
        walaupun cuma extend layout ini saja.
    --}}
    @if (auth()->user()->role === 'tukang')
    <link rel="stylesheet" href="{{ asset('assets/css/tukang_style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/tukang_dashboard.css') }}">
    @elseif (auth()->user()->role === 'customer')
    <link rel="stylesheet" href="{{ asset('assets/css/customer_style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/customer_dashboard.css') }}">
    @else
    {{-- admin / superadmin: belum ada dashboard css khusus, fallback ke customer --}}
    <link rel="stylesheet" href="{{ asset('assets/css/customer_style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/customer_dashboard.css') }}">
    @endif
    @endauth

    @stack('styles')
</head>

@auth
{{-- ============================================================= --}}
{{-- ================  LAYOUT DENGAN SIDEBAR (AUTH)  =============== --}}
{{-- ============================================================= --}}
@php
$user = auth()->user();
$isOnline = $user->role === 'tukang'
? (optional($user->tukangLocation ?? null)->is_online ?? false)
: null;
@endphp

<body class="dashboard-body">

    <div class="dash-overlay"></div>

    <div class="dash-shell">
        {{-- SIDEBAR --}}
        <aside class="dash-sidebar">
            <div class="dash-sidebar-brand">
                <div class="logo-mark">N</div>
                <div class="logo-text">nu<span>kang</span></div>
                <button class="dash-sidebar-close" data-sidebar-close aria-label="Tutup menu">✕</button>
            </div>

            <nav class="dash-nav">
                @if ($user->role === 'customer')
                {{-- ============ NAV CUSTOMER (samain persis dengan layouts.customer) ============ --}}
                <div class="dash-nav-group">
                    <a href="{{ route('public.services.index') }}"
                        class="{{ request()->routeIs('public.services.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        Cari Layanan
                    </a>
                    <a href="{{ route('public.tukangs.index') }}"
                        class="{{ request()->routeIs('public.tukangs.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4z" />
                        </svg>
                        Cari Tukang
                    </a>
                </div>

                <div class="dash-nav-group">
                    <div class="dash-nav-label">Aktivitas Saya</div>
                    <a href="{{ route('customer.orders.index') }}"
                        class="{{ request()->routeIs('customer.orders.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2" />
                        </svg>
                        Pesanan Saya
                    </a>
                    <a href="{{ route('customer.surveys.index') }}"
                        class="{{ request()->routeIs('customer.surveys.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618" />
                        </svg>
                        Permintaan Survey
                    </a>
                    <a href="{{ route('customer.reviews.index') }}"
                        class="{{ request()->routeIs('customer.reviews.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674" />
                        </svg>
                        Review Saya
                    </a>
                </div>

                <div class="dash-nav-group">
                    <div class="dash-nav-label">Akun</div>
                    <a href="{{ route('me') }}" class="{{ request()->routeIs('me') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Profil Saya
                    </a>
                    <a href="{{ route('chats.index') }}" class="{{ request()->routeIs('chat.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.86 9.86 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                        Pesan
                        @isset($globalChatUnread)
                        @if ($globalChatUnread > 0)
                        <span class="icon-badge">{{ $globalChatUnread > 9 ? '9+' : $globalChatUnread }}</span>
                        @endif
                        @endisset
                    </a>
                </div>
                @elseif ($user->role === 'tukang')
                {{-- ============ NAV TUKANG (samain persis dengan layouts.tukang) ============ --}}
                <div class="dash-nav-group">
                    <a href="{{ route('tukang.dashboard') }}"
                        class="{{ request()->routeIs('tukang.dashboard') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        Dashboard
                    </a>
                </div>

                <div class="dash-nav-group">
                    <div class="dash-nav-label">Pekerjaan</div>
                    <a href="{{ route('tukang.orders.index') }}"
                        class="{{ request()->routeIs('tukang.orders.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                        Pesanan
                    </a>
                    <a href="{{ route('tukang.surveys.index') }}"
                        class="{{ request()->routeIs('tukang.surveys.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                        </svg>
                        Permintaan Survey
                    </a>
                </div>

                <div class="dash-nav-group">
                    <div class="dash-nav-label">Keuangan</div>
                    <a href="{{ route('tukang.earnings.index') }}"
                        class="{{ request()->routeIs('tukang.earnings.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V6m0 2v8m0 0v2m0-2c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Penghasilan
                    </a>
                    <a href="{{ route('tukang.withdrawals.index') }}"
                        class="{{ request()->routeIs('tukang.withdrawals.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 9V7a4 4 0 00-8 0v2M5 9h14l1 11H4L5 9z" />
                        </svg>
                        Penarikan Saldo
                    </a>
                </div>

                <div class="dash-nav-group">
                    <div class="dash-nav-label">Akun</div>
                    <a href="{{ route('tukang.profile.show') }}"
                        class="{{ request()->routeIs('tukang.profile.show') || request()->routeIs('tukang.profile.edit') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Profil Saya
                    </a>
                    <a href="{{ route('tukang.services.index') }}"
                        class="{{ request()->routeIs('tukang.services.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Layanan Saya
                    </a>
                    <a href="{{ route('chats.index') }}" class="{{ request()->routeIs('chat.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.86 9.86 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                        Pesan
                        @isset($globalChatUnread)
                        @if ($globalChatUnread > 0)
                        <span class="icon-badge">{{ $globalChatUnread > 9 ? '9+' : $globalChatUnread }}</span>
                        @endif
                        @endisset
                    </a>
                </div>
                @elseif (in_array($user->role, ['admin', 'superadmin']))
                {{-- ============ NAV ADMIN / SUPERADMIN ============ --}}
                <div class="dash-nav-group">
                    <a href="{{ route('admin.dashboard') }}"
                        class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 3v2m6-2v2M4 8h16M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8" />
                        </svg>
                        Dashboard Admin
                    </a>
                </div>

                <div class="dash-nav-group">
                    <div class="dash-nav-label">Akun</div>
                    <a href="{{ route('me') }}" class="{{ request()->routeIs('me') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Profil Saya
                    </a>
                    <a href="{{ route('chats.index') }}" class="{{ request()->routeIs('chat.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.86 9.86 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                        Pesan
                    </a>
                </div>
                @endif
            </nav>

            <div class="dash-sidebar-footer">
                @if ($user->role === 'tukang')
                {{-- Toggle online/offline, sama persis dengan layouts.tukang --}}
                <form action="{{ route('tukang.location.toggle') }}" method="POST" id="status-toggle-form">
                    @csrf
                    @method('PUT')
                    <div class="dash-status-toggle">
                        <span class="label">
                            <span class="dot {{ $isOnline ? 'online' : 'offline' }}"></span>
                            {{ $isOnline ? 'Online' : 'Offline' }}
                        </span>
                        <label class="switch">
                            <input type="checkbox" name="is_online" value="1" data-status-toggle
                                {{ $isOnline ? 'checked' : '' }}>
                            <span class="slider"></span>
                        </label>
                    </div>
                </form>
                @endif
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-block btn-sm"
                        style="border-color: rgba(255,255,255,0.25); color: #E7E8EA;">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        {{-- MAIN --}}
        <div class="dash-main">
            <header class="dash-topbar">
                <div class="dash-topbar-left">
                    <button class="dash-burger" data-sidebar-open aria-label="Buka menu">
                        <span><span class="bar"></span><span class="bar"></span><span class="bar"></span></span>
                    </button>
                    <div class="dash-topbar-title">
                        @yield('page-title', 'Dashboard')
                        <span class="sub">@yield('page-subtitle', ($user->role === 'tukang' ? 'Selamat bekerja, ' :
                            'Selamat datang, ') . $user->name . '!')</span>
                    </div>
                </div>
                <div class="dash-topbar-right">
                    <a href="{{ route('notifications.index') }}" class="icon-btn" aria-label="Notifikasi">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        @isset($unreadNotifications)
                        @if ($unreadNotifications > 0)
                        <span class="dot-alert"></span>
                        @endif
                        @endisset
                    </a>
                    <div class="topbar-user" data-user-menu style="position: relative;">
                        @if ($user->avatar)
                        <img src="{{ asset($user->avatar) }}" alt="{{ $user->name }}">
                        @else
                        <span class="avatar-fallback">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                        @endif
                        <div>
                            <div class="name">{{ $user->name }}</div>
                            <div class="role">
                                @if ($user->role === 'tukang')
                                Mitra / Tukang
                                @elseif ($user->role === 'customer')
                                Customer
                                @else
                                {{ ucfirst($user->role) }}
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <main class="dash-content">
                @if (session('success'))
                <div class="dash-alert success"><span>{{ session('success') }}</span><button
                        aria-label="Tutup">✕</button></div>
                @endif
                @if (session('error'))
                <div class="dash-alert error"><span>{{ session('error') }}</span><button aria-label="Tutup">✕</button>
                </div>
                @endif
                @if ($errors->any())
                <div class="dash-alert error"><span>{{ $errors->first() }}</span><button aria-label="Tutup">✕</button>
                </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    {{--
        JS shell (buka/tutup sidebar, dst) harus sama dengan yang dipakai
        dashboard masing-masing role, karena markup dash-sidebar/dash-overlay
        di atas identik dengan punya mereka.
    --}}
    @if ($user->role === 'tukang')
    <script src="{{ asset('assets/js/tukang_dashboard.js') }}"></script>
    @else
    <script src="{{ asset('assets/js/customer_dashboard.js') }}"></script>
    @endif
    @stack('scripts')
</body>

@else
{{-- ============================================================= --}}
{{-- ================  LAYOUT TOPBAR BIASA (GUEST)  ================ --}}
{{-- ============================================================= --}}

<body>

    <header class="app-topbar">
        <div class="container app-topbar-inner">
            <a href="{{ route('home') }}" class="logo">Nu<span>kang</span></a>

            <nav class="app-nav-links">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('public.services.index') }}">Layanan</a>
                <a href="{{ route('public.tukangs.index') }}">Cari Tukang</a>
            </nav>

            <div class="app-topbar-actions">
                <a href="{{ route('login') }}" class="btn btn-outline btn-small">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-small">Daftar</a>

                <button class="app-hamburger" id="appHamburger" aria-label="Menu">
                    <span class="bar"></span><span class="bar"></span><span class="bar"></span>
                </button>
            </div>
        </div>
    </header>

    {{-- ===== FLASH MESSAGES ===== --}}
    <div class="container" style="padding-top: 20px;">
        @if (session('success'))
        <div class="alert alert-success" id="flashAlert">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 6 9 17l-5-5" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
        @endif
        @if (session('error'))
        <div class="alert alert-error" id="flashAlert">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" y1="8" x2="12" y2="12" />
                <line x1="12" y1="16" x2="12.01" y2="16" />
            </svg>
            <span>{{ session('error') }}</span>
        </div>
        @endif
    </div>

    {{-- ===== MAIN CONTENT ===== --}}
    <main class="app-main">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <script src="{{ asset('assets/js/auth.js') }}"></script>
    @stack('scripts')
</body>
@endauth

</html>