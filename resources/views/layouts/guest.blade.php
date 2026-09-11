<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1" />
    <title>@yield('title', 'Nukang') - Nukang</title>
    <meta name="description"
        content="Temukan tukang terpercaya untuk renovasi rumah, listrik, plumbing, AC, pengecatan, dan puluhan layanan lainnya." />
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">
    @stack('styles')
</head>

<body class="auth-body">

    <div class="auth-shell">
        {{-- ===== LEFT BRAND PANEL ===== --}}
        <aside class="auth-brand">
            <a href="{{ route('home') }}" class="auth-logo">Nu<span>kang</span></a>

            <div class="auth-brand-content">
                <h2>@yield('brand-title', 'Solusi Tukang Terpercaya untuk Setiap Masalah Rumah')</h2>
                <p>@yield('brand-subtitle', 'Bergabung dengan ribuan pelanggan dan mitra tukang profesional yang sudah
                    mempercayai Nukang.')</p>

                <ul class="auth-brand-points">
                    <li>
                        <span class="point-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 6 9 17l-5-5" />
                            </svg>
                        </span>
                        Tukang profesional & terverifikasi
                    </li>
                    <li>
                        <span class="point-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 6 9 17l-5-5" />
                            </svg>
                        </span>
                        Transaksi aman dengan Virtual Account
                    </li>
                    <li>
                        <span class="point-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 6 9 17l-5-5" />
                            </svg>
                        </span>
                        Pantau progres pekerjaan real-time
                    </li>
                </ul>
            </div>

            <div class="auth-brand-illustration">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 500 260" width="100%" height="auto">
                    <circle cx="90" cy="60" r="34" fill="rgba(255,255,255,0.10)" />
                    <circle cx="430" cy="200" r="50" fill="rgba(255,255,255,0.08)" />
                    <rect x="150" y="90" width="200" height="130" rx="16" fill="rgba(255,255,255,0.09)" />
                    <path d="M150 130 L250 60 L350 130" stroke="rgba(255,255,255,0.35)" stroke-width="6" fill="none"
                        stroke-linecap="round" stroke-linejoin="round" />
                    <rect x="220" y="150" width="60" height="70" rx="4" fill="rgba(255,255,255,0.18)" />
                    <circle cx="250" cy="60" r="12" fill="rgba(255,255,255,0.5)" />
                </svg>
            </div>

            <div class="auth-brand-footer">&copy; {{ date('Y') }} Nukang. Semua hak dilindungi.</div>
        </aside>

        {{-- ===== RIGHT FORM PANEL ===== --}}
        <main class="auth-form-panel">
            <div class="auth-form-wrapper">
                <a href="{{ route('home') }}" class="auth-mobile-logo">Nu<span>kang</span></a>

                @if (session('success'))
                <div class="alert alert-success">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 6 9 17l-5-5" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
                @endif

                @if (session('error'))
                <div class="alert alert-error">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="8" x2="12" y2="12" />
                        <line x1="12" y1="16" x2="12.01" y2="16" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
                @endif

                @if ($errors->any() && !$errors->has('email') && !$errors->has('password'))
                <div class="alert alert-error">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="8" x2="12" y2="12" />
                        <line x1="12" y1="16" x2="12.01" y2="16" />
                    </svg>
                    <span>Periksa kembali data yang kamu masukkan.</span>
                </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <script src="{{ asset('assets/js/auth.js') }}"></script> @stack('scripts')
</body>

</html>