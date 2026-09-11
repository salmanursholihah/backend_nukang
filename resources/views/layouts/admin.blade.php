<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') · Nukang</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/admin_style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin_dashboard.css') }}">

    {{-- Komponen tambahan (card/table/form/badge/button) dipakai halaman-halaman CMS
         (Landing Page, dsb). Diberi prefix "cms-" biar nggak bentrok sama class
         dash-* punya admin_style.css / admin_dashboard.css. --}}
    <style>
    .cms-card {
        background: #fff;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, .08);
    }

    .cms-card+.cms-card {
        margin-top: 20px;
    }

    .cms-card h3 {
        margin-top: 0;
    }

    .cms-top-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
    }

    .cms-top-row h3 {
        margin: 0;
    }

    .cms-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    .cms-table th,
    .cms-table td {
        text-align: left;
        padding: 10px 8px;
        border-bottom: 1px solid #e5e7eb;
        vertical-align: middle;
    }

    .cms-badge {
        font-size: 11px;
        padding: 2px 8px;
        border-radius: 999px;
        background: #e5e7eb;
    }

    .cms-badge-on {
        background: #d1fae5;
        color: #047857;
    }

    .cms-badge-off {
        background: #fee2e2;
        color: #b91c1c;
    }

    .cms-form-group {
        margin-bottom: 16px;
    }

    .cms-form-group label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .cms-form-group input[type=text],
    .cms-form-group input[type=number],
    .cms-form-group input[type=file],
    .cms-form-group textarea,
    .cms-form-group select {
        width: 100%;
        padding: 9px 10px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 14px;
        font-family: inherit;
    }

    .cms-form-group textarea {
        min-height: 90px;
        font-family: monospace;
        font-size: 12px;
    }

    .btn {
        display: inline-block;
        padding: 8px 14px;
        border-radius: 8px;
        font-size: 13px;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .btn-primary {
        background: #D28219;
        color: #fff;
    }

    .btn-outline {
        background: #fff;
        border: 1px solid #d1d5db;
        color: #374151;
    }

    .btn-danger {
        background: #dc2626;
        color: #fff;
    }
    </style>
    @stack('styles')
</head>

<body class="dashboard-body">
    @php $admin = auth()->user(); @endphp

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
                    <a href="{{ route('admin.dashboard') }}"
                        class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        Dashboard
                    </a>
                </div>

                <div class="dash-nav-group">
                    <div class="dash-nav-label">Manajemen</div>
                    <a href="{{ route('admin.users.index') }}"
                        class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4zm6 0a4 4 0 10-4-4" />
                        </svg>
                        Pengguna
                    </a>
                    <a href="{{ route('admin.categories.index') }}"
                        class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        Kategori
                    </a>
                    <a href="{{ route('admin.services.index') }}"
                        class="{{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Layanan
                    </a>
                </div>

                <div class="dash-nav-group">
                    <div class="dash-nav-label">Transaksi</div>
                    <a href="{{ route('admin.orders.index') }}"
                        class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2" />
                        </svg>
                        Pesanan
                    </a>
                    <a href="{{ route('admin.surveys.index') }}"
                        class="{{ request()->routeIs('admin.surveys.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7" />
                        </svg>
                        Survey
                    </a>
                    <a href="{{ route('admin.reviews.index') }}"
                        class="{{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674" />
                        </svg>
                        Review
                    </a>
                </div>

                <div class="dash-nav-group">
                    <div class="dash-nav-label">Keuangan</div>
                    <a href="{{ route('admin.earnings.index') }}"
                        class="{{ request()->routeIs('admin.earnings.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V6m0 2v8m0 0v2m0-2c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Earnings Mitra
                    </a>
                    <a href="{{ route('admin.withdrawals.index') }}"
                        class="{{ request()->routeIs('admin.withdrawals.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 9V7a4 4 0 00-8 0v2M5 9h14l1 11H4L5 9z" />
                        </svg>
                        Penarikan Saldo
                        @isset($pendingWithdrawalsBadge)
                        @if($pendingWithdrawalsBadge > 0)<span
                            class="badge-count">{{ $pendingWithdrawalsBadge }}</span>@endif
                        @endisset
                    </a>
                </div>

                {{-- === CMS Landing Page (dulu punya layout sendiri, sekarang gabung sini) === --}}
                <div class="dash-nav-group">
                    <div class="dash-nav-label">Landing Page</div>
                    <a href="{{ route('admin.landing.dashboard') }}"
                        class="{{ request()->routeIs('admin.landing.dashboard') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h7" />
                        </svg>
                        Ringkasan
                    </a>
                    <a href="{{ route('admin.settings.edit') }}"
                        class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        </svg>
                        Pengaturan Umum
                    </a>
                    <a href="{{ route('admin.landing.categories.index') }}"
                        class="{{ request()->routeIs('admin.landing.categories.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        Kategori Layanan (Landing)
                    </a>
                    <a href="{{ route('admin.landing.services.index') }}"
                        class="{{ request()->routeIs('admin.landing.services.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Rekomendasi Jasa (Landing)
                    </a>
                    <a href="{{ route('admin.promos.index') }}"
                        class="{{ request()->routeIs('admin.promos.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        Promo Slider
                    </a>
                    <a href="{{ route('admin.features.index') }}"
                        class="{{ request()->routeIs('admin.features.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Kenapa Memilih Nukang
                    </a>
                    <a href="{{ route('admin.stats.index') }}"
                        class="{{ request()->routeIs('admin.stats.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        Statistik
                    </a>
                    <a href="{{ route('admin.steps.index') }}"
                        class="{{ request()->routeIs('admin.steps.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                        Cara Kerja
                    </a>
                    <a href="{{ route('landing.index') }}" target="_blank">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                        Lihat Halaman Publik
                    </a>
                </div>
                {{-- === END CMS Landing Page === --}}
            </nav>

            <div class="dash-sidebar-footer">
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
                        <span class="sub">@yield('page-subtitle', 'Panel administrasi Nukang')</span>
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
                    <div class="topbar-user" data-user-menu>
                        @if($admin->avatar ?? false)
                        <img src="{{ asset($admin->avatar) }}" alt="{{ $admin->name }}">
                        @else
                        <span class="avatar-fallback">{{ strtoupper(substr($admin->name, 0, 1)) }}</span>
                        @endif
                        <div>
                            <div class="name">{{ $admin->name }}</div>
                            <div class="role">{{ ucfirst($admin->role) }}</div>
                        </div>
                    </div>
                </div>
            </header>

            <main class="dash-content">
                @if(session('success'))
                <div class="dash-alert success"><span>{{ session('success') }}</span><button
                        aria-label="Tutup">✕</button></div>
                @endif
                @if(session('error'))
                <div class="dash-alert error"><span>{{ session('error') }}</span><button aria-label="Tutup">✕</button>
                </div>
                @endif
                @if($errors->any())
                <div class="dash-alert error"><span>{{ $errors->first() }}</span><button aria-label="Tutup">✕</button>
                </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="{{ asset('assets/js/admin_dashboard.js') }}"></script>
    @stack('scripts')
</body>

</html>