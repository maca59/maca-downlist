# Push maca DownList to GitHub (maca59/maca-downlist)
# Prerequisite: create empty public repo at https://github.com/new
#   Name: maca-downlist
#   Do NOT add README, .gitignore, or license (this repo has them)

$ErrorActionPreference = 'Stop'
$PluginRoot = $PSScriptRoot
Set-Location $PluginRoot

if (-not (Get-Command git -ErrorAction SilentlyContinue)) {
    throw 'git not found in PATH'
}

$remoteUrl = 'https://github.com/maca59/maca-downlist.git'

if (-not (git rev-parse --verify HEAD 2>$null)) {
    git add -A
    git commit -m "$(cat <<'EOF'
Initial public source for maca DownList (WordPress.org free plugin).

Matches the directory package for wordpress.org/plugins/maca-downlist/.
EOF
)"
}

$branch = git branch --show-current
if ($branch -ne 'main') {
    git branch -M main
}

$remotes = git remote
if ($remotes -notcontains 'origin') {
    git remote add origin $remoteUrl
    Write-Host "Added remote: $remoteUrl"
} else {
    git remote set-url origin $remoteUrl
}

Write-Host ''
Write-Host 'Pushing to GitHub...' -ForegroundColor Cyan
git push -u origin main

Write-Host ''
Write-Host 'Done: https://github.com/maca59/maca-downlist' -ForegroundColor Green
