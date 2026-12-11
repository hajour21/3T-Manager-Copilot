$ErrorActionPreference = 'Stop'
Set-Location $PSScriptRoot
if (-not (Get-Command docker -ErrorAction SilentlyContinue)) { throw 'Docker Desktop est requis.' }
docker info | Out-Null
if (-not (Test-Path '.env')) {
    $keyBytes = New-Object byte[] 32
    [Security.Cryptography.RandomNumberGenerator]::Create().GetBytes($keyBytes)
    $appKey = 'base64:' + [Convert]::ToBase64String($keyBytes)
    @"
APP_KEY=$appKey
APP_DB_PASSWORD=3t-app-local-password
BUSINESS_DB_PASSWORD=3t-readonly-local-password
BUSINESS_DB_ADMIN_PASSWORD=3t-admin-local-password
AI_SERVICE_TOKEN=3t-ai-local-token
AUTH_ENABLED=true
CORS_ALLOWED_ORIGINS=http://localhost:5173,http://127.0.0.1:5173
SANCTUM_STATEFUL_DOMAINS=localhost,localhost:5173,127.0.0.1,127.0.0.1:5173
LLM_PROVIDER=ollama
LLM_MODEL=qwen3:4b
OLLAMA_MODEL=qwen3:4b
OLLAMA_BASE_URL=http://host.docker.internal:11434
AI_SERVICE_URL=http://ai-service:8100
LARAVEL_PORT=8080
FRONTEND_PORT=5173
AI_PORT=8101
"@ | Set-Content -Encoding utf8 '.env'
}
docker compose up --build --force-recreate -d
if ($LASTEXITCODE -ne 0) { throw 'Le démarrage Docker a échoué. Consultez les logs ci-dessus.' }
Write-Host 'Frontend : http://localhost:5173' -ForegroundColor Cyan
Write-Host 'API      : http://localhost:8080/api/v1/health' -ForegroundColor Cyan
Write-Host 'Logs     : docker compose logs -f backend ai-service frontend' -ForegroundColor Gray
