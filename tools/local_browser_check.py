"""Open the locally running site in real Chrome and report what a visitor's
browser would complain about: failed requests, JavaScript errors, and Livewire
calls that come back 419 or 500. tools/local_sweep.py covers the server side;
this covers what only shows up once scripts run.

Screenshots land in the system temp dir under lem-shots/ so the palette and
the re-lettered photos can be looked at, which no grep can do.

    SWEEP_EMAIL=... SWEEP_PASS=... [SWEEP_TRACKING=...] python tools/local_browser_check.py

Headless Chrome's own CLI screenshots lie on this app (it cannot go narrower
than about 500px, and Alpine transitions never finish under virtual time), so
this uses Playwright with the installed Chrome: pip install playwright.
"""
import os, re, sys, tempfile
from playwright.sync_api import sync_playwright

BASE = os.environ.get("SWEEP_BASE", "http://127.0.0.1:8015").rstrip("/")
EMAIL = os.environ.get("SWEEP_EMAIL", "")
PASS = os.environ.get("SWEEP_PASS", "")
TRACKING = os.environ.get("SWEEP_TRACKING", "")
SHOTS = os.path.join(tempfile.gettempdir(), "lem-shots")
os.makedirs(SHOTS, exist_ok=True)

if not re.match(r"^https?://(127\.0\.0\.1|localhost)(:\d+)?$", BASE):
    sys.exit("refusing to run against anything but a local server: " + BASE)

PUBLIC = ["/", "/about", "/services", "/contact", "/faq", "/order", "/privacy", "/terms", "/request-quote"]
ADMIN = ["/admin/dashboard", "/admin/shipments", "/admin/shipments/create", "/admin/dashboard/frontpage",
         "/admin/dashboard/settings/app-settings", "/admin/dashboard/settings/home-page",
         "/admin/dashboard/adminprofile", "/admin/dashboard/adminchangepassword", "/admin/dashboard/madmin"]
# Noise that is not this site's fault and would fail offline too.
IGNORE = re.compile(r"chatway|getbutton|google-analytics|googletagmanager|favicon\.ico$", re.I)
# Uncaught errors whose stack sits wholly inside someone else's script.
THIRD_PARTY = re.compile(r"translate\.googleapis\.com|translate\.google\.com", re.I)

problems = []


def watch(page, where):
    state = {"where": where}

    def on_response(resp):
        if resp.status >= 400 and not IGNORE.search(resp.url):
            problems.append((state["where"], f"HTTP {resp.status} {resp.url[:140]}"))

    def on_failed(req):
        if not IGNORE.search(req.url) and req.failure and "ERR_ABORTED" not in (req.failure or ""):
            problems.append((state["where"], f"request failed ({req.failure}) {req.url[:120]}"))

    def on_console(msg):
        if msg.type == "error" and not IGNORE.search(msg.text):
            problems.append((state["where"], f"console error: {msg.text[:200]}"))

    page.on("response", on_response)
    page.on("requestfailed", on_failed)
    page.on("console", on_console)
    def on_pageerror(e):
        # Google Translate's own script throws "reading 'dispose'" when a page
        # is left while its widget is still starting up. That is their teardown
        # race, seen only because this script changes page faster than a person.
        if THIRD_PARTY.search(getattr(e, "stack", "") or ""):
            return
        problems.append((state["where"], f"uncaught JS: {str(e)[:200]}"))

    page.on("pageerror", on_pageerror)
    return state


def visit(page, state, path, shot=None, full=False):
    state["where"] = path
    resp = page.goto(BASE + path, wait_until="load", timeout=90000)
    page.wait_for_timeout(1200)
    code = resp.status if resp else 0
    print(f"  {code}  {path}   title: {page.title()[:70]}")
    if code >= 400:
        problems.append((path, f"page status {code}"))
    if shot:
        page.screenshot(path=os.path.join(SHOTS, shot), full_page=full)


with sync_playwright() as p:
    browser = p.chromium.launch(channel="chrome", headless=True)

    print("== public pages, desktop")
    ctx = browser.new_context(viewport={"width": 1440, "height": 900})
    page = ctx.new_page()
    st = watch(page, "")
    for path in PUBLIC:
        name = "home" if path == "/" else path.strip("/").replace("/", "-")
        visit(page, st, path, shot=f"desktop-{name}.png", full=(path == "/"))

    if TRACKING:
        print("== tracking a shipment through the form")
        visit(page, st, "/order")
        st["where"] = "track form"
        field = page.locator("form[action*='trackingresult'] input:not([type=hidden])").first
        field.fill(TRACKING)
        with page.expect_navigation(timeout=60000):
            field.press("Enter")
        page.wait_for_timeout(2500)
        body = page.inner_text("body")
        print(f"  landed on {page.url[len(BASE):]}  number shown: {TRACKING in body}")
        if TRACKING not in body:
            problems.append(("track form", "result page does not show the tracking number"))
        page.screenshot(path=os.path.join(SHOTS, "desktop-track-result.png"), full_page=True)
    ctx.close()

    print("== public pages, phone")
    ctx = browser.new_context(viewport={"width": 390, "height": 844}, device_scale_factor=2,
                              is_mobile=True, has_touch=True)
    page = ctx.new_page()
    st = watch(page, "")
    for path in ["/", "/order", "/contact"]:
        name = "home" if path == "/" else path.strip("/")
        visit(page, st, path, shot=f"phone-{name}.png")
    # No sideways scroll on a phone: the usual sign of a layout overflow.
    overflow = page.evaluate("document.documentElement.scrollWidth - document.documentElement.clientWidth")
    print(f"  horizontal overflow on /contact: {overflow}px")
    ctx.close()

    if EMAIL and PASS:
        print("== admin, desktop")
        ctx = browser.new_context(viewport={"width": 1440, "height": 900})
        page = ctx.new_page()
        st = watch(page, "")
        visit(page, st, "/adminlogin/motioncodes", shot="admin-login.png")
        st["where"] = "admin login"
        page.fill("input[name=email]", EMAIL)
        page.fill("input[name=password]", PASS)
        with page.expect_navigation(timeout=60000):
            page.press("input[name=password]", "Enter")
        print(f"  logged in, landed on {page.url[len(BASE):]}")
        if "/admin/dashboard" not in page.url:
            problems.append(("admin login", f"landed on {page.url}"))
        for path in ADMIN:
            visit(page, st, path, shot=("admin-" + path.strip("/").split("/")[-1] + ".png"))

        print("== Livewire: pick the gold theme in the admin (posts to livewire/message)")
        visit(page, st, "/admin/dashboard/settings/app-settings")
        st["where"] = "livewire theme picker"
        label = page.locator("label[wire\\:click*=\"gold.css\"]").first
        if label.count():
            label.scroll_into_view_if_needed()
            with page.expect_response(lambda r: "livewire/message" in r.url, timeout=30000) as info:
                label.dispatch_event("click")
            print(f"  livewire/message answered {info.value.status}")
            if info.value.status != 200:
                problems.append(("livewire theme picker", f"status {info.value.status}"))
        else:
            print("  theme picker not on this page (it sits behind a tab); skipped")
        ctx.close()

    browser.close()

print(f"\nscreenshots: {SHOTS}")
print(f"{len(problems)} browser problem(s)")
seen = set()
for where, what in problems:
    if (where, what) not in seen:
        seen.add((where, what))
        print(f"  [{where}] {what}")
sys.exit(1 if problems else 0)
