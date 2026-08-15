# Builds dist/realtimelogisticsmoves-deploy.zip: a clean export of the current branch
# with production vendor/ included, ready to upload to Spaceship hosting.
# Run from the repo root:  pwsh tools/build_deploy_package.ps1

$ErrorActionPreference = 'Stop'

$repo  = (git rev-parse --show-toplevel)
$dist  = Join-Path $repo 'dist'
$stage = Join-Path $dist 'build'
$zip   = Join-Path $dist 'realtimelogisticsmoves-deploy.zip'

if (Test-Path $stage) { Remove-Item -Recurse -Force $stage }
New-Item -ItemType Directory -Force $stage | Out-Null

Write-Host "Exporting clean tree from git HEAD..."
$export = Join-Path $dist 'export.zip'
git -C $repo archive --format=zip -o $export HEAD
if ($LASTEXITCODE -ne 0) { throw "git archive failed" }
Expand-Archive -Path $export -DestinationPath $stage
Remove-Item $export

# Laravel needs the storage/bootstrap skeleton to boot; git doesn't track the
# empty dirs, so recreate them in the export (they ship in the zip too).
foreach ($d in @('storage\framework\cache\data', 'storage\framework\sessions',
                 'storage\framework\views', 'storage\logs',
                 'storage\app\public', 'bootstrap\cache')) {
    New-Item -ItemType Directory -Force (Join-Path $stage $d) | Out-Null
}

Write-Host "Installing production dependencies..."
Push-Location $stage
try {
    composer install --no-dev --optimize-autoloader --no-interaction --quiet
    if ($LASTEXITCODE -ne 0) { throw "composer install failed" }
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
