# Regenerates the raster brand assets from the committed SVG wordmarks:
#
#   temp/custom/images/logo.png        230x62 transparent  (light-background lockup)
#   temp/custom/images/favicon.png     512x512 opaque      (badge monogram)
#   temp/custom/images/favicon-64.png  64x64 opaque
#   favicon.ico                        16/32/48/64 PNG-in-ICO
#
# Run from the repo root after editing either wordmark:
#   pwsh tools/build_brand_images.ps1
#
# Rasterising is done with headless Chrome so the SVG text is laid out by a real
# browser; there is no npm/ImageMagick dependency.

$ErrorActionPreference = 'Stop'
Add-Type -AssemblyName System.Drawing

$repo = (git rev-parse --show-toplevel)
$img  = Join-Path $repo 'temp/custom/images'
$tmp  = Join-Path ([IO.Path]::GetTempPath()) ("brand_" + [guid]::NewGuid().ToString('N'))
New-Item -ItemType Directory -Force $tmp | Out-Null

$chrome = @(
    "$env:ProgramFiles\Google\Chrome\Application\chrome.exe",
    "${env:ProgramFiles(x86)}\Google\Chrome\Application\chrome.exe",
    "$env:ProgramFiles\Microsoft\Edge\Application\msedge.exe"
) | Where-Object { Test-Path $_ } | Select-Object -First 1
if (-not $chrome) { throw "Need Chrome or Edge installed to rasterise the SVGs." }

function Invoke-Shot([string]$Html, [int]$W, [int]$H, [string]$Out, [switch]$Transparent) {
    $page = Join-Path $tmp ([IO.Path]::GetRandomFileName() + '.html')
    [IO.File]::WriteAllText($page, $Html)
    $bg = if ($Transparent) { '--default-background-color=00000000' } else { '--default-background-color=ffffffff' }
    # Chrome logs harmless warnings to stderr. Under Windows PowerShell 5.1 (which
    # this script needs: PowerShell 7 does not resolve the [Drawing.*] type names)
    # a native command's stderr becomes an error record and 'Stop' would abort on
    # it, so relax it here; success is judged by the screenshot existing.
    $prev = $ErrorActionPreference; $ErrorActionPreference = 'Continue'
    try {
        if (Test-Path $Out) { Remove-Item $Out -Force }
        & $chrome --headless --disable-gpu --hide-scrollbars --force-device-scale-factor=1 `
            $bg "--screenshot=$Out" "--window-size=$W,$H" `
            ("file:///" + $page.Replace('\', '/')) 2>$null | Out-Null
    } finally { $ErrorActionPreference = $prev }
    if (-not (Test-Path $Out)) { throw "Chrome produced no screenshot for $Out" }
}

# --- favicon mark ------------------------------------------------------------
# An "LE" monogram on transparency, so the mark takes the colour of whatever tab
# strip or panel it lands on rather than carrying its own badge.
#
# Transparency forces a single fill. A two-tone split (one glyph white, one navy)
# does not survive it: white disappears on a light tab strip and navy on a dark
# one. #3b82f6 (blue-500) is the step that holds against both, at 3.7:1 on a
# white tab and 4.4:1 on a dark #202124 strip. The site's own accent-600
# (#2563eb) is tuned for white text and drops to 3.1:1 on the dark strip, so
# the split is dropped rather than made illegible. It was invisible at 16px
# anyway, which is the size that actually matters here. The glyphs are set
# large because there is no badge for them to sit inside.
$badge = @'
<!doctype html><meta charset="utf-8">
<style>
  html,body{margin:0;padding:0;width:512px;height:512px;overflow:hidden;background:transparent}
  .b{width:512px;height:512px;display:flex;align-items:center;justify-content:center}
  .m{font-family:Inter,'Segoe UI',Helvetica,Arial,sans-serif;font-weight:800;
     font-style:italic;font-size:290px;letter-spacing:-16px;line-height:1;
     transform:translate(-18px,-10px);color:#a16207}
</style>
<div class="b"><div class="m"><span>L</span><span>E</span></div></div>
'@
$faviconPng = Join-Path $img 'favicon.png'
Invoke-Shot -Html $badge -W 512 -H 512 -Out $faviconPng -Transparent

# --- light-background lockup -------------------------------------------------
# Rendered oversized on transparency, then trimmed to ink and fitted to 230x62
# so the PNG matches whatever the SVG currently says.
$svg = [IO.File]::ReadAllText((Join-Path $img 'logo.svg'))
$lockupHtml = @"
<!doctype html><meta charset="utf-8">
<style>html,body{margin:0;padding:0;background:transparent}
svg{display:block;width:1200px;height:384px}</style>
$svg
"@
$rawLogo = Join-Path $tmp 'logo_raw.png'
Invoke-Shot -Html $lockupHtml -W 1200 -H 384 -Out $rawLogo -Transparent

function Get-InkBounds([System.Drawing.Bitmap]$Bmp) {
    $l = $Bmp.Width; $t = $Bmp.Height; $r = -1; $b = -1
    $data = $Bmp.LockBits(
        (New-Object Drawing.Rectangle 0, 0, $Bmp.Width, $Bmp.Height),
        [Drawing.Imaging.ImageLockMode]::ReadOnly,
        [Drawing.Imaging.PixelFormat]::Format32bppArgb)
    try {
        $bytes = New-Object byte[] ($data.Stride * $Bmp.Height)
        [Runtime.InteropServices.Marshal]::Copy($data.Scan0, $bytes, 0, $bytes.Length)
        for ($y = 0; $y -lt $Bmp.Height; $y++) {
            $row = $y * $data.Stride
            for ($x = 0; $x -lt $Bmp.Width; $x++) {
                if ($bytes[$row + $x * 4 + 3] -gt 8) {   # alpha
                    if ($x -lt $l) { $l = $x }; if ($x -gt $r) { $r = $x }
                    if ($y -lt $t) { $t = $y }; if ($y -gt $b) { $b = $y }
                }
            }
        }
    } finally { $Bmp.UnlockBits($data) }
    if ($r -lt 0) { throw "Rasterised lockup is empty - check logo.svg" }
    New-Object Drawing.Rectangle $l, $t, ($r - $l + 1), ($b - $t + 1)
}

$src  = [Drawing.Bitmap]::FromFile($rawLogo)
try {
    $ink = Get-InkBounds $src
    $outW = 230; $outH = 62
    $scale = [Math]::Min($outW / $ink.Width, $outH / $ink.Height)
    $w = [int][Math]::Round($ink.Width * $scale)
    $h = [int][Math]::Round($ink.Height * $scale)
    $dst = New-Object Drawing.Bitmap $outW, $outH, ([Drawing.Imaging.PixelFormat]::Format32bppArgb)
    $g = [Drawing.Graphics]::FromImage($dst)
    try {
        $g.Clear([Drawing.Color]::Transparent)
        $g.InterpolationMode = [Drawing.Drawing2D.InterpolationMode]::HighQualityBicubic
        $g.PixelOffsetMode  = [Drawing.Drawing2D.PixelOffsetMode]::HighQuality
        $g.DrawImage($src,
            (New-Object Drawing.Rectangle ([int](($outW - $w) / 2)), ([int](($outH - $h) / 2)), $w, $h),
            $ink, [Drawing.GraphicsUnit]::Pixel)
    } finally { $g.Dispose() }
    $dst.Save((Join-Path $img 'logo.png'), [Drawing.Imaging.ImageFormat]::Png)
    $dst.Dispose()
} finally { $src.Dispose() }

# --- favicon downscales + ICO ------------------------------------------------
function Resize-Png([string]$From, [int]$Size, [string]$To) {
    $s = [Drawing.Bitmap]::FromFile($From)
    try {
        $d = New-Object Drawing.Bitmap $Size, $Size, ([Drawing.Imaging.PixelFormat]::Format32bppArgb)
        $g = [Drawing.Graphics]::FromImage($d)
        try {
            $g.InterpolationMode = [Drawing.Drawing2D.InterpolationMode]::HighQualityBicubic
            $g.PixelOffsetMode  = [Drawing.Drawing2D.PixelOffsetMode]::HighQuality
            $g.DrawImage($s, (New-Object Drawing.Rectangle 0, 0, $Size, $Size))
        } finally { $g.Dispose() }
        $d.Save($To, [Drawing.Imaging.ImageFormat]::Png)
        $d.Dispose()
    } finally { $s.Dispose() }
}

Resize-Png $faviconPng 64 (Join-Path $img 'favicon-64.png')

# PNG-in-ICO: 16px is what the browser tab actually shows, so ship it explicitly
# rather than letting the tab downscale the 64px entry.
$sizes = @(16, 32, 48, 64)
$blobs = foreach ($s in $sizes) {
    $p = Join-Path $tmp "ico_$s.png"
    Resize-Png $faviconPng $s $p
    , [IO.File]::ReadAllBytes($p)
}
$ms = New-Object IO.MemoryStream
$bw = New-Object IO.BinaryWriter $ms
try {
    $bw.Write([uint16]0); $bw.Write([uint16]1); $bw.Write([uint16]$sizes.Count)
    $offset = 6 + 16 * $sizes.Count
    for ($i = 0; $i -lt $sizes.Count; $i++) {
        $s = $sizes[$i]
        $bw.Write([byte]($(if ($s -ge 256) { 0 } else { $s })))   # width
        $bw.Write([byte]($(if ($s -ge 256) { 0 } else { $s })))   # height
        $bw.Write([byte]0)                                        # palette
        $bw.Write([byte]0)                                        # reserved
        $bw.Write([uint16]1)                                      # colour planes
        $bw.Write([uint16]32)                                     # bits per pixel
        $bw.Write([uint32]$blobs[$i].Length)
        $bw.Write([uint32]$offset)
        $offset += $blobs[$i].Length
    }
    foreach ($b in $blobs) { $bw.Write($b) }
    $bw.Flush()
    [IO.File]::WriteAllBytes((Join-Path $repo 'favicon.ico'), $ms.ToArray())
} finally { $bw.Dispose(); $ms.Dispose() }

Remove-Item -Recurse -Force $tmp
Write-Host "Brand images regenerated from logo.svg / logo-light.svg."
