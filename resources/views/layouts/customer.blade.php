<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') · Nukang</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/customer_style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/customer_dashboard.css') }}">
    @stack('styles')
</head>

<body class="dashboard-body">
    @php $customer = auth()->user(); @endphp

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
                    <a href="{{ route('public.categories.index') }}"
                        class="{{ request()->routeIs('customer.categories.*') || request()->routeIs('public.categories.*') ? 'active' : '' }}">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        Cari Layanan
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
                    </a>
                </div>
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
                        <span class="sub">@yield('page-subtitle', 'Selamat datang, ' . $customer->name . '!')</span>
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
                        @if($customer->avatar ?? false)
                        <img src="{{ asset($customer->avatar) }}" alt="{{ $customer->name }}">
                        @else
                        <span class="avatar-fallback">{{ strtoupper(substr($customer->name, 0, 1)) }}</span>
                        @endif
                        <div>
                            <div class="name">{{ $customer->name }}</div>
                            <div class="role">Customer</div>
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

    <script src="{{ asset('assets/js/customer_dashboard.js') }}"></script>
    @stack('scripts')
</body>

</html>