"""Shared section helpers for the pattern generator. HR holds the Croatian translation of every new string."""
import os, sys
sys.path.insert(0, os.path.dirname(__file__))
from blocks import *  # noqa: F401,F403
from blocks import t as _t, ta as _ta

THEME = os.path.expanduser("~/swim-club-theme")
HR = {}
SEC = ["swim-club-sections"]
PG = ["swim-club-pages"]


def T(en, hr):
    """Translatable text, with its Croatian translation recorded for hr.po."""
    HR[en] = hr
    return _t(en)


def TA(en, hr):
    HR[en] = hr
    return _ta(en)


def pill(text, cn=None):
    return p(text, cn=cls("is-style-pill", cn))


def status(text, kind):
    """A small status label: ok (green), warn (yellow), info (blue)."""
    return pill(text, cn="c-status c-status--" + kind)


def eyebrow(text):
    return p(text, cn="c-eyebrow")


def more(text, href):
    return p(a_(text, href), cn="c-more")


def crumb(*parts):
    """Breadcrumb: (text, href) pairs, the last one is the current page (plain text)."""
    out = []
    for i, part in enumerate(parts):
        if isinstance(part, tuple):
            out.append(a_(part[0], part[1]))
        else:
            out.append(f'<span aria-current="page">{part}</span>')
    return p(" / ".join(out), cn="c-crumb")


def head_block(label, title, lead=None, link=None):
    left = [eyebrow(label), h(title)] if label else [h(title)]
    if lead:
        left.append(p(lead, cn="c-lead"))
    inner = [stack(*left, cn="c-section-head__text")]
    if link:
        inner.append(more(*link))
    return row(*inner, cn="c-section-head", justify="space-between", valign="bottom")


def tile(label, value):
    return group(p(label, cn="c-tile__label"), p(value, cn="c-tile__value"), cn="c-tile", layout={"type": "default"})


def tiles(*items, min_w="10rem", cn=None):
    return grid(*items, cn=cls("c-tiles", cn), min_w=min_w, cols=len(items))


def chips(*items, current=0, label=None):
    """A row of link chips (core/list, style Chips). items: (text, href)."""
    lis = []
    for i, (text, href) in enumerate(items):
        lis.append((text, href, i == current))
    body = "\n\n".join(
        (f'<!-- wp:list-item {{"className":"is-current"}} -->\n<li class="is-current">{a_(tx, hr)}</li>\n<!-- /wp:list-item -->'
         if cur else f"<!-- wp:list-item -->\n<li>{a_(tx, hr)}</li>\n<!-- /wp:list-item -->")
        for tx, hr, cur in lis)
    return f'<!-- wp:list {{"className":"is-style-chips"}} -->\n<ul class="wp-block-list is-style-chips">{body}</ul>\n<!-- /wp:list -->'


def card(*inner, cn=None, name=None):
    return group(*inner, cn=cls("is-style-card", cn), name=name)


def page_header(src, crumbs, title, lead, *extra, min_h=360):
    """Photo header from the designs: breadcrumb, title, lead and optional buttons or key facts."""
    content = [crumb(*crumbs), h(title, 1)]
    if lead:
        content.append(p(lead, cn="c-lead"))
    content += list(extra)
    return cover(src, group(*content, cn="c-page-header__content", layout={"type": "default"}),
                 min_h=min_h, gradient="fade-side", cn="c-page-header", name="Page header")


def plain_header(crumbs, title, *extra, cn=None):
    """Header without a photo, on the page background (gallery, album, account, swimmer)."""
    return section(crumb(*crumbs), h(title, 1), *extra, cn=cls("b-plain-header", cn), name="Page header")


def layout(main, side, cn=None):
    """Main column and a sidebar of cards, as in the designs (2 : 1)."""
    return columns(column(*main, width="66.66%", cn="c-layout__main"),
                   column(*side, width="33.33%", cn="c-layout__side"), cn=cls("c-layout", cn))


def html(markup):
    return f"<!-- wp:html -->\n{markup}\n<!-- /wp:html -->"


def bar(label, value, shown=None):
    """One row of a bar chart (attendance, progress). value: 0-100."""
    return (f'<div class="c-bar-row"><span class="c-bar-row__label">{label}</span>'
            f'<span class="c-bar" role="img" aria-label="{shown or value}"><i style="width:{value}%"></i></span>'
            f'<b class="c-bar-row__value">{shown or str(value) + " %"}</b></div>')


def bars(rows):
    return html('<div class="c-bars">' + "".join(bar(*r) for r in rows) + "</div>")


def table2(rows, cn="is-style-clean", head=None, caption=None):
    a = {"hasFixedLayout": False, "className": cn}
    th = ("<thead><tr>" + "".join(f"<th>{x}</th>" for x in head) + "</tr></thead>") if head else ""
    tb = "".join("<tr>" + "".join(f"<td>{x}</td>" for x in r) + "</tr>" for r in rows)
    cap = f'<figcaption class="wp-element-caption">{caption}</figcaption>' if caption else ""
    return f'<!-- wp:table{attrs(a)} -->\n<figure class="{cls("wp-block-table", cn)}"><table>{th}<tbody>{tb}</tbody></table>{cap}</figure>\n<!-- /wp:table -->'


def gallery(images, lightbox=True, cols=None, cn=None):
    a_img = {"sizeSlug": "large", "linkDestination": "none"}
    if lightbox:
        a_img["lightbox"] = {"enabled": True}
    inner = "\n\n".join(
        f'<!-- wp:image{attrs(a_img)} -->\n<figure class="wp-block-image size-large"><img src="{s}" alt="{alt}"/></figure>\n<!-- /wp:image -->'
        for s, alt in images)
    a = {"linkTo": "none"}
    if cols:
        a["columns"] = cols
    if cn:
        a["className"] = cn
    c = cls("wp-block-gallery", "has-nested-images", f"columns-{cols}" if cols else "columns-default", "is-cropped", cn)
    return f'<!-- wp:gallery{attrs(a)} -->\n<figure class="{c}">{inner}</figure>\n<!-- /wp:gallery -->'


def photo_card(src, label, title, href, min_h=280):
    """A photo with a label and a linked title on it (albums, other events)."""
    return cover(src, p(label, cn="c-photo-card__label"), h(a_(title, href), 3),
                 min_h=min_h, dim=100, gradient="fade-bottom", cn="c-photo-card", name=None, align=None)


def avatar():
    return group(cn="c-avatar c-avatar--silhouette", layout={"type": "default"})


def write(folder, slug, title, desc, body, cats=SEC, **kw):
    path = f"{THEME}/{folder}/{slug}.php"
    pslug = ("scm-" + slug) if folder == "plugin-patterns" else slug
    open(path, "w").write(php_file(title, pslug, cats, body, desc, **kw))
    return path


def page(slug, title, desc, *parts, **kw):
    return write("patterns", "page-" + slug, title, desc, "\n\n".join(parts), cats=PG, post_types="page",
                 block_types="core/post-content", **kw)
