Add-Type -AssemblyName System.Drawing
$local = Join-Path $PSScriptRoot 'assets\screenshot-3.png'
$cdn = Join-Path $env:TEMP 'cdn-screenshot-3.png'
Invoke-WebRequest -Uri 'https://ps.w.org/maca-downlist/assets/screenshot-3.png?rev=3569657' -OutFile $cdn -UseBasicParsing
foreach ($label in @('LOCAL', 'CDN')) {
    $path = if ($label -eq 'LOCAL') { $local } else { $cdn }
    $img = [System.Drawing.Image]::FromFile((Resolve-Path $path))
    $hash = (Get-FileHash $path -Algorithm SHA256).Hash.Substring(0, 12)
    Write-Host "$label : $($img.Width)x$($img.Height)  $((Get-Item $path).Length) bytes  hash=$hash"
    $img.Dispose()
}
