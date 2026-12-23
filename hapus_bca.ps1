# Jalankan dari ROOT project (folder yang berisi artisan):
#   powershell -ExecutionPolicy Bypass -File .\hapus_bca.ps1
# Jalankan SETELAH file hasil perbaikan (routes, Kernel, Csrf, IrisService, migration) disalin ke project.

$ErrorActionPreference = 'Stop'
if (-not (Test-Path .\artisan)) { throw 'Jalankan skrip ini dari root project (folder yang ada file artisan).' }

Write-Host '1) Menghapus file BCA...' -ForegroundColor Cyan
$files = @(
    'app\Services\BcaService.php',
    'app\Exceptions\BcaException.php',
    'app\Http\Controllers\VirtualAccountController.php',
    'app\Http\Middleware\VerifyBcaCallback.php',
    'app\Http\Requests\CreateVirtualAccountRequest.php',
    'app\Jobs\ProcessBcaCallback.php',
    'app\Models\VirtualAccount.php',
    'config\bca.php'
)
foreach ($f in $files) {
    if (Test-Path $f) { Remove-Item $f -Force; Write-Host "   hapus  $f" }
    else              { Write-Host "   (sudah tidak ada) $f" -ForegroundColor DarkGray }
}
if (Test-Path 'app\Http\Controllers\Api\Bca') {
    Remove-Item 'app\Http\Controllers\Api\Bca' -Recurse -Force
    Write-Host '   hapus  app\Http\Controllers\Api\Bca\'
}

Write-Host '2) Membersihkan baris BCA_* dari file env...' -ForegroundColor Cyan
$utf8 = New-Object System.Text.UTF8Encoding($false)   # tanpa BOM, penting untuk .env
foreach ($e in '.env', '.env.example', '.env.sandbox') {
    if (Test-Path $e) {
        $lines = [System.IO.File]::ReadAllLines((Resolve-Path $e))
        $kept  = $lines | Where-Object { $_ -notmatch '^\s*BCA_' -and $_ -notmatch '^\s*#\s*integrasi api' }
        [System.IO.File]::WriteAllLines((Resolve-Path $e), $kept, $utf8)
        Write-Host "   bersih $e  ($($lines.Count - $kept.Count) baris dihapus)"
    }
}

Write-Host '3) Merapikan huruf besar/kecil nama file (aman untuk Linux/hosting)...' -ForegroundColor Cyan
if (Test-Path 'app\Services\irisService.php') {
    Rename-Item 'app\Services\irisService.php' 'IrisService_tmp.php'
    Rename-Item 'app\Services\IrisService_tmp.php' 'IrisService.php'
    Write-Host '   irisService.php -> IrisService.php'
}
if (Test-Path 'app\Http\Controllers\Web\landing') {
    Rename-Item 'app\Http\Controllers\Web\landing' 'Landing_tmp'
    Rename-Item 'app\Http\Controllers\Web\Landing_tmp' 'Landing'
    Write-Host '   Web\landing -> Web\Landing'
}

Write-Host '4) Bersihkan cache dan autoload...' -ForegroundColor Cyan
composer dump-autoload
php artisan optimize:clear

Write-Host '5) Cek route...' -ForegroundColor Cyan
php artisan route:list --path=api
Write-Host ''
Write-Host 'Selesai. Jalankan "php artisan migrate" untuk menjalankan migration drop tabel virtual_accounts.' -ForegroundColor Green
