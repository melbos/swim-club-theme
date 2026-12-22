<?php
/**
 * Builds the demo site in WordPress Playground (see blueprint.json): the theme's
 * photos and the swimmer logo in the media library, news posts, all demo pages,
 * the menu, and invented Swim Club Manager data (groups, competitions, equipment,
 * a demo parent with two children, fees, attendance). Nothing here is a real
 * club or person.
 *
 * It reuses the scripts that build the Local demo: tools/gen/demo-data.php and
 * tools/gen/demo.php. Safe to run more than once.
 */

defined( 'ABSPATH' ) || exit;

// The demo scripts report through WP-CLI; Playground has no WP-CLI here.
if ( ! class_exists( 'WP_CLI' ) ) {
	// phpcs:ignore Generic.Files.OneObjectStructurePerFile.MultipleFound
	class WP_CLI {
		public static function log( $message ) {}
		public static function success( $message ) {}
		public static function error( $message ) {
			throw new RuntimeException( 'Swim Club demo: ' . $message ); // phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped
		}
		public static function warning( $message ) {
			error_log( 'Swim Club demo: ' . $message ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
		}
	}
}

require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$swim_club_theme = get_stylesheet_directory();

/** Adds a file to the media library once, by title. */
$swim_club_media = function ( string $source, string $name, string $title ): int {
	$found = get_posts( array( 'post_type' => 'attachment', 'title' => $title, 'numberposts' => 1, 'fields' => 'ids' ) );
	if ( $found ) {
		return (int) $found[0];
	}
	$tmp = wp_tempnam( $name );
	copy( $source, $tmp );
	$id = media_handle_sideload( array( 'name' => $name, 'tmp_name' => $tmp ), 0, $title );
	return is_wp_error( $id ) ? 0 : (int) $id;
};

// Photos: the demo scripts find them by file name (demo-start.jpg and so on).
foreach ( array( 'start', 'pool-indoor', 'backstroke', 'open-water', 'pool-outdoor' ) as $photo ) {
	$swim_club_media( "$swim_club_theme/assets/images/$photo.jpg", "demo-$photo.jpg", "demo-$photo" );
}

// The logo is a plain swimmer, not any club's logo.
$swim_club_logo = $swim_club_media( __DIR__ . '/swimmer-logo.png', 'swimmer-logo.png', 'Swimmer logo' );
if ( $swim_club_logo ) {
	update_option( 'site_logo', $swim_club_logo );
	set_theme_mod( 'custom_logo', $swim_club_logo );
}

update_option( 'permalink_structure', '/%postname%/' );
update_option( 'posts_per_page', 6 );

// A page for the news list.
if ( ! get_page_by_path( 'news' ) ) {
	wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'News', 'post_name' => 'news' ) );
}

if ( function_exists( 'pll_set_post_language' ) ) {
	// With Polylang (blueprint-bilingual.json): every page and post in English and Croatian.
	require $swim_club_theme . '/tools/gen/demo-polylang.php';
} else {
	require $swim_club_theme . '/tools/gen/demo-data.php';
	require $swim_club_theme . '/tools/gen/demo.php';

	// Home page and news page.
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', get_page_by_path( 'home' )->ID );
	update_option( 'page_for_posts', get_page_by_path( 'news' )->ID );
}

// In this sandbox only, the demo parent gets a known password so visitors can see the parent account.
$swim_club_parent = get_user_by( 'login', 'demo-roditelj' );
if ( $swim_club_parent ) {
	wp_set_password( 'demo', $swim_club_parent->ID );
}

flush_rewrite_rules();
