# Jalankan dari root project backend:
#   powershell -ExecutionPolicy Bypass -File .\atur_realtime.ps1 -Ip 192.168.1.15
# -Ip harus sama dengan Variables.serverHost di Flutter.
param([string]$Ip = "192.168.1.15")

if (-not (Test-Path .env)) { Write-Host ".env tidak ditemukan di folder ini." -ForegroundColor Red; exit 1 }

$lines = Get-Content .env
function Set-Env($name, $value) {
    $script:found = $false
    $script:lines = $script:lines | ForEach-Object {
        if ($_ -match "^\s*$name\s*=") { $script:found = $true; "$name=$value" } else { $_ }
    }
    if (-not $script:found) { $script:lines += "$name=$value" }
}

Set-Env "BROADCAST_DRIVER" "reverb"
Set-Env "REVERB_HOST" "`"$Ip`""
Set-Env "REVERB_PORT" "8080"
Set-Env "REVERB_SCHEME" "http"

Set-Content -Path .env -Value $lines -Encoding UTF8
php artisan config:clear
Write-Host "Selesai. Jalankan di terminal terpisah:" -ForegroundColor Green
Write-Host "  php artisan serve --host=0.0.0.0 --port=8000"
Write-Host "  php artisan reverb:start --host=0.0.0.0 --port=8080"
Write-Host "  php artisan queue:work   (hanya jika ada job antrian, misalnya notifikasi)"
