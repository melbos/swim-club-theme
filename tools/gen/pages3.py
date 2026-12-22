"""News list header, single post parts and the equipment page (A-novosti, A-novost, A-oprema). Run: python3 tools/gen/pages3.py"""
import json
from helpers import *  # noqa: F401,F403
from pages import H, I, HOME

write("patterns", "hidden-news-title", "News header", "Breadcrumb, title, search and categories above the news list.",
      crumb(HOME, H("News", "Novosti")) + "\n\n" +
      row(h(H("News", "Novosti"), 1), dyn("search", {"label": H("Search the news", "Pretraži novosti"), "placeholder": H("e.g. marathon", "npr. maraton"), "buttonText": H("Search", "Traži"), "className": "c-search c-news-search"}),
          justify="space-between", valign="bottom", cn="c-news-head") + "\n\n" +
      dyn("categories", {"className": "c-category-chips"}),
      cats=[], inserter=False)

write("patterns", "hidden-post-header", "Post header", "Breadcrumb with the category, title and post details.",
      row(p(a_(H("News", "Novosti"), url("/news/")) + " /", cn="c-crumb"), dyn("post-terms", {"term": "category", "className": "c-crumb"}), cn="c-crumb-row") + "\n\n" +
      dyn("post-title", {"level": 1}) + "\n\n" +
      row(dyn("post-date"), dyn("post-author-name"), dyn("post-time-to-read"), cn="c-post-meta"),
      cats=[], inserter=False)

write("patterns", "hidden-more-news", "More news", "Three more posts below a post.",
      section(h(H("More news", "Još novosti")),
              '<!-- wp:query {"queryId":30,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->\n'
              '<div class="wp-block-query"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->\n'
              '<!-- wp:group {"className":"is-style-card c-card","layout":{"type":"constrained"}} -->\n'
              '<div class="wp-block-group is-style-card c-card"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/10"} /-->\n\n'
              '<!-- wp:group {"className":"c-card__body","layout":{"type":"constrained"}} -->\n'
              '<div class="wp-block-group c-card__body"><!-- wp:post-date {"className":"c-card__date"} /-->\n\n'
              '<!-- wp:post-title {"isLink":true,"level":3,"fontSize":"large"} /--></div>\n<!-- /wp:group --></div>\n<!-- /wp:group -->\n'
              '<!-- /wp:post-template --></div>\n<!-- /wp:query -->',
              cn="b-more-news is-style-white", name="More news"),
      cats=[], inserter=False)

# Equipment: the catalogue comes from Swim Club Manager; the page around it follows the design.
body = "\n\n".join([
    page_header(I("start.jpg"), [HOME, H("Equipment catalogue", "Katalog opreme")], H("Equipment catalogue", "Katalog opreme"),
                H("Club kit for children and adults. Order it from the parent account in your child's name and collect it at the club office.",
                  "Klupska oprema za djecu i odrasle. Naručuje se iz roditeljskog računa, na ime djeteta, a preuzima u uredu kluba.")),
    section(shortcode("[swimclma_equipment_catalog]"),
            card(row(p(f'<strong>{H("How do I order?", "Kako se naručuje?")}</strong> {H("Sign in to the parent account and choose your child. If you have no account, write to club@example.com.", "Prijavite se u roditeljski račun i odaberite dijete. Ako nemate račun, pišite na club@example.com.")}'),
                     buttons(button(H("Sign in to the account", "Prijava u račun"), url("/login/"))), justify="space-between", cn="c-docs-note"), cn="c-note-card"),
            cn="b-equipment", name="Equipment catalogue")])
write("plugin-patterns", "page-equipment", "Equipment page (Swim Club Manager)", "The equipment catalogue from Swim Club Manager with a page header and how to order.",
      body, cats=PG, post_types="page", block_types="core/post-content")

if __name__ == "__main__":
    f = os.path.join(os.path.dirname(__file__), "hr-new.json")
    old = json.load(open(f)); old.update(HR)
    json.dump(old, open(f, "w"), ensure_ascii=False, indent=1)
