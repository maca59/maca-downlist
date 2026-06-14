# Build maca-downlist.zip for WordPress.org / distribution.
# Run from plugin root: .\pack-plugin.ps1
#
# Zip layout: maca-downlist/maca-downlist.php (forward slashes only — required on Linux hosts)
#
# Output folder (maca-downlist.zip): same folder as this script (maca-downlist/).
# Override: .\pack-plugin.ps1 -OutputDir "C:\path\to\folder"

param(
    [string] $OutputDir = ''
)

$ErrorActionPreference = 'Stop'

function Get-PackOutputDir {
    param(
        [string] $PluginRoot,
        [string] $RequestedDir
    )

    if ($RequestedDir) {
        return [System.IO.Path]::GetFullPath($RequestedDir)
    }

    return $PluginRoot
}

$Root       = $PSScriptRoot
$Plugin     = 'maca-downlist'
$MainFile   = 'maca-downlist.php'
$ZipName    = "$Plugin.zip"
$OutputRoot = Get-PackOutputDir -PluginRoot $Root -RequestedDir $OutputDir
$ZipPath    = Join-Path $OutputRoot $ZipName
$Staging  = Join-Path ([System.IO.Path]::GetTempPath()) ("maca-downlist-pack-" + [guid]::NewGuid().ToString('n'))
$OutDir   = Join-Path $Staging $Plugin

# Top-level directories to omit from the zip
$ExcludeDirs = @(
    'license-server',
    'docs',
    'assets',
    'tools',
    '.git',
    'node_modules'
)

# Top-level files to omit
$ExcludeRootFiles = @(
    '.gitattributes',
    '.gitignore',
    '.DS_Store',
    'Thumbs.db',
    'GUIDE.md',
    'compile-languages.ps1',
    'pack-plugin.ps1',
    'publish-org-svn.ps1',
    'publish-org-assets.ps1',
    'setup-maca-downlist-repo.ps1',
    'verify-org-screenshots.ps1',
    'verify-cursor-workspace.ps1',
    'migrate-cursor-chats.ps1',
    'resize-screenshots-for-org.ps1',
    'check-screenshots.ps1',
    'check-screenshot-dims.ps1',
    'fix-cursor-chat-encoding.ps1',
    'maca-downlist.code-workspace',
    'publish-assets-log.txt',
    'README.md',
    $ZipName,
    'smartfiles.zip',
    'mc-smartfiles.zip'
)

$ExcludeLanguagesFiles = @(
    'compile-mo.py',
    'build-pos.ps1',
    'translations.csv',
    'README.md'
)

function Test-ExcludedFile {
    param(
        [string] $RelativePath
    )

    $normalized = $RelativePath -replace '\\', '/'

    if ($normalized -match '(^|/)\.') { return $true }
    if ($normalized -match '(^|/)\.git(/|$)') { return $true }
    if ($normalized -match '(^|/)node_modules(/|$)') { return $true }
    if ($normalized -eq 'includes/class-maca-downlist-updater.php') { return $true }
    if ($normalized -eq 'maca-downlist-commercial.php') { return $true }
    if ($normalized -match '^includes/class-maca-downlist-(pro|license|distribution|storage|comments|access-control|download-log|link-style|upload-limits|thumbnail)\.php$') { return $true }
    if ($normalized -match '^public/js/(comments|video-watch)\.js$') { return $true }
    if ($normalized -match '^templates/part-file-(comments|comment-links|video-panel|video)\.php$') { return $true }
    if ($normalized -match '^admin/views/(page-download-log|page-pro-upgrade|part-settings-license|part-settings-org-extension)\.php$') { return $true }
    if ($normalized -match '\.zip$') { return $true }
    if ($normalized -match '\.(ps1|code-workspace)$') { return $true }
    if ($normalized -match '(^|/)\.DS_Store$') { return $true }
    if ($normalized -match '(^|/)Thumbs\.db$') { return $true }

    if ($normalized -match '^languages/' ) {
        $leaf = Split-Path -Leaf $normalized
        if ($ExcludeLanguagesFiles -contains $leaf) { return $true }
    }

    return $false
}

function Copy-DistributionTree {
    param(
        [string] $SourceDir,
        [string] $DestDir,
        [string] $RelativeBase = ''
    )

    foreach ($item in Get-ChildItem -LiteralPath $SourceDir -Force) {
        $rel = if ($RelativeBase) { "$RelativeBase/$($item.Name)" } else { $item.Name }

        if ($item.PSIsContainer) {
            if (-not $RelativeBase -and ($ExcludeDirs -contains $item.Name)) {
                continue
            }
            if (Test-ExcludedFile -RelativePath $rel) {
                continue
            }
            $target = Join-Path $DestDir $item.Name
            New-Item -ItemType Directory -Path $target -Force | Out-Null
            Copy-DistributionTree -SourceDir $item.FullName -DestDir $target -RelativeBase $rel
        }
        else {
            if (-not $RelativeBase -and ($ExcludeRootFiles -contains $item.Name)) {
                continue
            }
            if (Test-ExcludedFile -RelativePath $rel) {
                continue
            }
            Copy-Item -LiteralPath $item.FullName -Destination (Join-Path $DestDir $item.Name) -Force
        }
    }
}

function Test-VersionSync {
    param(
        [string] $PluginRoot
    )

    $phpPath    = Join-Path $PluginRoot $MainFile
    $readmePath = Join-Path $PluginRoot 'readme.txt'
    $php        = Get-Content -LiteralPath $phpPath -Raw
    $readme     = Get-Content -LiteralPath $readmePath -Raw

    if ($php -notmatch '\* Version:\s+([0-9.]+)') {
        throw "Could not read Version from $MainFile plugin header."
    }
    $headerVersion = $Matches[1].Trim()

    if ($php -notmatch "define\(\s*'MACA_DOWNLIST_VERSION',\s*'([^']+)'\s*\)") {
        throw "Could not read MACA_DOWNLIST_VERSION in $MainFile."
    }
    $constVersion = $Matches[1].Trim()

    if ($readme -notmatch '(?m)^Stable tag:\s+(.+)$') {
        throw 'Could not read Stable tag from readme.txt.'
    }
    $stableTag = $Matches[1].Trim()

    if ($readme -notmatch '(?ms)^== Changelog ==\s+= ([0-9.]+) =') {
        throw 'Could not read latest changelog version from readme.txt.'
    }
    $changelogVersion = $Matches[1].Trim()

    $mismatches = @()
    if ($headerVersion -ne $constVersion) {
        $mismatches += "$MainFile header ($headerVersion) != MACA_DOWNLIST_VERSION ($constVersion)"
    }
    if ($headerVersion -ne $stableTag) {
        $mismatches += "$MainFile header ($headerVersion) != readme Stable tag ($stableTag)"
    }
    if ($headerVersion -ne $changelogVersion) {
        $mismatches += "$MainFile header ($headerVersion) != readme latest changelog ($changelogVersion)"
    }

    if ($mismatches.Count -gt 0) {
        throw ("Version sync failed:`n- " + ($mismatches -join "`n- "))
    }

    $poFiles = Get-ChildItem -LiteralPath (Join-Path $PluginRoot 'languages') -Filter 'maca-downlist-*.po' -ErrorAction SilentlyContinue
    foreach ($po in $poFiles) {
        $poText = Get-Content -LiteralPath $po.FullName -Raw -ErrorAction SilentlyContinue
        if ($poText -match '"Project-Id-Version: maca DownList ([0-9.]+)\\n"') {
            if ($Matches[1] -ne $headerVersion) {
                Write-Warning "$($po.Name): Project-Id-Version $($Matches[1]) (expected $headerVersion)"
            }
        }
    }

    Write-Host "Version sync OK: $headerVersion (header, constant, readme Stable tag, changelog)"
}

function Test-ZipUsesForwardSlashes {
    param(
        [string] $Path
    )

    Add-Type -AssemblyName System.IO.Compression.FileSystem
    $archive = [System.IO.Compression.ZipFile]::OpenRead($Path)
    try {
        $bad = @($archive.Entries | Where-Object { $_.FullName -match '\\' })
        if ($bad.Count -gt 0) {
            $sample = ($bad | Select-Object -First 3 -ExpandProperty FullName) -join ', '
            throw "Zip entry paths use backslashes ($($bad.Count) entries). Example: $sample."
        }

        $hidden = @(
            $archive.Entries |
                Where-Object {
                    $_.FullName -match '(^|/)\.' -and $_.FullName -notmatch '/$'
                }
        )
        if ($hidden.Count -gt 0) {
            $sample = ($hidden | Select-Object -First 5 -ExpandProperty FullName) -join ', '
            throw "Zip contains hidden files not allowed on WordPress.org ($($hidden.Count) entries). Example: $sample."
        }

        $expected = "$Plugin/$MainFile"
        $main = $archive.Entries | Where-Object { $expected -eq $_.FullName }
        if (-not $main) {
            throw "Zip must contain $expected at the root of the archive."
        }
    }
    finally {
        $archive.Dispose()
    }
}

try {
    if (-not (Test-Path -LiteralPath (Join-Path $Root $MainFile))) {
        throw "Run this script from the plugin root ($MainFile not found)."
    }

    Test-VersionSync -PluginRoot $Root

    if (-not (Get-Command tar -ErrorAction SilentlyContinue)) {
        throw 'tar is required (Windows 10+).'
    }

    if (Test-Path -LiteralPath $ZipPath) {
        Remove-Item -LiteralPath $ZipPath -Force
    }

    New-Item -ItemType Directory -Path $OutDir -Force | Out-Null
    Copy-DistributionTree -SourceDir $Root -DestDir $OutDir

    Push-Location -LiteralPath $Staging
    try {
        & tar -a -cf $ZipPath $Plugin
        if ($LASTEXITCODE -ne 0) {
            throw "tar failed with exit code $LASTEXITCODE"
        }
    }
    finally {
        Pop-Location
    }

    Test-ZipUsesForwardSlashes -Path $ZipPath

    $sizeKb = [math]::Round((Get-Item -LiteralPath $ZipPath).Length / 1KB, 1)
    Write-Host "Source:  $Root"
    Write-Host "Created: $ZipPath ($sizeKb KB)"
    Write-Host "Contains: $Plugin/$MainFile (forward slashes verified)"
    Write-Host ""
    Write-Host "On server expect: wp-content/plugins/$Plugin/$MainFile"
}
finally {
    if (Test-Path -LiteralPath $Staging) {
        Remove-Item -LiteralPath $Staging -Recurse -Force -ErrorAction SilentlyContinue
    }
}
