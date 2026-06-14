Add-Type -AssemblyName System.Drawing
$assets = Join-Path $PSScriptRoot 'assets'
foreach ($n in 3, 4, 5) {
    $p = Join-Path $assets "screenshot-$n.png"
    if (-not (Test-Path -LiteralPath $p)) {
        Write-Host "screenshot-$n : MISSING"
        continue
    }
    $img = [System.Drawing.Image]::FromFile((Resolve-Path -LiteralPath $p))
    $hash = (Get-FileHash -LiteralPath $p -Algorithm SHA256).Hash.Substring(0, 12)
    $bytes = (Get-Item -LiteralPath $p).Length
    Write-Host "screenshot-$n : $($img.Width)x$($img.Height)  ${bytes}B  hash=$hash"
    $img.Dispose()
}
