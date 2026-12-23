# Integrasi backend referral (Laravel)

File di folder ini saya tulis tanpa melihat kode backend-mu, jadi nama model,
kolom, dan controller register di bawah adalah asumsi. Cek tiap poin.

## 1. Salin file
- database/migrations/…add_referral_to_users_and_create_commissions.php
- config/referral.php
- app/Services/ReferralService.php
- app/Observers/OrderReferralObserver.php
- app/Http/Controllers/Api/ReferralController.php

Lalu: `php artisan migrate`
(akun lama otomatis diberi kode referral oleh migrasi).

## 2. Model User (app/Models/User.php)
Tambahkan `referral_code` dan `referred_by` ke `$fillable` (atau biarkan,
kode memakai forceFill untuk referred_by), lalu beri kode otomatis ke akun baru:

```php
use App\Services\ReferralService;

protected static function booted(): void
{
    static::creating(function (User $user) {
        if (!$user->referral_code) {
            $user->referral_code = ReferralService::generateCode();
        }
    });
}
```

## 3. Register (controller yang menangani POST /api/register)
Validasi tambahan:

```php
'referral_code' => ['nullable', 'string', 'max:12', 'exists:users,referral_code'],
```

Setelah user dibuat (sebelum membuat token / return response):

```php
app(\App\Services\ReferralService::class)
    ->attachReferrer($user, $request->input('referral_code'));
```

Catatan: `exists` membuat kode salah menolak pendaftaran dengan 422. Kalau
lebih suka kode salah diabaikan diam-diam, ganti aturan menjadi `'nullable|string|max:12'`.
Aplikasi Flutter hanya mengirim field ini untuk peran customer.

## 4. Route (routes/api.php, di dalam grup auth:sanctum)
```php
use App\Http\Controllers\Api\ReferralController;

Route::get('/referral', [ReferralController::class, 'index']);
```

## 5. Komisi saat order selesai
Daftarkan observer di `App\Providers\AppServiceProvider::boot()`:

```php
\App\Models\Order::observe(\App\Observers\OrderReferralObserver::class);
```

Observer bereaksi saat kolom `status` berubah menjadi `completed`.
Kalau di kodemu order diselesaikan lewat query langsung (`DB::table(...)->update`)
observer tidak jalan; panggil
`app(ReferralService::class)->recordCommission($order)` di tempat itu.

Asumsi nama kolom Order: `customer_id` (atau `user_id`), `subtotal`, `total_price`.
Dasar hitung diatur di `.env`:

```
REFERRAL_PERCENT=5
REFERRAL_BASE_COLUMN=subtotal
```

## 6. Yang belum ada (keputusan bisnis)
- Komisi dicatat dengan status `pending`. Belum ada alur pencairan ke
  saldo/dompet pengguna. Aplikasi hanya menampilkan total.
- Preview menyebut "5% dari setiap order". Saya hitung dari `subtotal`
  (jasa tanpa biaya aplikasi). Ubah ke `total_price` kalau memang itu maksudnya.
- Biaya survei tidak ikut dihitung, hanya order.

## 7. Uji cepat
```
curl -H "Authorization: Bearer TOKEN" -H "Accept: application/json" http://IP:8000/api/referral
```
Harus mengembalikan `data.code`. Daftar akun baru dengan `referral_code`
dari akun pertama, selesaikan satu order, cek ulang endpoint di atas.
