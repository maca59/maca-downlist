# Resize screenshot PNGs to 1200x900 (WordPress.org recommended) before SVN publish.
param(
    [int[]] $Numbers = @(3, 4, 5),
    [switch] $InPlace
)

Add-Type -AssemblyName System.Drawing

$assets = Join-Path $PSScriptRoot 'assets'
$targetW = 1200
$targetH = 900

foreach ($n in $Numbers) {
    $src = Join-Path $assets "screenshot-$n.png"
    if (-not (Test-Path -LiteralPath $src)) {
        Write-Warning "Missing $src"
        continue
    }

    $img = [System.Drawing.Image]::FromFile((Resolve-Path -LiteralPath $src))
    if ($img.Width -eq $targetW -and $img.Height -eq $targetH) {
        Write-Host "screenshot-$n : already ${targetW}x${targetH}"
        $img.Dispose()
        continue
    }

    $bmp = New-Object System.Drawing.Bitmap $targetW, $targetH
    $g = [System.Drawing.Graphics]::FromImage($bmp)
    $g.InterpolationMode = [System.Drawing.Drawing2D.InterpolationMode]::HighQualityBicubic
    $g.PixelOffsetMode = [System.Drawing.Drawing2D.PixelOffsetMode]::HighQuality
    $g.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::HighQuality
    $g.DrawImage($img, 0, 0, $targetW, $targetH)
    $g.Dispose()
    $img.Dispose()

    $backup = Join-Path $assets "screenshot-$n-original.png"
    if (-not (Test-Path -LiteralPath $backup)) {
        Copy-Item -LiteralPath $src -Destination $backup -Force
        Write-Host "Backup: assets\screenshot-$n-original.png"
    }

    $dest = if ($InPlace) { $src } else { Join-Path $assets "screenshot-$n-org.png" }
    $bmp.Save($dest, [System.Drawing.Imaging.ImageFormat]::Png)
    $bmp.Dispose()

    if (-not $InPlace) {
        Copy-Item -LiteralPath $dest -Destination $src -Force
    }

    Write-Host "screenshot-$n : resized to ${targetW}x${targetH}"
}
