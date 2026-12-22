<?php
/**
 * The photo slider: a Group block with the "Slider" style, whose inner blocks are the slides.
 *
 * Without JavaScript the slides scroll sideways (CSS scroll snap). The script in
 * resources/scripts/components/slider.js adds the buttons, dots and autoplay with a pause button.
 * This filter gives the script its translated labels and marks the group as a carousel.
 *
 * @package SwimClub
 */

declare( strict_types = 1 );

namespace SwimClub;

use SwimClub\Contracts\Registrable;

defined( 'ABSPATH' ) || exit;

final class Slider implements Registrable {

	public function register(): void {
		add_filter( 'render_block_core/group', array( $this, 'render' ), 10, 2 );
	}

	/**
	 * Adds the carousel role and labels to a slider group.
	 *
	 * @param string $html  Block HTML.
	 * @param array  $block Parsed block.
	 */
	public function render( string $html, array $block ): string {
		$class = (string) ( $block['attrs']['className'] ?? '' );
		if ( ! str_contains( $class, 'is-style-slider' ) ) {
			return $html;
		}
		$labels = array(
			'previous' => __( 'Previous slide', 'swim-club' ),
			'next'     => __( 'Next slide', 'swim-club' ),
			/* translators: %1$d: slide number, %2$d: number of slides. */
			'slide'    => __( 'Slide %1$d of %2$d', 'swim-club' ),
			'pause'    => __( 'Pause the slider', 'swim-club' ),
			'play'     => __( 'Play the slider', 'swim-club' ),
			'dots'     => __( 'Choose a slide', 'swim-club' ),
		);
		$tags = new \WP_HTML_Tag_Processor( $html );
		if ( $tags->next_tag() ) {
			$tags->set_attribute( 'role', 'region' );
			$tags->set_attribute( 'aria-roledescription', __( 'carousel', 'swim-club' ) );
			$tags->set_attribute( 'aria-label', __( 'Photo slider', 'swim-club' ) );
			$tags->set_attribute( 'data-slider', (string) wp_json_encode( $labels ) );
		}
		return $tags->get_updated_html();
	}
}
