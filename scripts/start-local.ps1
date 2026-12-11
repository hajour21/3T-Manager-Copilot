$ErrorActionPreference = 'Stop'

$Root = Split-Path -Parent $PSScriptRoot
$Laravel = Join-Path $Root 'backend\laravel'
$Ai = Join-Path $Root 'ai-service'
$Frontend = Join-Path $Root 'frontend'

function Test-Port([int]$Port) {
    return [bool](Get-NetTCPConnection -LocalPort $Port -State Listen -ErrorAction SilentlyContinue)
}

function Start-ServiceWindow([string]$WorkingDirectory, [string]$Command) {
    Start-Process -FilePath 'powershell.exe' -WindowStyle Hidden -WorkingDirectory $WorkingDirectory -ArgumentList @(
        '-NoProfile', '-ExecutionPolicy', 'Bypass', '-Command', $Command
    ) | Out-Null
}

if (-not (Test-Port 8080)) {
    Start-ServiceWindow $Laravel 'php artisan serve --host=127.0.0.1 --port=8080'
}

if (-not (Test-Port 8081)) {
    Start-ServiceWindow $Laravel 'php artisan serve --host=127.0.0.1 --port=8081'
}

if (-not (Test-Port 8101)) {
    Start-ServiceWindow $Ai 'python -m uvicorn app.main:app --host 127.0.0.1 --port 8101'
}

if (-not (Test-Port 5173)) {
    Start-ServiceWindow $Frontend 'npm.cmd run dev -- --host 127.0.0.1'
}

Start-Sleep -Seconds 3
Write-Host '3T Manager Copilot - services locaux'
Write-Host "Frontend : http://127.0.0.1:5173"
Write-Host "Laravel  : http://127.0.0.1:8080"
Write-Host "Laravel interne : http://127.0.0.1:8081"
Write-Host "FastAPI  : http://127.0.0.1:8101"
Write-Host "Ollama   : http://127.0.0.1:11434"
