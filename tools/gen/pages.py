"""New page patterns that follow the design canvas (tools/design/A-*.dc.html).
Writes only the files named here; existing patterns are left alone. Run: python3 tools/gen/pages.py"""
from helpers import *  # noqa: F401,F403

I = img
H = T  # shorter

HOME = (H("Home", "Početna"), url("/"))
PROGS = (H("Programmes", "Programi"), url("/programmes/"))
COMPS = (H("Competitions", "Natjecanja"), url("/competitions/"))
EVENTS = (H("Events", "Događanja"), url("/events/"))
ABOUT = (H("About the club", "O klubu"), url("/about/"))
GALLERY = (H("Photo gallery", "Fotogalerija"), url("/gallery/"))

# ---------------------------------------------------------------- programme (A-program)
def season_card(src, alt, title, text):
    return card(image(src, alt, ratio="16/9"), group(h(title, 3, size="large"), p(text, cn="c-muted"), cn="c-card__body", layout={"type": "default"}))

def group_card(name, free, ok, times, place):
    return card(row(h(name, 3, size="x-large"), status(free, "ok" if ok else "warn"), justify="space-between", cn="c-group-card__head"),
                p(times, cn="c-muted"), p(place, cn="c-muted"),
                details(H("Swimmer list", "Popis plivača"), p(H("Name, surname and year of birth. A family can keep the child off the public list.",
                                                                 "Ime, prezime i godište. Obitelj može isključiti dijete iz javnog popisa.")), cn="is-style-faq c-group-card__list"),
                cn="c-group-card")

programme = page("programme", "Programme page", "One programme: key facts, what children learn, groups, price, how to join and photos.",
    page_header(I("pool-indoor.jpg"), [PROGS, H("Swimming school", "Škola plivanja")], H("Swimming school", "Škola plivanja"),
                H("For children aged 6 to 10 who have finished the beginners' course or can already stay afloat. Over the season they learn front crawl, backstroke, breaststroke and the basics of butterfly.",
                  "Za djecu od 6 do 10 godina koja su prošla obuku neplivača ili se već drže na vodi. Kroz sezonu uče kraul, leđno, prsno i osnove leptira."),
                tiles(tile(H("Age", "Uzrast"), H("6–10 years", "6–10 god.")), tile(H("Sessions a week", "Treninga tjedno"), "2–3"),
                      tile(H("Membership fee", "Članarina"), H("€40 a month", "40 € mjesečno")), tile(H("Season", "Sezona"), H("Sep – Jun", "ruj – lip")),
                      cn="c-tiles--on-dark", min_w="9rem")),
    section(chips((H("About the programme", "O programu"), "#about"), (H("Groups and schedule", "Grupe i raspored"), "#groups"),
                  (H("Price", "Cijena"), "#price"), (H("How to join", "Upis"), "#join"), (H("Gallery", "Galerija"), "#gallery")),
            cn="b-chips", name="On this page"),
    section(layout(
        [h(H("What your child learns", "Što dijete nauči"), cn="c-anchor", ), grid(
            season_card(I("start.jpg"), TA("Swimmers diving in at a race start", "Plivači skaču u vodu na startu"), H("Autumn", "Jesen"), H("Front crawl and breathing to the side, jumping in feet first.", "Kraul i disanje u stranu, skok na noge.")),
            season_card(I("backstroke.jpg"), TA("A swimmer swimming backstroke", "Plivač pliva leđno"), H("Winter", "Zima"), H("Backstroke, turns, diving for objects.", "Leđno, okret, ronjenje po predmete.")),
            season_card(I("pool-indoor.jpg"), TA("An indoor pool with lane ropes", "Zatvoreni bazen s plovcima"), H("Spring", "Proljeće"), H("Breaststroke and the start from the block.", "Prsno, start sa bloka.")),
            season_card(I("open-water.jpg"), TA("Swimmers in open water near boats", "Plivači u otvorenom moru uz čamce"), H("June", "Lipanj"), H("Butterfly basics and a club gala for parents.", "Osnove leptira, klupsko natjecanje za roditelje.")),
            min_w="14rem", cols=2)],
        [card(h(H("What to bring", "Što ponijeti"), 3, size="large"),
              ul([H("Swimsuit and cap", "Kupaći kostim i kapicu"), H("Swimming goggles", "Naočale za plivanje"), H("Towel and flip-flops", "Ručnik i papuče"), H("A bottle of water", "Bočicu vode")]),
              p(H("The club cap and T-shirt are in the", "Klupska kapica i majica u") + " " + a_(H("equipment catalogue", "katalogu opreme"), url("/equipment/")) + ".", cn="c-muted", size="small"))]),
        cn="b-programme-about", name="About the programme").replace('<section class="wp-block-group alignfull b-programme-about">', '<section id="about" class="wp-block-group alignfull b-programme-about">').replace('"className":"b-programme-about"', '"anchor":"about","className":"b-programme-about"'),
    section(head_block(None, H("Groups and schedule", "Grupe i raspored"), link=(H("Full training schedule", "Cijeli raspored treninga") + " →", url("/schedule/"))),
            grid(group_card(H("SS 1", "ŠP 1"), H("Places free", "Ima mjesta"), True, H("Mon, Wed, Fri · 17:00–17:45", "pon, sri, pet · 17:00–17:45"), H("Small pool · coach Name Surname", "Mali bazen · trener Ime Prezime")),
                 group_card(H("SS 2", "ŠP 2"), H("Full", "Popunjeno"), False, H("Tue, Thu · 17:45–18:30", "uto, čet · 17:45–18:30"), H("Small pool · coach Name Surname", "Mali bazen · trener Ime Prezime")),
                 group_card(H("SS 3", "ŠP 3"), H("Places free", "Ima mjesta"), True, H("Mon, Wed · 18:00–18:45", "pon, sri · 18:00–18:45"), H("Small pool · coach Name Surname", "Mali bazen · trener Ime Prezime")),
                 group_card(H("SS weekend", "ŠP vikend"), H("Places free", "Ima mjesta"), True, H("Sat · 09:00–10:00", "sub · 09:00–10:00"), H("Small pool · coach Name Surname", "Mali bazen · trener Ime Prezime")),
                 min_w="15rem"),
            cn="b-groups is-style-white", name="Groups and schedule").replace('<section class="wp-block-group alignfull b-groups is-style-white">', '<section id="groups" class="wp-block-group alignfull b-groups is-style-white">').replace('"className":"b-groups is-style-white"', '"anchor":"groups","className":"b-groups is-style-white"'),
    section(columns(
        column(card(h(H("Price", "Cijena")),
                    table2([[H("Registration fee", "Upisnina"), H("€30", "30 €")], [H("Monthly membership", "Mjesečna članarina"), H("€40", "40 €")],
                            [H("Second child", "Drugo dijete"), H("€32", "32 €")], [H("Third child", "Treće dijete"), H("€25", "25 €")]], cn="is-style-clean c-price-table"),
                    p(H("The payment slip arrives by email at the start of each month.", "Uplatnica stiže e-poštom početkom mjeseca.") + " " + a_(H("Membership fee decision", "Odluka o članarini"), url("/documents/")), cn="c-muted", size="small"),
                    cn="c-anchor-card"), cn="c-price-col"),
        column(h(H("How to join", "Upis")),
               ul([H("Fill in the form on the website (2 minutes).", "Ispunite prijavu na stranici (2 minute)."),
                   H("The coach calls you and suggests a group.", "Trener vas zove i predlaže grupu."),
                   H("You get access to the parent account and the first payment slip.", "Dobivate pristup roditeljskom računu i prvu uplatnicu.")], cn="is-style-steps c-steps--stacked", ordered=True),
               buttons(button(H("Apply for the swimming school", "Prijava za školu plivanja"), url("/join/"))), cn="c-join-col")),
        cn="b-price-join", name="Price and joining").replace('<section class="wp-block-group alignfull b-price-join">', '<section id="price" class="wp-block-group alignfull b-price-join">').replace('"className":"b-price-join"', '"anchor":"price","className":"b-price-join"'),
    section(h(H("Gallery", "Galerija")),
            gallery([(I("backstroke.jpg"), TA("Backstroke", "Leđno")), (I("start.jpg"), TA("A race start", "Start utrke")), (I("open-water.jpg"), TA("Open water", "Otvoreno more")),
                     (I("pool-indoor.jpg"), TA("The indoor pool", "Zatvoreni bazen")), (I("pool-outdoor.jpg"), TA("The outdoor pool", "Otvoreni bazen"))], cols=5),
            cn="b-photos is-style-white", name="Gallery").replace('<section class="wp-block-group alignfull b-photos is-style-white">', '<section id="gallery" class="wp-block-group alignfull b-photos is-style-white">').replace('"className":"b-photos is-style-white"', '"anchor":"gallery","className":"b-photos is-style-white"'),
)

# ---------------------------------------------------------------- event (A-dogadanje)
def anchor(section_markup, cn, aid):
    return (section_markup.replace(f'<section class="wp-block-group alignfull {cn}">', f'<section id="{aid}" class="wp-block-group alignfull {cn}">')
            .replace(f'"className":"{cn}"', f'"anchor":"{aid}","className":"{cn}"'))

def timeline(items):
    return ul([f'<strong>{tm}</strong> {what} <span class="c-muted">{note}</span>' for tm, what, note in items], cn="is-style-timeline", ordered=True)

def course(dist, name, text):
    return card(p(dist, cn="c-course__distance"), h(name, 3, size="large"), p(text, cn="c-muted"), cn="c-course")

def other_events():
    return section(h(H("Other events", "Ostala događanja")),
                   grid(photo_card(I("start.jpg"), H("12 April", "12. travnja"), H("Club swimming gala", "Miting kluba"), url("/events/")),
                        photo_card(I("pool-outdoor.jpg"), H("July – August", "Srpanj – kolovoz"), H("Summer swimming school", "Ljetna škola plivanja"), url("/programmes/swimming-school/")),
                        photo_card(I("pool-indoor.jpg"), H("December", "Prosinac"), H("Christmas swim", "Božićno plivanje"), url("/events/")), min_w="15rem"),
                   cn="b-other-events", name="Other events")

event = page("event", "Event page", "One event: key facts, timetable, courses, registration, photos, sponsors and other events.",
    page_header(I("open-water.jpg"), [HOME, EVENTS, H("Mini marathon", "Mini maraton")], H("Mini marathon", "Mini maraton"),
                H("An open water swim for children and adults. Three courses, safety boats along the whole course and lunch for everyone who takes part.",
                  "Plivački maraton na otvorenom za djecu i odrasle. Tri staze, sigurnosni čamci duž cijele staze i ručak za sve sudionike."),
                buttons(button(H("Register for the marathon", "Prijava na maraton"), "#register"), button(H("Rules (PDF)", "Propozicije (PDF)"), url("/documents/"), outline=True))),
    section(tiles(tile(H("Date", "Datum"), H("20 July", "20. srpnja")), tile(H("Place", "Mjesto"), H("Town beach", "Gradska plaža")),
                  tile(H("Courses", "Staze"), H("400 m · 1.5 · 3 km", "400 m · 1,5 · 3 km")), tile(H("Entry fee", "Kotizacija"), H("€15", "15 €")),
                  tile(H("Entries until", "Prijave do"), H("15 July", "15. srpnja")), min_w="10rem"),
            cn="b-tiles", name="Key facts"),
    section(layout(
        [chips((H("Timetable", "Satnica"), "#timetable"), (H("Courses", "Staze"), "#courses"), (H("Rules", "Propozicije"), url("/documents/")),
               (H("Results", "Rezultati"), url("/results/")), (H("Gallery", "Galerija"), "#gallery")),
         h(H("Timetable", "Satnica"), cn="c-anchor").replace('<h2 class="wp-block-heading c-anchor">', '<h2 class="wp-block-heading c-anchor" id="timetable">').replace('{"className":"c-anchor"}', '{"className":"c-anchor","anchor":"timetable"}'),
         timeline([("08:00", H("Registration and caps", "Prijave i podjela kapica"), H("Town beach", "Gradska plaža")),
                   ("09:30", H("Children's race, 400 m", "Utrka djece, 400 m"), H("up to 12 years", "do 12 godina")),
                   ("10:15", H("1.5 km race", "Utrka 1,5 km"), H("recreational swimmers", "rekreativci")),
                   ("11:00", H("3 km race", "Utrka 3 km"), H("all ages from 14", "svi uzrasti od 14 godina")),
                   ("12:30", H("Prizes and lunch", "Proglašenje i ručak"), H("Club terrace", "Klupska terasa"))]),
         h(H("Courses", "Staze"), cn="c-anchor").replace('<h2 class="wp-block-heading c-anchor">', '<h2 class="wp-block-heading c-anchor" id="courses">').replace('{"className":"c-anchor"}', '{"className":"c-anchor","anchor":"courses"}'),
         grid(course("400 m", H("Children's race", "Dječja utrka"), H("along the shore, up to 2 m deep", "uz obalu, dubina do 2 m")),
              course(H("1.5 km", "1,5 km"), H("Recreational", "Rekreativna"), H("one lap round the buoys", "jedan krug oko bova")),
              course("3 km", H("Marathon", "Maraton"), H("two laps, 90 minute time limit", "dva kruga, vremensko ograničenje 90 min")), min_w="12rem")],
        [card(h(H("Registration", "Prijava"), 3, size="large"),
              p(H("Register online in two minutes. For a participant under 18, a parent sends the registration and accepts the rules.",
                  "Prijava traje dvije minute. Za maloljetnog sudionika prijavu šalje roditelj i prihvaća propozicije.")),
              buttons(button(H("Register", "Prijavi se"), url("/register/"))), cn="c-register-card")
             .replace('<div class="wp-block-group is-style-card c-register-card">', '<div id="register" class="wp-block-group is-style-card c-register-card">').replace('"className":"is-style-card c-register-card"', '"anchor":"register","className":"is-style-card c-register-card"'),
         card(h(H("Last year", "Prošle godine"), 3, size="large"), p(H("120 swimmers · results and photos", "120 sudionika · rezultati i fotografije"), cn="c-muted"),
              more(H("Last year's results", "Prošlogodišnji rezultati") + " →", url("/results/")))]),
        cn="b-event", name="About the event"),
    anchor(section(h(H("Gallery", "Galerija")),
                   gallery([(I("open-water.jpg"), TA("Swimmers at the marathon start", "Plivači na startu maratona")), (I("start.jpg"), TA("Swimmers diving in", "Plivači skaču u vodu")),
                            (I("backstroke.jpg"), TA("Backstroke", "Leđno")), (I("pool-outdoor.jpg"), TA("The outdoor pool", "Otvoreni bazen")), (I("pool-indoor.jpg"), TA("The indoor pool", "Zatvoreni bazen"))], cols=5),
                   row(p(H("Marathon sponsors", "Pokrovitelji maratona"), cn="c-muted"),
                       *[group(p(H("Sponsor logo", "Logo pokrovitelja")), cn="c-logo-box c-logo-box--small") for _ in range(4)], cn="c-sponsor-strip"),
                   cn="b-photos is-style-white", name="Gallery"), "b-photos is-style-white", "gallery"),
    other_events(),
)

# ---------------------------------------------------------------- events list
events_page = page("events", "Events page", "All club events: photo cards and the list of upcoming events.",
    page_header(I("open-water.jpg"), [HOME, H("Events", "Događanja")], H("Events", "Događanja"),
                H("Galas, open water swims, summer school and the Christmas swim. Everyone is welcome.", "Mitinzi, plivanje na otvorenom, ljetna škola i božićno plivanje. Svi su dobrodošli.")),
    section(grid(photo_card(I("open-water.jpg"), H("20 July", "20. srpnja"), H("Mini marathon", "Mini maraton"), url("/events/mini-marathon/"), min_h=340),
                 photo_card(I("start.jpg"), H("12 April", "12. travnja"), H("Club swimming gala", "Miting kluba"), url("/events/mini-marathon/"), min_h=340),
                 photo_card(I("pool-outdoor.jpg"), H("July – August", "Srpanj – kolovoz"), H("Summer swimming school", "Ljetna škola plivanja"), url("/programmes/swimming-school/"), min_h=340),
                 photo_card(I("pool-indoor.jpg"), H("December", "Prosinac"), H("Christmas swim", "Božićno plivanje"), url("/events/mini-marathon/"), min_h=340), min_w="15rem", cols=2),
            cn="b-events-grid", name="Events"),
    pattern_ref("swim-club/call-to-join"),
)

# ---------------------------------------------------------------- results (A-rezultati)
def comp_row(date, title, meta, stats, href):
    return group(p(date, cn="c-result__date"),
                 group(h(a_(title, href), 3, size="large"), p(meta, cn="c-muted"), cn="c-result__title", layout={"type": "default"}),
                 p(stats, cn="c-result__stats"), cn="c-result", layout={"type": "default"})

results = page("results", "Results page", "Competitions of the season with medals, season figures, a swimmer search and club records.",
    page_header(I("start.jpg"), [COMPS, H("Results", "Rezultati")], H("Results", "Rezultati"),
                H("All club results by season and competition, and the club records. They come from the national federation's database, so nobody types them in twice.",
                  "Svi rezultati kluba po sezonama i natjecanjima, i klupski rekordi. Uvoze se iz baze saveza, pa ih nitko ne upisuje dvaput.")),
    section(layout(
        [h(H("Competitions", "Natjecanja")),
         group(comp_row(H("3–4 May", "3.–4. svibnja"), H("Regional age group championships", "Prvenstvo regije za dobne kategorije"), H("Regional pool · 50 m", "Regionalni bazen · 50 m"), H("14 swimmers · 9 medals", "14 plivača · 9 medalja"), url("/news/")),
               comp_row(H("21–23 March", "21.–23. ožujka"), H("National championships for cadets", "Prvenstvo države za kadete"), H("National pool · 50 m", "Državni bazen · 50 m"), H("8 swimmers · 3 medals", "8 plivača · 3 medalje"), url("/news/")),
               comp_row(H("15 February", "15. veljače"), H("Records gala", "Miting rekorda"), H("City pool · 25 m", "Gradski bazen · 25 m"), H("22 swimmers · 12 medals", "22 plivača · 12 medalja"), url("/news/")),
               comp_row(H("25 January", "25. siječnja"), H("Winter cup", "Zimski kup"), H("Town pool · 25 m", "Gradski bazen · 25 m"), H("18 swimmers · 7 medals", "18 plivača · 7 medalja"), url("/news/")),
               comp_row(H("14 December", "14. prosinca"), H("Club gala", "Miting kluba"), H("Home pool · 25 m", "Domaći bazen · 25 m"), H("40 swimmers · 26 medals", "40 plivača · 26 medalja"), url("/news/")),
               cn="c-results", layout={"type": "default"})],
        [card(h(H("This season", "Ova sezona"), 3, size="large"),
              tiles(tile(H("Competitions", "Natjecanja"), "12"), tile(H("Medals", "Medalje"), "57"), tile(H("Personal bests", "Osobni rekordi"), "140"), tile(H("National qualifying times", "Norme za državno"), "9"), min_w="7rem", cn="c-tiles--2")),
         card(h(H("Find a swimmer", "Traži plivača"), 3, size="large"),
              dyn("search", {"label": H("Name or surname", "Ime ili prezime"), "buttonText": H("Search", "Traži"), "className": "c-search"}),
              more(H("Our competitors", "Naši natjecatelji") + " →", url("/competitors/")))]),
        cn="b-results", name="Competitions"),
    section(h(H("Club records", "Klupski rekordi")),
            chips((H("50 m pool", "Bazen 50 m"), "#records"), (H("25 m pool", "Bazen 25 m"), "#records"), (H("Open", "Apsolutni"), "#records"), (H("Cadets", "Kadeti"), "#records")),
            table2([[H("50 m freestyle", "50 m slobodno"), H("M", "M"), "0:24.12", H("Name Surname", "Ime Prezime"), "2024"],
                    [H("100 m backstroke", "100 m leđno"), H("W", "Ž"), "1:04.90", H("Name Surname", "Ime Prezime"), "2025"],
                    [H("200 m breaststroke", "200 m prsno"), H("M", "M"), "2:28.33", H("Name Surname", "Ime Prezime"), "2023"],
                    [H("100 m butterfly", "100 m leptir"), H("W", "Ž"), "1:05.47", H("Name Surname", "Ime Prezime"), "2024"],
                    [H("400 m individual medley", "400 m mješovito"), H("M", "M"), "4:49.02", H("Name Surname", "Ime Prezime"), "2022"]],
                   head=[H("Event", "Disciplina"), "", H("Time", "Vrijeme"), H("Swimmer", "Plivač"), H("Year", "Godina")]),
            cn="b-records is-style-white", name="Club records"),
)

# ---------------------------------------------------------------- competitors (A-natjecatelji)
def person(name, meta):
    return card(avatar(), group(h(a_(name, url("/competitors/swimmer/")), 3, size="large"), p(meta, cn="c-muted"), cn="c-person-card__text", layout={"type": "default"}), cn="c-person-card")

def squad(title, count, people):
    return group(h(title + f' <span class="c-muted">· {count}</span>'), grid(*people, min_w="15rem", cols=3), cn="c-squad", layout={"type": "default"})

N = H("Name Surname", "Ime Prezime")
BS, BR, IM, FL, FR = (H("backstroke, freestyle", "leđno, slobodno"), H("breaststroke", "prsno"), H("medley", "mješovito"), H("butterfly", "leptir"), H("freestyle", "slobodno"))
competitors = page("competitors", "Competitors page", "Swimmers of the competitive groups by age category, with a filter and search.",
    page_header(I("backstroke.jpg"), [COMPS, H("Our competitors", "Naši natjecatelji")], H("Our competitors", "Naši natjecatelji"),
                H("Swimmers of the competitive groups by category. Personal bests come from the national federation's database.",
                  "Plivači natjecateljskih grupa po kategorijama. Osobni rekordi stižu iz baze saveza.")),
    section(row(chips((H("All", "Svi"), "#seniors"), (H("Seniors and juniors", "Seniori i juniori"), "#seniors"), (H("Cadets", "Kadeti"), "#cadets"), (H("Younger cadets", "Mlađi kadeti"), "#younger")),
                dyn("search", {"label": H("Find a swimmer", "Pretraži plivača"), "showLabel": False, "placeholder": H("name or surname", "ime ili prezime"), "buttonText": H("Search", "Traži"), "className": "c-search"}),
                justify="space-between", cn="c-filter"),
            squad(H("Seniors and juniors", "Seniori i juniori"), H("6 swimmers", "6 plivača"), [person(N, "2007 · " + m) for m in (BS, BR, IM, FL, FR, H("backstroke", "leđno"))]).replace('<div class="wp-block-group c-squad">', '<div id="seniors" class="wp-block-group c-squad">', 1).replace('{"className":"c-squad","layout"', '{"anchor":"seniors","className":"c-squad","layout"', 1),
            squad(H("Cadets", "Kadeti"), H("6 swimmers", "6 plivača"), [person(N, "2010 · " + m) for m in (BS, BR, IM, FL, FR, H("breaststroke, medley", "prsno, mješovito"))]).replace('<div class="wp-block-group c-squad">', '<div id="cadets" class="wp-block-group c-squad">', 1).replace('{"className":"c-squad","layout"', '{"anchor":"cadets","className":"c-squad","layout"', 1),
            squad(H("Younger cadets", "Mlađi kadeti"), H("6 swimmers", "6 plivača"), [person(N, "2012 · " + m) for m in (BS, BR, IM, FL, FR, H("backstroke", "leđno"))]).replace('<div class="wp-block-group c-squad">', '<div id="younger" class="wp-block-group c-squad">', 1).replace('{"className":"c-squad","layout"', '{"anchor":"younger","className":"c-squad","layout"', 1),
            p(H("Only swimmers whose family has agreed are shown. A photo is shown only with separate consent; without it the page shows an outline.",
                "Prikazuju se samo plivači za koje je obitelj dala privolu. Fotografija se prikazuje samo uz posebnu privolu; bez nje stranica pokazuje obris."), cn="c-muted", size="small"),
            cn="b-competitors", name="Competitors"),
)

# ---------------------------------------------------------------- swimmer profile (A-plivac)
swimmer = page("swimmer", "Swimmer profile page", "One competitor: key figures, personal bests, progress over the seasons and recent competitions.",
    plain_header([COMPS, (H("Our competitors", "Naši natjecatelji"), url("/competitors/")), N], N,
                 row(avatar(), p(H("Cadet · born 2010 · in the club since 2018 · coach Name Surname", "Kadet · godište 2010. · u klubu od 2018. · trener Ime Prezime"), cn="c-muted"), cn="c-profile-meta"),
                 tiles(tile(H("Competitions this season", "Natjecanja ove sezone"), "9"), tile(H("Medals", "Medalje"), "6"),
                       tile(H("Best event", "Najbolja disciplina"), H("100 m backstroke", "100 m leđno")), tile(H("World Aquatics points", "World Aquatics bodovi"), "512"), min_w="11rem"),
                 cn="b-profile-header"),
    section(layout(
        [h(H("Personal bests", "Osobni rekordi")),
         table2([[H("50 m backstroke", "50 m leđno"), "0:31.84", "25 m", H("15 Feb", "15. 2.")], [H("100 m backstroke", "100 m leđno"), "1:09.82", "50 m", H("22 Mar", "22. 3.")],
                 [H("200 m backstroke", "200 m leđno"), "2:31.40", "50 m", H("4 May", "4. 5.")], [H("50 m freestyle", "50 m slobodno"), "0:28.15", "25 m", H("25 Jan", "25. 1.")],
                 [H("100 m freestyle", "100 m slobodno"), "1:01.77", "50 m", H("3 May", "3. 5.")], [H("200 m individual medley", "200 m mješovito"), "2:38.10", "25 m", H("14 Dec", "14. 12.")]],
                head=[H("Event", "Disciplina"), H("Time", "Vrijeme"), H("Pool", "Bazen"), H("Date", "Datum")]),
         h(H("Progress · 100 m backstroke", "Napredak · 100 m leđno")),
         bars([("2023/24", 62, "1:21.40"), ("2024/25", 78, "1:14.02"), ("2025/26", 86, "1:11.10"), ("2026/27", 92, "1:09.82")]),
         p(H("A longer bar means a faster time.", "Duža traka znači brže vrijeme."), cn="c-muted", size="small")],
        [card(h(H("Recent competitions", "Zadnja natjecanja"), 3, size="large"),
              ul([f'<strong>{H("National championships for cadets", "Prvenstvo države za kadete")}</strong><br><span class="c-muted">{H("22 March · 1st place, 100 m backstroke", "22. ožujka · 1. mjesto, 100 m leđno")}</span>',
                  f'<strong>{H("Regional championships", "Prvenstvo regije")}</strong><br><span class="c-muted">{H("3 May · 2nd place, 200 m backstroke", "3. svibnja · 2. mjesto, 200 m leđno")}</span>',
                  f'<strong>{H("Records gala", "Miting rekorda")}</strong><br><span class="c-muted">{H("15 February · 4th place, 50 m freestyle", "15. veljače · 4. mjesto, 50 m slobodno")}</span>'], cn="is-style-links"),
              more(H("All results", "Svi rezultati") + " →", url("/results/"))),
         card(p(H("The profile is public only with the family's consent. The club does not type in the results: they come from the federation's database through Swim Club Manager.",
                  "Profil je javan samo uz privolu obitelji. Rezultate ne upisuje klub ručno, nego dolaze iz baze saveza preko Swim Club Managera."), cn="c-muted", size="small"), cn="c-note-card")]),
        cn="b-profile", name="Personal bests"),
)

# ---------------------------------------------------------------- gallery and album (A-galerija, A-album)
gallery_page = page("gallery", "Gallery page", "Photo albums from competitions and events, with filters.",
    plain_header([HOME, H("Photo gallery", "Fotogalerija")], H("Photo gallery", "Fotogalerija"),
                 p(H("Albums from competitions and events. Children are shown only with their family's consent.", "Albumi s natjecanja i događanja. Djeca se prikazuju samo uz privolu obitelji."), cn="c-lead"),
                 chips((H("All", "Sve"), url("/gallery/")), (H("Competitions", "Natjecanja"), url("/gallery/")), (H("Events", "Događanja"), url("/gallery/")), (H("Summer", "Ljeto"), url("/gallery/")))),
    section(grid(photo_card(I("open-water.jpg"), H("20 July · 48 photos", "20. srpnja · 48 fotografija"), H("Mini marathon", "Mini maraton"), url("/gallery/mini-marathon/")),
                 photo_card(I("backstroke.jpg"), H("22 March · 36 photos", "22. ožujka · 36 fotografija"), H("National championships for cadets", "Prvenstvo države za kadete"), url("/gallery/mini-marathon/")),
                 photo_card(I("pool-outdoor.jpg"), H("August · 60 photos", "Kolovoz · 60 fotografija"), H("Summer swimming school", "Ljetna škola plivanja"), url("/gallery/mini-marathon/")),
                 photo_card(I("start.jpg"), H("12 April · 52 photos", "12. travnja · 52 fotografije"), H("Club swimming gala", "Miting kluba"), url("/gallery/mini-marathon/")),
                 photo_card(I("pool-indoor.jpg"), H("July · 40 photos", "Srpanj · 40 fotografija"), H("Children's summer camp", "Dječji ljetni kamp"), url("/gallery/mini-marathon/")),
                 photo_card(I("open-water.jpg"), H("December · 24 photos", "Prosinac · 24 fotografije"), H("Christmas swim", "Božićno plivanje"), url("/gallery/mini-marathon/")), min_w="16rem", cols=3),
            cn="b-albums", name="Albums"),
)

album = page("album", "Album page", "One photo album: date, photographer, photos that open full screen, and links to other albums.",
    plain_header([GALLERY, H("Mini marathon", "Mini maraton")], H("Mini marathon", "Mini maraton"),
                 p(H("20 July · 48 photos · photos by Name Surname", "20. srpnja · 48 fotografija · foto Ime Prezime") + " · " + a_(H("About the event", "O događanju"), url("/events/mini-marathon/")), cn="c-muted")),
    section(gallery([(I("open-water.jpg"), TA("Swimmers at the marathon start", "Plivači na startu maratona")), (I("start.jpg"), TA("Swimmers diving in", "Plivači skaču u vodu")),
                     (I("backstroke.jpg"), TA("Backstroke", "Leđno")), (I("pool-outdoor.jpg"), TA("The outdoor pool", "Otvoreni bazen")),
                     (I("pool-indoor.jpg"), TA("The indoor pool", "Zatvoreni bazen")), (I("open-water.jpg"), TA("Swimmers in open water", "Plivači na otvorenom")),
                     (I("start.jpg"), TA("A race start", "Start utrke")), (I("backstroke.jpg"), TA("A swimmer on the back", "Plivač na leđima")), (I("pool-outdoor.jpg"), TA("Lanes of the pool", "Staze bazena"))], cols=3),
            row(buttons(button("← " + H("Previous album", "Prethodni album"), url("/gallery/"), outline=True)),
                buttons(button(H("Next album", "Sljedeći album") + " →", url("/gallery/"), outline=True)), justify="space-between", cn="c-album-nav"),
            p(H("Click a photo to open it full screen; use the arrows or the keyboard to move between photos.", "Klikom se fotografija otvara preko cijelog zaslona, s listanjem strelicama i tipkovnicom."), cn="c-muted", size="small"),
            cn="b-album", name="Photos"),
)

# ---------------------------------------------------------------- text page (A-stranica)
text_page = page("text", "Text page", "A page that is mostly text, such as the club history or general information, with a side menu.",
    page_header(I("backstroke.jpg"), [ABOUT, H("A short history of the club", "Kratka povijest kluba")], H("A short history of the club", "Kratka povijest kluba"),
                H("From the first lessons in the sea to the national championships.", "Od prvih treninga u moru do državnog prvenstva.")),
    section(layout(
        [p(H("The introduction goes here: when the club was founded, who founded it and where the swimmers trained in the first years.",
             "Ovdje ide uvodni odlomak: kad je klub osnovan, tko ga je osnovao i gdje se plivalo prvih godina."), cn="c-lead"),
         h(H("The first years", "Prve godine")),
         p(H("The club writes the text. The theme keeps lines short enough to read easily, spaces the paragraphs and gives headings that are easy to scan.",
             "Tekst piše klub. Tema mu daje ugodnu duljinu retka, razmak između odlomaka i naslove koji se lako prelistaju.")),
         image(I("start.jpg"), TA("Starting blocks at the old pool", "Startni blokovi starog bazena"), ratio="16/9", cn="is-style-rounded-photo", caption=H("Photo caption and photographer.", "Opis fotografije i autor.")),
         h(H("Great results", "Veliki uspjesi")),
         ul([H("1985 – the first medal at the national championships", "1985. – prva medalja na državnom prvenstvu"), H("1998 – the 50 m pool opens", "1998. – otvoren bazen 50 m"), H("2010 – the first national team swimmer", "2010. – prvi reprezentativac")]),
         h(H("The club today", "Klub danas")),
         p(H("A few words about the club today, with a link to the", "Kratko o tome gdje je klub danas, s poveznicom na") + " " + a_(H("programmes", "programe"), url("/programmes/")) + " " + H("and the", "i") + " " + a_(H("coaches", "trenere"), url("/about/")) + ".")],
        [card(h(H("About the club", "O klubu"), 3, size="large"),
              ul([a_(H("A short history of the club", "Kratka povijest kluba"), url("/about/history/")), a_(H("Coaches and board", "Treneri i uprava"), url("/about/")),
                  a_(H("Sponsors and donations", "Pokrovitelji i donacije"), url("/sponsors/")), a_(H("Documents", "Dokumenti"), url("/documents/")), a_(H("Contact", "Kontakt"), url("/contact/"))], cn="is-style-links"),
              cn="c-side-nav")], cn="c-layout--article"),
        cn="b-article", name="Text"),
)

# ---------------------------------------------------------------- parent account (A-racun)
account = page("account", "Parent account page", "What a parent sees after signing in: fees, the next session, attendance, competition entries, equipment and consent. The data comes from Swim Club Manager.",
    plain_header([H("Parent account", "Roditeljski račun")], H("Hello, Parent Name", "Dobar dan, Ime Roditelja"),
                 chips((H("Child One · SS 2", "Dijete Jedan · ŠP 2"), "#"), (H("Child Two · Cadets", "Dijete Dva · Kadeti"), "#")), cn="b-account-header"),
    section(grid(card(p(H("Fee · December", "Članarina · prosinac"), cn="c-tile__label"), p(H("Not paid", "Nije plaćeno"), cn="c-tile__value"),
                      buttons(button(H("Payment slip", "Uplatnica"), "#")), cn="c-account-card c-account-card--due"),
                 card(p(H("Next session", "Sljedeći trening"), cn="c-tile__label"), p(H("Tue 17:45", "Uto 17:45"), cn="c-tile__value"), p(H("Small pool · Name Surname", "Mali bazen · Ime Prezime"), cn="c-muted", size="small"), cn="c-account-card"),
                 card(p(H("Attendance this season", "Dolasci ove sezone"), cn="c-tile__label"), p("38 / 44", cn="c-tile__value"), bars([("", 86, "86 %")]), cn="c-account-card"),
                 card(p(H("Competition", "Natjecanje"), cn="c-tile__label"), p(H("Records gala", "Miting rekorda"), cn="c-tile__value"), status(H("Confirm by 10 Feb", "Potvrdite do 10. 2."), "warn"), cn="c-account-card"),
                 min_w="13rem", cols=4),
            layout(
                [card(h(H("Membership fees", "Članarine")),
                      table2([[H("December", "Prosinac"), H("€40", "40 €"), f'<span class="c-badge c-badge--warn">{H("Not paid", "Nije plaćeno")}</span>', a_(H("Payment slip", "Uplatnica"), "#")],
                              [H("November", "Studeni"), H("€40", "40 €"), f'<span class="c-badge c-badge--ok">{H("Paid", "Plaćeno")}</span>', a_(H("Receipt", "Potvrda"), "#")],
                              [H("October", "Listopad"), H("€40", "40 €"), f'<span class="c-badge c-badge--ok">{H("Paid", "Plaćeno")}</span>', a_(H("Receipt", "Potvrda"), "#")],
                              [H("September", "Rujan"), H("€40 + registration", "40 € + upisnina"), f'<span class="c-badge c-badge--ok">{H("Paid", "Plaćeno")}</span>', a_(H("Receipt", "Potvrda"), "#")]]),
                      h(H("Attendance by month", "Dolasci po mjesecima")),
                      bars([(H("September", "Rujan"), 92), (H("October", "Listopad"), 88), (H("November", "Studeni"), 75), (H("December", "Prosinac"), 60)]))],
                [card(h(H("Competition entries", "Prijave na natjecanja"), 3, size="large"),
                      p(f'<strong>{H("Records gala · 15 February", "Miting rekorda · 15. veljače")}</strong>'),
                      p(H("The coach suggests: 50 m backstroke, 50 m freestyle", "Trener je predložio: 50 m leđno, 50 m slobodno"), cn="c-muted", size="small"),
                      buttons(button(H("Coming", "Dolazi"), "#"), button(H("Not coming", "Ne dolazi"), "#", outline=True))),
                 card(h(H("Club equipment", "Klupska oprema"), 3, size="large"),
                      p(H("Cap, T-shirt, backpack. The order goes in the child's name.", "Kapica, majica, ruksak. Narudžba ide na ime djeteta."), cn="c-muted", size="small"),
                      more(H("Equipment catalogue", "Katalog opreme") + " →", url("/equipment/"))),
                 card(h(H("Details and consent", "Podaci i privole"), 3, size="large"),
                      ul([H("The child may be shown on the public group list", "Dijete se smije prikazati na javnom popisu grupe"),
                          H("Competition photos may be published", "Fotografije s natjecanja smiju se objaviti")], cn="is-style-links c-consent"),
                      more(H("Edit contact details", "Uredi kontakt") + " →", url("/contact/")))]),
            p(H("Everything on this page comes from Swim Club Manager; the theme only gives it its look.", "Sve na ovoj stranici dolazi iz Swim Club Managera; tema daje samo izgled."), cn="c-muted", size="small"),
            cn="b-account", name="Parent account"),
)

# ---------------------------------------------------------------- sign in (A-prijava)
login = page("login", "Sign in page", "Sign in to the parent account, with a note for parents who have no access yet.",
    section(columns(
        column(card(h(H("Parent account", "Roditeljski račun"), 1),
                    p(H("Fees, attendance, competitions and equipment for your child.", "Članarine, dolasci, natjecanja i oprema vašeg djeteta."), cn="c-lead"),
                    dyn("loginout", {"displayLoginAsForm": True, "redirectToCurrent": False, "className": "c-login-form"}),
                    row(p(f'<a href="<?php echo esc_url( wp_lostpassword_url() ); ?>">{H("Forgotten password?", "Zaboravljena lozinka?")}</a>'),
                        p(a_(H("No access yet", "Nemam pristup"), url("/contact/"))), justify="space-between", cn="c-login-links"),
                    cn="c-login-card"), width="55%"),
        column(cover(I("pool-indoor.jpg"),
                     h(H("No access yet?", "Nemate pristup?"), 2, size="x-large"),
                     p(H("You get access by email when the coach confirms the registration. If the message has not arrived, write to club@example.com with your child's name.",
                         "Pristup dobivate e-poštom kad trener potvrdi upis. Ako poruka nije stigla, pišite na club@example.com s imenom djeteta.")),
                     min_h=460, gradient="fade-bottom", cn="c-login-photo", align=None), width="45%")),
        cn="b-login", name="Sign in"),
)

# ---------------------------------------------------------------- join (A-upis)
def join_page(slug, title, desc, form_block):
    return page(slug, title, desc,
        page_header(I("start.jpg"), [HOME, H("Join", "Upis")], H("Joining the club", "Upis u klub"),
                    H("Registration takes two minutes. The coach calls you within a few days and suggests a group.", "Prijava traje dvije minute. Trener vas zove u roku od nekoliko dana i predlaže grupu.")),
        section(layout(
            [card(ul([H("1. Child", "1. Dijete"), H("2. Parent", "2. Roditelj"), H("3. Programme", "3. Program"), H("4. Consent", "4. Privole")], cn="c-form-steps", ordered=True),
                  form_block, cn="c-form-card")],
            [card(h(H("What happens next", "Što slijedi"), 3, size="large"),
                  ul([H("The coach calls you and suggests a group.", "Trener vas zove i predlaže grupu."), H("You get access to the parent account.", "Dobivate pristup roditeljskom računu."),
                      H("The first payment slip arrives by email.", "Prva uplatnica stiže e-poštom.")], ordered=True)),
             card(h(H("Registration is open", "Upisi su otvoreni"), 3, size="large"),
                  p(H("Free places: SS 1, SS 3 and Advanced A. Beginners: the next course starts on 1 October.", "Slobodna mjesta: ŠP 1, ŠP 3 i Usavršavanje A. Obuka neplivača: sljedeći tečaj počinje 1. listopada."))),
             card(h(H("Prices", "Cijene"), 3, size="large"),
                  p(H("Registration fee €30, membership from €35 a month.", "Upisnina 30 €, članarina od 35 € mjesečno."), cn="c-muted"),
                  more(H("All programmes and prices", "Svi programi i cijene") + " →", url("/programmes/swimming-school/#price")))]),
            cn="b-join", name="Registration"))

join_page("join", "Join the club page", "Registration in steps next to what happens next, free places and prices. Add your form in the card; with Swim Club Manager use the page “Join the club (Swim Club Manager)”.",
          group(h(H("Registration form", "Obrazac za upis")),
                p(H("Add your registration form here, for example with a form plugin.", "Ovdje dodajte obrazac za upis, na primjer pomoću dodatka za obrasce.")), layout={"type": "default"}, cn="c-form-placeholder"))

# The same page with the Swim Club Manager form: registered only when the plugin is active.
src = open(f"{THEME}/patterns/page-join.php").read()
body = src.split("?>\n", 1)[1]
form_ph = body[body.index('<!-- wp:group {"className":"c-form-placeholder"'):]
end_tag = "<!-- /wp:group -->"
# the placeholder group is the last element of the form card: cut it at its own closing comment
ph_start = body.index('<!-- wp:group {"className":"c-form-placeholder"')
ph_end = body.index(end_tag, ph_start) + len(end_tag)
scm_body = body[:ph_start] + shortcode("[swimclma_registration]") + body[ph_end:]
write("plugin-patterns", "page-join", "Join the club page (Swim Club Manager)", "The join page with the Swim Club Manager registration form.", scm_body.rstrip("\n"),
      cats=PG, post_types="page", block_types="core/post-content")

# ---------------------------------------------------------------- 404 and search (A-404, A-pretraga)
write("patterns", "hidden-404", "Page not found", "Shown when a page does not exist.",
      page_header(I("pool-indoor.jpg"), [H("Error 404", "Greška 404")], H("This lane is empty.", "Ova staza je prazna."),
                  H("The page you are looking for does not exist or has moved. The old schedule PDFs have been replaced by the Schedule page.",
                    "Stranica koju tražite ne postoji ili je premještena. Stari PDF-ovi rasporeda zamijenjeni su stranicom Raspored."),
                  buttons(button(H("Home", "Na početnu"), url("/")), button(H("Schedule", "Raspored"), url("/schedule/"), outline=True), button(H("News", "Novosti"), url("/news/"), outline=True)),
                  min_h=420)
      + "\n\n" + section(dyn("search", {"label": H("Search the site", "Pretraži stranicu"), "buttonText": H("Search", "Traži"), "className": "c-search"}), cn="b-search-box", name="Search"),
      cats=[], inserter=False)

write("patterns", "hidden-search-header", "Search header", "Title, search field and number of results.",
      section(h(H("Search results", "Rezultati pretrage"), 1),
              dyn("search", {"label": H("Search the site", "Pretraži stranicu"), "buttonText": H("Search", "Traži"), "className": "c-search"}),
              dyn("query-title", {"type": "search", "level": 2, "className": "c-search-count"}),
              cn="b-plain-header", name="Search header"),
      cats=[], inserter=False)

if __name__ == "__main__":
    import json
    json.dump(HR, open(os.path.join(os.path.dirname(__file__), "hr-new.json"), "w"), ensure_ascii=False, indent=1)
    print(len(HR), "strings")
