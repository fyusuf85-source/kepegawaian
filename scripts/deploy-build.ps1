param(
    [string]$Php = "php",
    [string]$Composer = "composer",
    [string]$Npm = "npm",
    [switch]$SkipMigrate
)

$ErrorActionPreference = "Stop"
$root = Split-Path -Parent $PSScriptRoot
Push-Location $root
try {
    Write-Host "== 1/6 Install dependensi PHP produksi =="
    & $Composer install --no-dev --optimize-autoloader --no-interaction

    Write-Host "`n== 2/6 Install dependensi frontend =="
    & $Npm ci

    Write-Host "`n== 3/6 Build aset produksi =="
    & $Npm run build

    if (-not $SkipMigrate) {
        Write-Host "`n== 4/6 Migrasi database =="
        & $Php artisan migrate --force
    } else {
        Write-Host "`n== 4/6 Migrasi dilewati (--SkipMigrate) =="
    }

    Write-Host "`n== 5/6 Optimasi cache Laravel =="
    & $Php artisan config:cache
    & $Php artisan route:cache
    & $Php artisan view:cache

    Write-Host "`n== 6/6 Selesai =="
    Write-Host "Restart queue worker dan pastikan cron scheduler aktif."
} finally {
    Pop-Location
}
