"""Core block markup builders. Text passed through t() becomes a translatable PHP string."""
import json

def t(s):
    """Translatable plain text."""
    return "<?php echo esc_html__( '%s', 'swim-club' ); ?>" % s.replace("\\", "\\\\").replace("'", "\\'")

def ta(s):
    """Translatable attribute text."""
    return "<?php echo esc_attr__( '%s', 'swim-club' ); ?>" % s.replace("'", "\\'")

def img(name):
    return "<?php echo esc_url( get_theme_file_uri( 'assets/images/%s' ) ); ?>" % name

def url(path):
    return "<?php echo esc_url( home_url( '%s' ) ); ?>" % path

def attrs(a):
    a = {k: v for k, v in a.items() if v is not None}
    return (" " + json.dumps(a, ensure_ascii=False, separators=(",", ":"))) if a else ""

def cls(*names):
    return " ".join(n for n in names if n)

def _meta(a, name):
    if name:
        a["metadata"] = {"name": name}
    return a

def group(*inner, tag="div", cn=None, style=None, layout=None, align=None, name=None, extra=None):
    a = {}
    _meta(a, name)
    if tag != "div": a["tagName"] = tag
    if align: a["align"] = align
    if cn: a["className"] = cn
    if extra: a.update(extra)
    a["layout"] = layout or {"type": "constrained"}
    c = cls("wp-block-group", "align" + align if align else None, cn)
    return f'<!-- wp:group{attrs(a)} -->\n<{tag} class="{c}">' + "\n\n".join(inner) + f"</{tag}>\n<!-- /wp:group -->"

def row(*inner, cn=None, justify=None, wrap=True, valign=None, name=None):
    lay = {"type": "flex"}
    if not wrap: lay["flexWrap"] = "nowrap"
    if justify: lay["justifyContent"] = justify
    if valign: lay["verticalAlignment"] = valign
    return group(*inner, cn=cn, layout=lay, name=name)

def stack(*inner, cn=None, name=None):
    return group(*inner, cn=cn, layout={"type": "flex", "orientation": "vertical"}, name=name)

def grid(*inner, cn=None, min_w="16rem", name=None, cols=None):
    return group(*inner, cn=cn, layout={"type": "grid", "columnCount": cols or min(len(inner), 4), "minimumColumnWidth": min_w}, name=name)

def section(*inner, cn=None, name=None, align="full"):
    return group(*inner, tag="section", cn=cn, align=align, name=name)

def p(text, cn=None, size=None):
    a = {}
    if cn: a["className"] = cn
    if size: a["fontSize"] = size
    c = cls(cn, f"has-{size}-font-size" if size else None)
    ca = f' class="{c}"' if c else ""
    return f"<!-- wp:paragraph{attrs(a)} -->\n<p{ca}>{text}</p>\n<!-- /wp:paragraph -->"

def h(text, level=2, cn=None, size=None):
    a = {}
    if level != 2: a["level"] = level
    if cn: a["className"] = cn
    if size: a["fontSize"] = size
    c = cls("wp-block-heading", cn, f"has-{size}-font-size" if size else None)
    return f'<!-- wp:heading{attrs(a)} -->\n<h{level} class="{c}">{text}</h{level}>\n<!-- /wp:heading -->'

def a_(text, href):
    return f'<a href="{href}">{text}</a>'

def button(text, href, outline=False, cn=None):
    c = cls("is-style-outline" if outline else None, cn)
    a = {"className": c} if c else {}
    wc = cls("wp-block-button", c)
    return f'<!-- wp:button{attrs(a)} -->\n<div class="{wc}"><a class="wp-block-button__link wp-element-button" href="{href}">{text}</a></div>\n<!-- /wp:button -->'

def buttons(*bs, cn=None):
    a = {}
    if cn: a["className"] = cn
    c = cls("wp-block-buttons", cn)
    return f'<!-- wp:buttons{attrs(a)} -->\n<div class="{c}">' + "\n\n".join(bs) + "</div>\n<!-- /wp:buttons -->"

def image(src, alt="", ratio=None, cn=None, caption=None):
    a = {"sizeSlug": "large", "linkDestination": "none"}
    if ratio:
        a["aspectRatio"] = ratio; a["scale"] = "cover"
    if cn: a["className"] = cn
    c = cls("wp-block-image", "size-large", cn)
    st = f' style="aspect-ratio:{ratio};object-fit:cover"' if ratio else ""
    cap = f'<figcaption class="wp-element-caption">{caption}</figcaption>' if caption else ""
    return f'<!-- wp:image{attrs(a)} -->\n<figure class="{c}"><img src="{src}" alt="{alt}"{st}/>{cap}</figure>\n<!-- /wp:image -->'

def cover(src, *inner, min_h=520, dim=100, overlay=None, gradient=None, cn=None, tag="div", name=None, align="full", focal=None):
    a = {}
    _meta(a, name)
    a["url"] = src
    a["dimRatio"] = dim
    if overlay: a["overlayColor"] = overlay
    if gradient: a["gradient"] = gradient
    if focal: a["focalPoint"] = focal
    a["minHeight"] = min_h
    a["isDark"] = True
    if tag != "div": a["tagName"] = tag
    if align: a["align"] = align
    if cn: a["className"] = cn
    a["layout"] = {"type": "constrained"}
    bg = [f"has-{overlay}-background-color" if overlay else None,
          None if dim == 50 else f"has-background-dim-{10 * round(dim / 10)}",
          "wp-block-cover__background", "has-background-dim",
          "wp-block-cover__gradient-background" if gradient and dim != 0 else None,
          "has-background-gradient" if gradient else None,
          f"has-{gradient}-gradient-background" if gradient else None]
    span = f'<span aria-hidden="true" class="{cls(*bg)}"></span>'
    if focal:
        pos = f'{round(focal["x"] * 100)}% {round(focal["y"] * 100)}%'
        im = f'<img class="wp-block-cover__image-background" alt="" src="{src}" style="object-position:{pos}" data-object-fit="cover" data-object-position="{pos}"/>'
    else:
        im = f'<img class="wp-block-cover__image-background" alt="" src="{src}" data-object-fit="cover"/>'
    c = cls("wp-block-cover", "align" + align if align else None, cn)
    return (f'<!-- wp:cover{attrs(a)} -->\n<{tag} class="{c}" style="min-height:{min_h}px">{span}{im}'
            f'<div class="wp-block-cover__inner-container">' + "\n\n".join(inner) + f"</div></{tag}>\n<!-- /wp:cover -->")

def ul(items, cn=None, ordered=False):
    a = {}
    if ordered: a["ordered"] = True
    if cn: a["className"] = cn
    tag = "ol" if ordered else "ul"
    c = cls("wp-block-list", cn)
    li = "\n\n".join(f"<!-- wp:list-item -->\n<li>{i}</li>\n<!-- /wp:list-item -->" for i in items)
    return f'<!-- wp:list{attrs(a)} -->\n<{tag} class="{c}">{li}</{tag}>\n<!-- /wp:list -->'

def table(head, rows, cn="is-style-clean", caption=None):
    a = {"hasFixedLayout": False}
    if cn: a["className"] = cn
    th = "".join(f"<th>{x}</th>" for x in head)
    tb = "".join("<tr>" + "".join(f"<td>{x}</td>" for x in r) + "</tr>" for r in rows)
    cap = f'<figcaption class="wp-element-caption">{caption}</figcaption>' if caption else ""
    return f'<!-- wp:table{attrs(a)} -->\n<figure class="{cls("wp-block-table", cn)}"><table><thead><tr>{th}</tr></thead><tbody>{tb}</tbody></table>{cap}</figure>\n<!-- /wp:table -->'

def details(q, *inner, cn="is-style-faq"):
    a = {"className": cn} if cn else {}
    return f'<!-- wp:details{attrs(a)} -->\n<details class="{cls("wp-block-details", cn)}"><summary>{q}</summary>' + "\n\n".join(inner) + "</details>\n<!-- /wp:details -->"

def columns(*cols, cn=None, name=None):
    a = {}
    _meta(a, name)
    if cn: a["className"] = cn
    return f'<!-- wp:columns{attrs(a)} -->\n<div class="{cls("wp-block-columns", cn)}">' + "\n\n".join(cols) + "</div>\n<!-- /wp:columns -->"

def column(*inner, width=None, cn=None):
    a = {}
    if width: a["width"] = width
    if cn: a["className"] = cn
    st = f' style="flex-basis:{width}"' if width else ""
    return f'<!-- wp:column{attrs(a)} -->\n<div class="{cls("wp-block-column", cn)}"{st}>' + "\n\n".join(inner) + "</div>\n<!-- /wp:column -->"

def gallery(images):
    inner = "\n\n".join(image(s, alt) for s, alt in images)
    return f'<!-- wp:gallery {{"linkTo":"none"}} -->\n<figure class="wp-block-gallery has-nested-images columns-default is-cropped">{inner}</figure>\n<!-- /wp:gallery -->'

def sep():
    return '<!-- wp:separator -->\n<hr class="wp-block-separator has-alpha-channel-opacity"/>\n<!-- /wp:separator -->'

def shortcode(code):
    return f"<!-- wp:shortcode -->\n{code}\n<!-- /wp:shortcode -->"

def dyn(name, a=None):
    return f"<!-- wp:{name}{attrs(a or {})} /-->"

def pattern_ref(slug):
    return dyn("pattern", {"slug": slug})

def query(inner, per_page=3, cn=None, cat=None, sticky="", name=None, inherit=False):
    q = {"perPage": per_page, "pages": 0, "offset": 0, "postType": "post", "order": "desc", "orderBy": "date",
         "author": "", "search": "", "exclude": [], "sticky": sticky, "inherit": inherit}
    a = {}
    _meta(a, name)
    a["queryId"] = 10; a["query"] = q
    if cn: a["className"] = cn
    return f'<!-- wp:query{attrs(a)} -->\n<div class="{cls("wp-block-query", cn)}">{inner}</div>\n<!-- /wp:query -->'

def post_template(*inner, grid_cols=None, cn=None):
    a = {}
    if cn: a["className"] = cn
    if grid_cols: a["layout"] = {"type": "grid", "columnCount": grid_cols}
    return f"<!-- wp:post-template{attrs(a)} -->\n" + "\n\n".join(inner) + "\n<!-- /wp:post-template -->"

def php_file(title, slug, cats, body, desc, block_types=None, post_types=None, template_types=None, inserter=True, width=1400, keywords=None):
    head = ["<?php", "/**", f" * Title: {title}", f" * Slug: swim-club/{slug}"]
    if cats: head.append(f" * Categories: {', '.join(cats)}")
    if keywords: head.append(f" * Keywords: {', '.join(keywords)}")
    head.append(f" * Description: {desc}")
    if block_types: head.append(f" * Block Types: {block_types}")
    if post_types: head.append(f" * Post Types: {post_types}")
    if template_types: head.append(f" * Template Types: {template_types}")
    head.append(f" * Viewport Width: {width}")
    if not inserter: head.append(" * Inserter: no")
    head += [" *", " * @package SwimClub", " */", "", "defined( 'ABSPATH' ) || exit;", "?>"]
    return "\n".join(head) + "\n" + body + "\n"
