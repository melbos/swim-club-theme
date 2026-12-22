<?php
/** Runs the Theme Check plugin against the theme. Run: tools/bin/wp eval-file tools/validate/theme-check.php */
require_once WP_PLUGIN_DIR . '/theme-check/checkbase.php';
run_themechecks_against_theme( wp_get_theme( 'swim-club' ), 'swim-club' );
global $themechecks;
foreach ( $themechecks as $check ) {
	foreach ( (array) $check->getError() as $e ) {
		echo wp_strip_all_tags( $e ), "\n";
	}
}
