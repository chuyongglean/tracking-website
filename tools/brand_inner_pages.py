"""Move the inner public pages from the template's stock blue to the brand accent.

The home page, FAQ and nav were built on the `accent` scale, so a rebrand
recolours them by editing one block in layouts/base.blade.php. Every other
public page (about, services, contact, the tracking form and result, quote,
the clearance payment pages) was written against `primary-500/600/700`, which
is Tailwind blue, or against raw `blue-*` / `indigo-*`. They stayed stock blue
through every rebrand of this repo. This rewrites those utilities to `accent`,
once. After it has run, those pages follow the accent block like the rest, so
the next rebrand does not need this script again; it is kept as the record of
the rules and for any page added later in the old style.

Rules (N is the Tailwind step). The ratios below are this brand's teal; the
rules themselves hold for any accent whose 600 is tuned for white text:
  primary-900                 kept. Navy is structure: nav, footers, scrims.
  50..400                     accent-N   (tints, light text on dark bands)
  500                         accent-600 (white on accent-500 is 2.5:1, on 600 4.7:1)
  600  as a fill/border/ring  accent-600
  600  as text                accent-700 (5.5:1 on white and still 4.9:1 on an
                              accent-100 panel, where accent-600 drops to 4.2:1)
  700, 800                    accent-700, accent-800
  blue-N / indigo-N           same rules, then 900 -> accent-900

Usage:  python tools/brand_inner_pages.py          report only
        python tools/brand_inner_pages.py --write  apply
"""
import os, re, sys, collections

REPO = os.path.abspath(os.path.join(os.path.dirname(os.path.abspath(__file__)), os.pardir))
VIEWS = os.path.join(REPO, "resources", "views", "home")
# index/faq already use accent; the print views use layouts/invoice, whose own
# `primary` scale is set to the brand there, so their classes stay as they are.
SKIP = {"index.blade.php", "faq.blade.php", "printinvoice.blade.php", "invoice.blade.php"}

PROPS = r"bg|text|border|ring|ring-offset|from|to|via|fill|stroke|divide|shadow|outline|decoration|placeholder|accent|caret"
TOKEN = re.compile(rf"(?<![\w-])((?:[a-z0-9\[\]&>.-]+:)*)({PROPS})-(primary|blue|indigo)-(\d{{2,3}})(/\d{{1,3}})?(?![\w-])")


def target(prop, family, step):
    step = int(step)
    if family == "primary" and step >= 900:
        return None                      # navy structure stays
    if step <= 400:
        return step
    if step == 500:
        return 600
    if step == 600:
        return 700 if prop in ("text", "decoration", "placeholder", "caret") else 600
    if step in (700, 800):
        return step
    return 900                           # blue/indigo 900 and 950


def rewrite(text, counts):
    def sub(m):
        variants, prop, family, step, opacity = m.groups()
        new = target(prop, family, step)
        if new is None:
            return m.group(0)
        out = f"{variants}{prop}-accent-{new}{opacity or ''}"
        counts[f"{prop}-{family}-{step}{opacity or ''} -> {prop}-accent-{new}{opacity or ''}"] += 1
        return out
    return TOKEN.sub(sub, text)


def main():
    write = "--write" in sys.argv
    total = 0
    for name in sorted(os.listdir(VIEWS)):
        if not name.endswith(".blade.php") or name in SKIP:
            continue
        path = os.path.join(VIEWS, name)
        with open(path, encoding="utf-8", newline="") as f:
            src = f.read()
        counts = collections.Counter()
        out = rewrite(src, counts)
        n = sum(counts.values())
        if not n:
            continue
        total += n
        print(f"{name}: {n} utilities")
        if "--verbose" in sys.argv:
            for k, v in sorted(counts.items()):
                print(f"    {v:3}  {k}")
        if write and out != src:
            with open(path, "w", encoding="utf-8", newline="") as f:
                f.write(out)
    print(f"{total} utilities {'rewritten' if write else 'would be rewritten'}")


if __name__ == "__main__":
    main()
