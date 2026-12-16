# Script para simular arquitectura Cliente-Servidor en 2 Nodos (IPs distintas) en Windows
# Nodo 1 (Cliente):  http://127.0.0.1:8081  (HTML, CSS, JS estático)
# Nodo 2 (Servidor): http://127.0.0.2:8082  (PHP + PostgreSQL)

param(
    [string]$ClientIp = "127.0.0.1",
    [int]$ClientPort = 8081,
    [string]$ServerIp = "127.0.0.2",
    [int]$ServerPort = 8082
)

$ErrorActionPreference = "Stop"
$ProjectRoot = Split-Path -Parent $MyInvocation.MyCommand.Path

# Sincronizar CSS y JS base hacia el Nodo Cliente
New-Item -ItemType Directory -Force -Path "$ProjectRoot\client\assets\css" | Out-Null
Copy-Item "$ProjectRoot\public\assets\css\style.css" "$ProjectRoot\client\assets\css\style.css" -Force
Copy-Item "$ProjectRoot\public\assets\js\main.js" "$ProjectRoot\client\assets\js\main.js" -Force

# Escribir configuración de IP del Servidor en el Nodo Cliente
$serverUrl = "http://${ServerIp}:${ServerPort}"
$clientOrigin = "http://${ClientIp}:${ClientPort}"

@"
window.GYM_CLIENT_CONFIG = {
  serverUrl: '$serverUrl',
  clientNodeLabel: 'Nodo 1 - Cliente ($ClientIp:$ClientPort)',
  serverNodeLabel: 'Nodo 2 - Servidor ($ServerIp:$ServerPort)'
};
"@ | Set-Content -Encoding UTF8 "$ProjectRoot\client\config.js"

Write-Host "=================================================" -ForegroundColor Cyan
Write-Host "  Simulación 2 Nodos - Gimnasio Cliente/Servidor " -ForegroundColor Cyan
Write-Host "=================================================" -ForegroundColor Cyan
Write-Host "NODO 1 (CLIENTE):  $clientOrigin" -ForegroundColor Green
Write-Host "NODO 2 (SERVIDOR): $serverUrl" -ForegroundColor Yellow
Write-Host ""
Write-Host "Presiona Ctrl+C para detener ambos nodos." -ForegroundColor Gray

$env:ALLOWED_CLIENT_ORIGIN = $clientOrigin

$serverProc = Start-Process -FilePath "php" -WorkingDirectory $ProjectRoot -ArgumentList @(
    "-d", "extension=pdo_pgsql",
    "-d", "extension=pgsql",
    "-S", "${ServerIp}:${ServerPort}",
    "-t", "public"
) -PassThru -NoNewWindow

$clientProc = Start-Process -FilePath "php" -WorkingDirectory $ProjectRoot -ArgumentList @(
    "-S", "${ClientIp}:${ClientPort}",
    "-t", "client"
) -PassThru -NoNewWindow

try {
    Wait-Process -Id $serverProc.Id, $clientProc.Id
} finally {
    if (!$serverProc.HasExited) { Stop-Process -Id $serverProc.Id -Force }
    if (!$clientProc.HasExited) { Stop-Process -Id $clientProc.Id -Force }
}
