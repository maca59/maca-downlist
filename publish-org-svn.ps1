# Publish maca DownList to WordPress.org SVN (trunk + tag + assets).
#
# Prerequisites:
#   - Subversion (svn) installed: https://tortoisesvn.net/ or "svn" via scoop/choco
#   - WordPress.org account with commit access to maca-downlist
#   - Run once: svn auth (or enter password when prompted on checkout/commit)
#
# Usage:
#   .\publish-org-svn.ps1                    # prepare + sync into existing checkout
#   .\publish-org-svn.ps1 -Checkout           # svn checkout first, then sync
#   .\publish-org-svn.ps1 -TagOnly            # copy trunk -> tags/X.Y.Z only
#   .\publish-org-svn.ps1 -Message "Release 1.6.4"
#
# After sync, review with: svn status
# Then commit:            svn ci -m "Release 1.6.4"

param(
    [switch] $Checkout,
    [switch] $TagOnly,
    [string] $SvnDir = '',
    [string] $Message = ''
)

$ErrorActionPreference = 'Stop'

$PluginRoot   = $PSScriptRoot
$PluginSlug   = 'maca-downlist'
$MainFile     = 'maca-downlist.php'
$SvnUrl       = "https://plugins.svn.wordpress.org/$PluginSlug"
$DefaultSvnDir = Join-Path (Split-Path $PluginRoot -Parent) "$PluginSlug-svn"

if (-not $SvnDir) {
    $SvnDir = $DefaultSvnDir
}

function Get-PluginVersion {
    param([string] $Root)

    $php = Get-Content -LiteralPath (Join-Path $Root $MainFile) -Raw
    if ($php -notmatch '\* Version:\s+([0-9.]+)') {
        throw "Could not read Version from $MainFile."
    }
    return $Matches[1].Trim()
}

function Copy-PluginToTrunk {
    param(
        [string] $SourceRoot,
        [string] $TrunkDir
    )

    if (Test-Path $TrunkDir) {
        Get-ChildItem -LiteralPath $TrunkDir -Force | Remove-Item -Recurse -Force
    } else {
        New-Item -ItemType Directory -Path $TrunkDir -Force | Out-Null
    }

    $packScript = Join-Path $SourceRoot 'pack-plugin.ps1'
    if (-not (Test-Path $packScript)) {
        throw "Missing pack-plugin.ps1"
    }

    & $packScript | Out-Host
    if ($LASTEXITCODE -and $LASTEXITCODE -ne 0) {
        throw "pack-plugin.ps1 failed."
    }

    $zipPath = Join-Path $SourceRoot "$PluginSlug.zip"
    if (-not (Test-Path $zipPath)) {
        throw "Expected zip after pack: $zipPath"
    }

    $staging = Join-Path ([System.IO.Path]::GetTempPath()) ("maca-downlist-svn-extract-" + [guid]::NewGuid().ToString('n'))
    New-Item -ItemType Directory -Path $staging -Force | Out-Null
    try {
        Push-Location $staging
        & tar -xf $zipPath
        if ($LASTEXITCODE -ne 0) {
            throw "tar extract failed"
        }
        $extracted = Join-Path $staging $PluginSlug
        if (-not (Test-Path $extracted)) {
            throw "Zip did not contain $PluginSlug/"
        }
        Copy-Item -Path (Join-Path $extracted '*') -Destination $TrunkDir -Recurse -Force
    }
    finally {
        Pop-Location
        if (Test-Path $staging) {
            Remove-Item $staging -Recurse -Force -ErrorAction SilentlyContinue
        }
    }
}

function Copy-OrgAssets {
    param(
        [string] $SourceAssets,
        [string] $SvnAssetsDir
    )

    if (-not (Test-Path $SourceAssets)) {
        Write-Warning "No local assets folder: $SourceAssets"
        return
    }

    if (-not (Test-Path $SvnAssetsDir)) {
        New-Item -ItemType Directory -Path $SvnAssetsDir -Force | Out-Null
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

    function Copy-AssetIfFound {
        param(
            [string[]] $SourceCandidates,
            [string] $DestName
        )
        $src = Resolve-AssetFile -Dir $SourceAssets -Candidates $SourceCandidates
        if (-not $src) {
            Write-Warning "Missing asset for $DestName (tried: $($SourceCandidates -join ', '))"
            return
        }
        $dest = Join-Path $SvnAssetsDir $DestName
        Copy-Item -LiteralPath $src -Destination $dest -Force
        Write-Host "Asset: $DestName from $(Split-Path $src -Leaf)"
    }

    foreach ($n in 1..5) {
        $found = Resolve-AssetFile -Dir $SourceAssets -Candidates @(
            "screenshot-$n.png",
            "screenshot-$n.jpg",
            "screenshot-$n.jpeg"
        )
        if ($found) {
            $ext  = [System.IO.Path]::GetExtension($found)
            $dest = "screenshot-$n$ext"
            Copy-Item -LiteralPath $found -Destination (Join-Path $SvnAssetsDir $dest) -Force
            Write-Host "Asset: $dest from $(Split-Path $found -Leaf)"
        } else {
            Write-Warning "Missing screenshot-$n (png/jpg)"
        }
    }

    Copy-AssetIfFound -SourceCandidates @(
        'icon-256x256.png',
        'icon_256x256.png',
        'DownList-ikon_256.png',
        'downlist-ikon_256.png',
        'icon256.png',
        'icon.png'
    ) -DestName 'icon-256x256.png'

    Copy-AssetIfFound -SourceCandidates @(
        'icon-128x128.png',
        'icon_128x128.png',
        'DownList-ikon_128.png',
        'downlist-ikon_128.png',
        'icon128.png'
    ) -DestName 'icon-128x128.png'

    Copy-AssetIfFound -SourceCandidates @(
        'banner-772x250.png',
        'banner_772x250.png',
        'banner_.png',
        'banner.png',
        'banner-772x250.jpg'
    ) -DestName 'banner-772x250.png'

    Copy-AssetIfFound -SourceCandidates @(
        'banner-1544x500.png',
        'banner_1544x500.png',
        'banner-hd.png'
    ) -DestName 'banner-1544x500.png'

    $icon256 = Join-Path $SvnAssetsDir 'icon-256x256.png'
    $icon128 = Join-Path $SvnAssetsDir 'icon-128x128.png'
    if ((Test-Path $icon256) -and -not (Test-Path $icon128)) {
        Copy-Item -LiteralPath $icon256 -Destination $icon128 -Force
        Write-Warning "icon-128x128.png copied from 256px - add a real 128x128 in assets/ if you can."
    }
}

function Invoke-SvnAddNew {
    param([string] $Path)

    if (-not (Get-Command svn -ErrorAction SilentlyContinue)) {
        Write-Warning "svn not in PATH - add new files manually after install."
        return
    }

    Push-Location $Path
    try {
        $status = svn status 2>&1
        if ($LASTEXITCODE -ne 0) {
            Write-Warning "svn status failed (not a working copy yet?)"
            return
        }

        $lines = @($status) | Where-Object { $_ -match '^\?' }
        foreach ($line in $lines) {
            $rel = $line.Substring(2).Trim()
            if ($rel) {
                svn add --parents $rel | Out-Host
            }
        }

        $missing = @($status) | Where-Object { $_ -match '^\!' }
        foreach ($line in $missing) {
            $rel = $line.Substring(2).Trim()
            if ($rel) {
                svn delete $rel | Out-Host
            }
        }
    }
    finally {
        Pop-Location
    }
}

$version = Get-PluginVersion -Root $PluginRoot
$tagDir  = Join-Path $SvnDir "tags\$version"
$trunk   = Join-Path $SvnDir 'trunk'
$assets  = Join-Path $SvnDir 'assets'
$srcAssets = Join-Path $PluginRoot 'assets'

Write-Host "Plugin version: $version"
Write-Host "SVN directory:  $SvnDir"
Write-Host ""

if (-not (Get-Command svn -ErrorAction SilentlyContinue)) {
    Write-Warning @"
Subversion (svn) is not installed or not in PATH.
Install TortoiseSVN (includes command-line svn) or: winget install TortoiseSVN
Then re-run this script with -Checkout
"@
}

if ($Checkout) {
    if (Test-Path $SvnDir) {
        throw "SVN dir already exists: $SvnDir (remove it or pick another -SvnDir)"
    }
    if (-not (Get-Command svn -ErrorAction SilentlyContinue)) {
        throw "svn required for -Checkout"
    }
    $parent = Split-Path $SvnDir -Parent
    if (-not (Test-Path $parent)) {
        New-Item -ItemType Directory -Path $parent -Force | Out-Null
    }
    Write-Host "Checking out $SvnUrl ..."
    svn checkout $SvnUrl $SvnDir | Out-Host
}

if (-not (Test-Path $SvnDir)) {
    throw "SVN working copy not found at $SvnDir. Run: .\publish-org-svn.ps1 -Checkout"
}

if ($TagOnly) {
    if (-not (Test-Path $trunk)) {
        throw "trunk/ missing in $SvnDir"
    }
    if (Test-Path $tagDir) {
        throw "Tag already exists: tags/$version - bump version or remove tag locally first."
    }
    Write-Host "Copying trunk -> tags/$version"
    svn copy (Join-Path $SvnDir 'trunk') $tagDir | Out-Host
}
else {
    Write-Host "Syncing plugin code -> trunk/ (via pack-plugin.zip) ..."
    Copy-PluginToTrunk -SourceRoot $PluginRoot -TrunkDir $trunk

    Write-Host ""
    Write-Host "Syncing assets/ (screenshots, icon, banner) ..."
    Copy-OrgAssets -SourceAssets $srcAssets -SvnAssetsDir $assets

    if (-not (Test-Path $tagDir)) {
        Write-Host ""
        Write-Host "Creating tag tags/$version from trunk ..."
        if (Get-Command svn -ErrorAction SilentlyContinue) {
            svn copy $trunk $tagDir | Out-Host
        } else {
            Copy-Item -Path $trunk -Destination $tagDir -Recurse -Force
            Write-Warning "svn copy skipped - run 'svn add tags/$version' after installing svn."
        }
    } else {
        Write-Host "Tag tags/$version already exists - update trunk only (re-tag manually if needed)."
    }
}

Write-Host ""
Invoke-SvnAddNew -Path $SvnDir

$commitMsg = if ($Message) { $Message } else { "Release $version" }

Write-Host "========================================"
Write-Host "Next steps (in $SvnDir):"
Write-Host ""
Write-Host "  svn status"
Write-Host "  svn diff"
Write-Host "  svn ci -m `"$commitMsg`""
Write-Host ""
Write-Host "Plugin page (after commit, may take a few minutes):"
Write-Host "  https://wordpress.org/plugins/$PluginSlug/"
Write-Host "========================================"
Write-Host ""
Write-Host "Ready to commit. Verify assets in maca-downlist-svn/assets/ before svn ci."
