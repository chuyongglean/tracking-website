"""Re-letter the three brand photos for a new client of this repo.

The previous client's name is painted into the pixels of hero/motion-2,
feature/container-hoist and feature/freight-road, and no template grep will
find it. The three *-cleaned.png plates beside this script are those photos
with the lettering removed (done once, by column interpolation on the
corrugated containers and diffusion fill on the smooth truck cab). This script
measures the current lettering's baseline and x-height lines on the images in
temp/custom/images, renders the new name flat, and maps it onto the plates
through the same quad so it inherits the real perspective, then writes the
jpg/png + webp + avif variants back.

Usage, from anywhere:  python tools/relettering/letter.py           (preview only)
                       python tools/relettering/letter.py --write   (write into temp/custom/images)
Previews and debug overlays land in <temp>/relettering. Needs Pillow >= 11
(avif) and numpy. Edit the text, fonts, colours and x-extents at the bottom.
"""
import os, sys, math, tempfile
import numpy as np
from PIL import Image, ImageDraw, ImageFont, ImageFilter

S = os.path.dirname(os.path.abspath(__file__))
REPO = os.path.abspath(os.path.join(S, os.pardir, os.pardir))
OUT = os.path.join(tempfile.gettempdir(), "relettering")
os.makedirs(OUT, exist_ok=True)
IMG = os.path.join(REPO, "temp", "custom", "images")
FONTS = r"C:\Windows\Fonts"

NAVY = (30, 58, 138)
ACCENT = (37, 99, 235)  # accent-600 of the current brand (blue, #2563eb)


def ransac_line(xs, ys, tol=2.5, iters=4000, seed=1):
    rng = np.random.default_rng(seed)
    xs = np.asarray(xs, float); ys = np.asarray(ys, float)
    best = None; best_n = -1
    n = len(xs)
    for _ in range(iters):
        i, j = rng.choice(n, 2, replace=False)
        if xs[i] == xs[j]:
            continue
        m = (ys[j] - ys[i]) / (xs[j] - xs[i]); b = ys[i] - m * xs[i]
        r = np.abs(ys - (m * xs + b))
        cnt = int((r < tol).sum())
        if cnt > best_n:
            best_n = cnt; best = (m, b)
    m, b = best
    inl = np.abs(ys - (m * xs + b)) < tol
    m, b = np.polyfit(xs[inl], ys[inl], 1)
    return m, b, int(inl.sum()), n


def measure(img, box, mask_fn, debug_name):
    """Return (xheight_line, base_line) as (m,b) pairs in full-image coords."""
    x0, y0, x1, y1 = box
    a = np.asarray(img.convert("RGB")).astype(int)
    sub = a[y0:y1, x0:x1]
    m = mask_fn(sub)
    cols = np.where(m.any(axis=0))[0]
    tops = []; bots = []
    for c in cols:
        ys = np.where(m[:, c])[0]
        tops.append((c + x0, ys.min() + y0)); bots.append((c + x0, ys.max() + y0))
    tx, ty = zip(*tops); bx, by = zip(*bots)
    xh = ransac_line(tx, ty); bl = ransac_line(bx, by)
    print(f"{debug_name}: cols={len(cols)} xheight m={xh[0]:.4f} b={xh[1]:.1f} inl={xh[2]}/{xh[3]}  "
          f"baseline m={bl[0]:.4f} b={bl[1]:.1f} inl={bl[2]}/{bl[3]}  ink x {min(tx)}..{max(tx)}")
    dbg = img.convert("RGB").copy(); d = ImageDraw.Draw(dbg)
    for (mm, bb), col in ((xh[:2], (0, 255, 0)), (bl[:2], (0, 128, 255))):
        d.line([(x0 - 100, mm * (x0 - 100) + bb), (x1 + 100, mm * (x1 + 100) + bb)], fill=col, width=2)
    d.rectangle(box, outline=(255, 255, 0))
    dbg.crop((x0 - 150, y0 - 120, x1 + 150, y1 + 120)).save(os.path.join(OUT, f"dbg-{debug_name}-measure.png"))
    return xh[:2], bl[:2], (min(tx), max(tx))


def find_coeffs(pa, pb):
    """pa: 4 points in output image, pb: matching 4 points in the source."""
    M = []
    for p1, p2 in zip(pa, pb):
        M.append([p1[0], p1[1], 1, 0, 0, 0, -p2[0] * p1[0], -p2[0] * p1[1]])
        M.append([0, 0, 0, p1[0], p1[1], 1, -p2[1] * p1[0], -p2[1] * p1[1]])
    A = np.array(M, float); B = np.array(pb, float).reshape(8)
    return np.linalg.solve(A, B)


def load_font(name, size, variation=None):
    f = ImageFont.truetype(os.path.join(FONTS, name), size)
    if variation:
        try:
            f.set_variation_by_axes(variation)
        except Exception as e:
            print("variation failed:", e)
    return f


def render_flat(text, font, squash=1.0, pad=40):
    """White text on transparent, returns (rgba, ink_l, ink_r, y_xheight, y_base)."""
    l, t, r, b = font.getbbox(text, anchor="ls")
    xl, xt, xr, xb = font.getbbox("x", anchor="ls")
    W = int((r - l) + 2 * pad); H = int((b - t) + 2 * pad)
    im = Image.new("RGBA", (W, H), (0, 0, 0, 0))
    d = ImageDraw.Draw(im)
    ox = pad - l; oy = pad - t
    d.text((ox, oy), text, font=font, fill=(255, 255, 255, 255), anchor="ls")
    ink = im.getchannel("A").getbbox()
    y_base = oy; y_x = oy + xt
    if squash != 1.0:
        im = im.resize((int(W * squash), H), Image.LANCZOS)
        ink = im.getchannel("A").getbbox()
    return im, ink[0], ink[2], y_x, y_base


def fit_span(font, squash, text, ref_text, xl, xr):
    """x-extents for text that keep the letter proportions ref_text had at xl..xr.

    The quad stretches whatever ink it is given to fill xl..xr, so a shorter
    name dropped into the old extents would come out wide. Scale the span by the
    ratio of natural widths and keep its centre.
    """
    def width(t):
        _, l, r, _, _ = render_flat(t, font, squash)
        return r - l
    half = (xr - xl) * width(text) / width(ref_text) / 2
    mid = (xl + xr) / 2
    return round(mid - half), round(mid + half)


def paint_perspective(plate, flat, ink_l, ink_r, y_x, y_base, xl, xr, xh_line, bl_line,
                      soften=0.8, alpha_gain=1.0, shade=True, shade_radius=25, shade_strength=0.45):
    """Map the flat text so its x-height/baseline land on the measured lines at xl..xr."""
    mx, bx = xh_line; mb, bb = bl_line
    dst = [(xl, mx * xl + bx), (xr, mx * xr + bx), (xr, mb * xr + bb), (xl, mb * xl + bb)]
    src = [(ink_l, y_x), (ink_r, y_x), (ink_r, y_base), (ink_l, y_base)]
    coeffs = find_coeffs(dst, src)
    warped = flat.transform(plate.size, Image.PERSPECTIVE, coeffs, Image.BICUBIC)
    a = np.asarray(warped.getchannel("A")).astype(float) / 255.0
    if soften:
        a = np.asarray(Image.fromarray((a * 255).astype(np.uint8)).filter(ImageFilter.GaussianBlur(soften))).astype(float) / 255.0
    a = np.clip(a * alpha_gain, 0, 1)
    p = np.asarray(plate.convert("RGB")).astype(float)
    paint = np.full_like(p, 242.0)
    if shade:
        lum = p.mean(axis=2)
        blur = np.asarray(Image.fromarray(lum.astype(np.uint8)).filter(ImageFilter.GaussianBlur(shade_radius))).astype(float) + 1.0
        ratio = np.clip(lum / blur, 0.55, 1.35)
        factor = 1.0 - shade_strength + shade_strength * ratio
        paint = np.clip(paint * factor[..., None], 0, 255)
    out = p * (1 - a[..., None]) + paint * a[..., None]
    return Image.fromarray(out.astype(np.uint8)), dst


def save_variants(rgb_or_rgba, base_path, ext, jpg_q=88, webp_q=82, avif_q=62, palette_png=False):
    im = rgb_or_rgba
    if ext == "jpg":
        im.convert("RGB").save(base_path + ".jpg", quality=jpg_q, optimize=True, progressive=True, subsampling=2)
    else:
        if palette_png:
            q = im.convert("RGBA").quantize(colors=256, method=Image.Quantize.FASTOCTREE)
            q.save(base_path + ".png", optimize=True)
            chk = Image.open(base_path + ".png").convert("RGBA")
            print("  png alpha extrema:", chk.getchannel("A").getextrema())
        else:
            im.save(base_path + ".png", optimize=True)
    im.save(base_path + ".webp", quality=webp_q, method=6)
    im.save(base_path + ".avif", quality=avif_q, speed=4)
    for e in ("jpg" if ext == "jpg" else "png", "webp", "avif"):
        print(f"  {os.path.basename(base_path)}.{e}: {os.path.getsize(base_path + '.' + e)} bytes")


def white_on_red(sub):
    return (sub[..., 1] > 165) & (sub[..., 2] > 165) & (sub[..., 0] > 190)


def do_hero(text, font, squash, xl, xr, out=True):
    cur = Image.open(os.path.join(IMG, "hero", "motion-2.jpg"))
    xh, bl, ink = measure(cur, (600, 370, 1320, 600), white_on_red, "hero")
    plate = Image.open(os.path.join(S, "hero-cleaned.png")).convert("RGB")
    flat, il, ir, yx, yb = render_flat(text, font, squash)
    res, dst = paint_perspective(plate, flat, il, ir, yx, yb, xl, xr, xh, bl,
                                 soften=0.9, shade=True, shade_radius=20, shade_strength=0.5)
    print("hero quad:", [(round(x), round(y)) for x, y in dst])
    res.save(os.path.join(OUT, "hero-new.png"))
    res.crop((350, 250, 1450, 750)).save(os.path.join(OUT, "hero-new-crop.png"))
    if out:
        save_variants(res, os.path.join(IMG, "hero", "motion-2"), "jpg")
    return res


def do_ch(text, font, squash, xl, xr, out=True):
    cur = Image.open(os.path.join(IMG, "feature", "container-hoist.png")).convert("RGBA")
    alpha = cur.getchannel("A")
    xh, bl, ink = measure(cur, (300, 350, 900, 560), white_on_red, "ch")
    plate = Image.open(os.path.join(S, "ch-cleaned.png")).convert("RGB")
    flat, il, ir, yx, yb = render_flat(text, font, squash)
    res, dst = paint_perspective(plate, flat, il, ir, yx, yb, xl, xr, xh, bl,
                                 soften=0.5, shade=True, shade_radius=18, shade_strength=0.55)
    print("ch quad:", [(round(x), round(y)) for x, y in dst])
    rgba = res.convert("RGBA"); rgba.putalpha(alpha)
    rgba.save(os.path.join(OUT, "ch-new.png"))
    rgba.crop((100, 300, 1150, 650)).save(os.path.join(OUT, "ch-new-crop.png"))
    if out:
        save_variants(rgba, os.path.join(IMG, "feature", "container-hoist"), "png", palette_png=True)
    return rgba


def do_truck(top, bottom, out=True):
    """Cab door: two lines, each a list of (text, colour) runs set side by side."""
    cur = Image.open(os.path.join(IMG, "feature", "freight-road.jpg")).convert("RGB")
    a = np.asarray(cur).astype(int)
    sub = a[520:640, 240:460]
    m = (np.abs(sub[..., 0] - sub[..., 1]) > 40) | (np.abs(sub[..., 1] - sub[..., 2]) > 40)
    ys, xs = np.where(m)
    print(f"truck old ink bbox: x {xs.min()+240}..{xs.max()+240}  y {ys.min()+520}..{ys.max()+520}")
    plate = Image.open(os.path.join(S, "fr-cleaned.png")).convert("RGB")
    layer = Image.new("RGBA", plate.size, (0, 0, 0, 0))
    d = ImageDraw.Draw(layer)
    # 31 rather than the siblings' 33: "logistics" set at 33 sits close to
    # the longest line before it and 33 would carry it onto the door seam.
    f1 = load_font("segoeuib.ttf", 31)
    f2 = load_font("segoeuib.ttf", 31)
    x0 = 266
    for y, runs, font in ((574, top, f1), (607, bottom, f2)):
        x = x0
        for text, colour in runs:
            d.text((x, y), text, font=font, fill=colour + (255,), anchor="ls")
            x += d.textlength(text + " ", font=font)
    ink = layer.getchannel("A").getbbox()
    print("truck new ink bbox:", ink)
    layer = layer.filter(ImageFilter.GaussianBlur(0.6))
    res = Image.alpha_composite(plate.convert("RGBA"), layer).convert("RGB")
    res.save(os.path.join(OUT, "fr-new.png"))
    res.crop((150, 480, 600, 700)).resize((900, 440), Image.LANCZOS).save(os.path.join(OUT, "fr-new-zoom.png"))
    if out:
        save_variants(res, os.path.join(IMG, "feature", "freight-road"), "jpg")
    return res


if __name__ == "__main__":
    out = "--write" in sys.argv
    # Bahnschrift is a variable font: axes are (weight, width). Condensed semibold
    # reads like real container livery; fall back to squashed Arial if it fails.
    try:
        fh = load_font("bahnschrift.ttf", 150, variation=[560, 80])
        fc = load_font("bahnschrift.ttf", 150, variation=[560, 80])
        sq = 1.0
    except Exception as e:
        print("bahnschrift failed", e)
        fh = fc = load_font("arial.ttf", 150); sq = 0.7
    # The x-extents were set by eye for "express easy shipments"; fit_span keeps
    # that lettering's proportions and centre for whatever name replaces it.
    name, ref = "logistics experts mail", "express easy shipments"
    do_hero(name, fh, sq, *fit_span(fh, sq, name, ref, 440, 1290), out)
    do_ch(name, fc, sq, *fit_span(fc, sq, name, ref, 150, 1090), out)
    # Same reading order as the wordmark: "logistics" on top in navy, the
    # accent on "experts mail" under it. The whole name on one
    # line would run past the door seam.
    do_truck([("logistics", NAVY)], [("experts", ACCENT), ("mail", ACCENT)], out)
