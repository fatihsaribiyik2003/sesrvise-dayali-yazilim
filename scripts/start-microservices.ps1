param([switch]$Observability)
$ErrorActionPreference='Stop'
Set-Location (Join-Path $PSScriptRoot '..')
function Compose([string[]]$Arguments) {
    & docker compose --env-file .env.microservices -f compose.microservices.yaml @Arguments
    if($LASTEXITCODE -ne 0){throw 'Docker Compose operation failed'}
}
if(-not (Test-Path .env.microservices)){throw 'Create .env.microservices from the example and set keys first'}
if($Observability){Compose @('--profile','observability','up','-d','--build','--wait','--wait-timeout','240')}
else{Compose @('up','-d','--build','--wait','--wait-timeout','240')}
Compose @('exec','-T','gateway','nginx','-t')
Write-Output 'Services ready. Open the configured gateway URL.'
