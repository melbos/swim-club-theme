<?php
/**
 * Demo pages for the Local site, built from the theme's patterns in the site language.
 * Run: tools/bin/wp eval-file tools/gen/demo.php
 * Creates or updates pages by path; content is slashed so block attributes keep their escapes.
 */

$theme = get_stylesheet_directory();

$render = function ( string $file ) use ( &$render, $theme ): string {
	ob_start();
	include $file;
	$html = (string) ob_get_clean();
	// Expand nested pattern references so the page holds plain, editable blocks.
	return preg_replace_callback(
		'#<!-- wp:pattern \{"slug":"swim-club/([a-z0-9-]+)"\} /-->#',
		function ( $m ) use ( $render, $theme ) {
			$f = "$theme/patterns/{$m[1]}.php";
			return is_readable( $f ) ? trim( $render( $f ) ) : $m[0];
		},
		$html
	);
};

// Language of this run. tools/gen/demo-polylang.php sets $swim_club_demo_lang to build
// each language of a Polylang site; otherwise the site language decides.
$lang = $GLOBALS['swim_club_demo_lang'] ?? ( 0 === strpos( get_locale(), 'hr' ) ? 'hr' : 'en' );
$hr   = 'hr' === $lang;
$pll  = isset( $GLOBALS['swim_club_demo_lang'] ) && function_exists( 'pll_set_post_language' );

// With Polylang, Croatian pages get Croatian addresses (free Polylang cannot share a slug between languages).
$hr_slugs = array( 'home' => 'pocetna', 'programmes' => 'programi', 'beginners' => 'obuka-neplivaca', 'swimming-school' => 'skola-plivanja', 'advanced-school' => 'usavrsavanje', 'competitive' => 'natjecateljske-grupe', 'adults' => 'rekreacija', 'summer-school' => 'ljetna-skola', 'schedule' => 'raspored', 'competitions' => 'natjecanja', 'results' => 'rezultati', 'competitors' => 'natjecatelji', 'swimmer' => 'plivac', 'events' => 'dogadanja', 'mini-marathon' => 'mini-maraton', 'about' => 'o-klubu', 'history' => 'povijest', 'parents' => 'roditelji', 'join' => 'upis', 'documents' => 'dokumenti', 'sponsors' => 'pokrovitelji', 'links' => 'poveznice', 'gallery' => 'galerija', 'contact' => 'kontakt', 'account' => 'racun', 'login' => 'prijava', 'equipment' => 'oprema', 'club-schedule' => 'grupe-i-termini', 'calendar' => 'kalendar', 'register' => 'prijava-na-dogadanje', 'news' => 'novosti' );
$local    = fn( string $path ): string => $pll && $hr ? implode( '/', array_map( fn( $seg ) => $hr_slugs[ $seg ] ?? $seg, explode( '/', $path ) ) ) : $path;

$en_titles = array( 'home' => 'Home', 'programmes' => 'Programmes', 'programmes/beginners' => 'Learn to swim', 'programmes/swimming-school' => 'Swimming school', 'programmes/advanced-school' => 'Advanced school', 'programmes/competitive' => 'Competitive squads', 'programmes/adults' => 'Adults and masters', 'programmes/summer-school' => 'Summer school', 'schedule' => 'Training schedule', 'competitions' => 'Competitions', 'results' => 'Results', 'competitors' => 'Our competitors', 'competitors/swimmer' => 'Swimmer profile', 'events' => 'Events', 'events/mini-marathon' => 'Mini marathon', 'about' => 'About the club', 'about/history' => 'A short history of the club', 'parents' => 'For parents', 'join' => 'Join the club', 'documents' => 'Documents', 'sponsors' => 'Sponsors and donations', 'links' => 'Useful links', 'gallery' => 'Photo gallery', 'gallery/mini-marathon' => 'Mini marathon', 'contact' => 'Contact', 'account' => 'Parent account', 'login' => 'Sign in', 'equipment' => 'Equipment catalogue', 'club-schedule' => 'Groups and times', 'calendar' => 'Competition calendar', 'register' => 'Event registration', 'news' => 'News' );

$p  = fn( $slug ) => "$theme/patterns/page-$slug.php";
$s  = fn( $slug ) => "$theme/plugin-patterns/$slug.php";
$pt = fn( $slug ) => "$theme/patterns/$slug.php";
// The Swim Club Manager version of a page when the plugin is active.
$pp = fn( $slug ) => defined( 'SWIM_CLUB_MANAGER_VERSION' ) && is_readable( $s( "page-$slug" ) ) ? $s( "page-$slug" ) : $p( $slug );

// path => [ title, pattern file, replacements ]
$pages = array(
	'home'                         => array( 'Početna', $p( 'home' ) ),
	'programmes'                   => array( 'Programi', $p( 'programmes' ) ),
	'programmes/beginners'         => array( 'Obuka neplivača', $p( 'programme' ), array( 'Škola plivanja' => 'Obuka neplivača', 'Za djecu od 6 do 10 godina koja su prošla obuku neplivača ili se već drže na vodi. Kroz sezonu uče kraul, leđno, prsno i osnove leptira.' => 'Za djecu od 4 do 6 godina koja se tek upoznaju s vodom. Kroz igru uče plutati, ronjenje i prve zaveslaje.', '6–10 god.' => '4–6 god.', 'Prijava za školu plivanja' => 'Prijava za obuku neplivača' , 'Swimming school' => 'Learn to swim', 'For children aged 6 to 10 who have finished the beginners&#039; course or can already stay afloat. Over the season they learn front crawl, backstroke, breaststroke and the basics of butterfly.' => 'For children aged 4 to 6 who are just getting to know the water. Through play they learn to float, dive and take their first strokes.', '6–10 years' => '4–6 years', 'Apply for the swimming school' => 'Apply for learn to swim') ),
	'programmes/swimming-school'   => array( 'Škola plivanja', $p( 'programme' ) ),
	'programmes/advanced-school'   => array( 'Usavršavanje', $p( 'programme' ), array( 'Škola plivanja' => 'Usavršavanje', 'Za djecu od 6 do 10 godina koja su prošla obuku neplivača ili se već drže na vodi. Kroz sezonu uče kraul, leđno, prsno i osnove leptira.' => 'Za djecu od 8 do 14 godina koja plivaju sve četiri tehnike i žele plivati bolje, brže i dulje.', '6–10 god.' => '8–14 god.', 'ŠP ' => 'US ', 'Prijava za školu plivanja' => 'Prijava za usavršavanje' , 'Swimming school' => 'Advanced school', 'For children aged 6 to 10 who have finished the beginners&#039; course or can already stay afloat. Over the season they learn front crawl, backstroke, breaststroke and the basics of butterfly.' => 'For children aged 8 to 14 who swim all four strokes and want to swim better, faster and longer.', '6–10 years' => '8–14 years', '>SS ' => '>AS ', 'Apply for the swimming school' => 'Apply for the advanced school') ),
	'programmes/competitive'       => array( 'Natjecateljske grupe', $p( 'programme' ), array( 'Škola plivanja' => 'Natjecateljske grupe', 'Za djecu od 6 do 10 godina koja su prošla obuku neplivača ili se već drže na vodi. Kroz sezonu uče kraul, leđno, prsno i osnove leptira.' => 'Za mlađe kadete, kadete, juniore i seniore koji treniraju do deset puta tjedno i nastupaju na natjecanjima.', '6–10 god.' => 'od 10 god.', '2–3' => '5–10', 'ŠP ' => 'NG ', 'Prijava za školu plivanja' => 'Prijava za natjecateljske grupe' , 'Swimming school' => 'Competitive squads', 'For children aged 6 to 10 who have finished the beginners&#039; course or can already stay afloat. Over the season they learn front crawl, backstroke, breaststroke and the basics of butterfly.' => 'For younger cadets, cadets, juniors and seniors who train up to ten times a week and race at meets.', '6–10 years' => '10 and up', '>2–3<' => '>5–10<', '>SS ' => '>CS ', 'Apply for the swimming school' => 'Apply for the competitive squads') ),
	'programmes/adults'            => array( 'Rekreacija i masters', $p( 'programme' ), array( 'Škola plivanja' => 'Rekreacija i masters', 'Za djecu od 6 do 10 godina koja su prošla obuku neplivača ili se već drže na vodi. Kroz sezonu uče kraul, leđno, prsno i osnove leptira.' => 'Za odrasle koji žele naučiti plivati, popraviti tehniku ili se pripremiti za masters natjecanja i plivanje na otvorenom.', '6–10 god.' => '18+', 'ŠP ' => 'OD ', 'Prijava za školu plivanja' => 'Prijava za rekreaciju' , 'Swimming school' => 'Adults and masters', 'For children aged 6 to 10 who have finished the beginners&#039; course or can already stay afloat. Over the season they learn front crawl, backstroke, breaststroke and the basics of butterfly.' => 'For adults who want to learn to swim, improve their technique or get ready for masters meets and open water swimming.', '6–10 years' => '18+', '>SS ' => '>AD ', 'Apply for the swimming school' => 'Apply for adult swimming') ),
	'programmes/summer-school'     => array( 'Ljetna škola', $p( 'programme' ), array( 'Škola plivanja' => 'Ljetna škola', 'Za djecu od 6 do 10 godina koja su prošla obuku neplivača ili se već drže na vodi. Kroz sezonu uče kraul, leđno, prsno i osnove leptira.' => 'Za djecu od 5 do 12 godina: tečajevi po smjenama u srpnju i kolovozu, na moru i u bazenu.', '6–10 god.' => '5–12 god.', 'ruj – lip' => 'srp – kol', 'ŠP ' => 'LJ ', 'Prijava za školu plivanja' => 'Prijava za ljetnu školu' , 'Swimming school' => 'Summer school', 'For children aged 6 to 10 who have finished the beginners&#039; course or can already stay afloat. Over the season they learn front crawl, backstroke, breaststroke and the basics of butterfly.' => 'For children aged 5 to 12: courses in shifts in July and August, in the sea and at the pool.', '6–10 years' => '5–12 years', 'Sep – Jun' => 'Jul – Aug', '>SS ' => '>SU ', 'Apply for the swimming school' => 'Apply for the summer school') ),
	'schedule'                     => array( 'Raspored treninga', $pp( 'schedule' ) ),
	'competitions'                 => array( 'Natjecanja', $pp( 'competitions' ) ),
	'results'                      => array( 'Rezultati', $p( 'results' ) ),
	'competitors'                  => array( 'Naši natjecatelji', $pp( 'competitors' ) ),
	'competitors/swimmer'          => array( 'Profil plivača', $pp( 'swimmer' ) ),
	'events'                       => array( 'Događanja', $p( 'events' ) ),
	'events/mini-marathon'         => array( 'Mini maraton', $pp( 'event' ), array( 'event="Mini marathon"' => 'event="Mini maraton"', '1.5 km' => '1,5 km', '400 m|' => '400 m – dječja|' ) ),
	'about'                        => array( 'O klubu', $pp( 'about' ) ),
	'about/history'                => array( 'Kratka povijest kluba', $p( 'text' ) ),
	'parents'                      => array( 'Za roditelje', $p( 'parents' ) ),
	'join'                         => array( 'Upis', $pp( 'join' ) ),
	'documents'                    => array( 'Dokumenti', $p( 'documents' ) ),
	'sponsors'                     => array( 'Pokrovitelji i donacije', $p( 'sponsors' ) ),
	'links'                        => array( 'Korisne poveznice', $p( 'links' ) ),
	'gallery'                      => array( 'Fotogalerija', $p( 'gallery' ) ),
	'gallery/mini-marathon'        => array( 'Mini maraton', $p( 'album' ) ),
	'contact'                      => array( 'Kontakt', $pp( 'contact' ) ),
	'account'                      => array( 'Roditeljski račun', $pp( 'account' ) ),
	'login'                        => array( 'Prijava', $p( 'login' ) ),
	'equipment'                    => array( 'Katalog opreme', $s( 'page-equipment' ) ),
	'club-schedule'                => array( 'Grupe i termini', $s( 'schedule' ) ),
	'calendar'                     => array( 'Kalendar natjecanja', $s( 'competitions' ) ),
	'register'                     => array( 'Prijava na događanje', $s( 'registration' ) ),
);

foreach ( $pages as $path => $spec ) {
	list( $title, $file ) = $spec;
	if ( ! is_readable( $file ) ) {
		WP_CLI::warning( "missing $file" );
		continue;
	}
	$content = $render( $file );
	foreach ( $spec[2] ?? array() as $from => $to ) {
		$content = str_replace( $from, $to, $content );
	}
	$parent = 0;
	if ( false !== strpos( $path, '/' ) ) {
		$up     = get_page_by_path( $local( dirname( $path ) ) );
		$parent = $up ? $up->ID : 0;
	}
	$existing = get_page_by_path( $local( $path ) );
	$post     = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => $hr ? $title : $en_titles[ $path ],
		'post_name'    => basename( $local( $path ) ),
		'post_parent'  => $parent,
		'post_content' => $content,
	);
	if ( $existing ) {
		$post['ID'] = $existing->ID;
		$id         = wp_update_post( wp_slash( $post ), true );
	} else {
		$id = wp_insert_post( wp_slash( $post ), true );
	}
	if ( is_wp_error( $id ) ) {
		WP_CLI::warning( "$path: " . $id->get_error_message() );
		continue;
	}
	update_post_meta( $id, '_wp_page_template', 'page-no-title' );
	if ( $pll ) {
		pll_set_post_language( $id, $lang );
	}
	$GLOBALS['swim_club_demo_ids'][ $lang ][ $path ] = $id;
	WP_CLI::log( sprintf( '%-30s %d', $local( $path ), $id ) );
}

// Croatian pages link to Croatian pages: the patterns' links name the English addresses.
if ( $pll && $hr ) {
	$urls = array();
	foreach ( array_merge( array_keys( $pages ), array( 'news' ) ) as $path ) {
		$page = get_page_by_path( $local( $path ) );
		if ( $page ) {
			$urls[ home_url( "/$path/" ) ] = get_permalink( $page );
		}
	}
	uksort( $urls, fn( $a, $b ) => strlen( $b ) - strlen( $a ) ); // Longest first: /programmes/adults/ before /programmes/.
	$urls[ home_url( '/' ) . '"' ] = pll_home_url( 'hr' ) . '"';
	foreach ( $GLOBALS['swim_club_demo_ids']['hr'] as $id ) {
		$content = get_post_field( 'post_content', $id );
		foreach ( $urls as $from => $to ) {
			$content = str_replace( array( $from, str_replace( '/', '\\/', $from ) ), array( $to, str_replace( '/', '\\/', $to ) ), $content );
		}
		wp_update_post( wp_slash( array( 'ID' => $id, 'post_content' => $content ) ) );
	}
}

// The header menu is content, so WordPress does not translate it: build it in the site language.
// With Polylang there is one per language; the theme shows the one for the page's language.
$menu = array(
	'programmes'   => array( 'Programi', 'Programmes' ),
	'schedule'     => array( 'Raspored', 'Schedule' ),
	'competitions' => array( 'Natjecanja', 'Competitions' ),
	'news'         => array( 'Novosti', 'News' ),
	'about'        => array( 'Klub', 'Club' ),
	'parents'      => array( 'Roditelji', 'Parents' ),
);
$links = '';
foreach ( $menu as $path => $labels ) {
	$page = get_page_by_path( $local( $path ) );
	if ( $page ) {
		$links .= serialize_block( array(
			'blockName'    => 'core/navigation-link',
			'attrs'        => array( 'label' => $labels[ $hr ? 0 : 1 ], 'type' => 'page', 'id' => $page->ID, 'url' => get_permalink( $page ), 'kind' => 'post-type' ),
			'innerBlocks'  => array(),
			'innerHTML'    => '',
			'innerContent' => array(),
		) );
	}
}
$nav_title = $pll && $hr ? 'Header (hr)' : 'Header';
$nav       = get_posts( array( 'post_type' => 'wp_navigation', 'title' => $nav_title, 'post_status' => 'publish', 'numberposts' => 1 ) );
$nav_post  = array( 'post_type' => 'wp_navigation', 'post_status' => 'publish', 'post_title' => $nav_title, 'post_content' => $links );
if ( $nav ) {
	$nav_post['ID'] = $nav[0]->ID;
}
$GLOBALS['swim_club_demo_nav'][ $lang ] = wp_insert_post( wp_slash( $nav_post ) );

if ( $pll ) {
	WP_CLI::success( "pages and menu in $lang" );
	return; // demo-polylang.php sets the site name and links the translations.
}

// The demo club's name in the site language: "PK Bonaca" (plivački klub) or "Bonaca Swim Club".
$club = $hr ? 'PK Bonaca' : 'Bonaca Swim Club';
update_option( 'blogname', $club );
update_option( 'blogdescription', $hr ? 'Plivanje za svaku dob' : 'Swimming for every age' );
update_option( 'swimclma_club_name', $club );
// The logo is a plain swimmer, not tied to any club name; it takes the site name as its alt text.
$logo_id = (int) get_option( 'site_logo' );
if ( $logo_id ) {
	wp_update_post( array( 'ID' => $logo_id, 'post_title' => 'Swimmer logo', 'post_name' => 'swimmer-logo' ) );
	delete_post_meta( $logo_id, '_wp_attachment_image_alt' );
}

WP_CLI::success( 'menu and titles in ' . get_locale() );
