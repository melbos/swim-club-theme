<?php
/**
 * Pattern categories of the theme. The patterns themselves are in patterns/.
 *
 * @package SwimClub
 */

declare( strict_types = 1 );

namespace SwimClub;

use SwimClub\Contracts\Registrable;

defined( 'ABSPATH' ) || exit;

final class Patterns implements Registrable {

	public function register(): void {
		add_action( 'init', array( $this, 'categories' ) );
	}

	public function categories(): void {
		$categories = array(
			'swim-club-sections' => array( __( 'Swim club: sections', 'swim-club' ), __( 'Parts of a page: slider, programmes, news, calls to action.', 'swim-club' ) ),
			'swim-club-pages'    => array( __( 'Swim club: pages', 'swim-club' ), __( 'Whole pages to start from: programmes, schedule, competitions, about the club.', 'swim-club' ) ),
		);
		foreach ( $categories as $slug => $texts ) {
			register_block_pattern_category( $slug, array( 'label' => $texts[0], 'description' => $texts[1] ) );
		}
	}
}
