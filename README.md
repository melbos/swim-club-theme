# Swim Club — a WordPress block theme for swimming clubs

![Swim Club home page](docs/screenshots/desktop-home.jpg)

Swim Club is a free block theme for swimming clubs of any size. It has the pages a club needs: programmes for every age, a training schedule, competitions and results, news, events, a photo gallery, documents, sponsors and a page for parents. Every section is a pattern made of core blocks, so a club can rearrange and edit it in the Site Editor without code.

Clubs choose their own colours, fonts, corner style and logo in **Appearance → Editor → Styles**. With the free [Swim Club Manager](https://github.com/melbos/swim-club-manager) plugin active, the same pages show live club data: the weekly schedule, the competition calendar, online registration, the equipment catalogue and a parent account with fees and payment slips.

- **Author:** [Melita Poropat](https://profiles.wordpress.org/mebo/)
- **License:** GPL-2.0-or-later (see [License and credit](#license-and-credit))
- **Requires:** WordPress 6.7 or later, PHP 8.1 or later. Tested up to WordPress 7.2.
- **Languages:** English, Croatian (every string is translatable)

## Try it in your browser

[**Open the demo in WordPress Playground**](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/melbos/swim-club-theme/main/tools/playground/blueprint.json) · [Croatian version](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/melbos/swim-club-theme/main/tools/playground/blueprint-hr.json) · [English and Croatian with Polylang](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/melbos/swim-club-theme/main/tools/playground/blueprint-bilingual.json)

Playground builds a complete site in your browser in about a minute: the theme, the Swim Club Manager plugin and an invented club with programmes, groups, competitions, news and equipment. Nothing is installed on a server and nothing is kept when you close the tab.

- You start logged in as the administrator, so you can open **Appearance → Editor** and change colours and fonts.
- To see the parent account, log out and log in as `demo-roditelj` with the password `demo`, then open `/account/`. The children are called "Name Surname".
- The Polylang version has every page and news post in both languages, an EN | HR switcher in the header and Croatian addresses under `/hr/`.
- The demo is built by [`tools/playground/blueprint.json`](tools/playground/blueprint.json) and [`setup.php`](tools/playground/setup.php).

## Contents

- [Try it in your browser](#try-it-in-your-browser)
- [Features](#features)
- [Pages](#pages)
- [Make it your club's](#make-it-your-clubs)
- [Swim Club Manager](#swim-club-manager)
- [Two languages with Polylang](#two-languages-with-polylang)
- [Installation](#installation)
- [Development](#development)
- [License and credit](#license-and-credit)
- [Credits](#credits)

## Features

**Pages and patterns**
- 26 ready page layouts and more than 50 patterns: the slider, key figures, programme cards, a weekly schedule, a competition calendar, results tables, club records, a swimmer profile, coaches and the board, a parents' FAQ, documents, sponsors, a gallery and albums, contact details and more.
- Templates for the news list, single posts with "More news", search results, archives and a 404 page with search.
- A page template without a title, for pages that begin with a photo header.

**Look and feel**
- A photo slider on the home page. It plays every seven seconds, has a pause button, stops while the pointer or the keyboard focus is inside it, and does not play for visitors who prefer reduced motion.
- Numbers count up from zero and cards, photos and headings rise into place as the page scrolls. Visitors who prefer reduced motion see the page without movement.
- Outline icons drawn in the club colour.
- Block style variations: card, tint, dark and accent bands, chips, steps, a timetable list, a clean table, fact numbers, an FAQ accordion, rounded photos and more.

**Accessible and fast**
- Colour pairs with enough contrast, visible keyboard focus, a skip link and a full-width mobile menu.
- Only core blocks; no page builder or framework. One small stylesheet and one small script, loaded as a module.
- Photos are lazy-loaded and fonts are bundled with the theme, so nothing loads from another site.

**Ready for a real club**
- No photos of recognisable children; people without a photo get a neutral outline.
- A setup page in **Appearance → Swim Club** with the six steps to get started.
- Translation-ready, with a complete Croatian translation.

## Pages

| | |
|---|---|
| ![Programmes](docs/screenshots/desktop-programmes.jpg) **Programmes:** every programme by age, with prices and the swimmer's path from first lesson to competitions. | ![Programme](docs/screenshots/desktop-programme.jpg) **Programme:** one programme with its groups, prices, steps and gallery. |
| ![Schedule](docs/screenshots/desktop-schedule.jpg) **Training schedule:** the week by day, the groups with free places, and the pools. | ![Competitions](docs/screenshots/desktop-competitions.jpg) **Competitions:** the season calendar with filters and details, the competitors' corner, latest results and reports. |
| ![Results](docs/screenshots/desktop-results.jpg) **Results and records:** results by meet and club records. | ![Competitors](docs/screenshots/desktop-competitors.jpg) **Competitors:** squads by age group. |
| ![Swimmer](docs/screenshots/desktop-swimmer.jpg) **Swimmer profile:** personal bests and progress over seasons. | ![Event](docs/screenshots/desktop-event.jpg) **Event:** key facts, timetable, races, entry form and gallery. |
| ![Events](docs/screenshots/desktop-events.jpg) **Events:** the club's events through the year. | ![News](docs/screenshots/desktop-news.jpg) **News:** the latest story large, the rest in a grid, categories and search. |
| ![Article](docs/screenshots/desktop-article.jpg) **Article:** a readable single post with "More news". | ![Gallery](docs/screenshots/desktop-gallery.jpg) **Gallery:** albums as photo cards. |
| ![Album](docs/screenshots/desktop-album.jpg) **Album:** photos with a lightbox. | ![About](docs/screenshots/desktop-about.jpg) **About the club:** figures, the story, coaches, the board, pools and contact. |
| ![Parents](docs/screenshots/desktop-parents.jpg) **For parents:** quick links, the first day at the pool, the parent account and an FAQ. | ![Parent account](docs/screenshots/desktop-account.jpg) **Parent account:** fees and payment slips, next training, attendance, competition answers and consents (Swim Club Manager). |
| ![Join](docs/screenshots/desktop-join.jpg) **Join the club:** registration in four steps (Swim Club Manager). | ![Documents](docs/screenshots/desktop-documents.jpg) **Documents:** forms, rules and reports by topic. |
| ![Sponsors](docs/screenshots/desktop-sponsors.jpg) **Sponsors and donations.** | ![Links](docs/screenshots/desktop-links.jpg) **Useful links.** |
| ![Contact](docs/screenshots/desktop-contact.jpg) **Contact:** address, office hours, pools and a contact form. | ![Equipment](docs/screenshots/desktop-equipment.jpg) **Equipment catalogue** (Swim Club Manager). |
| ![Sign in](docs/screenshots/desktop-login.jpg) **Sign in** for parents. | ![Search](docs/screenshots/desktop-search.jpg) **Search results.** |
| ![404](docs/screenshots/desktop-404.jpg) **404 page** with search and links. | |

### On a phone

| | | |
|---|---|---|
| ![Home on a phone](docs/screenshots/phone-home.jpg) | ![Schedule on a phone](docs/screenshots/phone-schedule.jpg) | ![Competitions on a phone](docs/screenshots/phone-competitions.jpg) |
| ![Parent account on a phone](docs/screenshots/phone-account.jpg) | ![Join on a phone](docs/screenshots/phone-join.jpg) | ![Parents on a phone](docs/screenshots/phone-parents.jpg) |

## Make it your club's

Everything is in **Appearance → Editor → Styles**:

- **Colours:** four club palettes (navy and gold, red and white, green and gold, black and blue), or any colours you like. Every colour has a paired text colour with enough contrast.
- **Fonts:** Inter, Condensed (Barlow Condensed headings) or the system fonts.
- **Corners:** sharp, default or rounded.
- **Logo:** add your club's logo in the header.

| | |
|---|---|
| ![Navy and gold](docs/screenshots/desktop-colors-navy-gold.jpg) Navy and gold | ![Red and white](docs/screenshots/desktop-colors-red-white.jpg) Red and white |
| ![Green and gold](docs/screenshots/desktop-colors-green-gold.jpg) Green and gold | ![Black and blue](docs/screenshots/desktop-colors-black-blue.jpg) Black and blue |

## Swim Club Manager

The theme works on its own: every page is a pattern you can edit. With [Swim Club Manager](https://github.com/melbos/swim-club-manager) active, the theme adds versions of these pages that show the club's real data, in the club colours:

| Page | From the plugin |
|---|---|
| Training schedule | `[swimclma_groups_schedule layout="week"]`: the week built from the club's groups |
| Competitions | `[swimclma_competition_calendar layout="list" filters="1" ical="1"]`: filters, details and a calendar feed for phones |
| Parent account | `[swimclma_parent_account]`: fees with payment slips, next training, attendance, "coming / not coming" for competitions, consents |
| Join the club | `[swimclma_registration]`: registration in four steps |
| Contact and About | `[swimclma_contact_form]` |
| Event | `[swimclma_event_form]`: entries for a club event |
| Equipment | `[swimclma_equipment_catalog]` |

Results: staff import a meet's result file in **Competitions → Import results**. The plugin reads the international formats, LENEX (SPLASH Meet Manager, used by most European federations) and SDIF (Hy-Tek Meet Manager, used in the USA), finds the club's swimmers by name and year of birth, and adds their times to results and personal bests after a check. Croatian clubs can also fetch results from croswimspace.org, the Croatian Swimming Federation's database.

Find them in the pattern inserter under **Swim Club pages**, marked "(Swim Club Manager)".

## Two languages with Polylang

The theme is ready for a site in more than one language with the free [Polylang](https://wordpress.org/plugins/polylang/) plugin:

- The header gets an **EN | HR** language switcher next to the menu.
- Make the header menu once per language. Either translate it in Polylang, or make a copy whose name ends in the language code, such as **Header (hr)**. The theme shows the one for the page's language.
- Links in the header and footer lead to the translated page.
- Pattern text (headings, buttons, labels) follows the page's language. Page content is translated as pages in Polylang.

`tools/gen/demo-polylang.php` builds the whole demo in English and Croatian and links the translations. Swim Club Manager's own data (groups, competitions, equipment) is not translated by Polylang, so it stays in one language; the plugin's screens and labels are translated.

## Installation

**From a release:** download `swim-club.zip` from [Releases](https://github.com/melbos/swim-club-theme/releases), then in WordPress go to **Appearance → Themes → Add New Theme → Upload Theme**.

**From this repository:**

```sh
cd wp-content/themes
git clone https://github.com/melbos/swim-club-theme.git swim-club
```

Then activate **Swim Club** and open **Appearance → Swim Club** for the next steps.

**A home page like the demo:** add a page, choose the template "Page without title", pick the "Home page" pattern, and set the page as the homepage in **Settings → Reading**.

## Development

The theme has no build dependencies beyond [Dart Sass](https://sass-lang.com/dart-sass/).

```sh
bin/build            # SCSS → public/css, scripts → public/js
bin/build --watch    # rebuild the CSS on every change
bin/package          # ../swim-club-theme-dist/swim-club.zip, without tools/, docs/ and this README
```

| Folder | What is in it |
|---|---|
| `app/` | PHP classes (namespace `SwimClub`): setup, assets, block styles, slider, patterns, plugin support, the setup page |
| `resources/styles/` | SCSS in ITCSS layers with BEM class names |
| `resources/scripts/` | ES modules: slider and motion |
| `patterns/`, `plugin-patterns/` | Block patterns; the second set loads only with Swim Club Manager |
| `styles/` | Style variations: colours, typography, corners |
| `languages/` | `swim-club.pot` and the Croatian translation |
| `tools/` | Pattern generators, demo content and checks; not part of the theme package |

## License and credit

**Swim Club © 2026 Melita Poropat.**

The theme is free software under the [GNU General Public License v2 or later](LICENSE), like WordPress itself. You can use it for any club, change it and share it.

The GPL asks one thing in return: **keep the copyright notice**. If you share the theme or a theme made from it, keep "Swim Club © Melita Poropat" in `style.css`, `readme.txt` and this README, and release your version under the GPL too. Please also name the original author and link to this repository where you describe your theme.

The screenshots in `docs/` are © 2026 Melita Poropat, licensed [CC BY 4.0](https://creativecommons.org/licenses/by/4.0/): you may reuse them if you credit "Melita Poropat, Swim Club theme".

## Credits

- Fonts: [Inter](https://github.com/rsms/inter) (© The Inter Project Authors) and [Barlow Condensed](https://github.com/jpt/barlow) (© The Barlow Project Authors), both SIL Open Font License 1.1.
- Photos, all [CC0 1.0](https://creativecommons.org/publicdomain/zero/1.0/) from Wikimedia Commons: start.jpg by Miguel Angel Omaña Rojas, backstroke.jpg by KonstantinPriahin, open-water.jpg by Andrew Scheer, pool-indoor.jpg by Chidgk1 (cropped), pool-outdoor.jpg by Dinkum.
- The demo club "Bonaca Swim Club" and all people in the demo are invented.
