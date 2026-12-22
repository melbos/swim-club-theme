<?php
/**
 * Demo content in English and Croatian for a site with Polylang: every page,
 * news post, category and the header menu in both languages, linked as
 * translations, with English as the default language (no prefix) and Croatian
 * under /hr/. Swim Club Manager's own data (groups, competitions, equipment)
 * is not translated by Polylang, so it stays in English; the plugin's screens
 * are translated.
 *
 * Needs Polylang active. Safe to run again.
 * Run: tools/bin/wp eval-file tools/gen/demo-polylang.php
 * Playground: tools/playground/blueprint-bilingual.json
 */

if ( ! function_exists( 'PLL' ) || ! function_exists( 'pll_set_post_language' ) ) {
	WP_CLI::error( 'Polylang is not active.' );
}

$swim_club_dir = get_stylesheet_directory() . '/tools/gen';
$model         = PLL()->model;

// Polylang 3.7 moved the language functions to $model->languages; older versions have them on the model.
$swim_club_languages = isset( $model->languages ) && is_object( $model->languages ) ? $model->languages : null;
$swim_club_get_lang  = fn( string $slug ) => $swim_club_languages ? $swim_club_languages->get( $slug ) : $model->get_language( $slug );
$swim_club_add_lang  = fn( array $args ) => $swim_club_languages ? $swim_club_languages->add( $args ) : $model->add_language( $args );
$swim_club_clean     = function () use ( $swim_club_languages, $model ) {
	$swim_club_languages ? $swim_club_languages->clean_cache() : $swim_club_clean();
};

// Languages: English first (default), then Croatian.
foreach ( array(
	array( 'name' => 'English', 'slug' => 'en', 'locale' => 'en_US', 'rtl' => false, 'term_group' => 0, 'flag' => 'gb' ),
	array( 'name' => 'Hrvatski', 'slug' => 'hr', 'locale' => 'hr', 'rtl' => false, 'term_group' => 1, 'flag' => 'hr' ),
) as $language ) {
	if ( ! $swim_club_get_lang( $language['slug'] ) ) {
		$added = $swim_club_add_lang( $language );
		if ( is_wp_error( $added ) ) {
			WP_CLI::error( $added->get_error_message() );
		}
	}
}
$options                 = get_option( 'polylang' );
$options['default_lang'] = 'en';
$options['force_lang']   = 1; // The language is set from the directory name: /hr/…
$options['hide_default'] = 1; // English has no /en/.
$options['rewrite']      = 1;
$options['browser']      = 0; // Visitors choose; the browser language does not redirect them.
$options['redirect_lang'] = 1; // The Croatian home page is /hr/, not /hr/pocetna/.
update_option( 'polylang', $options );
$swim_club_clean();

// Content made before Polylang (images, posts) is English.
foreach ( get_posts( array( 'post_type' => array( 'post', 'page', 'attachment' ), 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids', 'lang' => '' ) ) as $swim_club_id ) {
	if ( ! pll_get_post_language( $swim_club_id ) ) {
		pll_set_post_language( $swim_club_id, 'en' );
	}
}

// English: plugin data, news and pages.
$GLOBALS['swim_club_demo_lang'] = 'en';
switch_to_locale( 'en_US' );
require $swim_club_dir . '/demo-data.php';
require $swim_club_dir . '/demo.php';

// Croatian pages.
$GLOBALS['swim_club_demo_lang'] = 'hr';
switch_to_locale( 'hr' );
require $swim_club_dir . '/demo.php';
restore_current_locale();

// Pages: link each English page with its Croatian translation.
foreach ( $GLOBALS['swim_club_demo_ids']['en'] as $swim_club_path => $swim_club_en ) {
	$swim_club_hr = $GLOBALS['swim_club_demo_ids']['hr'][ $swim_club_path ] ?? 0;
	if ( $swim_club_hr ) {
		pll_save_post_translations( array( 'en' => $swim_club_en, 'hr' => $swim_club_hr ) );
	}
}

// News page in both languages.
$swim_club_news = array();
foreach ( array( 'en' => array( 'news', 'News' ), 'hr' => array( 'novosti', 'Novosti' ) ) as $swim_club_lang => list( $swim_club_slug, $swim_club_title ) ) {
	$swim_club_page = get_page_by_path( $swim_club_slug );
	$swim_club_news[ $swim_club_lang ] = $swim_club_page ? $swim_club_page->ID : wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $swim_club_title, 'post_name' => $swim_club_slug ) );
	pll_set_post_language( $swim_club_news[ $swim_club_lang ], $swim_club_lang );
}
pll_save_post_translations( $swim_club_news );
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $GLOBALS['swim_club_demo_ids']['en']['home'] );
update_option( 'page_for_posts', $swim_club_news['en'] );

// Categories: the English ones from demo-data.php, and a Croatian translation of each.
$swim_club_cats = array( 'results' => 'Rezultati', 'notices' => 'Obavijesti', 'swimmer-of-the-month' => 'Najplivač mjeseca', 'events-news' => 'Događanja', 'history' => 'Iz povijesti kluba' );
$swim_club_cat  = array();
foreach ( $swim_club_cats as $swim_club_slug => $swim_club_name ) {
	$swim_club_en = get_term_by( 'slug', $swim_club_slug, 'category' );
	if ( ! $swim_club_en ) {
		continue;
	}
	pll_set_term_language( $swim_club_en->term_id, 'en' );
	$swim_club_hr = get_term_by( 'slug', "$swim_club_slug-hr", 'category' );
	$swim_club_hr = $swim_club_hr ? $swim_club_hr->term_id : wp_insert_term( $swim_club_name, 'category', array( 'slug' => "$swim_club_slug-hr" ) )['term_id'];
	pll_set_term_language( $swim_club_hr, 'hr' );
	pll_save_term_translations( array( 'en' => $swim_club_en->term_id, 'hr' => $swim_club_hr ) );
	$swim_club_cat[ $swim_club_slug ] = $swim_club_hr;
}

// News posts: a Croatian translation of each English one ($news comes from demo-data.php).
foreach ( $news as list( $swim_club_key, $swim_club_days, $swim_club_slug, $swim_club_photo, $swim_club_title, $swim_club_lead ) ) {
	$swim_club_en = get_posts( array( 'post_type' => 'post', 'numberposts' => 1, 'meta_key' => '_demo_key', 'meta_value' => $swim_club_key, 'lang' => '' ) );
	if ( ! $swim_club_en ) {
		continue;
	}
	$swim_club_en = $swim_club_en[0];
	pll_set_post_language( $swim_club_en->ID, 'en' );
	$swim_club_found = get_posts( array( 'post_type' => 'post', 'numberposts' => 1, 'meta_key' => '_demo_key', 'meta_value' => "$swim_club_key-hr", 'lang' => '' ) );
	$swim_club_post  = array(
		'post_type'    => 'post',
		'post_status'  => 'publish',
		'post_title'   => $swim_club_title[0],
		'post_name'    => sanitize_title( $swim_club_title[0] ),
		'post_excerpt' => $swim_club_lead[0],
		'post_content' => "<!-- wp:paragraph -->\n<p>" . esc_html( $swim_club_lead[0] ) . "</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Ovdje napišite ostatak priče: tko je sudjelovao, što se dogodilo i što slijedi.</p>\n<!-- /wp:paragraph -->",
		'post_date'    => $swim_club_en->post_date,
	);
	if ( $swim_club_found ) {
		$swim_club_post['ID'] = $swim_club_found[0]->ID;
	}
	$swim_club_hr = wp_insert_post( wp_slash( $swim_club_post ) );
	update_post_meta( $swim_club_hr, '_demo_key', "$swim_club_key-hr" );
	pll_set_post_language( $swim_club_hr, 'hr' );
	set_post_thumbnail( $swim_club_hr, get_post_thumbnail_id( $swim_club_en ) );
	if ( isset( $swim_club_cat[ $swim_club_slug ] ) ) {
		wp_set_post_terms( $swim_club_hr, array( $swim_club_cat[ $swim_club_slug ] ), 'category' );
	}
	pll_save_post_translations( array( 'en' => $swim_club_en->ID, 'hr' => $swim_club_hr ) );
}

// Site name and tagline: English in the settings, Croatian as Polylang string translations.
update_option( 'blogname', 'Bonaca Swim Club' );
update_option( 'blogdescription', 'Swimming for every age' );
update_option( 'swimclma_club_name', 'Bonaca Swim Club' );
$swim_club_hr_lang = $swim_club_get_lang( 'hr' );
$swim_club_mo      = new PLL_MO();
$swim_club_mo->import_from_db( $swim_club_hr_lang );
$swim_club_mo->add_entry( $swim_club_mo->make_entry( 'Bonaca Swim Club', 'PK Bonaca' ) );
$swim_club_mo->add_entry( $swim_club_mo->make_entry( 'Swimming for every age', 'Plivanje za svaku dob' ) );
$swim_club_mo->export_to_db( $swim_club_hr_lang );

$swim_club_clean();
flush_rewrite_rules();
WP_CLI::success( 'demo content in English and Croatian, linked in Polylang' );
