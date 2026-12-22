"""Crawl the Local site from the home page and report internal links that do not answer 200."""
import re, sys, urllib.request, urllib.error
from urllib.parse import urljoin, urldefrag, urlparse
BASE = sys.argv[1] if len(sys.argv) > 1 else "http://swim-club-theme.local/"
host = urlparse(BASE).netloc
seen, bad, todo, refs = set(), {}, [BASE], {}
while todo:
    u = todo.pop()
    if u in seen: continue
    seen.add(u)
    try:
        r = urllib.request.urlopen(u, timeout=20); code = r.status; body = r.read().decode("utf-8", "replace")
    except urllib.error.HTTPError as e:
        code = e.code; body = ""
    except Exception as e:
        code = str(e); body = ""
    if code != 200: bad[u] = code; continue
    if "Warning" in body and "<b>" in body and ("on line" in body): print("PHP notice on", u)
    for href in re.findall(r'href="([^"]+)"', body):
        h = urldefrag(urljoin(u, href.replace("&amp;", "&")))[0]
        pu = urlparse(h)
        if pu.netloc != host or "/wp-" in pu.path or pu.path.endswith((".xml", ".css", ".js", ".jpg", ".png", ".woff2")) or "feed" in pu.path or "?" in h or "/wp-json" in h: continue
        refs.setdefault(h, u)
        if h not in seen: todo.append(h)
print(len(seen), "pages checked")
for u, c in bad.items(): print(c, u, "<- linked from", refs.get(u))
