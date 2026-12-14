# Launcher GIS Mine (Windows PowerShell)
# Otomatis mencari port yang tersedia jika 8000 atau 3306 sedang dipakai.

$ErrorActionPreference = "Stop"

function Test-PortInUse {
    param([int]$Port)
    $listeners = [System.Net.NetworkInformation.IPGlobalProperties]::GetIPGlobalProperties().GetActiveTcpListeners()
    foreach ($ep in $listeners) {
        if ($ep.Port -eq $Port) {
            return $true
        }
    }
    try {
        $client = New-Object System.Net.Sockets.TcpClient
        $async = $client.BeginConnect("127.0.0.1", $Port, $null, $null)
        $connected = $async.AsyncWaitHandle.WaitOne(150, $false)
        if ($connected -and $client.Connected) {
            $client.Close()
            return $true
        }
        $client.Close()
    } catch {}
    return $false
}

function Find-AvailablePort {
    param(
        [int]$StartPort,
        [int]$MaxAttempts = 50
    )
    for ($p = $StartPort; $p -lt ($StartPort + $MaxAttempts); $p++) {
        if (-not (Test-PortInUse -Port $p)) {
            return $p
        }
    }
    throw "Tidak ditemukan port tersedia mulai dari $StartPort."
}

$appPort = Find-AvailablePort -StartPort 8000
$dbPort  = Find-AvailablePort -StartPort 3306

if ($appPort -ne 8000) {
    Write-Host "[Info] Port 8000 sedang dipakai. Menggunakan port alternatif: $appPort" -ForegroundColor Yellow
}
if ($dbPort -ne 3306) {
    Write-Host "[Info] Port 3306 sedang dipakai. Menggunakan port MySQL alternatif: $dbPort" -ForegroundColor Yellow
}

$env:APP_PORT = "$appPort"
$env:DB_PORT  = "$dbPort"
$env:APP_URL  = "http://localhost:$appPort"

Write-Host "Menjalankan GIS Mine di port $appPort (Database di port $dbPort)..." -ForegroundColor Cyan
docker compose up -d --build

if ($LASTEXITCODE -eq 0) {
    Write-Host ""
    Write-Host "GIS Mine berhasil dijalankan!" -ForegroundColor Green
    Write-Host "  Peta Publik : http://localhost:$appPort"
    Write-Host "  Panel Admin : http://localhost:$appPort/admin (admin@mail.com / password)"
}
