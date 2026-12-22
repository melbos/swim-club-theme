"""Screenshots of every page for the GitHub README: docs/screenshots/*.jpg.

Desktop at 1440 px and phone at 390 px (both at 2x, then scaled), with reduced
motion so numbers show their final value. The parent account is rendered as the
demo parent with a WP-CLI cookie (no password). Colour variations are applied to
the global styles one at a time and the saved styles are put back afterwards.

Run: python3 tools/bin/screenshots.py
"""
import json, os, subprocess, tempfile

THEME = os.path.abspath(os.path.join(os.path.dirname(__file__), "..", ".."))
OUT = os.path.join(THEME, "docs", "screenshots")
SITE = "http://swim-club-theme.local"
CHROME = "/Applications/Google Chrome.app/Contents/MacOS/Google Chrome"
WP = os.path.join(THEME, "tools", "bin", "wp")
TMP = tempfile.mkdtemp()

# file name, path, desktop height to keep (px at 1x)
PAGES = [
    ("home", "/", 2600), ("programmes", "/programmes/", 1700), ("programme", "/programmes/swimming-school/", 2000),
    ("schedule", "/schedule/", 1700), ("competitions", "/competitions/", 1500), ("results", "/results/", 1500),
    ("competitors", "/competitors/", 1400), ("swimmer", "/competitors/swimmer/", 1500), ("events", "/events/", 1200),
    ("event", "/events/mini-marathon/", 1800), ("news", "/news/", 1500), ("article", "/registration-for-the-new-season-is-open/", 1500),
    ("gallery", "/gallery/", 1200), ("album", "/gallery/mini-marathon/", 1300), ("about", "/about/", 2200),
    ("parents", "/parents/", 1800), ("join", "/join/", 1100), ("documents", "/documents/", 1300),
    ("sponsors", "/sponsors/", 1200), ("links", "/links/", 1200), ("contact", "/contact/", 1300),
    ("equipment", "/equipment/", 1200), ("login", "/login/", 1000), ("search", "/?s=swimming", 1000),
    ("404", "/this-page-does-not-exist/", 900), ("account", "/account/", 1400),
]
PHONE = ["home", "schedule", "competitions", "account", "join", "parents"]


def run(*cmd, **kw):
    return subprocess.run(cmd, check=True, capture_output=True, text=True, **kw).stdout


def wp(code):
    return run(WP, "eval", code).strip()


def chrome(url, png, width, height):
    run(CHROME, "--headless=new", "--disable-gpu", "--hide-scrollbars", "--force-prefers-reduced-motion",
        "--force-device-scale-factor=2", f"--window-size={width},{height}", "--virtual-time-budget=12000",
        f"--screenshot={png}", url)


def jpeg(png, jpg, max_width):
    run("sips", "-s", "format", "jpeg", "-s", "formatOptions", "80", "--resampleWidth", str(max_width), png, "--out", jpg)


def page_file(name, path, cookie=""):
    """The page as a local file with every image loaded at once (no lazy loading)."""
    html = run("curl", "-s", *(["-b", cookie] if cookie else []), SITE + path)
    html = html.replace(' loading="lazy"', "").replace(' decoding="async"', "").replace("<head>", f'<head><base href="{SITE}{path}">', 1)
    file = os.path.join(TMP, name + ".html")
    open(file, "w").write(html)
    return file


def account_path():
    cookie = wp('$u=get_user_by("login","demo-roditelj"); echo LOGGED_IN_COOKIE,"=",rawurlencode(wp_generate_auth_cookie($u->ID,time()+600,"logged_in"));')
    kid = wp('echo SwimClub\\PostTypes\\Member::linked_member_ids(get_user_by("login","demo-roditelj")->ID)[1];')
    return f"/account/?member={kid}", cookie


def crop(png, out, w, h):
    run("swift", os.path.join(THEME, "tools", "bin", "crop.swift"), png, out, "0", "0", str(w), str(h))


def shoot(name, path, height, cookie=""):
    file = page_file(name, path, cookie)
    png = os.path.join(TMP, name + ".png")
    chrome("file://" + file, png, 1440, height)
    jpeg(png, os.path.join(OUT, f"desktop-{name}.jpg"), 1440)
    if name in PHONE:
        # Chrome will not make a window narrower than about 500 px, so the phone view is a 390 px frame.
        frame = os.path.join(TMP, name + "-phone.html")
        open(frame, "w").write(f'<html><body style="margin:0"><iframe src="{os.path.basename(file)}" style="width:390px;height:1700px;border:0"></iframe></body></html>')
        chrome("file://" + frame, png, 500, 1700)
        cropped = os.path.join(TMP, name + "-phone-crop.png")
        crop(png, cropped, 780, 3400)
        jpeg(cropped, os.path.join(OUT, f"phone-{name}.jpg"), 585)


def variations():
    original = wp('echo get_post(241)->post_content;')
    try:
        for name in sorted(os.listdir(os.path.join(THEME, "styles", "colors"))):
            data = json.load(open(os.path.join(THEME, "styles", "colors", name)))
            user = {"version": 3, "isGlobalStylesUserThemeJSON": True, "settings": data.get("settings", {}), "styles": data.get("styles", {})}
            wp("wp_update_post(array('ID'=>241,'post_content'=>wp_slash(" + json.dumps(json.dumps(user)) + ")));")
            shoot("colors-" + name[:-5], "/", 900)
    finally:
        wp("wp_update_post(array('ID'=>241,'post_content'=>wp_slash(" + json.dumps(original) + ")));")


if __name__ == "__main__":
    os.makedirs(OUT, exist_ok=True)
    for name, path, height in PAGES:
        if name == "account":
            path, cookie = account_path()
            shoot(name, path, height, cookie)
        else:
            shoot(name, path, height)
        print("ok", name)
    variations()
    wp('WP_Session_Tokens::get_instance(get_user_by("login","demo-roditelj")->ID)->destroy_all();')
    print("done", len(os.listdir(OUT)), "files in", OUT)
