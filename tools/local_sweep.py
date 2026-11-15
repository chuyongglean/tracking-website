"""Sweep a locally running copy of the site for 500s, 419s and other errors.

Walks every public page as a guest, then logs in as the admin, opens every
admin page and replays every edit form with the values it was rendered with,
so a save that blows up shows here rather than in front of the client.

A 302 is not proof of success in this app: a failed validator redirects back
too. So after each replay the landing page is searched for the error bag and
for exception text, and anything found is reported.

Run the dev server first (port 8000 is usually taken on this PC):
    php -S 127.0.0.1:8015 router_local.php
then, with the local admin's login in the environment (never in a file):
    SWEEP_EMAIL=... SWEEP_PASS=... python tools/local_sweep.py

Only ever point this at a local database. It saves forms.
Needs: pip install requests beautifulsoup4
"""
import os, re, sys
import requests
from bs4 import BeautifulSoup

BASE = os.environ.get("SWEEP_BASE", "http://127.0.0.1:8015").rstrip("/")
EMAIL = os.environ.get("SWEEP_EMAIL", "")
PASS = os.environ.get("SWEEP_PASS", "")
LOGIN_PATH = "/adminlogin/motioncodes"

if not re.match(r"^https?://(127\.0\.0\.1|localhost)(:\d+)?$", BASE):
    sys.exit("refusing to sweep anything but a local server: " + BASE)

# Text that only appears when something has gone wrong server-side.
TROUBLE = [
    "Whoops, looks like something went wrong", "SQLSTATE[", "ErrorException",
    "Undefined variable", "Undefined index", "Undefined array key",
    "Call to a member function", "Call to undefined", "Trying to get property",
    "Attempt to read property", "Stack trace", "Page Expired", "419 |",
    "500 | Server Error", "Server Error", "View [", "Target class [",
    "Route [", "htmlspecialchars():", "Facade\\Ignition",
]
# Forms that destroy or sign out: never replayed.
SKIP_ACTION = re.compile(r"logout|/delete|deleletadmin|delfaq|deltestimony|/reset$|resetadpwd|ublock|unblock|twofa|send-request|reset-password", re.I)
# Forms that need a password typed in. Replayed blank, they must refuse out loud.
EXPECT_REFUSAL = re.compile(r"adminupdatepass|saveadmin", re.I)
# Forms that exist only to upload a file.
UPLOAD_ONLY = re.compile(r"saveimg|updateimg|home-page/image|update-theme", re.I)
# GET links that change state just by being opened: never followed.
SKIP_LINK = re.compile(r"logout|delete|deleletadmin|delfaq|deltestimony|resetadpwd|ublock|unblock|toggle-method|process/|export/", re.I)

problems, checked = [], 0


def note(kind, where, detail):
    problems.append((kind, where, detail))
    print(f"  !! {kind}: {where}  {detail}")


def trouble_in(html):
    return [t for t in TROUBLE if t in html]


def error_bag(soup):
    """Visible validation/flash errors on a page, as short strings.

    Only real alert boxes count. .text-danger and friends are also used for
    permanent hints ("leave it empty if you do not use WhatsApp"), which are
    on the page whether or not anything went wrong.
    """
    out = []
    for el in soup.select(".alert-danger, .invalid-feedback, .help-block"):
        txt = " ".join(el.get_text(" ", strip=True).split())
        if txt and txt not in ("*", "x"):
            out.append(txt[:200])
    return out


def plausible(el):
    """A value for a field the form rendered empty, so required rules pass."""
    name = (el.get("name") or "").lower()
    typ = (el.get("type") or "text").lower()
    # Optional integrations stay blank. A made-up WhatsApp number makes the
    # chat widget throw on every public page, and a made-up redirect_url sends
    # /services and /terms to a 404: both would be this script's doing.
    if any(k in name for k in ("whatsapp", "redirect", "tawk", "twak", "tido", "url", "merchant", "purchase")):
        return ""
    if el.name == "textarea":
        return "Local sweep check."
    if typ == "email" or "email" in name:
        return "sweep@example.test"
    if typ == "number" or any(k in name for k in ("cost", "weight", "qty", "quantity", "amount", "price", "fee")):
        return "10"
    if typ == "date":
        return "2026-01-15"
    if typ == "datetime-local":
        return "2026-01-15T10:00"
    if typ == "time":
        return "10:00"
    if typ == "url":
        return "https://example.test"
    if "phone" in name or typ == "tel":
        return "+1 555 0100"
    if typ == "password":
        return ""
    return "Sweep"


def check(resp, label, want=(200,)):
    global checked
    checked += 1
    hist = "".join(f"{h.status_code}>" for h in resp.history)
    bad = trouble_in(resp.text) if "text/html" in resp.headers.get("content-type", "") else []
    flag = ""
    if resp.status_code not in want:
        flag = f"status {resp.status_code}"
    elif bad:
        flag = "page text: " + ", ".join(bad[:3])
    print(f"  {hist}{resp.status_code}  {label}")
    if flag:
        note("ERROR", label, flag)
    return not flag


def form_payload(form, autofill=False):
    """What a browser would submit for this form as rendered, without files.

    With autofill, a field rendered empty gets a plausible value and a select
    sitting on a blank placeholder moves to its first real option, the way an
    admin filling in a new record would. Rendered values are never replaced.
    """
    data = []
    for el in form.find_all(["input", "select", "textarea"]):
        name = el.get("name")
        if not name or el.has_attr("disabled"):
            continue
        if el.name == "input":
            typ = (el.get("type") or "text").lower()
            if typ in ("submit", "button", "image", "file", "reset"):
                continue
            if typ in ("checkbox", "radio"):
                if el.has_attr("checked"):
                    data.append((name, el.get("value", "on")))
                continue
            value = el.get("value", "")
            if autofill and value == "" and typ != "hidden":
                value = plausible(el)
            data.append((name, value))
        elif el.name == "textarea":
            value = el.get_text()
            if autofill and value.strip() == "":
                value = plausible(el)
            data.append((name, value))
        else:
            opts = el.find_all("option")
            chosen = [o for o in opts if o.has_attr("selected")] or opts[:1]
            if autofill and chosen and chosen[0].get("value", chosen[0].get_text(strip=True)) == "":
                real = [o for o in opts if o.get("value", o.get_text(strip=True)) != ""]
                chosen = real[:1] or chosen
            for o in chosen:
                data.append((name, o.get("value", o.get_text(strip=True))))
    return data


def absolute(href):
    if href.startswith("http"):
        return href
    return BASE + "/" + href.lstrip("/")


def replay_forms(s, page_url, soup, label, fill=None, only=None, autofill=False):
    """Submit every safe form on a page with its own rendered values."""
    for form in soup.find_all("form"):
        action = form.get("action") or page_url
        action = absolute(action)
        if not action.startswith(BASE) or SKIP_ACTION.search(action):
            continue
        if only and not only.search(action):
            continue
        method = (form.get("method") or "get").lower()
        if method != "post":
            continue
        if UPLOAD_ONLY.search(action):
            # The whole point of these forms is the file. Sent without one they
            # must refuse politely; anything but a redirect back is a defect.
            r = s.post(action, data=form_payload(form), headers={"Referer": page_url}, allow_redirects=True)
            check(r, f"{label}: no-file POST {action[len(BASE):]} (must refuse, not crash)")
            continue
        data = form_payload(form, autofill=autofill)
        if fill:
            names = {n for n, _ in data}
            data = [(n, fill.get(n, v) if v == "" else v) for n, v in data]
            data += [(n, v) for n, v in fill.items() if n not in names and form.find(attrs={"name": n})]
        if not any(n == "_token" for n, _ in data):
            note("NO-CSRF", label, f"form to {action} has no _token, it will 419")
        r = s.post(action, data=data, headers={"Referer": page_url}, allow_redirects=True)
        verb = next((v for n, v in data if n == "_method"), "POST")
        ok = check(r, f"{label}: {verb} {action[len(BASE):]}")
        if ok:
            errs = error_bag(BeautifulSoup(r.text, "html.parser"))
            if errs and EXPECT_REFUSAL.search(action):
                # Password fields are never autofilled, so these forms are
                # meant to say no. Silence here would be the defect.
                print(f"       refused as expected: {errs[0][:90]}")
            elif errs:
                note("REJECTED", f"{label}: {action[len(BASE):]}", " | ".join(errs[:3]))
            elif EXPECT_REFUSAL.search(action):
                note("SILENT", f"{label}: {action[len(BASE):]}", "sent without a password and the page showed no error")


def get(s, path, label=None, want=(200,)):
    r = s.get(absolute(path), allow_redirects=True)
    ok = check(r, label or f"GET {path}", want)
    return r, BeautifulSoup(r.text, "html.parser"), ok


def guest_sweep():
    print("== guest pages")
    s = requests.Session()
    for p in ["/", "/about", "/services", "/contact", "/faq", "/order", "/privacy", "/terms",
              "/request-quote", "/deposits", "/payment", LOGIN_PATH, "/admin/forgot-password"]:
        get(s, p)
    get(s, "/this-page-does-not-exist", want=(404,))
    # Guests are bounced to the login form, never shown a 500.
    for p in ["/admin/dashboard", "/admin/shipments", "/admin/dashboard/settings/app-settings"]:
        r = s.get(absolute(p), allow_redirects=True)
        check(r, f"guest GET {p} (lands on {r.url[len(BASE):] or '/'})", want=(200, 404))

    print("== guest forms")
    r, soup, _ = get(s, "/order")
    token = soup.find("input", {"name": "_token"})
    token = token["value"] if token else ""
    sample = os.environ.get("SWEEP_TRACKING", "")
    for label, number in [("known number", sample), ("unknown number", "NOPE-000000"), ("empty", "")]:
        if label == "known number" and not sample:
            continue
        field = soup.find("input", {"name": re.compile("track", re.I)})
        fname = field["name"] if field else "trackingnumber"
        rr = s.post(absolute("/trackingresult"), data={"_token": token, fname: number},
                    headers={"Referer": absolute("/order")}, allow_redirects=True)
        check(rr, f"track {label}")
    if sample:
        get(s, f"/printnow/{sample}", f"public invoice for {sample}")
    get(s, "/printnow/NOPE-000000", "public invoice, unknown number", want=(404, 200))
    get(s, "/printnow/1", "public invoice, bare row id (must not resolve)", want=(404, 200))

    contact = {"name": "Sweep Tester", "email": "sweep@example.test", "phone": "+1 555 0100",
               "subject": "Local sweep", "message": "Automated local check. Ignore.",
               "fullname": "Sweep Tester", "company": "Sweep Co", "service": "Air Freight",
               "origin": "Lagos", "destination": "London", "weight": "10", "details": "Local check."}
    for p in ["/contact", "/request-quote"]:
        r, soup, ok = get(s, p)
        if ok:
            replay_forms(s, absolute(p), soup, f"guest {p}", fill=contact,
                         only=re.compile(r"sendcontact|request-quote"))

    print("== a POST without a token must be a clean 419, not a 500")
    bare = requests.Session().post(absolute("/trackingresult"), data={"trackingnumber": "x"})
    print(f"  {bare.status_code}  tokenless POST /trackingresult")
    if bare.status_code != 419:
        note("ERROR", "tokenless POST", f"expected 419, got {bare.status_code}")


def admin_sweep():
    print("== admin login")
    s = requests.Session()
    r, soup, _ = get(s, LOGIN_PATH)
    form = soup.find("form")
    data = dict(form_payload(form))
    data.update({"email": EMAIL, "password": PASS})
    r = s.post(absolute(form.get("action")), data=data, headers={"Referer": absolute(LOGIN_PATH)})
    check(r, "POST login")
    if "/admin/dashboard" not in r.url:
        note("ERROR", "login", f"did not reach the dashboard, landed on {r.url}")
        return

    print("== admin pages")
    seen, queue = set(), ["/admin/dashboard"]
    fixed = ["/admin/dashboard/about", "/admin/dashboard/addmanager", "/admin/dashboard/adminchangepassword",
             "/admin/dashboard/adminprofile", "/admin/dashboard/clearcache", "/admin/dashboard/frontpage",
             "/admin/dashboard/madmin", "/admin/dashboard/privacy-policy",
             "/admin/dashboard/settings/app-settings", "/admin/dashboard/settings/home-page",
             "/admin/dashboard/settings/payment-settings", "/admin/shipment/deposits",
             "/admin/shipments", "/admin/shipments/create"]
    queue += fixed
    pages = {}
    while queue:
        path = queue.pop(0)
        path = path.split("#")[0]
        if path in seen or SKIP_LINK.search(path):
            continue
        seen.add(path)
        r, soup, ok = get(s, path)
        if not ok or "text/html" not in r.headers.get("content-type", ""):
            continue
        # A URL that only redirects (clearcache answers "back") has no forms of
        # its own. Replaying the landing page's forms with this URL as Referer
        # would make every "redirect back" bounce off it forever.
        if r.history:
            continue
        pages[path] = soup
        for a in soup.find_all("a", href=True):
            href = a["href"]
            if href.startswith(BASE):
                href = href[len(BASE):]
            if href.startswith("/admin/") and href not in seen and not SKIP_LINK.search(href):
                queue.append(href)

    print("== ids that do not exist must 404 or bounce, not 500")
    for p in ["/admin/shipments/edit/999999", "/admin/shipments/view/999999", "/admin/shipments/print/999999",
              "/admin/shipments/update-status/999999", "/admin/shipment/deposits/view/999999",
              "/admin/dashboard/edit-method/999999"]:
        get(s, p, want=(200, 404))

    print("== admin form replay")
    for path, soup in pages.items():
        replay_forms(s, absolute(path), soup, path, autofill=True)


if __name__ == "__main__":
    guest_sweep()
    if EMAIL and PASS:
        admin_sweep()
    else:
        print("== admin sweep skipped: set SWEEP_EMAIL and SWEEP_PASS")
    print(f"\n{checked} requests checked, {len(problems)} problem(s)")
    for kind, where, detail in problems:
        print(f"  {kind:9} {where}\n            {detail}")
    sys.exit(1 if problems else 0)
