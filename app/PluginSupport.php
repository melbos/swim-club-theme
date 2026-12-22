<?php
/**
 * Support for the Swim Club Manager plugin.
 *
 * The theme does not need the plugin. When the plugin is active, the theme adds patterns that
 * place the plugin's schedule, competition calendar, equipment catalogue, results and registration
 * form on a page, and styles them with the club colours (see resources/styles/plugins).
 *
 * @package SwimClub
 */

declare( strict_types = 1 );

namespace SwimClub;

use SwimClub\Contracts\Registrable;

defined( 'ABSPATH' ) || exit;

final class PluginSupport implements Registrable {

	public function register(): void {
		add_action( 'init', array( $this, 'patterns' ), 20 );
	}

	/**
	 * True when Swim Club Manager is active.
	 */
	public static function active(): bool {
		return defined( 'SWIM_CLUB_MANAGER_VERSION' );
	}

	/**
	 * Registers the patterns in plugin-patterns/ when the plugin is active.
	 */
	public function patterns(): void {
		if ( ! self::active() ) {
			return;
		}
		register_block_pattern_category(
			'swim-club-manager',
			array(
				'label'       => __( 'Swim club: Swim Club Manager', 'swim-club' ),
				'description' => __( 'Sections that show data from the Swim Club Manager plugin.', 'swim-club' ),
			)
		);
		$patterns = array(
			'schedule'     => array( __( 'Training schedule (Swim Club Manager)', 'swim-club' ), __( 'The groups and weekly schedule from Swim Club Manager.', 'swim-club' ) ),
			'competitions' => array( __( 'Competition calendar (Swim Club Manager)', 'swim-club' ), __( 'The competition calendar from Swim Club Manager.', 'swim-club' ) ),
			'equipment'    => array( __( 'Equipment catalogue (Swim Club Manager)', 'swim-club' ), __( 'The equipment catalogue from Swim Club Manager. Members order through their account.', 'swim-club' ) ),
			'registration' => array( __( 'Registration form (Swim Club Manager)', 'swim-club' ), __( 'The online registration form from Swim Club Manager.', 'swim-club' ) ),
			'results'      => array( __( 'Member results (Swim Club Manager)', 'swim-club' ), __( 'Results of club members from Swim Club Manager.', 'swim-club' ) ),
			'members'      => array( __( 'Member list (Swim Club Manager)', 'swim-club' ), __( 'The list of members from Swim Club Manager.', 'swim-club' ) ),
			'attendance'   => array( __( 'Attendance (Swim Club Manager)', 'swim-club' ), __( 'Attendance statistics from Swim Club Manager.', 'swim-club' ) ),
			'page-equipment' => array( __( 'Equipment page (Swim Club Manager)', 'swim-club' ), __( 'The equipment catalogue from Swim Club Manager with a page header and how to order.', 'swim-club' ), 'swim-club-pages' ),
			'page-join'    => array( __( 'Join the club page (Swim Club Manager)', 'swim-club' ), __( 'The join page with the Swim Club Manager registration form.', 'swim-club' ), 'swim-club-pages' ),
			'page-account' => array( __( 'Parent account page (Swim Club Manager)', 'swim-club' ), __( 'The parent account from Swim Club Manager: fees and payment slips, training, attendance, competition answers and consents.', 'swim-club' ), 'swim-club-pages' ),
			'page-schedule' => array( __( 'Training schedule page (Swim Club Manager)', 'swim-club' ), __( 'The weekly schedule from Swim Club Manager, the list of groups and the pools.', 'swim-club' ), 'swim-club-pages' ),
			'page-competitions' => array( __( 'Competitions page (Swim Club Manager)', 'swim-club' ), __( 'Season figures, the calendar from Swim Club Manager, the competitors\' corner, latest results and reports.', 'swim-club' ), 'swim-club-pages' ),
			'page-about'   => array( __( 'About the club page (Swim Club Manager)', 'swim-club' ), __( 'The about page with the Swim Club Manager contact form.', 'swim-club' ), 'swim-club-pages' ),
			'page-contact' => array( __( 'Contact page (Swim Club Manager)', 'swim-club' ), __( 'Contact details and the Swim Club Manager contact form.', 'swim-club' ), 'swim-club-pages' ),
			'page-competitors' => array( __( 'Competitors page (Swim Club Manager)', 'swim-club' ), __( 'The club\'s competitors by group from Swim Club Manager, each linking to their own page with results and norms.', 'swim-club' ), 'swim-club-pages' ),
			'page-swimmer' => array( __( 'Swimmer page (Swim Club Manager)', 'swim-club' ), __( 'One competitor from Swim Club Manager: figures, personal bests with World Aquatics points and the gap to the norms, progress and recent competitions.', 'swim-club' ), 'swim-club-pages' ),
			'page-event'   => array( __( 'Event page (Swim Club Manager)', 'swim-club' ), __( 'The event page with the Swim Club Manager entry form.', 'swim-club' ), 'swim-club-pages' ),
		);
		// These need shortcodes added in Swim Club Manager 1.6.0.
		if ( version_compare( SWIM_CLUB_MANAGER_VERSION, '1.6.0', '<' ) ) {
			unset( $patterns['page-competitors'], $patterns['page-swimmer'] );
		}
		foreach ( $patterns as $name => $texts ) {
			$file = get_theme_file_path( "plugin-patterns/{$name}.php" );
			if ( ! is_readable( $file ) ) {
				continue;
			}
			ob_start();
			include $file;
			register_block_pattern(
				"swim-club/scm-{$name}",
				array(
					'title'       => $texts[0],
					'description' => $texts[1],
					'categories'  => array( 'swim-club-manager', $texts[2] ?? 'swim-club-sections' ),
					'postTypes'   => isset( $texts[2] ) ? array( 'page' ) : array(),
					'blockTypes'  => isset( $texts[2] ) ? array( 'core/post-content' ) : array(),
					'content'     => (string) ob_get_clean(),
				)
			);
		}
	}
}
