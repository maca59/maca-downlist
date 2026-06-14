# Compile .po to .mo for all maca DownList translations.
$ErrorActionPreference = 'Stop'
$langDir = Join-Path $PSScriptRoot 'languages'
if (-not (Test-Path $langDir)) {
    $langDir = Join-Path $PSScriptRoot 'languages'
}

$msgfmt = Get-Command msgfmt -ErrorAction SilentlyContinue
$python = Get-Command python -ErrorAction SilentlyContinue
if (-not $msgfmt -and $python -and (Test-Path (Join-Path $langDir 'compile-mo.py'))) {
    & python (Join-Path $langDir 'compile-mo.py')
    exit 0
}
if (-not $msgfmt) {
    Write-Host 'msgfmt not found. Run: python languages/compile-mo.py'
    exit 0
}

Get-ChildItem $langDir -Filter 'maca-downlist-*.po' | ForEach-Object {
    $mo = $_.FullName -replace '\.po$', '.mo'
    & msgfmt -o $mo $_.FullName
    Write-Host "Compiled: $($_.Name) -> $([IO.Path]::GetFileName($mo))"
}

Write-Host 'Done.'
