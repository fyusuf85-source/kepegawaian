param(
    [string]$BackupDir = "D:\MEGA\HRD\APLIKASI KEPEGAWAIAN\storage\backups",
    [string]$MySQLBin = "C:\Program Files\MySQL\MySQL Server 8.4\bin",
    [string]$DbUser = "pis_app",
    [string]$DbPass = "PisDev#2026",
    [string]$DbName = "pis_kepegawaian",
    [int]$Port = 3307,
    [int]$KeepDays = 7
)

if (!(Test-Path $BackupDir)) {
    New-Item -ItemType Directory -Path $BackupDir | Out-Null
}

$date = Get-Date -Format "yyyyMMdd_HHmmss"
$backupFile = Join-Path $BackupDir "pis_backup_$date.sql"

$mysqldump = Join-Path $MySQLBin "mysqldump.exe"
$env:MYSQL_PWD = $DbPass

& $mysqldump -u $DbUser -P $Port -h 127.0.0.1 $DbName --result-file="$backupFile"

Remove-Item Env:\MYSQL_PWD

if (Test-Path $backupFile) {
    Write-Host "Backup berhasil: $backupFile"
    # Hapus backup lebih lama dari $KeepDays
    Get-ChildItem -Path $BackupDir -Filter "pis_backup_*.sql" | Where-Object { $_.CreationTime -lt (Get-Date).AddDays(-$KeepDays) } | Remove-Item -Force
} else {
    Write-Error "Backup gagal!"
}
