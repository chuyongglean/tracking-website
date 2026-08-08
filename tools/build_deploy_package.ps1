# Builds dist/pacificstarship-deploy.zip: a clean export of the current branch
# with production vendor/ included, ready to upload to Spaceship hosting.
# Run from the repo root:  pwsh tools/build_deploy_package.ps1

$ErrorActionPreference = 'Stop'

$repo  = (git rev-parse --show-toplevel)
$dist  = Join-Path $repo 'dist'
$stage = Join-Path $dist 'build'
$zip   = Join-Path $dist 'pacificstarship-deploy.zip'

if (Test-Path $stage) { Remove-Item -Recurse -Force $stage }
New-Item -ItemType Directory -Force $stage | Out-Null

Write-Host "Exporting clean tree from git HEAD..."
$tar = Join-Path $dist 'export.tar'
git -C $repo archive --format=tar -o $tar HEAD
tar -xf $tar -C $stage
Remove-Item $tar

Write-Host "Installing production dependencies..."
Push-Location $stage
try {
    composer install --no-dev --optimize-autoloader --no-interaction --quiet
} finally {
    Pop-Location
}

# Not needed on the server.
foreach ($p in @('tests', 'tools', 'dash\js\setting-demo.js', 'dash\js\setting-demo2.js')) {
    $full = Join-Path $stage $p
    if (Test-Path $full) { Remove-Item -Recurse -Force $full }
}

Write-Host "Zipping..."
if (Test-Path $zip) { Remove-Item -Force $zip }
Compress-Archive -Path (Join-Path $stage '*') -DestinationPath $zip
Remove-Item -Recurse -Force $stage

$size = [math]::Round((Get-Item $zip).Length / 1MB, 1)
Write-Host "Done: $zip ($size MB)"
