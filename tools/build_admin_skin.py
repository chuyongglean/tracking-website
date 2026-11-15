"""Build an admin colour skin for a new client of this repo.

settings.website_theme names a file in TWO directories, dash/css/ (the admin
panel, via layouts/app.blade.php and app1.blade.php) and
themes/purposeTheme/assets/css/ (the dash layout), so a skin has to exist in
both or half the panel renders unstyled. Both stock sources are emerald:
dash/css/atlantis.min.css and themes/purposeTheme/assets/css/blue.css.

This swaps the whole Tailwind emerald scale for another Tailwind scale, as hex
and as the rgb()/rgba() triplets the glows use (a hex-only sweep leaves the
shadows green), in a single pass so no value is replaced twice. It writes
<name>.css into both directories and a hue-shifted picker swatch
dash/images/<name>.png. The picker entry in
livewire/admin/theme-display.blade.php and website_theme in the two SQL files
are still edited by hand.

Usage, from anywhere:
    python tools/build_admin_skin.py violet
    python tools/build_admin_skin.py red --check   (rebuild red.css in memory and
                                                   compare it with the committed one)
Needs Pillow for the swatch.
"""
import os, re, sys, colorsys

REPO = os.path.abspath(os.path.join(os.path.dirname(os.path.abspath(__file__)), os.pardir))
SOURCES = [
    (os.path.join("dash", "css", "atlantis.min.css"), os.path.join("dash", "css")),
    (os.path.join("themes", "purposeTheme", "assets", "css", "blue.css"),
     os.path.join("themes", "purposeTheme", "assets", "css")),
]
SWATCH_SRC = os.path.join("dash", "images", "red.png")  # red-dominant, so one hue turn lands it

STEPS = (50, 100, 200, 300, 400, 500, 600, 700, 800, 900, 950)
SCALES = {
    "emerald": "ecfdf5 d1fae5 a7f3d0 6ee7b7 34d399 10b981 059669 047857 065f46 064e3b 022c22",
    "red":     "fef2f2 fee2e2 fecaca fca5a5 f87171 ef4444 dc2626 b91c1c 991b1b 7f1d1d 450a0a",
    "orange":  "fff7ed ffedd5 fed7aa fdba74 fb923c f97316 ea580c c2410c 9a3412 7c2d12 431407",
    "amber":   "fffbeb fef3c7 fde68a fcd34d fbbf24 f59e0b d97706 b45309 92400e 78350f 451a03",
    "violet":  "f5f3ff ede9fe ddd6fe c4b5fd a78bfa 8b5cf6 7c3aed 6d28d9 5b21b6 4c1d95 2e1065",
    "purple":  "faf5ff f3e8ff e9d5ff d8b4fe c084fc a855f7 9333ea 7e22ce 6b21a8 581c87 3b0764",
    # Tailwind blue with 400 lightened to 7cb8fc, so navy text on it is 5.0:1.
    # Named azure, not blue: themes/purposeTheme/assets/css/blue.css is the
    # stock emerald file this script reads as its source, and the admin
    # layouts remap a website_theme of blue.css to atlantis.min.css (green).
    "azure":   "eff6ff dbeafe bfdbfe 93c5fd 7cb8fc 3b82f6 2563eb 1d4ed8 1e40af 1e3a8a 172554",
    # Gold sits one step deeper than Tailwind yellow from 400 up: the admin puts
    # white text on 600 (and on 400 in the sidebar), and stock yellow-600 is
    # only 2.9:1 under white. 600 #a16207 is 4.9:1, 700 #854d0e 7.3:1.
    "gold":    "fefce8 fef9c3 fef08a fde047 ca8a04 ca8a04 a16207 854d0e 713f12 422006 2a1503",
    "rose":    "fff1f2 ffe4e6 fecdd3 fda4af fb7185 f43f5e e11d48 be123c 9f1239 881337 4c0519",
    # 600 is 0279b8, not stock 0284c7: white text on the stock step is 4.1:1, and
    # the skin should land on the same accent-600 as the public site (4.7:1).
    "sky":     "f0f9ff e0f2fe bae6fd 7dd3fc 38bdf8 0ea5e9 0279b8 0369a1 075985 0c4a6e 082f49",
    # 600 is 0e8278, not stock 0d9488: white text on the stock step is
    # 3.7:1, and the skin should land on the same accent-600 as the public
    # site (4.7:1).
    "teal":    "f0fdfa ccfbf1 99f6e4 5eead4 2dd4bf 14b8a6 0e8278 0f766e 115e59 134e4a 042f2e",
}
SCALES = {k: dict(zip(STEPS, v.split())) for k, v in SCALES.items()}


def rgb(h):
    return tuple(int(h[i:i + 2], 16) for i in (0, 2, 4))


def recolour(css, target):
    src, dst = SCALES["emerald"], SCALES[target]
    hex_map = {src[s]: dst[s] for s in STEPS}
    trip_map = {rgb(src[s]): rgb(dst[s]) for s in STEPS}

    def hex_sub(m):
        new = hex_map.get(m.group(1).lower())
        return "#" + new if new else m.group(0)

    def trip_sub(m):
        key = (int(m.group(2)), int(m.group(4)), int(m.group(6)))
        new = trip_map.get(key)
        if not new:
            return m.group(0)
        return f"{m.group(1)}{new[0]}{m.group(3)}{new[1]}{m.group(5)}{new[2]}"

    css = re.sub(r"#([0-9a-fA-F]{6})\b", hex_sub, css)
    return re.sub(r"(rgba?\(\s*)(\d+)(\s*,\s*)(\d+)(\s*,\s*)(\d+)", trip_sub, css)


def read(path):
    with open(os.path.join(REPO, path), encoding="utf-8", newline="") as f:
        return f.read()


def swatch(target):
    from PIL import Image
    im = Image.open(os.path.join(REPO, SWATCH_SRC)).convert("RGBA")
    h_from = colorsys.rgb_to_hsv(*[c / 255 for c in rgb(SCALES["red"][600])])[0]
    h_to = colorsys.rgb_to_hsv(*[c / 255 for c in rgb(SCALES[target][600])])[0]
    shift = round((h_to - h_from) % 1.0 * 256) % 256
    alpha = im.getchannel("A")
    h, s, v = im.convert("RGB").convert("HSV").split()
    h = h.point(lambda x: (x + shift) % 256)
    out = Image.merge("HSV", (h, s, v)).convert("RGB").convert("RGBA")
    out.putalpha(alpha)
    dest = os.path.join(REPO, "dash", "images", f"{target}.png")
    out.save(dest, optimize=True)
    print(f"  {os.path.relpath(dest, REPO)}  (hue turned {shift}/256)")


def main():
    if len(sys.argv) < 2 or sys.argv[1] not in SCALES or sys.argv[1] == "emerald":
        sys.exit("usage: build_admin_skin.py <" + "|".join(k for k in SCALES if k != "emerald") + "> [--check]")
    target, check = sys.argv[1], "--check" in sys.argv
    ok = True
    for src, out_dir in SOURCES:
        built = recolour(read(src), target)
        dest = os.path.join(out_dir, f"{target}.css")
        if check:
            same = os.path.exists(os.path.join(REPO, dest)) and built == read(dest)
            ok &= same
            print(f"  {dest}: {'identical' if same else 'DIFFERS'}")
        else:
            with open(os.path.join(REPO, dest), "w", encoding="utf-8", newline="") as f:
                f.write(built)
            print(f"  {dest}  ({len(built)} bytes)")
    if check:
        sys.exit(0 if ok else 1)
    swatch(target)


if __name__ == "__main__":
    main()
