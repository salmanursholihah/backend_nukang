<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Mitra') · Nukang</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/tukang_style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/tukang_dashboard.css') }}">
    @stack('styles')
</head>

<body class="dashboard-body">
    @php
    $partner = auth()->user();
    $isOnline = optional($partner->tukangLocation ?? null)->is_online ?? false;
    @endphp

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
                    </a>
                </div>
            </nav>

            <div class="dash-sidebar-footer">
                <form action="{{ route('tukang.location.toggle') }}" method="POST" id="status-toggle-form">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="is_online" value="0">
                    <div class="dash-status-toggle">
                        <span class="label">
                            <span class="dot {{ $isOnline ? 'online' : 'offline' }}"></span>
                            {{ $isOnline ? 'Online' : 'Offline' }}
                        </span>
                        <label class="switch">
                            <input type="checkbox" name="is_online" value="1" data-status-toggle
                                {{ $isOnline ? 'checked' : '' }}>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                </form>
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
                        <span class="sub">@yield('page-subtitle', 'Selamat bekerja, ' . $partner->name . '!')</span>
                    </div>
                </div>
                <div class="dash-topbar-right">
                    <a href="{{ route('notifications.index') }}" class="icon-btn" aria-label="Notifikasi">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <span class="dot-alert"></span>
                    </a>
                    <div class="topbar-user" data-user-menu style="position: relative;">
                        @if($partner->avatar ?? false)
                        <img src="{{ asset($partner->avatar) }}" alt="{{ $partner->name }}">
                        @else
                        <span class="avatar-fallback">{{ strtoupper(substr($partner->name, 0, 1)) }}</span>
                        @endif
                        <div>
                            <div class="name">{{ $partner->name }}</div>
                            <div class="role">Mitra / Tukang</div>
                        </div>
                    </div>
                </div>
            </header>

            <main class="dash-content">
                @if(session('success'))
                <div class="dash-alert success">
                    <span>{{ session('success') }}</span>
                    <button aria-label="Tutup">✕</button>
                </div>
                @endif
                @if(session('error'))
                <div class="dash-alert error">
                    <span>{{ session('error') }}</span>
                    <button aria-label="Tutup">✕</button>
                </div>
                @endif
                @if($errors->any())
                <div class="dash-alert error">
                    <span>{{ $errors->first() }}</span>
                    <button aria-label="Tutup">✕</button>
                </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="{{ asset('assets/js/tukang_dashboard.js') }}"></script>
    @stack('scripts')
</body>

</html>