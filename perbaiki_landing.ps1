# Jalankan dari ROOT project Laravel:
#   powershell -ExecutionPolicy Bypass -File .\perbaiki_landing.ps1
$ErrorActionPreference = "Stop"

if (-not (Test-Path ".\artisan")) { Write-Host "Jalankan dari root project (folder yang ada file artisan)."; exit 1 }

# 1. Hapus salinan front controller yang salah tempat
foreach ($f in @("public\assets\index.php", "public\assets\.htaccess")) {
    if (Test-Path $f) { Remove-Item $f -Force; Write-Host "Dihapus: $f" }
}

# 2. Hapus file hot Vite yang tertinggal (aman, dibuat ulang otomatis oleh 'npm run dev')
if (Test-Path "public\hot") { Remove-Item "public\hot" -Force; Write-Host "Dihapus: public\hot" }

# 3. Ubah nama folder landing -> Landing (dua langkah karena Windows tidak case-sensitive)
$dir = "app\Http\Controllers\Web"
if (Test-Path "$dir\landing") {
    Rename-Item "$dir\landing" "landing_tmp"
    Rename-Item "$dir\landing_tmp" "Landing"
    Write-Host "Folder diganti nama: Web\landing -> Web\Landing"
}

# 4. Bersihkan cache
php artisan config:clear
php artisan view:clear
php artisan cache:clear
composer dump-autoload

Write-Host "`nSelesai. Pastikan .env: APP_URL=http://127.0.0.1:8000"
Write-Host "Lalu: php artisan serve  ->  buka http://127.0.0.1:8000  ->  Ctrl+Shift+R"
