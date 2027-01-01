param(
    [string]$Mysqld = "",
    [string]$DataDir = "C:/Users/USER/Documents/Codex/mysql-data-pis",
    [int]$Port = 3307
)

$ErrorActionPreference = "Stop"
$root = Split-Path -Parent $PSScriptRoot

if (-not $Mysqld) {
    $Mysqld = Join-Path $root ".tools\mysql\mysql-8.4.9-winx64\bin\mysqld.exe"
}

$logDir = Join-Path $root "storage\logs"
if (!(Test-Path $logDir)) {
    New-Item -ItemType Directory -Path $logDir -Force | Out-Null
}
$logFile = Join-Path $logDir "mysql-start.log"

function Write-Log([string]$message) {
    $line = "$(Get-Date -Format 'yyyy-MM-dd HH:mm:ss') $message"
    Add-Content -Path $logFile -Value $line
    Write-Host $line
}

# Sudah berjalan? Jangan mulai dua kali.
$listening = Get-NetTCPConnection -LocalPort $Port -State Listen -ErrorAction SilentlyContinue
if ($listening) {
    Write-Log "MySQL sudah berjalan di port $Port (PID $($listening[0].OwningProcess)). Tidak perlu start."
    exit 0
}

if (!(Test-Path $Mysqld)) {
    Write-Log "GAGAL: mysqld.exe tidak ditemukan di $Mysqld"
    exit 1
}

# Bersihkan pid file basi (sisa proses mati) supaya mysqld mau start.
$pidFile = Join-Path $DataDir "$Port.pid"
if (Test-Path $pidFile) {
    $oldPid = (Get-Content $pidFile -ErrorAction SilentlyContinue | Select-Object -First 1)
    if ($oldPid -and -not (Get-Process -Id $oldPid -ErrorAction SilentlyContinue)) {
        Remove-Item $pidFile -Force -ErrorAction SilentlyContinue
        Write-Log "Menghapus pid file basi ($oldPid)."
    }
}

Write-Log "Menjalankan MySQL port $Port dengan datadir $DataDir ..."
Start-Process -FilePath $Mysqld -ArgumentList @(
    "--port=$Port",
    "--datadir=$DataDir",
    "--pid-file=$pidFile"
) -WindowStyle Hidden

for ($i = 0; $i -lt 60; $i++) {
    Start-Sleep -Seconds 1
    $listening = Get-NetTCPConnection -LocalPort $Port -State Listen -ErrorAction SilentlyContinue
    if ($listening) {
        Write-Log "MySQL siap di port $Port (PID $($listening[0].OwningProcess))."
        exit 0
    }
}

Write-Log "GAGAL: MySQL tidak listen di port $Port setelah 60 detik. Cek $DataDir\$Port.err"
exit 1
