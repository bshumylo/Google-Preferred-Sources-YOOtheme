# Builds the installable extension zip into dist/.
$ErrorActionPreference = 'Stop'
Set-Location (Join-Path $PSScriptRoot '..')

$manifest = Get-Content 'preferredsources_yootheme.xml' -Raw
$version = [regex]::Match($manifest, '<version>(.*?)</version>').Groups[1].Value
$out = "dist/plg_system_preferredsources_yootheme-$version.zip"

New-Item -ItemType Directory -Force -Path 'dist' | Out-Null
Remove-Item -Force -ErrorAction SilentlyContinue $out

$items = @(
    'preferredsources_yootheme.xml',
    'services',
    'src',
    'elements',
    'language',
    'media',
    'LICENSE'
)

Compress-Archive -Path $items -DestinationPath $out -CompressionLevel Optimal

Write-Host "Built $out"
