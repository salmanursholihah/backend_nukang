<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1" />
    <title>Nukang - Cari Tukang Profesional Jadi Lebih Mudah</title>
    <meta name="description"
        content="Temukan tukang terpercaya untuk renovasi rumah, listrik, plumbing, AC, pengecatan, dan puluhan layanan lainnya." />
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/landing/css/style.css') }}">
</head>

<body>

    {{-- NAVBAR --}}
    <nav class="navbar" id="navbar">
        <div class="container navbar-container">
            <a href="#" class="logo">Nu<span>kang</span></a>

            <div class="nav-menu" id="nav-menu">
                <ul class="nav-links">
                    <li><a href="#beranda">Beranda</a></li>
                    <li><a href="#layanan">Layanan</a></li>
                    <li><a href="#promo">Promo</a></li>
                    <li><a href="#tentang">Tentang</a></li>
                    <li><a href="#kontak">Kontak</a></li>
                </ul>
                <div class="nav-actions">
                    <a method="get" href="{{ route('login') }}" class="btn btn-outline btn-small">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-small">Daftar</a>
                </div>
            </div>

            <button class="hamburger" id="hamburger" aria-label="Menu">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </button>
        </div>
    </nav>

    {{-- HERO --}}
    <header id="beranda" class="hero">
        <div class="hero-bg-gradient"></div>
        <div class="container hero-container">
            <div class="hero-content reveal">
                <h1>{{ $settings['hero_title'] ?? 'Cari Tukang Profesional Jadi Lebih Mudah' }}</h1>
                <p>{{ $settings['hero_subtitle'] ?? '' }}</p>
                <div class="hero-cta">
                    <a href="{{ $settings['hero_cta_primary_link'] ?? '#layanan' }}"
                        class="btn btn-primary btn-large">{{ $settings['hero_cta_primary_text'] ?? 'Cari Jasa' }}</a>
                    <a href="{{ $settings['hero_cta_secondary_link'] ?? '#mitra' }}"
                        class="btn btn-outline btn-large btn-bg-white">{{ $settings['hero_cta_secondary_text'] ?? 'Daftar Jadi Mitra' }}</a>
                </div>
            </div>
            <div class="hero-illustration reveal" style="--delay: 0.2s;">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 500 500" width="100%" height="100%">
                    <path fill="#fef3c7"
                        d="M380.2,143.5c34.8,32.7,64.2,74.5,66.8,119.8c2.6,45.3-21.6,94.2-56.1,126.8c-34.5,32.6-79.3,49-123.4,56.8 c-44.1,7.8-87.5,7-124-10.3c-36.5-17.3-66-51-82.6-89.9c-16.6-38.9-20.2-83-10.2-123.1c10-40.1,33.5-76.2,64.6-104 C146.4,91.8,185,72.4,226.7,64c41.7-8.4,86.6-5.8,124.9,13.4C389.9,96.6,419.8,131.7,380.2,143.5z" />
                    <path fill="#D28219"
                        d="M250,150 c-40,0-75,30-85,70 l-15,100 c-5,25,10,40,30,40 h140 c20,0,35-15,30-40 l-15-100 C325,180,290,150,250,150z" />
                    <path fill="#111827" d="M180,360 v90 h30 v-90 H180z M290,360 v90 h30 v-90 H290z" />
                    <circle cx="250" cy="140" r="45" fill="#fcd34d" />
                    <path fill="#fbbf24"
                        d="M200,125 c0-40,100-40,100,0 h15 c5,0,5,10,0,10 h-130 c-5,0-5-10,0-10 H200z" />
                    <path fill="#D28219" d="M150,250 l-30,40 c-10,15-5,35,10,45 c15,10,35,5,45-10 l25-35" />
                    <path fill="#D28219" d="M350,250 l30,40 c10,15,5,35-10,45 c-15,10-35,5-45-10 l-25-35" />
                    <path fill="#9ca3af"
                        d="M120,310 l-20-20 c-5-5-5-15,0-20 l10-10 c5-5,15-5,20,0 l20,20 l-10,10 l-10-10 l-10,10 Z" />
                    <rect x="200" y="280" width="100" height="30" rx="5" fill="#4b5563" />
                    <rect x="220" y="270" width="20" height="15" rx="2" fill="#9ca3af" />
                    <rect x="260" y="270" width="20" height="15" rx="2" fill="#9ca3af" />
                </svg>
            </div>
        </div>
    </header>

    {{-- SEARCH --}}
    <section class="search-section">
        <div class="container reveal">
            <div class="search-card">
                <div class="search-input-wrapper">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="#6B7280" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.3-4.3"></path>
                    </svg>
                    <input type="text"
                        placeholder="{{ $settings['search_placeholder'] ?? 'Cari layanan atau tukang...' }}" />
                </div>
                <button class="btn btn-primary search-btn">Cari</button>
            </div>
        </div>
    </section>

    {{-- KATEGORI --}}
    <section id="layanan" class="categories-section">
        <div class="container">
            <div class="section-title reveal">
                <h2>Kategori Layanan</h2>
                <p>Berbagai macam layanan untuk segala masalah di rumah Anda</p>
            </div>
            <div class="categories-grid">
                @foreach ($categories as $category)
                <a href="{{ $category->link }}"
                    class="category-card {{ $category->is_all ? 'all-categories' : '' }} reveal"
                    style="--delay: {{ 0.1 + $loop->index * 0.05 }}s">
                    <div class="category-icon {{ $category->is_all ? 'bg-primary text-white' : '' }}">
                        {!! $category->icon_svg !!}
                    </div>
                    <h3>{{ $category->name }}</h3>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- REKOMENDASI --}}
    <section class="recommendations-section">
        <div class="container">
            <div class="section-title reveal">
                <h2>Rekomendasi Jasa</h2>
                <p>Layanan terpopuler dengan rating terbaik minggu ini</p>
            </div>
            <div class="services-list">
                @foreach ($services as $service)
                <div class="service-item reveal" style="--delay: {{ 0.1 + $loop->index * 0.1 }}s">
                    @if ($service->image_url)
                    <div class="service-image"
                        style="background-image:url('{{ $service->image_url }}');background-size:cover;background-position:center;">
                    </div>
                    @else
                    <div class="service-image {{ $service->image_gradient_class ?? 'img-gradient-1' }}"></div>
                    @endif
                    <div class="service-content">
                        <span class="service-category">{{ $service->category_name }}</span>
                        <h4>{{ $service->title }}</h4>
                        <div class="service-provider">
                            @if ($service->avatar_url)
                            <img src="{{ $service->avatar_url }}" class="provider-avatar" style="object-fit:cover;"
                                alt="{{ $service->provider_name }}">
                            @else
                            <div class="provider-avatar">
                                {{ $service->provider_avatar_initial ?? mb_substr($service->provider_name, 0, 1) }}
                            </div>
                            @endif
                            <span class="provider-name">{{ $service->provider_name }}</span>
                            <span class="service-rating"><svg fill="#fbbf24" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg> {{ number_format($service->rating, 1) }}</span>
                        </div>
                        <div class="service-footer">
                            <div class="service-price">{{ $service->price_label }} <span>{{ $service->price }}</span>
                            </div>
                            <a href="{{ $service->link }}" class="btn btn-outline btn-small">Lihat Detail</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CARA KERJA --}}
    <section class="how-it-works bg-gray">
        <div class="container">
            <div class="section-title reveal">
                <h2>Cara Kerja Nukang</h2>
                <p>{{ $steps->count() }} Langkah mudah mendapatkan solusi masalah rumah Anda</p>
            </div>
            <div class="steps-container reveal" style="--delay: 0.2s;">
                @foreach ($steps as $step)
                <div class="step-item">
                    <div class="step-icon">
                        <span class="step-number">{{ $step->step_number }}</span>
                        {!! $step->icon_svg !!}
                    </div>
                    <h4>{{ $step->title }}</h4>
                    <p>{{ $step->description }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- PROMO SLIDER --}}
    <section id="promo" class="promo-section">
        <div class="container reveal">
            <div class="slider" id="promoSlider">
                @foreach ($promos as $promo)
                <div class="slide slide-{{ $loop->iteration }} {{ $loop->first ? 'active' : '' }}" @if ($promo->
                    background_image_url)
                    style="background-image:url('{{ $promo->background_image_url }}');background-size:cover;background-position:center;"
                    @endif>
                    <div class="slide-content {{ $promo->text_theme === 'light' ? 'text-white' : '' }}">
                        <h2>{{ $promo->title }}</h2>
                        <p>{{ $promo->description }}</p>
                        <a href="{{ $promo->button_link }}"
                            class="btn {{ $promo->button_theme === 'primary' ? 'btn-primary' : 'btn-dark' }}">{{ $promo->button_text }}</a>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="slider-dots" id="sliderDots">
                @foreach ($promos as $promo)
                <span class="dot {{ $loop->first ? 'active' : '' }}" data-index="{{ $loop->index }}"></span>
                @endforeach
            </div>
        </div>
    </section>

    {{-- KENAPA MEMILIH NUKANG --}}
    <section id="tentang" class="features-section">
        <div class="container">
            <div class="section-title reveal">
                <h2>Kenapa Memilih Nukang</h2>
                <p>Kami memastikan setiap layanan dikerjakan oleh profesional</p>
            </div>
            <div class="features-grid">
                @foreach ($features as $feature)
                <div class="feature-card reveal" style="--delay: {{ 0.1 + $loop->index * 0.1 }}s">
                    <div class="feature-icon">
                        {!! $feature->icon_svg !!}
                    </div>
                    <h4>{{ $feature->title }}</h4>
                    <p>{{ $feature->description }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- STATISTIK --}}
    <section class="stats-section bg-dark">
        <div class="container">
            <div class="stats-grid" id="stats">
                @foreach ($stats as $stat)
                <div class="stat-item reveal" style="--delay: {{ 0.1 + $loop->index * 0.1 }}s">
                    <div class="stat-number" data-target="{{ $stat->target_value }}" @if($stat->is_decimal)
                        data-is-decimal="true" @endif>0</div>
                    <p>{{ $stat->label }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA MITRA --}}
    <section id="mitra" class="cta-mitra">
        <div class="container reveal">
            <div class="cta-mitra-content">
                <h2>{{ $settings['cta_mitra_title'] ?? 'Jadilah Mitra Nukang' }}</h2>
                <p>{{ $settings['cta_mitra_subtitle'] ?? '' }}</p>
                <button
                    class="btn btn-white btn-large">{{ $settings['cta_mitra_button_text'] ?? 'Daftar Sekarang' }}</button>
            </div>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer id="kontak" class="footer">
        <div class="container">
            <div class="footer-grid reveal">
                <div class="footer-col brand-col">
                    <a href="#" class="logo footer-logo">Nu<span>kang</span></a>
                    <p class="tagline">{{ $settings['footer_tagline'] ?? '' }}</p>
                    <div class="social-links">
                        @if (!empty($settings['social_instagram']))
                        <a href="{{ $settings['social_instagram'] }}" aria-label="Instagram"><svg
                                xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
                            </svg></a>
                        @endif
                        @if (!empty($settings['social_facebook']))
                        <a href="{{ $settings['social_facebook'] }}" aria-label="Facebook"><svg
                                xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
                            </svg></a>
                        @endif
                        @if (!empty($settings['social_twitter']))
                        <a href="{{ $settings['social_twitter'] }}" aria-label="Twitter"><svg
                                xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2">
                                <path
                                    d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z" />
                            </svg></a>
                        @endif
                        @if (!empty($settings['social_youtube']))
                        <a href="{{ $settings['social_youtube'] }}" aria-label="YouTube"><svg
                                xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2">
                                <path
                                    d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33 2.78 2.78 0 0 0 1.94 2c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.33 29 29 0 0 0-.46-5.33z" />
                                <polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02" />
                            </svg></a>
                        @endif
                    </div>
                </div>
                <div class="footer-col">
                    <h4>Perusahaan</h4>
                    <ul>
                        <li><a href="#">Tentang Kami</a></li>
                        <li><a href="#">Karir</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Press</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Layanan</h4>
                    <ul>
                        @foreach ($categories->take(4) as $category)
                        <li><a href="{{ $category->link }}">{{ $category->name }}</a></li>
                        @endforeach
                        <li><a href="#layanan">Semua Layanan</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Bantuan</h4>
                    <ul>
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#kontak">Kontak</a></li>
                        <li><a href="#">Kebijakan Privasi</a></li>
                        <li><a href="#">Syarat & Ketentuan</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>{{ $settings['footer_copyright'] ?? '&copy; '.date('Y').' Nukang. All rights reserved.' }}</p>
            </div>
        </div>
    </footer>

    <script type="module" src="{{ asset('assets/landing/js/script.js') }}"></script>
</body>

</html>