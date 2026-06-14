# Generate .po files from translations.csv
$ErrorActionPreference = 'Stop'
$dir = $PSScriptRoot
$root = Split-Path $dir -Parent
$pluginFile = Join-Path $root 'maca-downlist.php'
$pluginText = Get-Content -LiteralPath $pluginFile -Raw
if ($pluginText -notmatch "define\(\s*'MACA_DOWNLIST_VERSION',\s*'([^']+)'\s*\)") {
    throw "Could not read MACA_DOWNLIST_VERSION from $pluginFile"
}
$pluginVersion = $Matches[1].Trim()
$csv = Import-Csv (Join-Path $dir 'translations.csv') -Encoding UTF8

$locales = @{
    'sv_SE' = 'Swedish'
    'da_DK' = 'Danish'
    'nb_NO' = 'Norwegian Bokmål'
    'fi_FI' = 'Finnish'
    'de_DE' = 'German'
    'fr_FR' = 'French'
    'es_ES' = 'Spanish'
}

function Escape-Po([string]$s) {
    if ($null -eq $s) { return '""' }
    $s = $s -replace '\\', '\\\\' -replace '"', '\"' -replace "`n", '\n'
    return '"' + $s + '"'
}

foreach ($locale in $locales.Keys) {
    $col = $locale.Split('_')[0]
    if ($col -eq 'nb') { $col = 'nb' }
    $path = Join-Path $dir "maca-downlist-$locale.po"
    $plural = if ($locale -eq 'fi_FI') { 'nplurals=2; plural=(n != 1);' } else { 'nplurals=2; plural=(n != 1);' }
    $header = @"
# $($locales[$locale]) translation for maca DownList
msgid ""
msgstr ""
"Project-Id-Version: maca DownList $pluginVersion\n"
"Language: $locale\n"
"MIME-Version: 1.0\n"
"Content-Type: text/plain; charset=UTF-8\n"
"Content-Transfer-Encoding: 8bit\n"
"Plural-Forms: $plural\n"
"X-Generator: maca DownList build-pos.ps1\n"

"@

    $body = New-Object System.Text.StringBuilder
    [void]$body.Append($header)
    foreach ($row in $csv) {
        $msgid = $row.msgid
        $msgstr = $row.$col
        if ($null -eq $msgstr -or '' -eq $msgstr.Trim()) { $msgstr = $row.en }
        [void]$body.AppendLine("msgid $(Escape-Po $msgid)")
        [void]$body.AppendLine("msgstr $(Escape-Po $msgstr)")
        [void]$body.AppendLine('')
    }
    [System.IO.File]::WriteAllText($path, $body.ToString(), [System.Text.UTF8Encoding]::new($false))
    Write-Host "Wrote $path"
}

Write-Host 'PO files generated. Run compile-languages.ps1 for .mo files.'
