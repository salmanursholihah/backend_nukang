<?php

namespace Database\Seeders;

use App\Models\HowItWorksStep;
use App\Models\LandingCategory;
use App\Models\LandingFeature;
use App\Models\LandingPromo;
use App\Models\LandingService;
use App\Models\LandingStat;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

/**
 * Mengisi database dengan konten yang sebelumnya hardcode di index.html,
 * supaya superadmin tinggal EDIT lewat panel, tidak perlu input ulang dari nol.
 * Jalankan: php artisan db:seed --class=LandingContentSeeder
 */
class LandingContentSeeder extends Seeder
{
    public function run(): void
    {
        SiteSetting::updateMany([
            'hero_title' => 'Cari Tukang Profesional Jadi Lebih Mudah',
            'hero_subtitle' => 'Temukan tukang terpercaya untuk renovasi rumah, listrik, plumbing, AC, pengecatan, dan puluhan layanan lainnya.',
            'hero_cta_primary_text' => 'Cari Jasa',
            'hero_cta_primary_link' => '#layanan',
            'hero_cta_secondary_text' => 'Daftar Jadi Mitra',
            'hero_cta_secondary_link' => '#mitra',
            'search_placeholder' => 'Cari layanan atau tukang...',
            'cta_mitra_title' => 'Jadilah Mitra Nukang',
            'cta_mitra_subtitle' => 'Bergabung dengan ribuan tukang profesional dan dapatkan pelanggan lebih banyak.',
            'cta_mitra_button_text' => 'Daftar Sekarang',
            'footer_tagline' => 'Cari tukang profesional jadi lebih mudah, aman, dan bergaransi.',
            'footer_copyright' => '&copy; '.date('Y').' Nukang. All rights reserved.',
        ]);

        $categories = [
            ['Listrik', '<path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/>'],
            ['Perbaikan Rumah', '<path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>'],
            ['Plumbing', '<path d="M12 22a7 7 0 0 0 7-7c0-2-1-3.9-3-5.5s-3.5-4-4-6.5c-.5 2.5-2 4.9-4 6.5C6 11.1 5 13 5 15a7 7 0 0 0 7 7z"/>'],
            ['AC & Kulkas', '<path d="m12 2-1.5 3"/><path d="m12 22 1.5-3"/><path d="M22 12h-3"/><path d="M5 12H2"/><path d="m19.07 4.93-1.5 2.6"/><path d="m6.43 16.47-1.5 2.6"/><path d="m4.93 4.93 2.6 1.5"/><path d="m16.47 16.43 2.6 1.5"/>'],
            ['Cat Rumah', '<path d="m18.5 4.5-9 9a2 2 0 0 0-2 2v2h2a2 2 0 0 0 2-2l9-9"/><path d="M15 8l1-1"/><path d="M8.5 15.5l1-1"/><path d="M4.5 19.5v2a1 1 0 0 0 1 1h2"/>'],
            ['Bangunan', '<rect width="16" height="20" x="4" y="2" rx="2" ry="2"/><path d="M9 22v-4h6v4"/><path d="M8 6h.01"/><path d="M16 6h.01"/><path d="M12 6h.01"/><path d="M12 10h.01"/><path d="M12 14h.01"/><path d="M16 10h.01"/><path d="M16 14h.01"/><path d="M8 10h.01"/><path d="M8 14h.01"/>'],
            ['Atap', '<path d="m2 10 10-8 10 8"/><path d="M4 10v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V10"/><path d="M12 15v7"/>'],
            ['Keramik', '<rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 12h18"/><path d="M12 3v18"/>'],
            ['Interior', '<path d="M20 9V7a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v2"/><path d="M2 13h20"/><path d="M22 13v6a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-6"/><path d="M6 13v8"/><path d="M18 13v8"/>'],
            ['Cleaning', '<path d="M3 13h18"/><path d="M12 3v10"/><path d="m4 13 1 7h14l1-7"/>'],
            ['Taman', '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>'],
        ];
        foreach ($categories as $i => [$name, $path]) {
            LandingCategory::updateOrCreate(['name' => $name], [
                'icon_svg' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">'.$path.'</svg>',
                'order' => $i + 1,
            ]);
        }
        LandingCategory::updateOrCreate(['name' => 'Semua Kategori'], [
            'icon_svg' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/></svg>',
            'is_all' => true,
            'order' => 99,
        ]);

        $services = [
            ['Listrik', 'Instalasi Listrik Premium', 'Budi Santoso', 'B', 4.9, 'Rp 150.000', 'img-gradient-1'],
            ['AC & Kulkas', 'Servis AC Berkala', 'Agus Teknik', 'A', 4.8, 'Rp 75.000', 'img-gradient-2'],
            ['Plumbing', 'Perbaikan Pipa Bocor', 'Hadi Saluran', 'H', 4.7, 'Rp 120.000', 'img-gradient-3'],
            ['Cat Rumah', 'Pengecatan Interior & Eksterior', 'Dedi Warna', 'D', 4.9, 'Rp 45.000 /m²', 'img-gradient-4'],
            ['Atap', 'Perbaikan Atap Bocor', 'Surya Atap', 'S', 4.8, 'Rp 200.000', 'img-gradient-5'],
        ];
        foreach ($services as $i => [$cat, $title, $provider, $initial, $rating, $price, $gradient]) {
            LandingService::updateOrCreate(['title' => $title], [
                'category_name' => $cat,
                'provider_name' => $provider,
                'provider_avatar_initial' => $initial,
                'rating' => $rating,
                'price' => $price,
                'image_gradient_class' => $gradient,
                'order' => $i + 1,
            ]);
        }

        $steps = [
            [1, 'Cari Layanan', 'Temukan layanan atau tukang yang sesuai dengan kebutuhan Anda', '<circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.3-4.3"></path>'],
            [2, 'Pilih Tukang', 'Pilih tukang terverifikasi berdasarkan rating dan ulasan', '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><polyline points="16 11 18 13 22 9"/>'],
            [3, 'Survey Lokasi', 'Tukang akan melakukan survey untuk estimasi biaya pasti', '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>'],
            [4, 'Pekerjaan Selesai', 'Pekerjaan beres, bayar dengan aman, dan berikan ulasan', '<path d="M12 22l-1.5-5.5L5 15l5.5-1.5L12 8l1.5 5.5L19 15l-5.5 1.5z"/><path d="M22 2l-2.5 8L12 12l7.5-2L22 2z"/>'],
        ];
        foreach ($steps as [$num, $title, $desc, $path]) {
            HowItWorksStep::updateOrCreate(['step_number' => $num], [
                'icon_svg' => '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">'.$path.'</svg>',
                'title' => $title,
                'description' => $desc,
                'order' => $num,
            ]);
        }

        $promos = [
            ['Diskon 50% untuk pelanggan baru!', 'Gunakan kode NUKANG50 untuk transaksi pertamamu.', 'Klaim Promo', 'dark', 'dark'],
            ['Cashback Rp 50.000 untuk transaksi pertama', 'Nikmati kemudahan layanan tukang profesional tanpa repot.', 'Gunakan Sekarang', 'light', 'primary'],
            ['Gratis Survey untuk area Jabodetabek', 'Jangan ragu, konsultasikan masalah rumahmu tanpa biaya awal.', 'Pesan Survey', 'dark', 'dark'],
            ['Voucher Rp 75.000 khusus pengguna baru!', 'Layanan berkualitas dengan harga terbaik dari tukang pilihan.', 'Ambil Voucher', 'light', 'primary'],
        ];
        foreach ($promos as $i => [$title, $desc, $btn, $textTheme, $btnTheme]) {
            LandingPromo::updateOrCreate(['title' => $title], [
                'description' => $desc,
                'button_text' => $btn,
                'text_theme' => $textTheme,
                'button_theme' => $btnTheme,
                'background_class' => 'slide-'.($i + 1),
                'order' => $i + 1,
            ]);
        }

        $features = [
            ['Tukang Terverifikasi', 'Identitas dan keahlian telah divalidasi dengan ketat', '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>'],
            ['Harga Transparan', 'Tidak ada biaya tersembunyi, semua jelas di awal', '<path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/>'],
            ['Survey Sebelum Pekerjaan', 'Mencegah salah harga dan salah pengerjaan', '<path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1" ry="1"/><path d="M9 14h6"/><path d="M9 10h6"/>'],
            ['Chat Langsung', 'Komunikasi mudah melalui aplikasi tanpa ribet', '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>'],
            ['Pembayaran Aman', 'Uang ditahan sistem sampai pekerjaan selesai', '<rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>'],
            ['Progress Realtime', 'Pantau perkembangan pekerjaan langsung di aplikasi', '<path d="M12 20V10"/><path d="M18 20V4"/><path d="M6 20v-4"/>'],
        ];
        foreach ($features as $i => [$title, $desc, $path]) {
            LandingFeature::updateOrCreate(['title' => $title], [
                'description' => $desc,
                'icon_svg' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">'.$path.'</svg>',
                'order' => $i + 1,
            ]);
        }

        $stats = [
            ['Pelanggan', 10000, false],
            ['Mitra Tukang', 3500, false],
            ['Kategori Layanan', 36, false],
            ['Rating Aplikasi', 4.9, true],
        ];
        foreach ($stats as $i => [$label, $target, $decimal]) {
            LandingStat::updateOrCreate(['label' => $label], [
                'target_value' => $target,
                'is_decimal' => $decimal,
                'order' => $i + 1,
            ]);
        }
    }
}
