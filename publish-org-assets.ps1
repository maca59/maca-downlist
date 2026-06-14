# Copy plugin assets to WordPress.org SVN assets/ and prepare commit.
#
# Usage:
#   .\publish-org-assets.ps1
#   .\publish-org-assets.ps1 -Screenshots 3,4,5
#   .\publish-org-assets.ps1 -All -ResyncReadme
#   .\publish-org-assets.ps1 -Force
#   .\publish-org-assets.ps1 -Commit -Message "Update screenshots 3-5"
#
# WordPress.org caches assets on a CDN (wait 5-60 min after commit, hard-refresh).

param(
    [string] $SvnDir = '',
    [int[]] $Screenshots = @(3, 4, 5),
    [switch] $All,
    [switch] $ResyncReadme,
    [switch] $Force,
    [switch] $Commit,
    [string] $Message = 'Update plugin assets',
    [string] $Username = 'macas'
)

$ErrorActionPreference = 'Stop'

$PluginRoot = $PSScriptRoot
$AssetsDir  = Join-Path $PluginRoot 'assets'
$DefaultSvn = Join-Path (Split-Path $PluginRoot -Parent) 'maca-downlist-svn'

if (-not $SvnDir) {
    $SvnDir = $DefaultSvn
}

$SvnAssets = Join-Path $SvnDir 'assets'

if (-not (Test-Path -LiteralPath $AssetsDir)) {
    throw "Missing assets folder: $AssetsDir"
}

if (-not (Test-Path -LiteralPath $SvnAssets)) {
    throw "SVN assets folder not found: $SvnAssets. Run: .\publish-org-svn.ps1 -Checkout"
}

function Resolve-AssetFile {
    param(
        [string] $Dir,
        [string[]] $Candidates
    )
    foreach ($name in $Candidates) {
        $path = Join-Path $Dir $name
        if (Test-Path -LiteralPath $path) {
            return $path
        }
    }
    return $null
}

function Get-FileSha256 {
    param([string] $Path)
    return (Get-FileHash -LiteralPath $Path -Algorithm SHA256).Hash
}

function Copy-Screenshot {
    param([int] $Number)

    $found = Resolve-AssetFile -Dir $AssetsDir -Candidates @(
        "screenshot-$Number.png",
        "screenshot-$Number.jpg",
        "screenshot-$Number.jpeg"
    )
    if (-not $found) {
        Write-Warning "Missing screenshot-$Number in assets/ (png or jpg)"
        return $false
    }

    $ext  = [System.IO.Path]::GetExtension($found)
    $dest = Join-Path $SvnAssets "screenshot-$Number$ext"
    $before = if (Test-Path -LiteralPath $dest) { Get-FileSha256 $dest } else { '' }

    Copy-Item -LiteralPath $found -Destination $dest -Force
    $after = Get-FileSha256 $dest

    if ($before -eq $after -and $before -and -not $Force) {
        Write-Warning "Unchanged: screenshot-$Number$ext (use -Force to continue anyway)"
        return $false
    }

    Write-Host "Updated: assets\screenshot-$Number$ext"
    return $true
}

function Copy-AssetPair {
    param(
        [string[]] $SourceCandidates,
        [string] $DestName
    )
    $src = Resolve-AssetFile -Dir $AssetsDir -Candidates $SourceCandidates
    if (-not $src) {
        Write-Warning "Skip $DestName (not found in assets/)"
        return $false
    }

    $dest = Join-Path $SvnAssets $DestName
    $before = if (Test-Path -LiteralPath $dest) { Get-FileSha256 $dest } else { '' }
    Copy-Item -LiteralPath $src -Destination $dest -Force
    $after = Get-FileSha256 $dest

    if ($before -eq $after -and $before -and -not $Force) {
        Write-Warning "Unchanged: assets\$DestName"
        return $false
    }

    Write-Host "Updated: assets\$DestName"
    return $true
}

function Set-SvnImageMimeTypes {
    if (-not (Get-Command svn -ErrorAction SilentlyContinue)) {
        return
    }

    Push-Location $SvnDir
    try {
        Get-ChildItem -LiteralPath $SvnAssets -File | Where-Object {
            $_.Extension -match '^\.(png|jpe?g)$'
        } | ForEach-Object {
            $rel = 'assets/' + $_.Name
            if ($_.Extension -eq '.png') {
                svn propset svn:mime-type image/png $rel 2>&1 | Out-Null
            } else {
                svn propset svn:mime-type image/jpeg $rel 2>&1 | Out-Null
            }
        }
        Write-Host "Set svn:mime-type on images in assets/"
    }
    finally {
        Pop-Location
    }
}

function Invoke-ReadmeResyncBump {
    $readme = Join-Path $SvnDir 'trunk\readme.txt'
    if (-not (Test-Path -LiteralPath $readme)) {
        Write-Warning 'trunk/readme.txt not found - skip resync bump'
        return $false
    }

    $text = Get-Content -LiteralPath $readme -Raw
    $note = '* Plugin directory screenshots updated.'

    if ($text -match [regex]::Escape($note)) {
        Write-Host 'trunk/readme.txt already has screenshot resync note'
        return $false
    }

    if ($text -notmatch '(?m)^= 1\.6\.4 =') {
        Write-Warning 'Could not find "= 1.6.4 =" in trunk/readme.txt'
        return $false
    }

    $text = $text -replace '(?m)^(= 1\.6\.4 =\s*\r?\n)', "`$1$note`r`n`r`n"
    $utf8NoBom = New-Object System.Text.UTF8Encoding $false
    [System.IO.File]::WriteAllText($readme, $text, $utf8NoBom)
    Write-Host 'Bumped trunk/readme.txt (helps WordPress.org resync)'
    return $true
}

Write-Host "Source: $AssetsDir"
Write-Host "Target: $SvnAssets"
Write-Host ""

$changed = 0

if ($All) {
    foreach ($n in 1..5) {
        if (Copy-Screenshot -Number $n) { $changed++ }
    }
    if (Copy-AssetPair @('icon-256x256.png', 'icon_256x256.png', 'DownList-ikon_256.png') 'icon-256x256.png') { $changed++ }
    if (Copy-AssetPair @('icon-128x128.png', 'icon_128x128.png', 'DownList-ikon_128.png') 'icon-128x128.png') { $changed++ }
    if (Copy-AssetPair @('banner-772x250.png', 'banner_772x250.png', 'banner_.png', 'banner.png') 'banner-772x250.png') { $changed++ }
    if (Copy-AssetPair @('banner-1544x500.png', 'banner_1544x500.png') 'banner-1544x500.png') { $changed++ }
}
else {
    foreach ($n in $Screenshots) {
        if (Copy-Screenshot -Number $n) { $changed++ }
    }
}

Set-SvnImageMimeTypes

if ($ResyncReadme) {
    if (Invoke-ReadmeResyncBump) { $changed++ }
}

$svnHasChanges = $false
if (Get-Command svn -ErrorAction SilentlyContinue) {
    Push-Location $SvnDir
    try {
        $status = svn status 2>&1 | Out-String
        Write-Host ''
        Write-Host 'svn status:'
        Write-Host $status.TrimEnd()
        if ($status -match '^\s*[MADRC!?]') {
            $svnHasChanges = $true
        }
    }
    finally {
        Pop-Location
    }
}

if ($changed -eq 0 -and -not $svnHasChanges -and -not $Force) {
    Write-Host ''
    Write-Host 'Nothing changed. Tips:'
    Write-Host '  - Save new PNG files in assets/ first'
    Write-Host '  - Or run with -Force -ResyncReadme to bump readme and commit again'
    exit 1
}

Write-Host ''
if ($Commit) {
    if (-not (Get-Command svn -ErrorAction SilentlyContinue)) {
        throw 'svn not found in PATH'
    }
    Push-Location $SvnDir
    try {
        svn ci -m $Message --username $Username | Out-Host
        Write-Host 'Committed.'
    }
    finally {
        Pop-Location
    }
}
else {
    Write-Host 'Next:'
    Write-Host "  cd $SvnDir"
    Write-Host "  svn ci -m `"$Message`" --username $Username"
}

Write-Host ''
Write-Host 'Check images after commit (wait a few minutes):'
Write-Host '  https://ps.w.org/maca-downlist/assets/screenshot-3.png'
Write-Host '  https://wordpress.org/plugins/maca-downlist/'
