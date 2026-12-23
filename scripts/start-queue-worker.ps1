param(
    [string]$Php = "php",
    [string]$Connection = "database",
    [switch]$Background
)

$ErrorActionPreference = "Stop"
$root = Split-Path -Parent $PSScriptRoot
$logDir = Join-Path $root "storage\logs"
if (!(Test-Path $logDir)) {
    New-Item -ItemType Directory -Path $logDir -Force | Out-Null
}

$workerArgs = @(
    "artisan", "queue:work", $Connection,
    "--sleep=3", "--tries=3", "--max-time=3600"
)

if ($Background) {
    $outLog = Join-Path $logDir "worker.out.log"
    $errLog = Join-Path $logDir "worker.err.log"
    $proc = Start-Process -FilePath $Php -ArgumentList $workerArgs -WorkingDirectory $root `
        -WindowStyle Hidden -RedirectStandardOutput $outLog -RedirectStandardError $errLog -PassThru
    Write-Host "Queue worker berjalan di background (PID $($proc.Id))."
    Write-Host "Log: storage/logs/worker.out.log dan storage/logs/worker.err.log"
} else {
    Write-Host "Menjalankan queue worker (Ctrl+C untuk berhenti)..."
    Push-Location $root
    try {
        & $Php @workerArgs
    } finally {
        Pop-Location
    }
}
