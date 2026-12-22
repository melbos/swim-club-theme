"""Swim Club Manager versions of pages: the same patterns as patterns/page-*.php, with the
placeholder parts swapped for the plugin's shortcodes. Run after pages.py and pages2.py:
python3 tools/gen/pages4.py"""
import re, os

THEME = os.path.abspath(os.path.join(os.path.dirname(__file__), "..", ".."))
OPEN = re.compile(r"<!-- (/?)wp:([a-z0-9/-]+)(?: (\{.*?\}))? ?(/?)-->")


def block_span(text, marker, nth=0):
    """Start and end of the block whose opening comment contains marker."""
    starts = [m for m in OPEN.finditer(text) if not m.group(1) and marker in m.group(0)]
    first = starts[nth]
    if first.group(4):
        return first.start(), first.end()
    name, depth = first.group(2), 0
    for m in OPEN.finditer(text, first.start()):
        if m.group(2) != name or m.group(4):
            continue
        depth += -1 if m.group(1) else 1
        if depth == 0:
            return first.start(), m.end()
    raise ValueError(marker)


def swap(text, marker, new, nth=0):
    a, b = block_span(text, marker, nth)
    return text[:a] + new + text[b:]


def shortcode(code):
    return f"<!-- wp:shortcode -->\n{code}\n<!-- /wp:shortcode -->"


def esc(s):
    return s.replace("'", "\\'")


def t(s):
    return f"<?php echo esc_html__( '{esc(s)}', 'swim-club' ); ?>"


def body_of(slug):
    text = open(f"{THEME}/patterns/{slug}.php").read()
    return text[text.index("?>\n") + 3:]


def write(slug, title, desc, body):
    head = f"""<?php
/**
 * Title: {title}
 * Slug: swim-club/scm-{slug}
 * Categories: swim-club-pages
 * Description: {desc}
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1400
 *
 * @package SwimClub
 */

defined( 'ABSPATH' ) || exit;
?>
"""
    open(f"{THEME}/plugin-patterns/{slug}.php", "w").write(head + body)


# Parent account: the greeting, child switch, cards, fees, attendance and answers all come from the plugin.
b = body_of("page-account")
b = swap(b, '"className":"b-account"', f"""<!-- wp:group {{"metadata":{{"name":"Parent account"}},"tagName":"section","align":"full","className":"b-account b-account--scm","layout":{{"type":"constrained"}}}} -->
<section class="wp-block-group alignfull b-account b-account--scm">{shortcode('[swimclma_parent_account heading="h1"]')}</section>
<!-- /wp:group -->""")
b = swap(b, '"className":"b-plain-header b-account-header"', f"""<!-- wp:group {{"metadata":{{"name":"Page header"}},"tagName":"section","align":"full","className":"b-plain-header b-account-header b-account-header--scm","layout":{{"type":"constrained"}}}} -->
<section class="wp-block-group alignfull b-plain-header b-account-header b-account-header--scm"><!-- wp:paragraph {{"className":"c-crumb"}} -->
<p class="c-crumb"><span aria-current="page">{t('Parent account')}</span></p>
<!-- /wp:paragraph --></section>
<!-- /wp:group -->""")
write("page-account", "Parent account page (Swim Club Manager)", "The parent account from Swim Club Manager: fees and payment slips, training, attendance, competition answers and consents.", b)

# Schedule: the weekly grid comes from the club's groups.
b = body_of("page-schedule")
a, e = block_span(b, '"anchor":"week"')
card = b[a:e]
g = card.index("<!-- wp:group", card.index("<!-- /wp:group -->"))  # the grid of days, after the head row
ga, ge = block_span(card[g:], "wp:group")
card = card[:g] + shortcode('[swimclma_groups_schedule layout="week"]') + card[g + ge:]
b = b[:a] + card + b[e:]
write("page-schedule", "Training schedule page (Swim Club Manager)", "The weekly schedule from Swim Club Manager, the list of groups and the pools.", b)

# Competitions: the calendar rows come from the plugin.
b = body_of("page-competitions")
b = swap(b, '"className":"c-cal-list"', shortcode('[swimclma_competition_calendar layout="list" limit="5" filters="1" ical="1"]'))
# The plugin draws the filters and the iCal link itself.
a, e = block_span(b, '"className":"c-cal-head"')
head = b[a:e]
head = swap(head, '"className":"is-style-chips"', "")
b = b[:a] + head + b[e:]
i = b.index("Add the calendar to your phone (iCal)")
pa = b.rindex("<!-- wp:paragraph", 0, i)
pe = b.index("<!-- /wp:paragraph -->", i) + len("<!-- /wp:paragraph -->")
b = b[:pa] + b[pe:]
write("page-competitions", "Competitions page (Swim Club Manager)", "Season figures, the calendar from Swim Club Manager, the competitors' corner, latest results and reports.", b)

# About: "Write to us" becomes a real form.
b = body_of("page-about")
a = b.index(t("Write to us"))
btn = b.index("<!-- wp:buttons -->", a)
end = b.index("<!-- /wp:buttons -->", btn) + len("<!-- /wp:buttons -->")
b = b[:btn] + shortcode("[swimclma_contact_form]") + b[end:]
write("page-about", "About the club page (Swim Club Manager)", "The about page with the Swim Club Manager contact form.", b)

# Contact: the contact details and a form.
b = body_of("page-contact").rstrip() + f"""

<!-- wp:group {{"metadata":{{"name":"Write to us"}},"tagName":"section","align":"full","className":"b-contact-form","layout":{{"type":"constrained","contentSize":"44rem"}}}} -->
<section class="wp-block-group alignfull b-contact-form"><!-- wp:group {{"className":"is-style-card","layout":{{"type":"constrained"}}}} -->
<div class="wp-block-group is-style-card"><!-- wp:heading -->
<h2 class="wp-block-heading">{t('Write to us')}</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {{"className":"c-muted"}} -->
<p class="c-muted">{t('Questions about registration, groups or competitions: we answer within two working days.')}</p>
<!-- /wp:paragraph -->

{shortcode('[swimclma_contact_form]')}</div>
<!-- /wp:group --></section>
<!-- /wp:group -->
"""
write("page-contact", "Contact page (Swim Club Manager)", "Contact details and the Swim Club Manager contact form.", b)

# Event: the register card holds the entry form.
b = body_of("page-event")
a, e = block_span(b, '"anchor":"register"')
card = b[a:e]
btn = card.index("<!-- wp:buttons -->")
end = card.index("<!-- /wp:buttons -->") + len("<!-- /wp:buttons -->")
card = card[:btn] + shortcode('[swimclma_event_form event="Mini marathon" options="400 m|1.5 km|3 km"]') + card[end:]
b = b[:a] + card + b[e:]
write("page-event", "Event page (Swim Club Manager)", "The event page with the Swim Club Manager entry form.", b)
print("ok")

# Join: the plugin's form shows its own steps, so the drawn step list goes.
path = f"{THEME}/plugin-patterns/page-join.php"
text = open(path).read()
if '"className":"c-form-steps"' in text:
    text = swap(text, '"className":"c-form-steps"', "").replace("\n\n\n\n", "\n\n")
    open(path, "w").write(text)
print("join ok")
