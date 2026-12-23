param(
    [string]$Php = "php"
)

$ErrorActionPreference = "Stop"
$root = Split-Path -Parent $PSScriptRoot
Push-Location $root
try {
    Write-Host "== Konfigurasi queue =="
    & $Php artisan config:show queue.default

    Write-Host "`n== Jadwal tugas (scheduler) =="
    & $Php artisan schedule:list

    Write-Host "`n== Antrean job gagal =="
    & $Php artisan queue:failed

    Write-Host "`n== Backup database terakhir =="
    $backupDir = Join-Path $root "storage\backups"
    if (Test-Path $backupDir) {
        Get-ChildItem $backupDir -Filter "pis_backup_*.sql" |
            Sort-Object LastWriteTime -Descending |
            Select-Object -First 3 Name, Length, LastWriteTime
    } else {
        Write-Host "Folder backup belum ada: storage/backups"
    }
} finally {
    Pop-Location
}
