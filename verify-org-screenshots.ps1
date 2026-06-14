# Compare local assets vs SVN vs WordPress.org CDN for screenshots.
param([int[]] $Numbers = @(1, 2, 3, 4, 5))

$ErrorActionPreference = 'Stop'
$local = Join-Path $PSScriptRoot 'assets'
$svn   = Join-Path (Split-Path $PSScriptRoot -Parent) 'maca-downlist-svn\assets'
$tmp   = Join-Path $env:TEMP 'maca-downlist-cdn-check'

if (Test-Path $tmp) { Remove-Item $tmp -Recurse -Force }
New-Item -ItemType Directory -Path $tmp | Out-Null

Write-Host '=== Local vs SVN ==='
foreach ($n in $Numbers) {
    $l = Join-Path $local "screenshot-$n.png"
    $s = Join-Path $svn "screenshot-$n.png"
    if (-not (Test-Path $l)) { Write-Host "screenshot-$n : MISSING local"; continue }
    if (-not (Test-Path $s)) { Write-Host "screenshot-$n : MISSING svn"; continue }
    $lh = (Get-FileHash $l -Algorithm SHA256).Hash
    $sh = (Get-FileHash $s -Algorithm SHA256).Hash
    $match = if ($lh -eq $sh) { 'OK' } else { 'MISMATCH' }
    Write-Host "screenshot-$n : $match (local $($lh.Substring(0,8)) svn $($sh.Substring(0,8)))"
}

Write-Host ''
Write-Host '=== CDN vs local (ps.w.org) ==='
foreach ($n in $Numbers) {
    $l = Join-Path $local "screenshot-$n.png"
    if (-not (Test-Path $l)) { continue }
    $url = "https://ps.w.org/maca-downlist/assets/screenshot-$n.png"
    $out = Join-Path $tmp "screenshot-$n.png"
    try {
        Invoke-WebRequest -Uri $url -OutFile $out -UseBasicParsing -TimeoutSec 45 | Out-Null
        $lh = (Get-FileHash $l -Algorithm SHA256).Hash
        $ch = (Get-FileHash $out -Algorithm SHA256).Hash
        $ls = (Get-Item $l).Length
        $cs = (Get-Item $out).Length
        $match = if ($lh -eq $ch) { 'LIVE = local' } else { 'CDN STALE (old image still served)' }
        Write-Host "screenshot-$n : $match  local=${ls}B cdn=${cs}B"
    }
    catch {
        Write-Host "screenshot-$n : FETCH FAILED - $_"
    }
}

Write-Host ''
Write-Host 'Direct URLs:'
foreach ($n in $Numbers) {
    Write-Host "  https://ps.w.org/maca-downlist/assets/screenshot-$n.png"
}
