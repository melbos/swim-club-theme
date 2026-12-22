<?php
/**
 * Block style variations: the looks a core block can take in this theme (a card, a tinted
 * band, a dark band...). They follow the colours, fonts and corners chosen in
 * Appearance → Editor → Styles, because their CSS uses only theme.json presets.
 *
 * @package SwimClub
 */

declare( strict_types = 1 );

namespace SwimClub;

use SwimClub\Contracts\Registrable;

defined( 'ABSPATH' ) || exit;

final class BlockStyles implements Registrable {

	public function register(): void {
		add_action( 'init', array( $this, 'styles' ) );
	}

	public function styles(): void {
		$styles = array(
			'core/group'      => array(
				'slider' => __( 'Slider', 'swim-club' ),
				'card'   => __( 'Card', 'swim-club' ),
				'tint'   => __( 'Tinted band', 'swim-club' ),
				'dark'   => __( 'Dark band', 'swim-club' ),
				'accent' => __( 'Highlight band', 'swim-club' ),
				'white'  => __( 'White band', 'swim-club' ),
			),
			'core/cover'      => array(
				'fade-side'   => __( 'Fade from the left', 'swim-club' ),
				'fade-bottom' => __( 'Fade from the bottom', 'swim-club' ),
			),
			'core/list'       => array(
				'links'    => __( 'Link list', 'swim-club' ),
				'steps'    => __( 'Numbered steps', 'swim-club' ),
				'chips'    => __( 'Chips', 'swim-club' ),
				'timeline' => __( 'Timetable', 'swim-club' ),
			),
			'core/table'      => array(
				'clean' => __( 'Clean rows', 'swim-club' ),
			),
			'core/paragraph'  => array(
				'pill' => __( 'Label', 'swim-club' ),
				'fact' => __( 'Key figure', 'swim-club' ),
			),
			'core/details'    => array(
				'faq' => __( 'Question', 'swim-club' ),
			),
			'core/image'      => array(
				'rounded-photo' => __( 'Rounded photo', 'swim-club' ),
			),
		);
		foreach ( $styles as $block => $list ) {
			foreach ( $list as $name => $label ) {
				register_block_style( $block, array( 'name' => $name, 'label' => $label ) );
			}
		}
	}
}
