"""Existing pages rebuilt to follow the design canvas: programmes, schedule, competitions, about, parents,
documents, sponsors, links and contact. Run after pages.py (it imports its strings): python3 tools/gen/pages2.py"""
import json
from helpers import *  # noqa: F401,F403
import pages  # noqa: F401  (writes the new pages and fills HR)
from pages import H, I, HOME, ABOUT, COMPS, photo_card, person, N

def query_cards(per_page=3, level=3):
    return (f'<!-- wp:query {{"queryId":20,"query":{{"perPage":{per_page},"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}}}} -->\n'
            '<div class="wp-block-query"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->\n'
            '<!-- wp:group {"className":"is-style-card c-card","layout":{"type":"constrained"}} -->\n'
            '<div class="wp-block-group is-style-card c-card"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/10"} /-->\n\n'
            '<!-- wp:group {"className":"c-card__body","layout":{"type":"constrained"}} -->\n'
            '<div class="wp-block-group c-card__body"><!-- wp:post-date {"className":"c-card__date"} /-->\n\n'
            f'<!-- wp:post-title {{"isLink":true,"level":{level},"fontSize":"large"}} /--></div>\n<!-- /wp:group --></div>\n<!-- /wp:group -->\n'
            '<!-- /wp:post-template -->\n\n<!-- wp:query-no-results /--></div>\n<!-- /wp:query -->')

def with_id(markup, cn, aid, tag="section"):
    extra = ' alignfull' if tag == "section" else ''
    return (markup.replace(f'<{tag} class="wp-block-group{extra} {cn}">', f'<{tag} id="{aid}" class="wp-block-group{extra} {cn}">', 1)
            .replace(f'"className":"{cn}"', f'"anchor":"{aid}","className":"{cn}"', 1))

# ---------------------------------------------------------------- programmes (A-programi)
def prog_card(src, alt, age, title, text, price, note, href):
    return card(image(src, alt, ratio="16/10"),
                group(p(age, cn="c-label"), h(a_(title, href), 3, size="x-large"), p(text, cn="c-muted"),
                      row(p(f"<strong>{price}</strong>"), p(note, cn="c-muted", size="small"), justify="space-between", cn="c-prog-card__foot"),
                      cn="c-card__body", layout={"type": "default"}), cn="c-card c-prog-card")

page("programmes", "Programmes page", "All programmes as photo cards with age, price and free places, the swimmer's path and a free assessment.",
    page_header(I("open-water.jpg"), [HOME, H("Programmes", "Programi")], H("Programmes", "Programi"),
                H("From the first meeting with the water to competitions, and evening sessions for adults. Every programme has its own page with groups, schedule, price and registration.",
                  "Od prvog susreta s vodom do natjecanja, i večernji termini za odrasle. Svaki program ima svoju stranicu s grupama, rasporedom, cijenom i upisom.")),
    section(chips((H("All", "Svi"), url("/programmes/")), (H("Children 4–6", "Djeca 4–6"), url("/programmes/beginners/")), (H("Children 6–14", "Djeca 6–14"), url("/programmes/swimming-school/")),
                  (H("Competitors", "Natjecatelji"), url("/programmes/competitive/")), (H("Adults", "Odrasli"), url("/programmes/adults/")), (H("Summer", "Ljeto"), url("/programmes/summer-school/"))),
            grid(prog_card(I("pool-indoor.jpg"), TA("An indoor pool with lane ropes", "Zatvoreni bazen s plovcima"), H("4–6 years", "4–6 godina"), H("Beginners", "Obuka neplivača"),
                           H("A two-week course in the shallow pool: getting used to water, floating, the first strokes.", "Dvotjedni tečaj u plitkom bazenu: prilagodba na vodu, plutanje, prvi zaveslaji."),
                           H("€60 / course", "60 € / tečaj"), H("Next course 1 October", "Sljedeći tečaj 1. listopada"), url("/programmes/beginners/")),
                 prog_card(I("backstroke.jpg"), TA("A swimmer swimming backstroke", "Plivač pliva leđno"), H("6–10 years", "6–10 godina"), H("Swimming school", "Škola plivanja"),
                           H("Four strokes over the season in small groups, two to three sessions a week.", "Četiri tehnike kroz sezonu u malim grupama, dva do tri treninga tjedno."),
                           H("€40 / month", "40 € / mj."), H("4 places free", "4 slobodna mjesta"), url("/programmes/swimming-school/")),
                 prog_card(I("pool-outdoor.jpg"), TA("The outdoor pool where the club trains", "Otvoreni bazen na kojem klub trenira"), H("8–14 years", "8–14 godina"), H("Advanced school", "Usavršavanje"),
                           H("For children who can swim and want more, with no need to compete.", "Za djecu koja plivaju i žele više, bez obveze natjecanja."),
                           H("€45 / month", "45 € / mj."), H("2 places free", "2 slobodna mjesta"), url("/programmes/advanced-school/")),
                 prog_card(I("start.jpg"), TA("Swimmers diving in at a race start", "Plivači skaču u vodu na startu"), H("by the coach's invitation", "po pozivu trenera"), H("Competitors", "Natjecatelji"),
                           H("Training towards national qualifying times, competitions and training camps.", "Treninzi prema normama saveza, natjecanja i pripreme."),
                           H("€55 / month", "55 € / mj."), H("Trial session by arrangement", "Probni trening uz dogovor"), url("/programmes/competitive/")),
                 prog_card(I("pool-indoor.jpg"), TA("Lanes of the indoor pool", "Staze zatvorenog bazena"), H("adults", "odrasli"), H("Swimming for adults", "Plivanje za odrasle"),
                           H("Evening sessions for beginners and recreational swimmers, technique coaching.", "Večernji termini za početnike i rekreativce, korekcija tehnike."),
                           H("€35 / month", "35 € / mj."), H("Join any time of the year", "Upis cijele godine"), url("/programmes/adults/")),
                 prog_card(I("open-water.jpg"), TA("Swimmers in open water near boats", "Plivači u otvorenom moru uz čamce"), H("5–12 years", "5–12 godina"), H("Summer school", "Ljetna škola"),
                           H("Courses in shifts in July and August, in the sea and in the pool.", "Tečajevi po smjenama u srpnju i kolovozu, na moru i u bazenu."),
                           H("€80 / shift", "80 € / smjena"), H("Entries from 1 June", "Prijave od 1. lipnja"), url("/programmes/summer-school/")),
                 min_w="18rem", cols=3),
            cn="b-programme-list", name="Programmes"),
    pattern_ref("swim-club/swimmers-path"),
    section(columns(column(h(H("Not sure which programme?", "Niste sigurni koji program?")),
                           p(H("Come to a free assessment: the coach watches your child in the water and suggests a group. Every Saturday at 9:00.",
                               "Dođite na besplatnu procjenu: trener pogleda dijete u vodi i predloži grupu. Termini su svake subote u 9:00."), cn="c-lead"),
                           buttons(button(H("Book an assessment", "Prijava za procjenu"), url("/join/")), button(H("Ask us", "Pitajte nas"), url("/contact/"), outline=True)), width="66.66%"),
                    column(image(I("backstroke.jpg"), TA("A swimmer swimming backstroke", "Plivač pliva leđno"), ratio="4/3", cn="is-style-rounded-photo"), width="33.33%")),
            cn="b-assessment", name="Free assessment"),
)

# ---------------------------------------------------------------- schedule (A-raspored)
def day(name, items):
    return group(h(name, 3, size="large"),
                 ul([f'<strong>{tm}</strong> {grp}' for tm, grp in items], cn="c-day__list"), cn="c-day", layout={"type": "default"})

SS1, SS2, SS3, AA, AB, CAD, JUN, ADU = (H("SS 1", "ŠP 1"), H("SS 2", "ŠP 2"), H("SS 3", "ŠP 3"), H("Advanced A", "Usavršavanje A"), H("Advanced B", "Usavršavanje B"),
                                         H("Cadets", "Kadeti"), H("Juniors", "Juniori"), H("Adults", "Odrasli"))
page("schedule", "Training schedule page", "The weekly schedule by day, the list of groups with free places, and the pools.",
    page_header(I("pool-indoor.jpg"), [HOME, H("Schedule", "Raspored")], H("Training schedule", "Raspored treninga"),
                H("All training sessions this season. When a coach changes a time in Swim Club Manager, the change shows here at once, with no new PDF.",
                  "Svi treninzi ove sezone. Kad trener promijeni termin u Swim Club Manageru, promjena je odmah ovdje, bez novog PDF-a.")),
    section(chips((H("All programmes", "Svi programi"), "#week"), (H("Swimming school", "Škola plivanja"), "#groups"), (H("Advanced school", "Usavršavanje"), "#groups"),
                  (H("Competitors", "Natjecatelji"), "#groups"), (H("Adults", "Odrasli"), "#groups")),
            with_id(card(row(h(H("Weekly schedule", "Tjedni raspored")), status(H("Updated from Swim Club Manager", "Ažurirano iz Swim Club Managera"), "ok"), justify="space-between", cn="c-week__head"),
                         grid(day(H("Monday", "Ponedjeljak"), [("06:30", CAD), ("17:00", SS1), ("18:00", SS3), ("18:30", AA), ("19:30", JUN)]),
                              day(H("Tuesday", "Utorak"), [("06:30", CAD), ("17:45", SS2), ("18:30", AB), ("20:00", ADU)]),
                              day(H("Wednesday", "Srijeda"), [("06:30", CAD), ("17:00", SS1), ("18:00", SS3), ("18:30", AA), ("19:30", JUN)]),
                              day(H("Thursday", "Četvrtak"), [("06:30", CAD), ("17:45", SS2), ("18:30", AB), ("20:00", ADU)]),
                              day(H("Friday", "Petak"), [("06:30", CAD), ("17:00", SS1), ("19:30", JUN)]),
                              day(H("Saturday", "Subota"), [("08:00", CAD), ("09:00", H("SS weekend", "ŠP vikend")), ("10:00", H("Assessment (free)", "Procjena (besplatno)"))]),
                              min_w="10rem", cols=6),
                         cn="c-week"), "is-style-card c-week", "week", tag="div"),
            cn="b-week", name="Weekly schedule"),
    with_id(section(h(H("Groups", "Grupe")),
                    p(H("The swimmer list opens next to each group. A family can keep the child off the public list in the parent account.",
                        "Popis plivača otvara se uz grupu. Obitelj može u roditeljskom računu isključiti dijete iz javnog popisa."), cn="c-muted"),
                    table2([[SS1, H("Swimming school", "Škola plivanja"), H("Mon, Wed, Fri", "pon, sri, pet"), "17:00–17:45", H("Small pool", "Mali bazen"), N, '<span class="c-badge c-badge--ok">8 / 12</span>'],
                            [SS2, H("Swimming school", "Škola plivanja"), H("Tue, Thu", "uto, čet"), "17:45–18:30", H("Small pool", "Mali bazen"), N, f'<span class="c-badge c-badge--warn">{H("full", "popunjeno")}</span>'],
                            [SS3, H("Swimming school", "Škola plivanja"), H("Mon, Wed", "pon, sri"), "18:00–18:45", H("Small pool", "Mali bazen"), N, '<span class="c-badge c-badge--ok">10 / 12</span>'],
                            [AA, H("Advanced school", "Usavršavanje"), H("Mon, Wed", "pon, sri"), "18:30–19:30", H("50 m pool", "Bazen 50 m"), N, '<span class="c-badge c-badge--ok">14 / 16</span>'],
                            [CAD, H("Competitors", "Natjecatelji"), H("Mon–Fri", "pon–pet"), "06:30–08:00", H("50 m pool", "Bazen 50 m"), N, f'<span class="c-badge c-badge--info">{H("by invitation", "po pozivu")}</span>'],
                            [ADU, H("Adults", "Odrasli"), H("Tue, Thu", "uto, čet"), "20:00–21:00", H("50 m pool", "Bazen 50 m"), N, '<span class="c-badge c-badge--ok">9 / 14</span>']],
                           head=[H("Group", "Grupa"), H("Programme", "Program"), H("Days", "Dani"), H("Time", "Vrijeme"), H("Pool", "Bazen"), H("Coach", "Trener"), H("Places", "Mjesta")]),
                    grid(card(h(H("Small pool", "Mali bazen"), 3, size="large"), p(H("Pool address · 25 m, 0.9–1.2 m deep", "Adresa bazena · 25 m, dubina 0,9–1,2 m"), cn="c-muted")),
                         card(h(H("50 m pool", "Bazen 50 m"), 3, size="large"), p(H("Pool address · 8 lanes, entrance on the south side", "Adresa bazena · 8 staza, ulaz s južne strane"), cn="c-muted")),
                         card(h(H("A change of time?", "Promjena termina?"), 3, size="large"), p(H("Everyone in the group gets an email, and the change shows here too.", "Obavijest stiže e-poštom svima u grupi, a promjena je i ovdje."), cn="c-muted"), cn="c-note-card"),
                         min_w="15rem"),
                    cn="b-groups-table is-style-white", name="Groups"), "b-groups-table is-style-white", "groups"),
)

# ---------------------------------------------------------------- competitions (A-natjecanja)
def cal_row(d, m, title, meta, count, st, kind):
    return group(group(p(d, cn="c-date__day"), p(m, cn="c-date__month"), cn="c-date", layout={"type": "default"}),
                 group(h(a_(title, url("/calendar/")), 3, size="large"), p(meta, cn="c-muted", size="small"), cn="c-cal__title", layout={"type": "default"}),
                 p(count, cn="c-muted", size="small"), status(st, kind), cn="c-cal", layout={"type": "default"})

page("competitions", "Competitions page", "Season figures, the competition calendar with entry status, the competitors' corner, latest results and competition reports.",
    page_header(I("start.jpg"), [HOME, H("Competitions", "Natjecanja")], H("Competitions", "Natjecanja"),
                H("The season calendar, entries and results. Parents enter their child in the parent account, and results come from the federation's database.",
                  "Kalendar sezone, prijave i rezultati. Roditelji prijavljuju dijete u roditeljskom računu, a rezultati stižu iz baze saveza."),
                tiles(tile(H("Competitions this season", "Natjecanja ove sezone"), "12"), tile(H("Medals", "Medalje"), "57"), tile(H("Personal bests", "Osobni rekordi"), "140"),
                      cn="c-tiles--on-dark", min_w="10rem")),
    section(layout(
        [row(h(H("Calendar", "Kalendar")), chips((H("All", "Sve"), url("/competitions/")), (H("Entries open", "Otvorene prijave"), url("/calendar/")), ("25 m", url("/calendar/")), ("50 m", url("/calendar/"))),
             justify="space-between", cn="c-cal-head"),
         group(cal_row("14", H("Dec", "pro"), H("Records gala", "Miting rekorda"), H("City pool · 25 m · younger cadets to seniors", "Gradski bazen · 25 m · mlađi kadeti – seniori"), H("18 entered", "18 prijavljenih"), H("Entries until 7 Dec", "Prijave do 7. 12."), "ok"),
               cal_row("21", H("Dec", "pro"), H("Regional age group championships", "Prvenstvo regije za dobne kategorije"), H("Regional pool · 50 m", "Regionalni bazen · 50 m"), H("12 entered", "12 prijavljenih"), H("Entries until 10 Dec", "Prijave do 10. 12."), "ok"),
               cal_row("11", H("Jan", "sij"), H("National winter championships", "Zimsko državno prvenstvo"), H("National pool · 25 m · qualifying times", "Državni bazen · 25 m · po normama"), H("qualifying times", "norme"), H("Soon", "Uskoro"), "info"),
               cal_row("25", H("Jan", "sij"), H("Club gala", "Miting kluba"), H("Home pool · all ages", "Domaći bazen · svi uzrasti"), H("host", "domaćin"), H("Soon", "Uskoro"), "info"),
               cal_row("08", H("Feb", "velj"), H("Winter cup", "Zimski kup"), H("Town pool · 25 m · younger cadets", "Gradski bazen · 25 m · mlađi kadeti"), H("–", "–"), H("Soon", "Uskoro"), "info"),
               cn="c-cal-list", layout={"type": "default"}),
         more(H("Add the calendar to your phone (iCal)", "Dodaj kalendar u mobitel (iCal)") + " →", url("/calendar/"))],
        [card(h(H("Entering a competition", "Prijava na natjecanje"), 3, size="large"),
              p(H("The parent confirms in the parent account by the deadline. The coach sees the list and sends the entry to the federation.",
                  "Roditelj potvrđuje dolazak u roditeljskom računu do roka. Trener vidi popis i šalje prijavu savezu."), cn="c-muted", size="small"),
              buttons(button(H("Open the account", "Otvori račun"), url("/account/")))),
         card(h(H("Competitors' corner", "Kutak za natjecatelje"), 3, size="large"),
              ul([a_(H("National qualifying times", "Norme za državna prvenstva"), url("/documents/")) + ' <span class="c-muted">PDF</span>',
                  a_(H("World Aquatics points", "World Aquatics bodovi"), "https://www.worldaquatics.com/") + ' <span class="c-muted">↗</span>',
                  a_(H("Competition rules", "Pravilnik o natjecanjima"), url("/documents/")) + ' <span class="c-muted">PDF</span>',
                  a_(H("Support for training camps", "Sufinanciranje priprema"), url("/documents/")) + ' <span class="c-muted">PDF</span>'], cn="is-style-links"))]),
        cn="b-calendar", name="Calendar"),
    section(row(h(H("Latest results", "Zadnji rezultati")), p(H("Regional championships · 3 May · from the federation's database", "Prvenstvo regije · 3. svibnja · iz baze saveza"), cn="c-muted", size="small"),
                justify="space-between", valign="bottom", cn="c-results-head"),
            table2([[N, "2013", H("100 m backstroke", "100 m leđno"), f'1:12.45 <span class="c-badge c-badge--ok">{H("personal best", "osobni rekord")}</span>', "1."],
                    [N, "2012", H("200 m individual medley", "200 m mješovito"), "2:38.10", "2."],
                    [N, "2014", H("50 m butterfly", "50 m leptir"), f'0:33.02 <span class="c-badge c-badge--ok">{H("personal best", "osobni rekord")}</span>', "3."],
                    [N, "2011", H("400 m freestyle", "400 m slobodno"), "4:41.77", "4."],
                    [N, "2013", H("100 m breaststroke", "100 m prsno"), "1:24.90", "2."]],
                   head=[H("Swimmer", "Plivač"), H("Born", "Godište"), H("Event", "Disciplina"), H("Time", "Vrijeme"), H("Place", "Mjesto")], cn="is-style-clean c-results-table"),
            buttons(button(H("All results of the season", "Svi rezultati sezone"), url("/results/"), outline=True), button(H("Club records", "Klupski rekordi"), url("/results/#records"), outline=True)),
            cn="b-latest-results is-style-white", name="Latest results"),
    section(h(H("Competition reports", "Izvještaji s natjecanja")), query_cards(), cn="b-reports", name="Competition reports"),
)

# ---------------------------------------------------------------- about (A-o-klubu)
def figure(value, label):
    return group(p(value, cn="c-tile__value"), p(label, cn="c-tile__label"), cn="c-tile c-tile--figure", layout={"type": "default"})

def coach_card(name, role, groups):
    return card(avatar(), h(name, 3, size="large"), p(role), p(groups, cn="c-muted", size="small"), cn="c-coach")

page("about", "About the club page", "Key figures, the club story, coaches, the board, pools, contact details and sponsors.",
    page_header(I("backstroke.jpg"), [HOME, H("About the club", "O klubu")], H("About the club", "O klubu"),
                H("A swimming club since 1965. We teach children to swim, take them to competitions and bring together adults who love the sea and the pool.",
                  "Plivački klub od 1965. Učimo djecu plivati, vodimo ih do natjecanja i okupljamo odrasle koji vole more i bazen.")),
    section(grid(figure("320", H("members", "članova")), figure("12", H("licensed coaches", "licenciranih trenera")), figure("57", H("medals last season", "medalja prošle sezone")),
                 figure("1965", H("year founded", "godina osnutka")), min_w="10rem", cols=4), cn="b-tiles", name="Key figures"),
    section(columns(column(h(H("Our story", "Naša priča")),
                           p(H("A short history of the club goes here: who founded it, the first pool, the first medals and the people who built it. The club writes the text; the theme gives it room.",
                               "Ovdje ide kratka povijest kluba: tko ga je osnovao, prvi bazen, prve medalje i ljudi koji su ga gradili. Tekst piše klub, tema daje prostor."), cn="c-lead"),
                           more(H("From the club history", "Iz povijesti kluba") + " →", url("/about/history/")), width="58%"),
                    column(image(I("start.jpg"), TA("Swimmers diving in at a race start", "Plivači skaču u vodu na startu"), ratio="4/3", cn="is-style-rounded-photo"), width="42%")),
            cn="b-story", name="Our story"),
    section(h(H("Coaches", "Treneri")),
            p(H("The club adds photos of the coaches. Until then the theme shows this outline.", "Fotografije trenera dodaje klub. Dok ih nema, tema prikazuje ovaj oblik."), cn="c-muted"),
            grid(coach_card(N, H("Head coach", "Glavni trener"), H("Competitors, cadets", "Natjecatelji, kadeti")), coach_card(N, H("Coach", "Trener"), H("Advanced school", "Usavršavanje")),
                 coach_card(N, H("Coach", "Trenerica"), H("Swimming school", "Škola plivanja")), coach_card(N, H("Coach", "Trener"), H("Beginners, adults", "Obuka neplivača, odrasli")), min_w="13rem", cols=4),
            layout([h(H("Board", "Uprava")),
                    table2([[f'<span class="c-muted">{H("President", "Predsjednik")}</span>', N], [f'<span class="c-muted">{H("Vice president", "Dopredsjednica")}</span>', N],
                            [f'<span class="c-muted">{H("Secretary", "Tajnica")}</span>', N], [f'<span class="c-muted">{H("Treasurer", "Blagajnik")}</span>', N]], cn="is-style-clean c-board")],
                   [card(h(H("Pools", "Bazeni"), 3, size="large"),
                         ul([f'<strong>{H("Small pool", "Mali bazen")}</strong><br><span class="c-muted">{H("Pool address", "Adresa bazena")}</span>',
                             f'<strong>{H("50 m pool", "Bazen 50 m")}</strong><br><span class="c-muted">{H("Pool address", "Adresa bazena")}</span>'], cn="is-style-links"),
                         more(H("Open in maps", "Otvori u kartama") + " →", url("/contact/")))], cn="c-layout--board"),
            cn="b-coaches is-style-white", name="Coaches and board"),
    with_id(section(layout(
        [h(H("Contact", "Kontakt")),
         grid(group(p(f'<strong>{H("Club office", "Ured kluba")}</strong><br>{H("Pool address, street and number", "Adresa bazena, ulica i broj")}<br>{H("Mon–Fri, 17:00–19:00", "pon–pet, 17:00–19:00")}'), cn="c-tile", layout={"type": "default"}),
              group(p(f'<strong>{H("Email and phone", "E-pošta i telefon")}</strong><br><a href="mailto:club@example.com">club@example.com</a><br>+00 00 000 0000'), cn="c-tile", layout={"type": "default"}),
              group(p(f'<strong>{H("Club details", "Podaci")}</strong><br>{H("Tax number of the club", "OIB kluba")}<br>{H("IBAN of the club", "IBAN kluba")}'), cn="c-tile", layout={"type": "default"}),
              min_w="12rem", cols=3)],
        [card(h(H("Write to us", "Pišite nam"), 3, size="large"),
              p(H("Questions about registration, groups or competitions: we answer within two working days.", "Pitanja o upisu, grupama ili natjecanjima: odgovaramo u dva radna dana."), cn="c-muted", size="small"),
              buttons(button(H("Send an email", "Pošalji e-poštu"), "mailto:club@example.com")))]),
        row(p(H("Sponsors and partners", "Pokrovitelji i partneri"), cn="c-muted"),
            *[group(p(H("Sponsor logo", "Logo pokrovitelja")), cn="c-logo-box c-logo-box--small") for _ in range(6)], cn="c-sponsor-strip"),
        cn="b-about-contact", name="Contact"), "b-about-contact", "contact"),
)

page("contact", "Contact page", "Address, office hours, email and phone, pools and a way to write to the club.",
    page_header(I("pool-outdoor.jpg"), [ABOUT, H("Contact", "Kontakt")], H("Contact", "Kontakt"), H("Write, call or visit us at the pool.", "Pišite, nazovite ili nas posjetite na bazenu.")),
    pattern_ref("swim-club/contact"))

# ---------------------------------------------------------------- parents (A-roditelji)
def qcard(icon, title, text, href):
    return card(p("", cn="c-quick__icon c-icon--" + icon), h(a_(title, href), 3, size="large"), p(text, cn="c-muted", size="small"), cn="c-quick")

def step_card(n, title, text):
    return card(p(n, cn="c-step-card__n"), h(title, 3, size="large"), p(text, cn="c-muted", size="small"), cn="c-step-card")

FAQ = [(H("What does my child need to bring?", "Što dijete treba ponijeti?"), H("Swimsuit, cap, goggles, towel, flip-flops and a bottle of water.", "Kupaći kostim, kapicu, naočale, ručnik, papuče i bočicu vode.")),
       (H("How do I get the payment slip?", "Kako dobivam uplatnicu?"), H("At the start of each month by email and in the parent account, with a barcode for mobile banking.", "Početkom mjeseca e-poštom i u roditeljskom računu, s barkodom za plaćanje mobilnim bankarstvom.")),
       (H("Is there a discount for a second child?", "Ima li popusta za drugo dijete?"), H("Yes, as set in the membership fee decision for the season.", "Da, prema odluci o članarini za tekuću sezonu.")),
       (H("What if my child misses a session?", "Što ako dijete propusti trening?"), H("Tell the coach; the session can be made up in another group of the same programme if there is room.", "Javite treneru; trening se može nadoknaditi u drugoj grupi istog programa ako ima mjesta.")),
       (H("Is a medical certificate needed?", "Treba li liječnička potvrda?"), H("For competitors yes, once a year. For the swimming school a statement from the parent at registration is enough.", "Za natjecatelje da, jednom godišnje. Za školu plivanja dovoljna je izjava roditelja pri upisu.")),
       (H("Can I watch the session?", "Mogu li gledati trening?"), H("From the stand, yes; only children and coaches go into the changing rooms and to the pool side.", "S tribine da; u svlačionicu i uz bazen ulaze samo djeca i treneri."))]

page("parents", "For parents page", "Quick links for parents, the first day at the pool, the parent account and frequently asked questions.",
    page_header(I("pool-outdoor.jpg"), [HOME, H("For parents", "Za roditelje")], H("For parents", "Za roditelje"),
                H("Everything in one place: when training is, how to pay the fee, what to bring and how to enter your child for a competition.",
                  "Sve na jednom mjestu: kada je trening, kako platiti članarinu, što ponijeti i kako prijaviti dijete na natjecanje.")),
    section(grid(qcard("clock", H("When is training?", "Kada je trening?"), H("The schedule of all groups", "Raspored svih grupa"), url("/schedule/")),
                 qcard("pen", H("Registering your child", "Upis djeteta"), H("Programmes by age", "Programi po uzrastu"), url("/join/")),
                 qcard("euro", H("Fees and payment slip", "Članarina i uplatnica"), H("Pay with a barcode", "Plaćanje barkodom"), url("/account/")),
                 qcard("medal", H("Competitions", "Natjecanja"), H("Calendar and entries", "Kalendar i prijave"), url("/competitions/")), min_w="13rem", cols=4),
            cn="b-quick-links", name="Quick links"),
    with_id(section(h(H("The first day at the pool", "Prvi dan na bazenu")),
                    grid(step_card("1", H("Come 15 minutes early", "Dođite 15 minuta ranije"), H("The club entrance is on the south side, changing rooms on the left.", "Ulaz za klub je s južne strane, svlačionice lijevo.")),
                         step_card("2", H("The coach meets your child", "Trener preuzima dijete"), H("At the pool side, with the group list on a tablet.", "Na rubu bazena, uz popis grupe na tabletu.")),
                         step_card("3", H("Parents on the stand", "Roditelji na tribini"), H("The session lasts 45 minutes; the stand is open.", "Trening traje 45 minuta, tribina je otvorena.")),
                         step_card("4", H("After the session", "Nakon treninga"), H("A shower and dry hair before going out, especially in winter.", "Tuširanje i sušenje kose prije izlaska, osobito zimi.")),
                         min_w="13rem", cols=4),
                    cn="b-first-day is-style-white", name="The first day"), "b-first-day is-style-white", "first-day"),
    with_id(section(columns(column(h(H("Parent account", "Roditeljski račun")),
                                   p(H("Fees and payment slips, attendance, competition entries, equipment orders and consent. You get access by email after registration.",
                                       "Članarine i uplatnice, dolasci, prijave na natjecanja, narudžba opreme i privole. Pristup dobivate e-poštom nakon upisa."), cn="c-lead"),
                                   buttons(button(H("Sign in to the account", "Prijava u račun"), url("/login/")), button(H("No access yet", "Nemam pristup"), url("/contact/"), outline=True)), width="58%"),
                            column(image(I("backstroke.jpg"), TA("A swimmer swimming backstroke", "Plivač pliva leđno"), ratio="4/3", cn="is-style-rounded-photo"), width="42%")),
                    cn="b-parent-account", name="Parent account"), "b-parent-account", "account"),
    with_id(section(h(H("Frequently asked questions", "Česta pitanja")),
                    p(H("Can't find the answer? Write to club@example.com.", "Ne nalazite odgovor? Pišite na club@example.com."), cn="c-muted"),
                    *[details(q, p(a)) for q, a in FAQ],
                    cn="b-faq is-style-white", name="FAQ"), "b-faq is-style-white", "faq"),
)

# ---------------------------------------------------------------- documents (A-dokumenti)
def doc(kind, title, meta, href=None):
    return f'<span class="c-doc-type">{kind}</span> {a_(title, href or url("/documents/"))} <span class="c-muted">{meta}</span>'

def doc_card(title, items):
    return card(h(title, 3, size="large"), ul(items, cn="is-style-links c-docs"))

page("documents", "Documents page", "Club documents in four groups, with a search and a note about online forms.",
    page_header(I("start.jpg"), [HOME, H("Documents", "Dokumenti")], H("Documents", "Dokumenti"),
                H("Only the latest version. Older versions stay in the archive, and forms that can be filled in online are no longer PDFs.",
                  "Uvijek samo zadnja verzija. Starije verzije ostaju u arhivi, a obrasci koji se mogu ispuniti online više nisu PDF."),
                dyn("search", {"label": H("Search documents", "Pretraži dokumente"), "placeholder": H("e.g. membership fee", "npr. članarina"), "buttonText": H("Search", "Traži"), "className": "c-search c-search--on-dark"})),
    section(grid(doc_card(H("Club", "Klub"), [doc("PDF", H("Statute of the club", "Statut kluba"), H("PDF · 2024", "PDF · 2024.")), doc("PDF", H("Membership fee decision", "Odluka o članarini"), H("PDF · 1 Sep", "PDF · 1. 9.")),
                                              doc("PDF", H("Annual report", "Izvješće o radu"), "PDF"), doc("PDF", H("Financial report", "Financijsko izvješće"), "PDF"),
                                              doc("WEB", H("Privacy policy", "Politika privatnosti"), H("page", "stranica"), "<?php echo esc_url( get_privacy_policy_url() ? get_privacy_policy_url() : home_url( '/' ) ); ?>")]),
                 doc_card(H("For parents", "Za roditelje"), [doc(H("FORM", "OBR"), H("Registration form (online)", "Pristupnica (online)"), H("form", "obrazac"), url("/join/")), doc("PDF", H("Photo consent", "Privola za fotografiranje"), "PDF"),
                                                             doc("PDF", H("Medical certificate – instructions", "Liječnička potvrda – upute"), "PDF"), doc("PDF", H("Pool rules", "Kućni red bazena"), "PDF")]),
                 doc_card(H("Competitions", "Natjecanja"), [doc("PDF", H("National qualifying times", "Norme za državna prvenstva"), H("PDF · federation", "PDF · savez")), doc("PDF", H("Competition rules", "Pravilnik o natjecanjima"), "PDF"),
                                                            doc("WEB", H("World Aquatics points", "World Aquatics bodovi"), "↗", "https://www.worldaquatics.com/"), doc("PDF", H("Support for training camps", "Sufinanciranje priprema"), "PDF")]),
                 doc_card(H("Coaches and board", "Treneri i uprava"), [doc("PDF", H("Work plan and programme", "Plan i program rada"), "PDF"), doc("PDF", H("Assembly minutes", "Zapisnici skupštine"), H("PDF · archive", "PDF · arhiva")),
                                                                       doc("DOCX", H("Volunteer agreement", "Ugovor o volontiranju"), "DOCX")]),
                 min_w="20rem", cols=2),
            card(row(p(f'<strong>{H("Where are the group lists and the schedule?", "Gdje su popisi grupa i raspored?")}</strong> {H("They are no longer PDFs: the", "Više nisu PDF:")} {a_(H("schedule", "raspored"), url("/schedule/"))} {H("and the group lists are on the website and always up to date.", "i popisi grupa su na stranici i uvijek aktualni.")}'),
                     buttons(button(H("Schedule", "Raspored"), url("/schedule/"), outline=True)), justify="space-between", cn="c-docs-note"), cn="c-note-card"),
            cn="b-documents", name="Documents"),
)

# ---------------------------------------------------------------- sponsors (A-pokrovitelji)
page("sponsors", "Sponsors and donations page", "Main sponsors, partners, sponsorship packages and donations.",
    page_header(I("start.jpg"), [ABOUT, H("Sponsors and donations", "Pokrovitelji i donacije")], H("Sponsors and donations", "Pokrovitelji i donacije"),
                H("The club lives on membership fees, the town and the people who support it. Thank you to everyone who helps children swim.",
                  "Klub živi od članarina, grada i ljudi koji ga podržavaju. Hvala svima koji pomažu da djeca plivaju.")),
    section(h(H("Main sponsors", "Glavni pokrovitelji")),
            grid(*[group(p(H("Sponsor logo", "Logo pokrovitelja")), cn="c-logo-box c-logo-box--large") for _ in range(3)], min_w="15rem", cols=3),
            h(H("Partners and friends of the club", "Partneri i prijatelji kluba"), 3, size="x-large"),
            grid(*[group(p(H("Partner logo", "Logo partnera")), cn="c-logo-box") for _ in range(8)], min_w="10rem", cols=4),
            cn="b-sponsor-logos", name="Sponsors"),
    section(layout(
        [h(H("Become a sponsor", "Postanite pokrovitelj")),
         p(H("Your logo on T-shirts and caps, on the website and at the club gala. Packages are agreed each season.", "Logo na majicama i kapama, na stranici i na mitingu kluba. Paketi se dogovaraju po sezoni."), cn="c-lead"),
         grid(card(h(H("Friend of the club", "Prijatelj kluba"), 3, size="large"), p(H("logo on the website and in the gala programme", "logo na stranici i u biltenu mitinga"), cn="c-muted", size="small")),
              card(h(H("Event sponsor", "Pokrovitelj događanja"), 3, size="large"), p(H("name and logo at a gala or the marathon", "naziv i logo na mitingu ili maratonu"), cn="c-muted", size="small")),
              card(h(H("Main sponsor", "Glavni pokrovitelj"), 3, size="large"), p(H("logo on the kit and all materials", "logo na opremi i svim materijalima"), cn="c-muted", size="small")), min_w="11rem", cols=3),
         buttons(button(H("Get in touch", "Javite nam se"), url("/contact/")))],
        [card(h(H("Donations", "Donacije"), 3, size="large"),
              p(H("Pay into the club account, marked “Donation”.", "Uplata na račun kluba, s naznakom „Donacija“.")),
              p(f'{H("IBAN of the club", "IBAN kluba")}<br>{H("Reference: donation", "Poziv na broj: donacija")}<br>{H("Tax number of the club", "OIB kluba")}', cn="c-muted", size="small"),
              p(H("We send a donation receipt on request.", "Na zahtjev šaljemo potvrdu o donaciji."), size="small"))]),
        cn="b-become-sponsor is-style-white", name="Become a sponsor"),
)

# ---------------------------------------------------------------- links (A-poveznice)
def link_card(title, items):
    return card(h(title, 3, size="large"), ul([f'{a_(t, href)} <span class="c-muted">{dom}</span>' for t, href, dom in items], cn="is-style-links"))

page("links", "Useful links page", "Links to federations, the town and pools, and resources for parents.",
    page_header(I("pool-indoor.jpg"), [(H("Documents", "Dokumenti"), url("/documents/")), H("Useful links", "Korisne poveznice")], H("Useful links", "Korisne poveznice"),
                H("Federations, pools and the pages parents and swimmers need most often.", "Savezi, bazeni i stranice koje roditelji i plivači najčešće trebaju.")),
    section(grid(link_card(H("Federations", "Savezi"), [(H("National swimming federation", "Nacionalni plivački savez"), url("/links/"), H("your federation", "vaš savez")),
                                                       ("European Aquatics", "https://www.europeanaquatics.org/", "europeanaquatics.org ↗"),
                                                       ("World Aquatics", "https://www.worldaquatics.com/", "worldaquatics.com ↗")]),
                 link_card(H("Town and pools", "Grad i bazeni"), [(H("City pool", "Gradski bazen"), url("/contact/"), "↗"), (H("Town sports association", "Sportska zajednica grada"), url("/links/"), "↗"),
                                                                 (H("Public swimming times", "Raspored javnog kupanja"), url("/schedule/"), "↗")]),
                 link_card(H("For parents", "Za roditelje"), [(H("Medical check-ups for athletes", "Liječnički pregled sportaša"), url("/parents/#faq"), "↗"), (H("Children's safety in water", "Sigurnost djece u vodi"), url("/parents/"), "↗"),
                                                             (H("Nutrition for young athletes", "Prehrana mladih sportaša"), url("/parents/"), "↗")]),
                 min_w="16rem", cols=3),
            cn="b-links", name="Useful links"),
)

if __name__ == "__main__":
    f = os.path.join(os.path.dirname(__file__), "hr-new.json")
    old = json.load(open(f)) if os.path.exists(f) else {}
    old.update(HR)
    json.dump(old, open(f, "w"), ensure_ascii=False, indent=1)
    print(len(old), "strings")
